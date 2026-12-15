<?php

declare(strict_types=1);

namespace Torano\Staff;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Torano\Auth\Auth;

final class AdminStaffRepository
{
    /** @return array{items:array,total:int} */
    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT nv.ma_nhan_vien, nv.ten_nhan_vien, nv.luong, nv.ma_quan_ly, nv.ma_tai_khoan,
                    ql.ten_nhan_vien AS manager_name,
                    t.email AS account_email, t.mat_khau AS account_password, t.loai_tai_khoan AS account_role,
                    COALESCE(o.order_count, 0) AS order_count,
                    COALESCE(s.subordinate_count, 0) AS subordinate_count
             FROM nhanvien nv
             LEFT JOIN nhanvien ql ON ql.ma_nhan_vien = nv.ma_quan_ly
             LEFT JOIN taikhoan t ON t.ma_tai_khoan = nv.ma_tai_khoan
             LEFT JOIN (SELECT ma_nhan_vien, COUNT(*) AS order_count FROM donhang WHERE ma_nhan_vien IS NOT NULL GROUP BY ma_nhan_vien) o ON o.ma_nhan_vien = nv.ma_nhan_vien
             LEFT JOIN (SELECT ma_quan_ly, COUNT(*) AS subordinate_count FROM nhanvien WHERE ma_quan_ly IS NOT NULL GROUP BY ma_quan_ly) s ON s.ma_quan_ly = nv.ma_nhan_vien
             ORDER BY nv.ma_nhan_vien DESC'
        );
        $items = [];
        foreach ($stmt->fetchAll() as $item) {
            $item['is_locked'] = !empty($item['ma_tai_khoan']) && Auth::isLockedPassword((string) ($item['account_password'] ?? ''));
            $item['can_lock'] = !empty($item['ma_tai_khoan']) && (string) ($item['account_role'] ?? '') === Auth::ROLE_STAFF;
            unset($item['account_password']);
            $items[] = $item;
        }

        return ['items' => $items, 'total' => count($items)];
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT nv.*, ql.ten_nhan_vien AS manager_name,
                    t.email AS account_email, t.mat_khau AS account_password, t.loai_tai_khoan AS account_role,
                    (SELECT COUNT(*) FROM donhang d WHERE d.ma_nhan_vien = nv.ma_nhan_vien) AS order_count,
                    (SELECT COALESCE(SUM(CASE WHEN d.trang_thai <> \'DA_HUY\' OR d.trang_thai IS NULL THEN d.thanh_tien ELSE 0 END), 0)
                     FROM donhang d WHERE d.ma_nhan_vien = nv.ma_nhan_vien) AS total_order_value
             FROM nhanvien nv
             LEFT JOIN nhanvien ql ON ql.ma_nhan_vien = nv.ma_quan_ly
             LEFT JOIN taikhoan t ON t.ma_tai_khoan = nv.ma_tai_khoan
             WHERE nv.ma_nhan_vien = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $staff = $stmt->fetch();
        if (!$staff) {
            return null;
        }

        $staff['is_locked'] = !empty($staff['ma_tai_khoan']) && Auth::isLockedPassword((string) ($staff['account_password'] ?? ''));
        $staff['can_lock'] = !empty($staff['ma_tai_khoan']) && (string) ($staff['account_role'] ?? '') === Auth::ROLE_STAFF;
        unset($staff['account_password']);

        $subordinates = $pdo->prepare(
            'SELECT nv.ma_nhan_vien, nv.ten_nhan_vien, nv.luong, t.email AS account_email
             FROM nhanvien nv
             LEFT JOIN taikhoan t ON t.ma_tai_khoan = nv.ma_tai_khoan
             WHERE nv.ma_quan_ly = :id
             ORDER BY nv.ma_nhan_vien DESC'
        );
        $subordinates->execute(['id' => $id]);
        $staff['subordinates'] = $subordinates->fetchAll();

        $orders = $pdo->prepare(
            'SELECT d.ma_don_hang, d.ngay_lap, d.thanh_tien, d.trang_thai, d.trang_thai_thanh_toan,
                    kh.ten_khach_hang
             FROM donhang d
             LEFT JOIN khachhang kh ON kh.ma_khach_hang = d.ma_khach_hang
             WHERE d.ma_nhan_vien = :id
             ORDER BY d.ma_don_hang DESC
             LIMIT 10'
        );
        $orders->execute(['id' => $id]);
        $staff['orders'] = $orders->fetchAll();

        return $staff;
    }

    /** @return array<int, array{ma_nhan_vien:int,ten_nhan_vien:string,ma_quan_ly:?int}> */
    public static function managerOptions(PDO $pdo, ?int $excludeStaffId = null): array
    {
        $rows = $pdo->query(
            'SELECT ma_nhan_vien, ten_nhan_vien, ma_quan_ly
             FROM nhanvien
             ORDER BY ten_nhan_vien ASC, ma_nhan_vien ASC'
        )->fetchAll();

        if ($excludeStaffId === null) {
            return $rows;
        }

        $childrenByManager = [];
        foreach ($rows as $row) {
            $managerId = isset($row['ma_quan_ly']) ? (int) $row['ma_quan_ly'] : 0;
            if ($managerId > 0) {
                $childrenByManager[$managerId][] = (int) $row['ma_nhan_vien'];
            }
        }

        $excluded = [$excludeStaffId => true];
        $queue = [$excludeStaffId];
        while ($queue) {
            $current = array_shift($queue);
            foreach ($childrenByManager[$current] ?? [] as $childId) {
                if (!isset($excluded[$childId])) {
                    $excluded[$childId] = true;
                    $queue[] = $childId;
                }
            }
        }

        return array_values(array_filter(
            $rows,
            static fn (array $row): bool => !isset($excluded[(int) $row['ma_nhan_vien']])
        ));
    }

    public static function create(PDO $pdo, array $input): int
    {
        $name = trim((string) ($input['ten_nhan_vien'] ?? ''));
        $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
        if ($nameLength < 2 || $nameLength > 100) {
            throw new InvalidArgumentException('Họ và tên nhân viên phải có từ 2 đến 100 ký tự.');
        }

        $email = strtolower(trim((string) ($input['email'] ?? '')));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Vui lòng nhập địa chỉ email đăng nhập hợp lệ.');
        }

        $salary = self::parseSalary($input);
        $managerId = self::parseManagerId($input);

        $password = (string) ($input['password'] ?? '');
        if ($password === '') {
            throw new InvalidArgumentException('Vui lòng nhập mật khẩu cho tài khoản nhân viên mới (tối thiểu 6 ký tự).');
        }
        if (strlen($password) < 6) {
            throw new InvalidArgumentException('Mật khẩu phải có ít nhất 6 ký tự.');
        }
        if (strlen($password) > 72) {
            throw new InvalidArgumentException('Mật khẩu không được vượt quá 72 ký tự.');
        }

        $pdo->beginTransaction();
        try {
            self::assertValidManager($pdo, $managerId);

            $emailStmt = $pdo->prepare('SELECT 1 FROM taikhoan WHERE LOWER(email) = :email LIMIT 1');
            $emailStmt->execute(['email' => $email]);
            if ($emailStmt->fetchColumn() !== false) {
                throw new InvalidArgumentException('Email này đã được sử dụng bởi một tài khoản khác.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $accountStmt = $pdo->prepare(
                'INSERT INTO taikhoan (email, mat_khau, loai_tai_khoan) VALUES (:email, :hash, :role)'
            );
            $accountStmt->execute([
                'email' => $email,
                'hash' => $hash,
                'role' => Auth::ROLE_STAFF,
            ]);
            $newAccountId = (int) $pdo->lastInsertId();

            $staffStmt = $pdo->prepare(
                'INSERT INTO nhanvien (ten_nhan_vien, luong, ma_quan_ly, ma_tai_khoan)
                 VALUES (:name, :salary, :manager_id, :account_id)'
            );
            $staffStmt->execute([
                'name' => $name,
                'salary' => $salary,
                'manager_id' => $managerId,
                'account_id' => $newAccountId,
            ]);
            $savedId = (int) $pdo->lastInsertId();

            $pdo->commit();
            return $savedId;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function updateAdminFields(PDO $pdo, int $editId, array $input): int
    {
        $salary = self::parseSalary($input);
        $managerId = self::parseManagerId($input, $editId);

        $pdo->beginTransaction();
        try {
            $lockStaff = $pdo->prepare('SELECT ma_nhan_vien FROM nhanvien WHERE ma_nhan_vien = :id FOR UPDATE');
            $lockStaff->execute(['id' => $editId]);
            if (!$lockStaff->fetch()) {
                throw new InvalidArgumentException('Không tìm thấy nhân viên này.');
            }

            self::assertValidManager($pdo, $managerId, $editId);

            $pdo->prepare(
                'UPDATE nhanvien
                 SET luong = :salary, ma_quan_ly = :manager_id
                 WHERE ma_nhan_vien = :id'
            )->execute([
                'salary' => $salary,
                'manager_id' => $managerId,
                'id' => $editId,
            ]);

            $pdo->commit();
            return $editId;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private static function parseSalary(array $input): ?string
    {
        $salaryRaw = trim((string) ($input['luong'] ?? ''));
        if ($salaryRaw === '') {
            return null;
        }
        if (preg_match('/^\d+(?:\.\d{1,2})?$/', $salaryRaw) !== 1) {
            throw new InvalidArgumentException('Mức lương phải là số hợp lệ.');
        }
        $salaryValue = (float) $salaryRaw;
        if ($salaryValue < 0 || $salaryValue > 999999999999) {
            throw new InvalidArgumentException('Mức lương không hợp lệ.');
        }

        return number_format($salaryValue, 2, '.', '');
    }

    private static function parseManagerId(array $input, ?int $editId = null): ?int
    {
        $managerRaw = trim((string) ($input['ma_quan_ly'] ?? ''));
        if ($managerRaw === '' || $managerRaw === '0') {
            return null;
        }
        if (!ctype_digit($managerRaw)) {
            throw new InvalidArgumentException('Quản lý trực tiếp không hợp lệ.');
        }
        $managerId = (int) $managerRaw;
        if ($editId !== null && $managerId === $editId) {
            throw new InvalidArgumentException('Nhân viên không thể tự làm quản lý trực tiếp của chính mình.');
        }

        return $managerId;
    }

    private static function assertValidManager(PDO $pdo, ?int $managerId, ?int $editId = null): void
    {
        if ($managerId === null) {
            return;
        }

        $managerCheck = $pdo->prepare('SELECT ma_nhan_vien FROM nhanvien WHERE ma_nhan_vien = :id LIMIT 1');
        $managerCheck->execute(['id' => $managerId]);
        if ($managerCheck->fetchColumn() === false) {
            throw new InvalidArgumentException('Quản lý trực tiếp được chọn không tồn tại.');
        }

        if ($editId === null) {
            return;
        }

        $cursor = $managerId;
        $visited = [];
        $parentStmt = $pdo->prepare('SELECT ma_quan_ly FROM nhanvien WHERE ma_nhan_vien = :id LIMIT 1');
        while ($cursor !== null && !isset($visited[$cursor])) {
            if ($cursor === $editId) {
                throw new InvalidArgumentException('Không thể chọn cấp dưới làm quản lý trực tiếp (vòng lặp quản lý).');
            }
            $visited[$cursor] = true;
            $parentStmt->execute(['id' => $cursor]);
            $parent = $parentStmt->fetchColumn();
            $cursor = ($parent !== false && $parent !== null) ? (int) $parent : null;
        }
    }

    public static function toggleLock(PDO $pdo, int $id, ?int $currentAccountId = null): bool
    {
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare(
                'SELECT nv.ma_nhan_vien, nv.ma_tai_khoan, t.mat_khau, t.loai_tai_khoan
                 FROM nhanvien nv
                 LEFT JOIN taikhoan t ON t.ma_tai_khoan = nv.ma_tai_khoan
                 WHERE nv.ma_nhan_vien = :id
                 FOR UPDATE'
            );
            $lock->execute(['id' => $id]);
            $row = $lock->fetch();
            if (!$row) {
                throw new RuntimeException('Không tìm thấy nhân viên này.');
            }
            if (empty($row['ma_tai_khoan'])) {
                throw new RuntimeException('Nhân viên chưa liên kết tài khoản nên không thể khóa.');
            }
            if ($currentAccountId !== null && (int) $row['ma_tai_khoan'] === $currentAccountId) {
                throw new RuntimeException('Không thể tự khóa tài khoản đang đăng nhập.');
            }
            if ((string) ($row['loai_tai_khoan'] ?? '') !== Auth::ROLE_STAFF) {
                throw new RuntimeException('Chỉ hỗ trợ khóa tài khoản nhân viên.');
            }

            $stored = (string) ($row['mat_khau'] ?? '');
            $willLock = !Auth::isLockedPassword($stored);
            $nextPassword = $willLock ? Auth::lockPassword($stored) : Auth::unlockPassword($stored);

            $pdo->prepare('UPDATE taikhoan SET mat_khau = :password WHERE ma_tai_khoan = :account')
                ->execute(['password' => $nextPassword, 'account' => (int) $row['ma_tai_khoan']]);
            $pdo->commit();
            return $willLock;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}

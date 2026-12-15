<?php

declare(strict_types=1);

namespace Torano\Customer;

use PDO;
use RuntimeException;
use Torano\Auth\Auth;

final class AdminCustomerRepository
{
    /** @return array{items:array,total:int} */
    public static function findAll(PDO $pdo, array $filters = []): array
    {
        $stmt = $pdo->query('SELECT kh.ma_khach_hang, kh.ten_khach_hang, kh.email, kh.so_dien_thoai, kh.ngay_sinh, kh.ma_tai_khoan, t.email AS account_email, t.mat_khau AS account_password,
            COALESCE(o.order_count, 0) AS order_count,
            COALESCE(a.address_count, 0) AS address_count
            FROM khachhang kh
            LEFT JOIN taikhoan t ON t.ma_tai_khoan = kh.ma_tai_khoan
            LEFT JOIN (SELECT ma_khach_hang, COUNT(*) AS order_count FROM donhang GROUP BY ma_khach_hang) o ON o.ma_khach_hang = kh.ma_khach_hang
            LEFT JOIN (SELECT ma_khach_hang, COUNT(*) AS address_count FROM diachi GROUP BY ma_khach_hang) a ON a.ma_khach_hang = kh.ma_khach_hang
            ORDER BY kh.ma_khach_hang DESC');
        $items = [];
        foreach ($stmt->fetchAll() as $item) {
            $item['is_locked'] = !empty($item['ma_tai_khoan']) && Auth::isLockedPassword((string) ($item['account_password'] ?? ''));
            unset($item['account_password']);
            $items[] = $item;
        }
        return ['items' => $items, 'total' => count($items)];
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT kh.*, t.email AS account_email, t.mat_khau AS account_password,
            (SELECT COUNT(*) FROM donhang d WHERE d.ma_khach_hang = kh.ma_khach_hang) AS order_count,
            (SELECT COALESCE(SUM(CASE WHEN d.trang_thai <> \'DA_HUY\' OR d.trang_thai IS NULL THEN d.thanh_tien ELSE 0 END), 0) FROM donhang d WHERE d.ma_khach_hang = kh.ma_khach_hang) AS total_order_value
            FROM khachhang kh LEFT JOIN taikhoan t ON t.ma_tai_khoan = kh.ma_tai_khoan
            WHERE kh.ma_khach_hang = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $customer = $stmt->fetch();
        if (!$customer) return null;
        $customer['is_locked'] = !empty($customer['ma_tai_khoan']) && Auth::isLockedPassword((string) ($customer['account_password'] ?? ''));
        unset($customer['account_password']);
        $addresses = $pdo->prepare('SELECT ma_dia_chi, dia_chi_cu_the FROM diachi WHERE ma_khach_hang = :id ORDER BY ma_dia_chi DESC');
        $addresses->execute(['id' => $id]);
        $customer['addresses'] = $addresses->fetchAll();
        $orders = $pdo->prepare('SELECT ma_don_hang, ngay_lap, thanh_tien, trang_thai, trang_thai_thanh_toan FROM donhang WHERE ma_khach_hang = :id ORDER BY ma_don_hang DESC LIMIT 10');
        $orders->execute(['id' => $id]);
        $customer['orders'] = $orders->fetchAll();
        return $customer;
    }

    public static function toggleLock(PDO $pdo, int $id): bool
    {
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT kh.ma_khach_hang, kh.ma_tai_khoan, t.mat_khau, t.loai_tai_khoan
                FROM khachhang kh
                LEFT JOIN taikhoan t ON t.ma_tai_khoan = kh.ma_tai_khoan
                WHERE kh.ma_khach_hang = :id
                FOR UPDATE');
            $lock->execute(['id' => $id]);
            $row = $lock->fetch();
            if (!$row) throw new RuntimeException('Không tìm thấy khách hàng này.');
            if (empty($row['ma_tai_khoan'])) throw new RuntimeException('Khách hàng chưa liên kết tài khoản nên không thể khóa.');
            if ((string) ($row['loai_tai_khoan'] ?? '') !== Auth::ROLE_USER) throw new RuntimeException('Chỉ hỗ trợ khóa tài khoản khách hàng.');

            $stored = (string) ($row['mat_khau'] ?? '');
            $willLock = !Auth::isLockedPassword($stored);
            $nextPassword = $willLock ? Auth::lockPassword($stored) : Auth::unlockPassword($stored);

            $pdo->prepare('UPDATE taikhoan SET mat_khau = :password WHERE ma_tai_khoan = :account')
                ->execute(['password' => $nextPassword, 'account' => (int) $row['ma_tai_khoan']]);
            $pdo->commit();
            return $willLock;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }
}

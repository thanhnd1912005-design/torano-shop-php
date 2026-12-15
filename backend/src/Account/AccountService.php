<?php

declare(strict_types=1);

namespace Torano\Account;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;
use Torano\Auth\Auth;
use Torano\Order\CheckoutService;

final class AccountService
{
    /**
     * @param array<string, mixed> $sessionUser
     * @return array<string, mixed>
     */
    public static function getProfile(PDO $pdo, array $sessionUser): array
    {
        $accountId = (int) ($sessionUser['ma_tai_khoan'] ?? 0);
        if ($accountId <= 0) {
            throw new RuntimeException('Không tìm thấy thông tin tài khoản.');
        }

        $stmt = $pdo->prepare(
            'SELECT t.ma_tai_khoan, t.email, t.loai_tai_khoan,
                    kh.ma_khach_hang, kh.ten_khach_hang, kh.so_dien_thoai, kh.ngay_sinh,
                    nv.ma_nhan_vien, nv.ten_nhan_vien
             FROM taikhoan t
             LEFT JOIN khachhang kh ON kh.ma_tai_khoan = t.ma_tai_khoan
             LEFT JOIN nhanvien nv ON nv.ma_tai_khoan = t.ma_tai_khoan
             WHERE t.ma_tai_khoan = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $accountId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($row)) {
            throw new RuntimeException('Không tìm thấy hồ sơ tài khoản.');
        }

        $email = (string) ($row['email'] ?? '');
        $customerName = trim((string) ($row['ten_khach_hang'] ?? ''));
        $staffName = trim((string) ($row['ten_nhan_vien'] ?? ''));
        $displayName = $customerName !== ''
            ? $customerName
            : ($staffName !== '' ? $staffName : (strstr($email, '@', true) ?: 'Thành viên'));

        $rawDob = trim((string) ($row['ngay_sinh'] ?? ''));
        $formattedDob = '';
        if ($rawDob !== '') {
            $parsedDob = DateTimeImmutable::createFromFormat('Y-m-d', substr($rawDob, 0, 10));
            if ($parsedDob instanceof DateTimeImmutable) {
                $formattedDob = $parsedDob->format('Y-m-d');
            }
        }

        return [
            'ma_tai_khoan' => (int) $row['ma_tai_khoan'],
            'ma_khach_hang' => isset($row['ma_khach_hang']) ? (int) $row['ma_khach_hang'] : null,
            'ma_nhan_vien' => isset($row['ma_nhan_vien']) ? (int) $row['ma_nhan_vien'] : null,
            'email' => $email,
            'loai_tai_khoan' => (string) ($row['loai_tai_khoan'] ?? Auth::ROLE_USER),
            'ten_hien_thi' => $displayName,
            'ten_khach_hang' => $customerName !== '' ? $customerName : $staffName,
            'so_dien_thoai' => trim((string) ($row['so_dien_thoai'] ?? '')),
            'ngay_sinh' => $formattedDob,
            'trang_thai' => 'Đang hoạt động',
        ];
    }

    /**
     * @param array<string, mixed> $sessionUser
     * @param array<string, mixed> $input
     */
    public static function updateProfile(PDO $pdo, array $sessionUser, array $input): string
    {
        $cleanName = trim((string) ($input['ten_khach_hang'] ?? ''));
        $cleanPhone = trim((string) ($input['so_dien_thoai'] ?? ''));
        $cleanDob = trim((string) ($input['ngay_sinh'] ?? ''));

        $nameLength = function_exists('mb_strlen') ? mb_strlen($cleanName, 'UTF-8') : strlen($cleanName);
        if ($nameLength < 2 || $nameLength > 100) {
            throw new InvalidArgumentException('Họ và tên phải có từ 2 đến 100 ký tự.');
        }

        $customerId = (int) ($sessionUser['ma_khach_hang'] ?? 0);
        $staffId = (int) ($sessionUser['ma_nhan_vien'] ?? 0);

        if ($customerId > 0) {
            if ($cleanPhone !== '' && !preg_match('/^0[0-9]{9,10}$/', $cleanPhone)) {
                throw new InvalidArgumentException('Số điện thoại không hợp lệ (gồm 10–11 chữ số, bắt đầu bằng 0).');
            }

            $dobValue = null;
            if ($cleanDob !== '') {
                $dob = DateTimeImmutable::createFromFormat('Y-m-d', $cleanDob);
                $errors = DateTimeImmutable::getLastErrors();
                $hasErrors = is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0);
                $today = new DateTimeImmutable('today');
                if (!$dob instanceof DateTimeImmutable || $hasErrors || $dob->format('Y-m-d') !== $cleanDob || $dob > $today) {
                    throw new InvalidArgumentException('Ngày sinh không hợp lệ.');
                }
                $dobValue = $dob->format('Y-m-d');
            }

            $stmt = $pdo->prepare(
                'UPDATE khachhang
                 SET ten_khach_hang = :name, so_dien_thoai = :phone, ngay_sinh = :dob
                 WHERE ma_khach_hang = :id'
            );
            $stmt->execute([
                'name' => $cleanName,
                'phone' => $cleanPhone !== '' ? $cleanPhone : null,
                'dob' => $dobValue,
                'id' => $customerId,
            ]);
        } elseif ($staffId > 0) {
            $stmt = $pdo->prepare('UPDATE nhanvien SET ten_nhan_vien = :name WHERE ma_nhan_vien = :id');
            $stmt->execute([
                'name' => $cleanName,
                'id' => $staffId,
            ]);
        } else {
            throw new RuntimeException('Tài khoản này chưa có hồ sơ để cập nhật.');
        }

        Auth::updateSessionDisplayName($cleanName);

        return $cleanName;
    }

    public static function changePassword(
        PDO $pdo,
        int $accountId,
        string $currentPassword,
        string $newPassword,
        string $confirmPassword
    ): void {
        if ($accountId <= 0) {
            throw new RuntimeException('Không tìm thấy tài khoản.');
        }

        if ($currentPassword === '') {
            throw new InvalidArgumentException('Vui lòng nhập mật khẩu hiện tại.');
        }

        if (strlen($newPassword) < 6 || strlen($newPassword) > 72) {
            throw new InvalidArgumentException('Mật khẩu mới phải có từ 6 đến 72 ký tự.');
        }

        if (!hash_equals($newPassword, $confirmPassword)) {
            throw new InvalidArgumentException('Xác nhận mật khẩu mới không trùng khớp.');
        }

        if (hash_equals($currentPassword, $newPassword)) {
            throw new InvalidArgumentException('Mật khẩu mới phải khác mật khẩu hiện tại.');
        }

        $stmt = $pdo->prepare('SELECT mat_khau FROM taikhoan WHERE ma_tai_khoan = :id LIMIT 1');
        $stmt->execute(['id' => $accountId]);
        $storedPassword = $stmt->fetchColumn();

        if (!is_string($storedPassword) || Auth::isLockedPassword($storedPassword)) {
            throw new RuntimeException('Tài khoản không hợp lệ hoặc đang bị khóa.');
        }

        if (!Auth::verifyStoredPassword($currentPassword, $storedPassword)) {
            throw new RuntimeException('Mật khẩu hiện tại không chính xác.');
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE taikhoan SET mat_khau = :hash WHERE ma_tai_khoan = :id');
        $update->execute([
            'hash' => $newHash,
            'id' => $accountId,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function listOrders(PDO $pdo, int $customerId): array
    {
        if ($customerId <= 0) {
            return [];
        }

        $stmt = $pdo->prepare(
            'SELECT d.ma_don_hang, d.ngay_lap, d.thanh_tien, d.trang_thai, d.trang_thai_thanh_toan,
                    pv.ten_phuong_thuc_van_chuyen,
                    pt.ten_phuong_thuc_thanh_toan,
                    dc.dia_chi_cu_the,
                    gg.ma_code,
                    (SELECT COUNT(*) FROM chitietdonhang c WHERE c.ma_don_hang = d.ma_don_hang) AS item_count,
                    (SELECT COALESCE(SUM(c.so_luong), 0) FROM chitietdonhang c WHERE c.ma_don_hang = d.ma_don_hang) AS total_qty
             FROM donhang d
             INNER JOIN phuongthucvanchuyen pv ON pv.ma_phuong_thuc_van_chuyen = d.ma_phuong_thuc_van_chuyen
             INNER JOIN phuongthucthanhtoan pt ON pt.ma_phuong_thuc_thanh_toan = d.ma_phuong_thuc_thanh_toan
             INNER JOIN diachi dc ON dc.ma_dia_chi = d.ma_dia_chi
             LEFT JOIN giamgia gg ON gg.ma_giam_gia = d.ma_giam_gia
             WHERE d.ma_khach_hang = :customer_id
             ORDER BY d.ngay_lap DESC, d.ma_don_hang DESC'
        );
        $stmt->execute(['customer_id' => $customerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findOrderDetail(PDO $pdo, int $customerId, int $orderId): ?array
    {
        if ($customerId <= 0 || $orderId <= 0) {
            return null;
        }

        $stmt = $pdo->prepare(
            'SELECT d.*,
                    kh.ten_khach_hang, kh.so_dien_thoai, kh.email,
                    dc.dia_chi_cu_the,
                    pt.ten_phuong_thuc_thanh_toan,
                    pv.ten_phuong_thuc_van_chuyen, pv.phi_van_chuyen,
                    gg.ma_code, gg.loai_hinh_giam_gia, gg.gia_tri_giam
             FROM donhang d
             INNER JOIN khachhang kh ON kh.ma_khach_hang = d.ma_khach_hang
             INNER JOIN diachi dc ON dc.ma_dia_chi = d.ma_dia_chi
             INNER JOIN phuongthucthanhtoan pt ON pt.ma_phuong_thuc_thanh_toan = d.ma_phuong_thuc_thanh_toan
             INNER JOIN phuongthucvanchuyen pv ON pv.ma_phuong_thuc_van_chuyen = d.ma_phuong_thuc_van_chuyen
             LEFT JOIN giamgia gg ON gg.ma_giam_gia = d.ma_giam_gia
             WHERE d.ma_don_hang = :order_id AND d.ma_khach_hang = :customer_id
             LIMIT 1'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'customer_id' => $customerId,
        ]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($order)) {
            return null;
        }

        $itemsStmt = $pdo->prepare(
            'SELECT c.id, c.so_luong, c.gia_ban,
                    v.id AS variant_id,
                    p.ma_san_pham, p.ten_san_pham,
                    m.ten_mau,
                    k.ten_kich_thuoc,
                    (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS hinh_anh
             FROM chitietdonhang c
             INNER JOIN chitietsanpham v ON v.id = c.chi_tiet_san_pham_id
             INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham
             INNER JOIN mau m ON m.ma_mau = v.ma_mau
             INNER JOIN kichthuoc k ON k.ma_kich_thuoc = v.ma_kich_thuoc
             WHERE c.ma_don_hang = :order_id
             ORDER BY c.id'
        );
        $itemsStmt->execute(['order_id' => $orderId]);
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        $subtotal = 0.0;
        $totalQty = 0;
        foreach ($items as $item) {
            $qty = (int) ($item['so_luong'] ?? 0);
            $price = (float) ($item['gia_ban'] ?? 0);
            $totalQty += $qty;
            $subtotal += $price * $qty;
        }

        $shippingFee = (float) ($order['phi_van_chuyen'] ?? 0);
        $finalTotal = (float) ($order['thanh_tien'] ?? 0);
        $discountAmount = 0.0;

        if ($order['ma_giam_gia'] !== null) {
            $voucherVal = max(0.0, (float) ($order['gia_tri_giam'] ?? 0));
            $discountAmount = ($order['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM'
                ? round($subtotal * $voucherVal / 100)
                : $voucherVal;
        } else {
            $discountAmount = max(0.0, $subtotal + $shippingFee - $finalTotal);
        }
        $discountAmount = min($subtotal, max(0.0, $discountAmount));

        $order['items'] = $items;
        $order['subtotal'] = $subtotal;
        $order['total_qty'] = $totalQty;
        $order['shipping_fee'] = $shippingFee;
        $order['discount_amount'] = $discountAmount;
        $order['final_total'] = $finalTotal;

        return $order;
    }

    public static function cancelOrder(PDO $pdo, int $customerId, int $orderId): void
    {
        if ($customerId <= 0 || $orderId <= 0) {
            throw new RuntimeException('Không tìm thấy đơn hàng.');
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'SELECT trang_thai, trang_thai_thanh_toan, ma_giam_gia
                 FROM donhang
                 WHERE ma_don_hang = :order_id AND ma_khach_hang = :customer_id
                 FOR UPDATE'
            );
            $stmt->execute([
                'order_id' => $orderId,
                'customer_id' => $customerId,
            ]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!is_array($order)) {
                throw new RuntimeException('Không tìm thấy đơn hàng.');
            }

            $status = (string) ($order['trang_thai'] ?? '');
            if ($status !== 'CHO_XAC_NHAN' && $status !== 'DANG_XU_LY') {
                throw new RuntimeException('Đơn hàng đang giao, đã hoàn thành hoặc đã hủy nên không thể hủy.');
            }

            $newPaymentStatus = (string) ($order['trang_thai_thanh_toan'] ?? '') === 'DA_THANH_TOAN'
                ? 'HOAN_TIEN'
                : (string) ($order['trang_thai_thanh_toan'] ?? 'CHUA_THANH_TOAN');
            $updateOrder = $pdo->prepare(
                "UPDATE donhang SET trang_thai = 'DA_HUY', trang_thai_thanh_toan = :payment_status WHERE ma_don_hang = :order_id"
            );
            $updateOrder->execute([
                'payment_status' => $newPaymentStatus !== '' ? $newPaymentStatus : 'CHUA_THANH_TOAN',
                'order_id' => $orderId,
            ]);

            $linesStmt = $pdo->prepare(
                'SELECT chi_tiet_san_pham_id, SUM(so_luong) AS qty
                 FROM chitietdonhang
                 WHERE ma_don_hang = :order_id
                 GROUP BY chi_tiet_san_pham_id'
            );
            $linesStmt->execute(['order_id' => $orderId]);

            $stockUpdate = $pdo->prepare(
                'UPDATE chitietsanpham SET so_luong_ton = COALESCE(so_luong_ton, 0) + :qty WHERE id = :variant_id'
            );
            foreach ($linesStmt->fetchAll(PDO::FETCH_ASSOC) as $line) {
                $stockUpdate->execute([
                    'qty' => (int) $line['qty'],
                    'variant_id' => (int) $line['chi_tiet_san_pham_id'],
                ]);
            }

            if ($order['ma_giam_gia'] !== null) {
                $restoreVoucher = $pdo->prepare(
                    'UPDATE giamgia SET so_luong = so_luong + 1 WHERE ma_giam_gia = :id AND so_luong IS NOT NULL'
                );
                $restoreVoucher->execute(['id' => (int) $order['ma_giam_gia']]);
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function listAvailableVouchers(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT ma_giam_gia, ma_code, gia_tri_giam, loai_hinh_giam_gia, don_hang_toi_thieu, so_luong, ngay_bat_dau, ngay_ket_thuc
             FROM giamgia
             WHERE (ngay_bat_dau IS NULL OR ngay_bat_dau <= NOW())
               AND (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW())
               AND (so_luong IS NULL OR so_luong > 0)
               AND ma_code IS NOT NULL AND ma_code <> ""
             ORDER BY don_hang_toi_thieu ASC, ma_giam_gia ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vouchers the customer saved (codes from cookie) or already used in a non-cancelled order.
     *
     * @param string[] $savedCodes
     * @return array<int, array<string, mixed>>
     */
    public static function listMyVouchers(PDO $pdo, int $customerId, array $savedCodes): array
    {
        $vouchers = [];

        if ($customerId > 0) {
            $stmt = $pdo->prepare(
                "SELECT gg.ma_giam_gia, gg.ma_code, gg.gia_tri_giam, gg.loai_hinh_giam_gia, gg.don_hang_toi_thieu,
                        gg.so_luong, gg.ngay_bat_dau, gg.ngay_ket_thuc, COUNT(d.ma_don_hang) AS used_count
                 FROM donhang d
                 INNER JOIN giamgia gg ON gg.ma_giam_gia = d.ma_giam_gia
                 WHERE d.ma_khach_hang = :customer_id AND d.trang_thai <> 'DA_HUY'
                 GROUP BY gg.ma_giam_gia, gg.ma_code, gg.gia_tri_giam, gg.loai_hinh_giam_gia, gg.don_hang_toi_thieu,
                          gg.so_luong, gg.ngay_bat_dau, gg.ngay_ket_thuc"
            );
            $stmt->execute(['customer_id' => $customerId]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $vouchers[(int) $row['ma_giam_gia']] = $row;
            }
        }

        $savedCodes = array_values(array_unique($savedCodes));
        if ($savedCodes !== []) {
            $holders = [];
            $params = [];
            foreach ($savedCodes as $i => $code) {
                $holders[] = ':c' . $i;
                $params['c' . $i] = $code;
            }
            $stmt = $pdo->prepare(
                'SELECT ma_giam_gia, ma_code, gia_tri_giam, loai_hinh_giam_gia, don_hang_toi_thieu, so_luong, ngay_bat_dau, ngay_ket_thuc
                 FROM giamgia WHERE ma_code IN (' . implode(',', $holders) . ')'
            );
            $stmt->execute($params);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $id = (int) $row['ma_giam_gia'];
                if (!isset($vouchers[$id])) {
                    $row['used_count'] = 0;
                    $vouchers[$id] = $row;
                }
            }
        }

        $now = time();
        foreach ($vouchers as &$v) {
            if (trim((string) ($v['ma_code'] ?? '')) === '') {
                $v['ma_code'] = 'VOUCHER' . (int) $v['ma_giam_gia'];
            }
            $start = !empty($v['ngay_bat_dau']) ? strtotime((string) $v['ngay_bat_dau']) : false;
            $end = !empty($v['ngay_ket_thuc']) ? strtotime((string) $v['ngay_ket_thuc']) : false;
            if ((int) $v['used_count'] > 0) {
                $v['status'] = 'Đã sử dụng';
            } elseif ($end !== false && $end < $now) {
                $v['status'] = 'Hết hạn';
            } elseif ($start !== false && $start > $now) {
                $v['status'] = 'Chưa bắt đầu';
            } elseif ($v['so_luong'] !== null && (int) $v['so_luong'] < 1) {
                $v['status'] = 'Hết lượt';
            } else {
                $v['status'] = 'Có hiệu lực';
            }
        }
        unset($v);

        return array_values($vouchers);
    }

    /**
     * @return array<int, array{ma_dia_chi: int, dia_chi_cu_the: string}>
     */
    public static function listAddresses(PDO $pdo, int $customerId): array
    {
        return CheckoutService::listCustomerAddresses($pdo, $customerId);
    }

    /**
     * @return array{ma_dia_chi: int, dia_chi_cu_the: string, existed: bool}
     */
    public static function addAddress(PDO $pdo, int $customerId, string $rawAddress): array
    {
        return CheckoutService::saveCustomerAddress($pdo, $customerId, $rawAddress);
    }

    public static function updateAddress(PDO $pdo, int $customerId, int $addressId, string $rawAddress): void
    {
        if ($customerId <= 0 || $addressId <= 0) {
            throw new RuntimeException('Địa chỉ không hợp lệ.');
        }

        $address = trim($rawAddress);
        $length = function_exists('mb_strlen') ? mb_strlen($address, 'UTF-8') : strlen($address);
        if ($address === '' || $length > 500) {
            throw new InvalidArgumentException('Vui lòng nhập địa chỉ giao hàng (tối đa 500 ký tự).');
        }

        $pdo->beginTransaction();
        try {
            $checkStmt = $pdo->prepare(
                'SELECT ma_dia_chi, dia_chi_cu_the
                 FROM diachi
                 WHERE ma_dia_chi = :id AND ma_khach_hang = :customer_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $checkStmt->execute([
                'id' => $addressId,
                'customer_id' => $customerId,
            ]);
            $targetRow = $checkStmt->fetch(PDO::FETCH_ASSOC);
            if (!is_array($targetRow)) {
                throw new RuntimeException('Không tìm thấy địa chỉ cần chỉnh sửa.');
            }

            $orderRefStmt = $pdo->prepare('SELECT 1 FROM donhang WHERE ma_dia_chi = :id LIMIT 1');
            $orderRefStmt->execute(['id' => $addressId]);
            if ($orderRefStmt->fetchColumn() !== false) {
                throw new RuntimeException('Không thể chỉnh sửa địa chỉ đã được sử dụng trong đơn hàng. Vui lòng thêm địa chỉ mới.');
            }

            $oldNormalized = self::normalizeAddressForCompare((string) ($targetRow['dia_chi_cu_the'] ?? ''));
            $newNormalized = self::normalizeAddressForCompare($address);

            $allStmt = $pdo->prepare(
                'SELECT ma_dia_chi, dia_chi_cu_the
                 FROM diachi
                 WHERE ma_khach_hang = :customer_id
                 FOR UPDATE'
            );
            $allStmt->execute(['customer_id' => $customerId]);

            $otherDuplicateIds = [];
            foreach ($allStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $rowId = (int) ($row['ma_dia_chi'] ?? 0);
                if ($rowId === $addressId) {
                    continue;
                }
                $rowNormalized = self::normalizeAddressForCompare((string) ($row['dia_chi_cu_the'] ?? ''));
                if ($rowNormalized === $oldNormalized) {
                    $otherDuplicateIds[] = $rowId;
                } elseif ($rowNormalized === $newNormalized) {
                    throw new InvalidArgumentException('Địa chỉ này đã tồn tại trong sổ địa chỉ.');
                }
            }

            $updateStmt = $pdo->prepare(
                'UPDATE diachi SET dia_chi_cu_the = :address WHERE ma_dia_chi = :id AND ma_khach_hang = :customer_id'
            );
            $updateStmt->execute([
                'address' => $address,
                'id' => $addressId,
                'customer_id' => $customerId,
            ]);

            if ($otherDuplicateIds !== []) {
                $refCheck = $pdo->prepare('SELECT 1 FROM donhang WHERE ma_dia_chi = :id LIMIT 1');
                $deleteDup = $pdo->prepare('DELETE FROM diachi WHERE ma_dia_chi = :id AND ma_khach_hang = :customer_id');
                foreach ($otherDuplicateIds as $dupId) {
                    $refCheck->execute(['id' => $dupId]);
                    if ($refCheck->fetchColumn() === false) {
                        $deleteDup->execute([
                            'id' => $dupId,
                            'customer_id' => $customerId,
                        ]);
                    }
                }
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function deleteAddress(PDO $pdo, int $customerId, int $addressId): void
    {
        if ($customerId <= 0 || $addressId <= 0) {
            throw new RuntimeException('Địa chỉ không hợp lệ.');
        }

        $pdo->beginTransaction();
        try {
            $checkStmt = $pdo->prepare(
                'SELECT ma_dia_chi, dia_chi_cu_the
                 FROM diachi
                 WHERE ma_dia_chi = :id AND ma_khach_hang = :customer_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $checkStmt->execute([
                'id' => $addressId,
                'customer_id' => $customerId,
            ]);
            $targetRow = $checkStmt->fetch(PDO::FETCH_ASSOC);
            if (!is_array($targetRow)) {
                throw new RuntimeException('Không tìm thấy địa chỉ cần xóa.');
            }

            $targetNormalized = self::normalizeAddressForCompare((string) ($targetRow['dia_chi_cu_the'] ?? ''));

            $allStmt = $pdo->prepare(
                'SELECT ma_dia_chi, dia_chi_cu_the
                 FROM diachi
                 WHERE ma_khach_hang = :customer_id
                 FOR UPDATE'
            );
            $allStmt->execute(['customer_id' => $customerId]);

            $matchingIds = [$addressId => true];
            foreach ($allStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $rowId = (int) ($row['ma_dia_chi'] ?? 0);
                if ($rowId <= 0) {
                    continue;
                }
                if (self::normalizeAddressForCompare((string) ($row['dia_chi_cu_the'] ?? '')) === $targetNormalized) {
                    $matchingIds[$rowId] = true;
                }
            }

            $idsToCheck = array_keys($matchingIds);
            $placeholders = [];
            $inParams = [];
            foreach ($idsToCheck as $idx => $id) {
                $key = 'id' . $idx;
                $placeholders[] = ':' . $key;
                $inParams[$key] = $id;
            }
            $inClause = implode(', ', $placeholders);

            $orderStmt = $pdo->prepare("SELECT 1 FROM donhang WHERE ma_dia_chi IN ($inClause) LIMIT 1");
            $orderStmt->execute($inParams);
            if ($orderStmt->fetchColumn() !== false) {
                throw new RuntimeException('Không thể xóa địa chỉ đã được sử dụng trong đơn hàng.');
            }

            $deleteStmt = $pdo->prepare(
                "DELETE FROM diachi WHERE ma_khach_hang = :customer_id AND ma_dia_chi IN ($inClause)"
            );
            $deleteStmt->execute(array_merge(['customer_id' => $customerId], $inParams));

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private static function normalizeAddressForCompare(string $address): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($address));
        $normalized = is_string($collapsed) ? $collapsed : trim($address);

        return function_exists('mb_strtolower') ? mb_strtolower($normalized, 'UTF-8') : strtolower($normalized);
    }

    /**
     * @return array<string, mixed>
     */
    public static function getMembershipStats(PDO $pdo, int $customerId): array
    {
        $completedOrders = 0;
        $totalSpent = 0.0;

        if ($customerId > 0) {
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) AS completed_orders, COALESCE(SUM(thanh_tien), 0) AS total_spent
                 FROM donhang
                 WHERE ma_khach_hang = :customer_id AND trang_thai = 'HOAN_THANH'"
            );
            $stmt->execute(['customer_id' => $customerId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (is_array($row)) {
                $completedOrders = (int) ($row['completed_orders'] ?? 0);
                $totalSpent = (float) ($row['total_spent'] ?? 0);
            }
        }

        $points = (int) floor($totalSpent / 10000);

        if ($points < 500) {
            $tierName = 'HỘI VIÊN BẠC (SILVER)';
            $nextTier = 'GOLD MEMBER';
            $pointsRemaining = 500 - $points;
            $progressPercent = min(100, max(0, (int) round(($points / 500) * 100)));
        } elseif ($points < 1500) {
            $tierName = 'HỘI VIÊN VÀNG (GOLD)';
            $nextTier = 'PLATINUM MEMBER';
            $pointsRemaining = 1500 - $points;
            $progressPercent = min(100, max(0, (int) round((($points - 500) / 1000) * 100)));
        } else {
            $tierName = 'HỘI VIÊN KIM CƯƠNG (PLATINUM)';
            $nextTier = null;
            $pointsRemaining = 0;
            $progressPercent = 100;
        }

        return [
            'tier_name' => $tierName,
            'points' => $points,
            'next_tier' => $nextTier,
            'points_remaining' => $pointsRemaining,
            'progress_percent' => $progressPercent,
            'completed_orders' => $completedOrders,
            'total_spent' => $totalSpent,
        ];
    }

    public static function statusLabel(?string $status): string
    {
        switch ($status) {
            case 'CHO_XAC_NHAN':
                return 'Chưa duyệt';
            case 'DANG_XU_LY':
                return 'Chờ vận chuyển';
            case 'DANG_GIAO':
                return 'Đang giao';
            case 'HOAN_THANH':
                return 'Hoàn thành';
            case 'DA_HUY':
                return 'Đã hủy';
            default:
                return $status !== null && $status !== '' ? $status : 'Chưa duyệt';
        }
    }

    public static function statusColor(?string $status): string
    {
        switch ($status) {
            case 'HOAN_THANH':
                return '#27AE60';
            case 'DANG_GIAO':
                return '#2A7BE4';
            case 'DANG_XU_LY':
                return '#0066CC';
            case 'CHO_XAC_NHAN':
                return '#D97706';
            case 'DA_HUY':
                return '#DB2C38';
            default:
                return '#656565';
        }
    }
}

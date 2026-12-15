<?php

declare(strict_types=1);

namespace Torano\Order;

use PDO;
use RuntimeException;
use Torano\Cart\Cart;

final class CheckoutService
{
    /** @return array<int, array{ma_dia_chi: int, dia_chi_cu_the: string}> */
    public static function listCustomerAddresses(PDO $pdo, int $customerId): array
    {
        if ($customerId <= 0) {
            return [];
        }

        $stmt = $pdo->prepare(
            'SELECT ma_dia_chi, dia_chi_cu_the FROM diachi WHERE ma_khach_hang = :customer_id ORDER BY ma_dia_chi DESC'
        );
        $stmt->execute(['customer_id' => $customerId]);

        $addresses = [];
        $seen = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $text = trim((string) ($row['dia_chi_cu_the'] ?? ''));
            if ($text === '') {
                continue;
            }
            $normalized = self::normalizeAddressForCompare($text);
            if (isset($seen[$normalized])) {
                continue;
            }
            $seen[$normalized] = true;
            $addresses[] = [
                'ma_dia_chi' => (int) $row['ma_dia_chi'],
                'dia_chi_cu_the' => $text,
            ];
        }

        return $addresses;
    }

    /** @return array{ma_dia_chi: int, dia_chi_cu_the: string, existed: bool} */
    public static function saveCustomerAddress(PDO $pdo, int $customerId, string $rawAddress): array
    {
        if ($customerId <= 0) {
            throw new RuntimeException('Vui lòng đăng nhập để lưu địa chỉ.');
        }

        $address = trim($rawAddress);
        self::validateAddress($address);

        $customerStmt = $pdo->prepare('SELECT ma_khach_hang FROM khachhang WHERE ma_khach_hang = :id LIMIT 1');
        $customerStmt->execute(['id' => $customerId]);
        if (!$customerStmt->fetchColumn()) {
            throw new RuntimeException('Không tìm thấy hồ sơ khách hàng.');
        }

        return self::findOrInsertAddress($pdo, $customerId, $address);
    }

    /** @return array<string, mixed> */
    public static function placeOrder(PDO $pdo, int $customerId, array $input): array
    {
        if ($customerId <= 0) throw new RuntimeException('Vui lòng đăng nhập để đặt hàng.');

        $name = trim((string) ($input['ten_khach_hang'] ?? ''));
        $phone = trim((string) ($input['so_dien_thoai'] ?? ''));
        $rawAddressId = trim((string) ($input['ma_dia_chi'] ?? ''));
        $address = trim((string) ($input['dia_chi'] ?? ''));
        $useSavedAddress = ($rawAddressId !== '' && $rawAddressId !== 'new');
        $selectedAddressId = false;
        $note = trim((string) ($input['ghi_chu'] ?? ''));
        $shippingId = filter_var($input['ma_phuong_thuc_van_chuyen'] ?? null, FILTER_VALIDATE_INT);
        $paymentId = filter_var($input['ma_phuong_thuc_thanh_toan'] ?? null, FILTER_VALIDATE_INT);
        $confirmPayment = (string) ($input['confirm_payment'] ?? '') === '1';
        $paymentReference = trim((string) ($input['payment_reference'] ?? ''));
        $voucherCode = strtoupper(trim((string) ($input['voucher_code'] ?? '')));
        $postedIds = $input['items'] ?? [];

        if (function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') < 2 : strlen($name) < 2) throw new RuntimeException('Vui lòng nhập họ tên người nhận hợp lệ.');
        if (!preg_match('/^[0-9]{10,11}$/', $phone)) throw new RuntimeException('Số điện thoại phải gồm 10 hoặc 11 chữ số.');
        if ($useSavedAddress) {
            $selectedAddressId = filter_var($rawAddressId, FILTER_VALIDATE_INT);
            if ($selectedAddressId === false || $selectedAddressId <= 0) {
                throw new RuntimeException('Địa chỉ giao hàng đã chọn không hợp lệ.');
            }
        } else {
            self::validateAddress($address);
        }
        $noteLength = function_exists('mb_strlen') ? mb_strlen($note, 'UTF-8') : strlen($note);
        if ($noteLength > 255) throw new RuntimeException('Ghi chú không được vượt quá 255 ký tự.');
        if (!$shippingId || !$paymentId) throw new RuntimeException('Vui lòng chọn phương thức vận chuyển và thanh toán.');
        if (!is_array($postedIds)) throw new RuntimeException('Danh sách sản phẩm không hợp lệ.');

        $cart = Cart::items();
        $quantities = [];
        foreach ($postedIds as $rawId) {
            $id = filter_var($rawId, FILTER_VALIDATE_INT);
            if (!$id || !isset($cart[$id])) continue;
            $quantities[$id] = (int) $cart[$id];
        }
        if (!$quantities) throw new RuntimeException('Vui lòng chọn sản phẩm trong giỏ hàng để đặt mua.');

        $pdo->beginTransaction();
        try {
            $customerStmt = $pdo->prepare('SELECT ma_khach_hang FROM khachhang WHERE ma_khach_hang = :id FOR UPDATE');
            $customerStmt->execute(['id' => $customerId]);
            if (!$customerStmt->fetchColumn()) throw new RuntimeException('Không tìm thấy hồ sơ khách hàng.');

            $shippingStmt = $pdo->prepare('SELECT phi_van_chuyen FROM phuongthucvanchuyen WHERE ma_phuong_thuc_van_chuyen = :id');
            $shippingStmt->execute(['id' => $shippingId]);
            $shippingFee = $shippingStmt->fetchColumn();
            if ($shippingFee === false) throw new RuntimeException('Phương thức vận chuyển không hợp lệ.');
            $paymentStmt = $pdo->prepare('SELECT ten_phuong_thuc_thanh_toan FROM phuongthucthanhtoan WHERE ma_phuong_thuc_thanh_toan = :id');
            $paymentStmt->execute(['id' => $paymentId]);
            $paymentName = $paymentStmt->fetchColumn();
            if ($paymentName === false) throw new RuntimeException('Phương thức thanh toán không hợp lệ.');
            $paymentName = (string) $paymentName;
            if (preg_match('/visa|mastercard|credit\s*card|international/i', $paymentName)) {
                throw new RuntimeException('Thanh toán bằng thẻ quốc tế hiện chưa khả dụng. Vui lòng chọn COD, VietQR hoặc VNPAY.');
            }
            $requiresQrConfirmation = stripos($paymentName, 'VietQR') !== false || stripos($paymentName, 'VNPAY') !== false;
            if ($requiresQrConfirmation && (!$confirmPayment || !preg_match('/^OW1-[0-9]{6}$/', $paymentReference))) {
                throw new RuntimeException('Vui lòng quét mã và xác nhận thanh toán trước khi đặt hàng.');
            }
            if (!$requiresQrConfirmation && $confirmPayment) {
                throw new RuntimeException('Phương thức đã chọn không sử dụng xác nhận QR.');
            }

            $variantStmt = $pdo->prepare(
                "SELECT v.id, v.ma_san_pham, v.don_gia, v.so_luong_ton, v.tinh_trang AS variant_status, p.tinh_trang AS product_status
                 FROM chitietsanpham v INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham
                 WHERE v.id = :id FOR UPDATE"
            );
            $promoStmt = $pdo->prepare(
                'SELECT MAX(km.sale) AS sale
                 FROM chitietkhuyenmai km
                 INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
                 WHERE km.ma_san_pham = :product_id
                   AND km.sale > 0 AND km.sale < 100
                   AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
                   AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())'
            );
            $subtotal = 0.0;
            $unitPrices = [];
            foreach ($quantities as $id => $quantity) {
                $variantStmt->execute(['id' => $id]);
                $variant = $variantStmt->fetch(PDO::FETCH_ASSOC);
                if (!is_array($variant) || $variant['don_gia'] === null
                    || ($variant['variant_status'] !== null && $variant['variant_status'] !== 'DANG_BAN')
                    || ($variant['product_status'] !== null && $variant['product_status'] !== 'DANG_BAN')) {
                    throw new RuntimeException('Một sản phẩm đã ngừng kinh doanh. Vui lòng cập nhật giỏ hàng.');
                }
                if ($quantity < 1 || (int) $variant['so_luong_ton'] < $quantity) {
                    throw new RuntimeException('Sản phẩm không đủ tồn kho. Vui lòng cập nhật giỏ hàng.');
                }
                $promoStmt->execute(['product_id' => (int) $variant['ma_san_pham']]);
                $sale = (float) ($promoStmt->fetchColumn() ?: 0);
                $basePrice = (float) $variant['don_gia'];
                $unitPrice = ($sale > 0 && $sale < 100) ? round($basePrice * (1 - $sale / 100), 0) : $basePrice;
                $unitPrices[$id] = $unitPrice;
                $subtotal += $unitPrice * $quantity;
            }

            $voucher = null;
            $discount = 0.0;
            if ($voucherCode !== '') {
                $voucherSelectCols = 'ma_giam_gia, ma_code, gia_tri_giam, loai_hinh_giam_gia, so_luong, don_hang_toi_thieu,
                            ngay_bat_dau, ngay_ket_thuc,
                            (ngay_bat_dau IS NOT NULL AND ngay_bat_dau > NOW()) AS is_not_started,
                            (ngay_ket_thuc IS NOT NULL AND ngay_ket_thuc < NOW()) AS is_expired';
                $voucherStmt = $pdo->prepare(
                    "SELECT $voucherSelectCols
                     FROM giamgia
                     WHERE ma_code = :voucher_code
                     LIMIT 1
                     FOR UPDATE"
                );
                $voucherStmt->execute(['voucher_code' => $voucherCode]);
                $voucher = $voucherStmt->fetch(PDO::FETCH_ASSOC);
                if (!is_array($voucher) && preg_match('/^VOUCHER([0-9]+)$/', $voucherCode, $voucherMatch)) {
                    $fallbackStmt = $pdo->prepare(
                        "SELECT $voucherSelectCols
                         FROM giamgia
                         WHERE ma_giam_gia = :voucher_id
                           AND (ma_code IS NULL OR ma_code = '')
                         LIMIT 1
                         FOR UPDATE"
                    );
                    $fallbackStmt->execute(['voucher_id' => (int) $voucherMatch[1]]);
                    $voucher = $fallbackStmt->fetch(PDO::FETCH_ASSOC);
                }
                if (!is_array($voucher)) throw new RuntimeException('Mã giảm giá không tồn tại.');
                if ((int) ($voucher['is_not_started'] ?? 0) === 1) throw new RuntimeException('Mã giảm giá chưa đến thời gian sử dụng.');
                if ((int) ($voucher['is_expired'] ?? 0) === 1) throw new RuntimeException('Mã giảm giá đã hết hạn.');
                if ($voucher['so_luong'] !== null && (int) $voucher['so_luong'] < 1) throw new RuntimeException('Mã giảm giá đã hết lượt sử dụng.');
                if ($subtotal < (float) ($voucher['don_hang_toi_thieu'] ?? 0)) {
                    throw new RuntimeException('Đơn hàng chưa đạt giá trị tối thiểu ' . number_format((float) $voucher['don_hang_toi_thieu'], 0, ',', '.') . '₫ để dùng mã này.');
                }
                $value = max(0.0, (float) ($voucher['gia_tri_giam'] ?? 0));
                $discount = ($voucher['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM'
                    ? round($subtotal * $value / 100)
                    : $value;
                $discount = min($subtotal, $discount);
                if ($voucher['so_luong'] !== null) {
                    $consumeVoucher = $pdo->prepare('UPDATE giamgia SET so_luong = so_luong - 1 WHERE ma_giam_gia = :id AND so_luong > 0');
                    $consumeVoucher->execute(['id' => (int) $voucher['ma_giam_gia']]);
                    if ($consumeVoucher->rowCount() !== 1) throw new RuntimeException('Mã giảm giá vừa hết lượt sử dụng.');
                }
            }

            $customerUpdate = $pdo->prepare('UPDATE khachhang SET ten_khach_hang = :name, so_dien_thoai = :phone WHERE ma_khach_hang = :id');
            $customerUpdate->execute(['name' => $name, 'phone' => $phone, 'id' => $customerId]);
            if ($useSavedAddress) {
                $addressStmt = $pdo->prepare('SELECT ma_dia_chi FROM diachi WHERE ma_dia_chi = :address_id AND ma_khach_hang = :customer_id LIMIT 1');
                $addressStmt->execute([
                    'address_id' => (int) $selectedAddressId,
                    'customer_id' => $customerId,
                ]);
                if (!$addressStmt->fetchColumn()) {
                    throw new RuntimeException('Địa chỉ giao hàng đã chọn không tồn tại hoặc không thuộc tài khoản của bạn.');
                }
                $addressId = (int) $selectedAddressId;
            } else {
                $savedAddress = self::findOrInsertAddress($pdo, $customerId, $address);
                $addressId = $savedAddress['ma_dia_chi'];
            }

            // Payment is pending until a trusted payment provider callback confirms settlement.
            $orderNote = $note;
            if ($confirmPayment) {
                $orderNote = trim($orderNote . ($orderNote !== '' ? ' | ' : '') . 'Payment reference: ' . $paymentReference);
            }
            $orderStmt = $pdo->prepare(
                "INSERT INTO donhang (ghi_chu, ngay_lap, thanh_tien, trang_thai, trang_thai_thanh_toan,
                    ma_dia_chi, ma_giam_gia, ma_khach_hang, ma_phuong_thuc_thanh_toan, ma_phuong_thuc_van_chuyen)
                 VALUES (:note, NOW(), :total, 'CHO_XAC_NHAN', :payment_status, :address_id, :voucher_id, :customer_id, :payment_id, :shipping_id)"
            );
            $truncatedNote = function_exists('mb_substr') ? mb_substr($orderNote, 0, 255, 'UTF-8') : substr($orderNote, 0, 255);
            $orderStmt->execute([
                'note' => $orderNote !== '' ? $truncatedNote : null,
                'total' => max(0, $subtotal - $discount) + (float) $shippingFee,
                'payment_status' => $confirmPayment ? 'DA_THANH_TOAN' : 'CHUA_THANH_TOAN',
                'address_id' => $addressId,
                'voucher_id' => is_array($voucher) ? (int) $voucher['ma_giam_gia'] : null,
                'customer_id' => $customerId,
                'payment_id' => $paymentId,
                'shipping_id' => $shippingId,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $stockUpdate = $pdo->prepare('UPDATE chitietsanpham SET so_luong_ton = so_luong_ton - :quantity WHERE id = :id AND so_luong_ton >= :guard_quantity');
            $lineInsert = $pdo->prepare('INSERT INTO chitietdonhang (gia_ban, so_luong, chi_tiet_san_pham_id, ma_don_hang) VALUES (:gia_ban, :quantity, :variant_id, :order_id)');
            foreach ($quantities as $id => $quantity) {
                $stockUpdate->execute(['quantity' => $quantity, 'id' => $id, 'guard_quantity' => $quantity]);
                if ($stockUpdate->rowCount() !== 1) throw new RuntimeException('Tồn kho vừa thay đổi. Vui lòng thử đặt hàng lại.');
                $lineInsert->execute(['gia_ban' => $unitPrices[$id], 'quantity' => $quantity, 'order_id' => $orderId, 'variant_id' => $id]);
            }

            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }

        Cart::removePurchasedItems($pdo, $quantities);
        return [
            'id' => $orderId,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'voucher_code' => is_array($voucher) ? (string) ($voucher['ma_code'] ?: ('VOUCHER' . $voucher['ma_giam_gia'])) : null,
            'paid' => $confirmPayment,
            'payment_reference' => $confirmPayment ? $paymentReference : null,
            'shipping_fee' => (float) $shippingFee,
            'total' => max(0, $subtotal - $discount) + (float) $shippingFee,
        ];
    }

    /** @return array{ma_dia_chi: int, dia_chi_cu_the: string, existed: bool} */
    private static function findOrInsertAddress(PDO $pdo, int $customerId, string $address): array
    {
        $normalizedTarget = self::normalizeAddressForCompare($address);
        $stmt = $pdo->prepare(
            'SELECT ma_dia_chi, dia_chi_cu_the FROM diachi WHERE ma_khach_hang = :customer_id ORDER BY ma_dia_chi DESC'
        );
        $stmt->execute(['customer_id' => $customerId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $existingText = trim((string) ($row['dia_chi_cu_the'] ?? ''));
            if ($existingText !== '' && self::normalizeAddressForCompare($existingText) === $normalizedTarget) {
                return [
                    'ma_dia_chi' => (int) $row['ma_dia_chi'],
                    'dia_chi_cu_the' => $existingText,
                    'existed' => true,
                ];
            }
        }

        $insertStmt = $pdo->prepare('INSERT INTO diachi (dia_chi_cu_the, ma_khach_hang) VALUES (:address, :customer_id)');
        $insertStmt->execute([
            'address' => $address,
            'customer_id' => $customerId,
        ]);

        return [
            'ma_dia_chi' => (int) $pdo->lastInsertId(),
            'dia_chi_cu_the' => $address,
            'existed' => false,
        ];
    }

    private static function validateAddress(string $address): void
    {
        $length = function_exists('mb_strlen') ? mb_strlen($address, 'UTF-8') : strlen($address);
        if ($address === '' || $length > 500) {
            throw new RuntimeException('Vui lòng nhập địa chỉ giao hàng (tối đa 500 ký tự).');
        }
    }

    private static function normalizeAddressForCompare(string $address): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($address));
        $normalized = is_string($collapsed) ? $collapsed : trim($address);

        return function_exists('mb_strtolower') ? mb_strtolower($normalized, 'UTF-8') : strtolower($normalized);
    }
}

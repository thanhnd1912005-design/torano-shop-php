<?php

declare(strict_types=1);

namespace Torano\Cart;

use PDO;

final class Cart
{
    private const SESSION_KEY = 'torano_cart';
    private const SNAPSHOT_KEY = 'torano_cart_snapshots';

    /** @return array<int, int> */
    public static function items(): array
    {
        $items = $_SESSION[self::SESSION_KEY] ?? [];
        return is_array($items) ? $items : [];
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    public static function quantityInCart(PDO $pdo, int $variantId): int
    {
        $sessionQuantity = (int) (self::items()[$variantId] ?? 0);
        $customerId = (int) ($_SESSION['torano_user']['ma_khach_hang'] ?? 0);
        if ($customerId <= 0) return $sessionQuantity;
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(c.so_luong_mua), 0) FROM chitietgiohang c INNER JOIN giohang g ON g.ma_gio_hang = c.ma_gio_hang WHERE g.ma_khach_hang = :customer_id AND c.chi_tiet_san_pham_id = :variant_id');
        $stmt->execute(['customer_id' => $customerId, 'variant_id' => $variantId]);
        return max(0, (int) $stmt->fetchColumn());
    }

    /** @return array<int, int> */
    public static function quantitiesByVariant(PDO $pdo): array
    {
        return self::loadCurrentItems($pdo);
    }

    private static function loadCurrentItems(PDO $pdo): array
    {
        $customerId = (int) ($_SESSION['torano_user']['ma_khach_hang'] ?? 0);
        if ($customerId <= 0) return self::items();
        $stmt = $pdo->prepare('SELECT c.chi_tiet_san_pham_id, SUM(c.so_luong_mua) AS quantity FROM chitietgiohang c INNER JOIN giohang g ON g.ma_gio_hang = c.ma_gio_hang WHERE g.ma_khach_hang = :customer_id GROUP BY c.chi_tiet_san_pham_id');
        $stmt->execute(['customer_id' => $customerId]);
        $items = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) $items[(int) $row['chi_tiet_san_pham_id']] = (int) $row['quantity'];
        // For signed-in customers, the database is the shared source of truth across sessions and tabs.
        $_SESSION[self::SESSION_KEY] = $items;
        return $items;
    }

    /** Merge the current guest cart into the customer's persistent cart. */
    public static function mergeIntoAccount(PDO $pdo, int $customerId): array
    {
        if ($customerId <= 0) return [];
        $pdo->beginTransaction();
        try {
            $cartId = self::findOrCreateAccountCart($pdo, $customerId);
            $stmt = $pdo->prepare('SELECT chi_tiet_san_pham_id, so_luong_mua FROM chitietgiohang WHERE ma_gio_hang = :cart_id');
            $stmt->execute(['cart_id' => $cartId]);
            $dbOnly = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $id = (int) $row['chi_tiet_san_pham_id'];
                $dbOnly[$id] = (int) ($dbOnly[$id] ?? 0) + (int) $row['so_luong_mua'];
            }
            $merged = $dbOnly;
            $guestItems = self::items();
            foreach ($guestItems as $variantId => $quantity) {
                $merged[(int) $variantId] = (int) ($merged[(int) $variantId] ?? 0) + (int) $quantity;
            }

            $stockAdjustments = [];
            if ($merged) {
                $variantIds = array_map('intval', array_keys($merged));
                $placeholders = implode(',', array_fill(0, count($variantIds), '?'));
                $stockStmt = $pdo->prepare(
                    "SELECT v.id, GREATEST(COALESCE(v.so_luong_ton, 0), 0) AS stock, v.don_gia,
                            v.tinh_trang AS variant_status, p.tinh_trang AS product_status
                     FROM chitietsanpham v
                     INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham
                     WHERE v.id IN ($placeholders)"
                );
                $stockStmt->execute($variantIds);
                $infoByVariant = [];
                foreach ($stockStmt->fetchAll(PDO::FETCH_ASSOC) as $stockRow) {
                    $infoByVariant[(int) $stockRow['id']] = [
                        'stock' => (int) $stockRow['stock'],
                        'don_gia' => $stockRow['don_gia'],
                        'variant_status' => $stockRow['variant_status'],
                        'product_status' => $stockRow['product_status'],
                    ];
                }
                foreach ($merged as $variantId => $quantity) {
                    $variantId = (int) $variantId;
                    if (!array_key_exists($variantId, $infoByVariant)) {
                        unset($merged[$variantId]);
                        continue;
                    }
                    $info = $infoByVariant[$variantId];
                    $isActive = $info['don_gia'] !== null
                        && ($info['variant_status'] === null || $info['variant_status'] === 'DANG_BAN')
                        && ($info['product_status'] === null || $info['product_status'] === 'DANG_BAN');
                    if ($isActive && $info['stock'] > 0) {
                        if ((int) $quantity > $info['stock']) {
                            $stockAdjustments[$variantId] = $info['stock'];
                            $merged[$variantId] = $info['stock'];
                        }
                    } else {
                        $merged[$variantId] = ($dbOnly[$variantId] ?? 0) > 0 ? (int) $dbOnly[$variantId] : 1;
                    }
                }
            }
            self::writeAccountCart($pdo, $cartId, $merged);
            $pdo->commit();
            $_SESSION[self::SESSION_KEY] = $merged;
            if (isset($_SESSION[self::SNAPSHOT_KEY]) && is_array($_SESSION[self::SNAPSHOT_KEY])) {
                $_SESSION[self::SNAPSHOT_KEY] = array_intersect_key($_SESSION[self::SNAPSHOT_KEY], $merged);
            }
            return $stockAdjustments;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }

    private static function activePromoJoinSql(): string
    {
        return "LEFT JOIN (
            SELECT km.ma_san_pham, MAX(km.sale) AS sale
            FROM chitietkhuyenmai km
            INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
            WHERE km.sale > 0 AND km.sale < 100
              AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
              AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
            GROUP BY km.ma_san_pham
        ) promo ON promo.ma_san_pham = p.ma_san_pham";
    }

    /** @return array{don_gia: ?float, gia_goc: ?float} */
    private static function applySale(?float $basePrice, float $sale): array
    {
        if ($basePrice === null) {
            return ['don_gia' => null, 'gia_goc' => null];
        }
        if ($sale > 0 && $sale < 100) {
            return [
                'don_gia' => round($basePrice * (1 - $sale / 100), 0),
                'gia_goc' => $basePrice,
            ];
        }

        return ['don_gia' => $basePrice, 'gia_goc' => null];
    }

    /** @return array<string, mixed> */
    private static function captureVariantSnapshot(PDO $pdo, int $variantId): void
    {
        $stmt = $pdo->prepare(
            "SELECT v.id, v.ma_mau, v.ma_kich_thuoc, v.don_gia, COALESCE(promo.sale, 0) AS sale,
                    GREATEST(COALESCE(v.so_luong_ton, 0), 0) AS stock,
                    v.tinh_trang AS variant_status, p.tinh_trang AS product_status,
                    p.ma_san_pham, p.ma_danh_muc, p.ten_san_pham, p.thuong_hieu,
                    m.ten_mau, kt.ten_kich_thuoc,
                    (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham=p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS image
             FROM chitietsanpham v
             INNER JOIN sanpham p ON p.ma_san_pham=v.ma_san_pham
             INNER JOIN mau m ON m.ma_mau=v.ma_mau
             INNER JOIN kichthuoc kt ON kt.ma_kich_thuoc=v.ma_kich_thuoc
             " . self::activePromoJoinSql() . "
             WHERE v.id=:id LIMIT 1"
        );
        $stmt->execute(['id' => $variantId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) return;
        $sale = (float) ($row['sale'] ?? 0);
        $pricing = self::applySale($row['don_gia'] !== null ? (float) $row['don_gia'] : null, $sale);
        $row['don_gia'] = $pricing['don_gia'];
        $row['gia_goc'] = $pricing['gia_goc'];
        $row['sale'] = $sale;
        $row['id'] = (int) $row['id'];
        $row['ma_mau'] = (int) $row['ma_mau'];
        $row['ma_kich_thuoc'] = (int) $row['ma_kich_thuoc'];
        $row['ma_san_pham'] = (int) $row['ma_san_pham'];
        $row['ma_danh_muc'] = (int) $row['ma_danh_muc'];
        $row['stock'] = (int) $row['stock'];
        $row['quantity'] = 0;
        $row['available'] = false;
        $row['variants'] = [[
            'id' => $row['id'],
            'product_id' => $row['ma_san_pham'],
            'color_id' => $row['ma_mau'],
            'color_name' => $row['ten_mau'],
            'size_id' => $row['ma_kich_thuoc'],
            'size_name' => $row['ten_kich_thuoc'],
            'stock' => $row['stock'],
            'don_gia' => $row['don_gia'],
            'gia_goc' => $row['gia_goc'],
            'tinh_trang' => $row['variant_status'],
        ]];
        $_SESSION[self::SNAPSHOT_KEY][$variantId] = $row;
    }

    private static function missingVariantSnapshot(int $variantId, int $quantity, ?array $saved): array
    {
        $item = is_array($saved) ? $saved : [
            'id' => $variantId,
            'ma_mau' => 0,
            'ma_kich_thuoc' => 0,
            'don_gia' => null,
            'ma_san_pham' => 0,
            'ma_danh_muc' => 0,
            'ten_san_pham' => 'Sản phẩm không còn trong hệ thống',
            'thuong_hieu' => 'TORANO',
            'ten_mau' => 'Không xác định',
            'ten_kich_thuoc' => '—',
            'image' => '',
            'variants' => [],
        ];
        $item['id'] = $variantId;
        $item['quantity'] = $quantity;
        $item['stock'] = 0;
        $item['variant_status'] = 'NGUNG_KINH_DOANH';
        $item['product_status'] = 'NGUNG_KINH_DOANH';
        $item['available'] = false;
        if (empty($item['variants'])) {
            $item['variants'] = [[
                'id' => $variantId,
                'product_id' => (int) ($item['ma_san_pham'] ?? 0),
                'color_id' => (int) ($item['ma_mau'] ?? 0),
                'color_name' => (string) ($item['ten_mau'] ?? 'Không xác định'),
                'size_id' => (int) ($item['ma_kich_thuoc'] ?? 0),
                'size_name' => (string) ($item['ten_kich_thuoc'] ?? '—'),
                'stock' => 0,
                'don_gia' => $item['don_gia'] ?? null,
                'tinh_trang' => 'NGUNG_KINH_DOANH',
            ]];
        }
        foreach ($item['variants'] as &$variant) {
            $variant['stock'] = 0;
            $variant['tinh_trang'] = 'NGUNG_KINH_DOANH';
        }
        unset($variant);
        return $item;
    }

    /** @return array<string, mixed> */
    public static function add(PDO $pdo, int $variantId, int $quantity): array
    {
        if ($variantId <= 0 || $quantity < 1) {
            return ['ok' => false, 'error' => 'Sản phẩm hoặc số lượng không hợp lệ.'];
        }
        $stmt = $pdo->prepare("SELECT v.so_luong_ton, v.don_gia FROM chitietsanpham v INNER JOIN sanpham p ON p.ma_san_pham=v.ma_san_pham WHERE v.id=:id AND (v.tinh_trang IS NULL OR v.tinh_trang='DANG_BAN') AND (p.tinh_trang IS NULL OR p.tinh_trang='DANG_BAN') LIMIT 1");
        $stmt->execute(['id' => $variantId]);
        $variant = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($variant)) {
            return ['ok' => false, 'error' => 'Biến thể này không còn kinh doanh.'];
        }
        if ($variant['don_gia'] === null) return ['ok' => false, 'error' => 'Sản phẩm chưa có giá bán và chưa thể thêm vào giỏ.'];
        $stock = $variant['so_luong_ton'];
        $stock = max(0, (int) $stock);
        $items = self::loadCurrentItems($pdo);
        $inCart = (int) ($items[$variantId] ?? 0);
        $newQuantity = $inCart + $quantity;
        if ($stock < 1) {
            return ['ok' => false, 'error' => 'Biến thể này hiện đã hết hàng.'];
        }
        if ($newQuantity > $stock) {
            $remaining = max(0, $stock - $inCart);
            return ['ok' => false, 'stock' => $remaining, 'error' => 'Vượt quá số lượng tồn kho. Số lượng còn lại: ' . $remaining];
        }
        $items[$variantId] = $newQuantity;
        self::persistForCurrentCustomer($pdo, $items);
        $_SESSION[self::SESSION_KEY] = $items;
        self::captureVariantSnapshot($pdo, $variantId);
        return ['ok' => true];
    }

    /** @return array<string, mixed> */
    public static function update(PDO $pdo, int $variantId, int $quantity, ?int $sourceVariantId = null): array
    {
        $items = self::loadCurrentItems($pdo);
        $sourceVariantId = $sourceVariantId ?? $variantId;
        if (!isset($items[$sourceVariantId])) return ['ok' => false, 'error' => 'Sản phẩm không tồn tại trong giỏ.'];
        if ($quantity < 1) return ['ok' => false, 'error' => 'Số lượng phải lớn hơn 0.'];
        $stmt = $pdo->prepare("SELECT target.ma_san_pham, target.don_gia, target.so_luong_ton, source.ma_san_pham AS source_product_id FROM chitietsanpham target INNER JOIN sanpham p ON p.ma_san_pham=target.ma_san_pham INNER JOIN chitietsanpham source ON source.id=:source_id WHERE target.id=:target_id AND (target.tinh_trang IS NULL OR target.tinh_trang='DANG_BAN') AND (p.tinh_trang IS NULL OR p.tinh_trang='DANG_BAN') LIMIT 1");
        $stmt->execute(['source_id' => $sourceVariantId, 'target_id' => $variantId]);
        $variant = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($variant) || (int) $variant['ma_san_pham'] !== (int) $variant['source_product_id']) return ['ok' => false, 'error' => 'Biến thể đã chọn không hợp lệ.'];
        if ($variant['don_gia'] === null) return ['ok' => false, 'error' => 'Sản phẩm chưa có giá bán.'];
        $stock = max(0, (int) $variant['so_luong_ton']);
        if ($stock < 1) return ['ok' => false, 'error' => 'Sản phẩm đã hết hàng.', 'stock' => 0];
        $existingTargetQuantity = $variantId === $sourceVariantId ? 0 : (int) ($items[$variantId] ?? 0);
        $maxAllowed = max(0, $stock - $existingTargetQuantity);
        if ($maxAllowed < 1) return ['ok' => false, 'error' => 'Biến thể đã có đủ số lượng tồn kho trong giỏ.', 'stock' => 0];
        $adjusted = $quantity > $maxAllowed;
        $quantity = min($quantity, $maxAllowed);
        $targetQuantity = $quantity + $existingTargetQuantity;
        unset($items[$sourceVariantId]);
        $items[$variantId] = $targetQuantity;
        self::persistForCurrentCustomer($pdo, $items);
        $_SESSION[self::SESSION_KEY] = $items;
        if ($sourceVariantId !== $variantId) {
            unset($_SESSION[self::SNAPSHOT_KEY][$sourceVariantId]);
        }
        self::captureVariantSnapshot($pdo, $variantId);
        return ['ok' => true, 'adjusted' => $adjusted, 'stock' => $maxAllowed, 'quantity' => $targetQuantity];
    }

    public static function remove(int $variantId, ?PDO $pdo = null): void
    {
        $items = $pdo !== null ? self::loadCurrentItems($pdo) : self::items();
        unset($items[$variantId]);
        if ($pdo !== null) self::persistForCurrentCustomer($pdo, $items);
        $_SESSION[self::SESSION_KEY] = $items;
        unset($_SESSION[self::SNAPSHOT_KEY][$variantId]);
    }

    public static function clear(?PDO $pdo = null): void
    {
        if ($pdo !== null) self::persistForCurrentCustomer($pdo, []);
        $_SESSION[self::SESSION_KEY] = [];
        $_SESSION[self::SNAPSHOT_KEY] = [];
    }

    /** Remove only the quantities accepted into an order, preserving later cart additions. */
    public static function removePurchasedItems(PDO $pdo, array $purchasedItems): void
    {
        $items = self::loadCurrentItems($pdo);
        $removedIds = [];
        foreach ($purchasedItems as $variantId => $quantity) {
            $variantId = (int) $variantId;
            $remaining = (int) ($items[$variantId] ?? 0) - (int) $quantity;
            if ($remaining > 0) {
                $items[$variantId] = $remaining;
            } else {
                unset($items[$variantId]);
                $removedIds[] = $variantId;
            }
        }
        self::persistForCurrentCustomer($pdo, $items);
        $_SESSION[self::SESSION_KEY] = $items;
        foreach ($removedIds as $removedId) {
            unset($_SESSION[self::SNAPSHOT_KEY][$removedId]);
        }
    }

    private static function persistForCurrentCustomer(PDO $pdo, array $items): void
    {
        $customerId = (int) ($_SESSION['torano_user']['ma_khach_hang'] ?? 0);
        if ($customerId <= 0) return;
        $pdo->beginTransaction();
        try {
            $cartId = self::findOrCreateAccountCart($pdo, $customerId);
            self::writeAccountCart($pdo, $cartId, $items);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }

    private static function findOrCreateAccountCart(PDO $pdo, int $customerId): int
    {
        $stmt = $pdo->prepare('SELECT ma_gio_hang FROM giohang WHERE ma_khach_hang = :customer_id ORDER BY ma_gio_hang LIMIT 1 FOR UPDATE');
        $stmt->execute(['customer_id' => $customerId]);
        $cartId = (int) $stmt->fetchColumn();
        if ($cartId > 0) return $cartId;
        $insert = $pdo->prepare('INSERT INTO giohang (tong_tien, ma_khach_hang) VALUES (0, :customer_id)');
        $insert->execute(['customer_id' => $customerId]);
        return (int) $pdo->lastInsertId();
    }

    /** @param array<int, int> $items */
    private static function writeAccountCart(PDO $pdo, int $cartId, array $items): void
    {
        $delete = $pdo->prepare('DELETE FROM chitietgiohang WHERE ma_gio_hang = :cart_id');
        $delete->execute(['cart_id' => $cartId]);
        $insert = $pdo->prepare('INSERT INTO chitietgiohang (so_luong_mua, chi_tiet_san_pham_id, ma_gio_hang) VALUES (:quantity, :variant_id, :cart_id)');
        foreach ($items as $variantId => $quantity) {
            if ((int) $variantId <= 0 || (int) $quantity <= 0) continue;
            $insert->execute(['quantity' => (int) $quantity, 'variant_id' => (int) $variantId, 'cart_id' => $cartId]);
        }
        $total = $pdo->prepare(
            "UPDATE giohang
             SET tong_tien = COALESCE((
                 SELECT SUM(c.so_luong_mua * CASE WHEN promo.sale > 0 AND promo.sale < 100
                     THEN ROUND(v.don_gia * (1 - promo.sale / 100), 0)
                     ELSE v.don_gia END)
                 FROM chitietgiohang c
                 INNER JOIN chitietsanpham v ON v.id = c.chi_tiet_san_pham_id
                 INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham
                 " . self::activePromoJoinSql() . "
                 WHERE c.ma_gio_hang = :sum_cart_id
                   AND v.don_gia IS NOT NULL
                   AND COALESCE(v.so_luong_ton, 0) > 0
                   AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
                   AND (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')
             ), 0)
             WHERE ma_gio_hang = :where_cart_id"
        );
        $total->execute(['sum_cart_id' => $cartId, 'where_cart_id' => $cartId]);
    }

    /** @return array<int, array<string, mixed>> */
    public static function details(PDO $pdo): array
    {
        $items = self::loadCurrentItems($pdo);
        if (!$items) return [];
        $ids = array_map('intval', array_keys($items));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare(
            "SELECT v.id, v.ma_mau, v.ma_kich_thuoc, v.don_gia, COALESCE(promo.sale, 0) AS sale,
                    GREATEST(COALESCE(v.so_luong_ton,0),0) AS stock,
                    v.tinh_trang AS variant_status, p.tinh_trang AS product_status,
                    p.ma_san_pham, p.ma_danh_muc, p.ten_san_pham, p.thuong_hieu,
                    m.ten_mau, kt.ten_kich_thuoc,
                    (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham=p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS image
             FROM chitietsanpham v
             INNER JOIN sanpham p ON p.ma_san_pham=v.ma_san_pham
             INNER JOIN mau m ON m.ma_mau=v.ma_mau
             INNER JOIN kichthuoc kt ON kt.ma_kich_thuoc=v.ma_kich_thuoc
             " . self::activePromoJoinSql() . "
             WHERE v.id IN ($marks) ORDER BY v.id ASC"
        );
        $stmt->execute($ids);
        $rows = [];
        $saleByProduct = [];
        foreach ($stmt->fetchAll() as $row) {
            $sale = (float) ($row['sale'] ?? 0);
            $saleByProduct[(int) $row['ma_san_pham']] = $sale;
            $pricing = self::applySale($row['don_gia'] !== null ? (float) $row['don_gia'] : null, $sale);
            $row['don_gia'] = $pricing['don_gia'];
            $row['gia_goc'] = $pricing['gia_goc'];
            $row['sale'] = $sale;
            $row['quantity'] = (int) $items[(int) $row['id']];
            $row['available'] = $row['don_gia'] !== null && ($row['variant_status'] === null || $row['variant_status'] === 'DANG_BAN') && ($row['product_status'] === null || $row['product_status'] === 'DANG_BAN') && (int) $row['stock'] >= $row['quantity'];
            $rows[] = $row;
        }
        if ($rows) {
            $productIds = array_values(array_unique(array_map(static function (array $row): int { return (int) $row['ma_san_pham']; }, $rows)));
            $productMarks = implode(',', array_fill(0, count($productIds), '?'));
            $variantStmt = $pdo->prepare("SELECT v.id, v.ma_san_pham AS product_id, v.ma_mau AS color_id, m.ten_mau AS color_name, v.ma_kich_thuoc AS size_id, kt.ten_kich_thuoc AS size_name, GREATEST(COALESCE(v.so_luong_ton,0),0) AS stock, v.don_gia, v.tinh_trang FROM chitietsanpham v INNER JOIN mau m ON m.ma_mau=v.ma_mau INNER JOIN kichthuoc kt ON kt.ma_kich_thuoc=v.ma_kich_thuoc WHERE v.ma_san_pham IN ($productMarks) ORDER BY m.ma_mau, kt.ma_kich_thuoc");
            $variantStmt->execute($productIds);
            $variantsByProduct = [];
            foreach ($variantStmt->fetchAll() as $variant) {
                $sale = (float) ($saleByProduct[(int) $variant['product_id']] ?? 0.0);
                $pricing = self::applySale($variant['don_gia'] !== null ? (float) $variant['don_gia'] : null, $sale);
                $variant['don_gia'] = $pricing['don_gia'];
                $variant['gia_goc'] = $pricing['gia_goc'];
                $variantsByProduct[(int) $variant['product_id']][] = $variant;
            }
            foreach ($rows as &$row) $row['variants'] = $variantsByProduct[(int) $row['ma_san_pham']] ?? [];
            unset($row);
        }
        
        $snapshots = $_SESSION[self::SNAPSHOT_KEY] ?? [];
        if (!is_array($snapshots)) $snapshots = [];
        $visibleVariantIds = [];
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $visibleVariantIds[$id] = true;
            $snapshots[$id] = $row;
        }
        foreach ($items as $variantId => $quantity) {
            $variantId = (int) $variantId;
            if (isset($visibleVariantIds[$variantId])) continue;
            $rows[] = self::missingVariantSnapshot($variantId, (int) $quantity, $snapshots[$variantId] ?? null);
        }
        $_SESSION[self::SNAPSHOT_KEY] = array_intersect_key($snapshots, $items);
        return $rows;
    }
}

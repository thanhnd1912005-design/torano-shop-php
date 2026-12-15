<?php

declare(strict_types=1);

namespace Torano\Product;

use PDO;

final class ProductRepository
{
    /** @return array<int, array<string, mixed>> */
    public static function suggest(PDO $pdo, string $query, int $limit = 8): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $stmt = $pdo->prepare(
            "SELECT p.ma_san_pham, p.ten_san_pham, p.thuong_hieu,
                    CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100
                        THEN ROUND(MIN(v.don_gia) * (1 - MAX(promo.sale) / 100), 0)
                        ELSE MIN(v.don_gia) END AS don_gia,
                    (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS hinh_anh
             FROM sanpham p
             LEFT JOIN chitietsanpham v ON v.ma_san_pham = p.ma_san_pham
                 AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
             LEFT JOIN (
                 SELECT km.ma_san_pham, MAX(km.sale) AS sale
                 FROM chitietkhuyenmai km
                 INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
                 WHERE km.sale > 0 AND km.sale < 100
                   AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
                   AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
                 GROUP BY km.ma_san_pham
             ) promo ON promo.ma_san_pham = p.ma_san_pham
             WHERE (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')
               AND (p.ten_san_pham LIKE :name_query OR p.thuong_hieu LIKE :brand_query)
             GROUP BY p.ma_san_pham, p.ten_san_pham, p.thuong_hieu
             ORDER BY CASE WHEN p.ten_san_pham LIKE :name_prefix THEN 0
                           WHEN p.thuong_hieu LIKE :brand_prefix THEN 1 ELSE 2 END,
                      p.ten_san_pham ASC
             LIMIT :limit"
        );
        $pattern = '%' . $query . '%';
        $stmt->bindValue(':name_query', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':brand_query', $pattern, PDO::PARAM_STR);
        $stmt->bindValue(':name_prefix', $query . '%', PDO::PARAM_STR);
        $stmt->bindValue(':brand_prefix', $query . '%', PDO::PARAM_STR);
        $stmt->bindValue(':limit', max(1, min($limit, 12)), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findDetailById(PDO $pdo, int $productId): ?array
    {
        if ($productId <= 0) {
            return null;
        }

        $productStmt = $pdo->prepare(
            "SELECT p.ma_san_pham, p.ten_san_pham, p.mo_ta, p.thuong_hieu, p.tinh_trang,
                    p.ma_danh_muc, d.ten_danh_muc
             FROM sanpham p
             INNER JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc
             WHERE p.ma_san_pham = :id
             LIMIT 1"
        );
        $productStmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $productStmt->execute();
        $product = $productStmt->fetch();

        if (!is_array($product)) {
            return null;
        }

        $promoStmt = $pdo->prepare(
            'SELECT km.sale, k.ten_khuyen_mai
             FROM chitietkhuyenmai km
             INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
             WHERE km.ma_san_pham = :id
               AND km.sale > 0 AND km.sale < 100
               AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
               AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
             ORDER BY km.sale DESC
             LIMIT 1'
        );
        $promoStmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $promoStmt->execute();
        $promo = $promoStmt->fetch();

        $salePercent = is_array($promo) && isset($promo['sale']) ? (float) $promo['sale'] : 0.0;
        $promoName = is_array($promo) ? trim((string) ($promo['ten_khuyen_mai'] ?? '')) : '';

        $imageStmt = $pdo->prepare(
            'SELECT ma_anh, duong_dan, ten_anh
             FROM hinhanh
             WHERE ma_san_pham = :id
             ORDER BY ma_anh ASC'
        );
        $imageStmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $imageStmt->execute();
        $images = $imageStmt->fetchAll();

        $variantStmt = $pdo->prepare(
            "SELECT v.id, v.don_gia, COALESCE(v.so_luong_ton, 0) AS so_luong_ton,
                    v.ma_mau, m.ten_mau,
                    v.ma_kich_thuoc, kt.ten_kich_thuoc
             FROM chitietsanpham v
             INNER JOIN mau m ON m.ma_mau = v.ma_mau
             INNER JOIN kichthuoc kt ON kt.ma_kich_thuoc = v.ma_kich_thuoc
             WHERE v.ma_san_pham = :id
               AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
             ORDER BY m.ma_mau ASC, kt.ma_kich_thuoc ASC"
        );
        $variantStmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $variantStmt->execute();
        $rawVariants = $variantStmt->fetchAll();

        $colors = [];
        $sizes = [];
        $variants = [];
        $prices = [];
        $originalPrices = [];
        $totalStock = 0;

        foreach ($rawVariants as $row) {
            $colorId = (int) $row['ma_mau'];
            $sizeId = (int) $row['ma_kich_thuoc'];
            $basePrice = $row['don_gia'] !== null ? (float) $row['don_gia'] : null;
            $stock = max(0, (int) $row['so_luong_ton']);
            $hasSale = $basePrice !== null && $salePercent > 0 && $salePercent < 100;
            $finalPrice = $hasSale ? round($basePrice * (1 - $salePercent / 100), 0) : $basePrice;
            $originalPrice = $hasSale ? $basePrice : null;

            if (!isset($colors[$colorId])) {
                $colors[$colorId] = [
                    'id' => $colorId,
                    'name' => (string) $row['ten_mau'],
                ];
            }

            if (!isset($sizes[$sizeId])) {
                $sizes[$sizeId] = [
                    'id' => $sizeId,
                    'name' => (string) $row['ten_kich_thuoc'],
                ];
            }

            if ($finalPrice !== null) {
                $prices[] = $finalPrice;
            }
            if ($originalPrice !== null) {
                $originalPrices[] = $originalPrice;
            }
            $totalStock += $stock;

            $variants[] = [
                'id' => (int) $row['id'],
                'color_id' => $colorId,
                'color_name' => (string) $row['ten_mau'],
                'size_id' => $sizeId,
                'size_name' => (string) $row['ten_kich_thuoc'],
                'price' => $finalPrice,
                'original_price' => $originalPrice,
                'stock' => $stock,
            ];
        }

        $minPrice = $prices ? min($prices) : null;
        $maxPrice = $prices ? max($prices) : null;
        $minOriginalPrice = $originalPrices ? min($originalPrices) : null;

        return [
            'ma_san_pham' => (int) $product['ma_san_pham'],
            'ten_san_pham' => (string) $product['ten_san_pham'],
            'tinh_trang' => (string) ($product['tinh_trang'] ?? 'DANG_BAN'),
            'mo_ta' => (string) ($product['mo_ta'] ?? ''),
            'thuong_hieu' => trim((string) ($product['thuong_hieu'] ?? '')) ?: 'TORANO',
            'ma_danh_muc' => (int) $product['ma_danh_muc'],
            'ten_danh_muc' => (string) $product['ten_danh_muc'],
            'sale' => $salePercent,
            'ten_khuyen_mai' => $promoName,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'min_original_price' => $minOriginalPrice,
            'total_stock' => $totalStock,
            'images' => $images,
            'colors' => array_values($colors),
            'sizes' => array_values($sizes),
            'variants' => $variants,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function findRelated(PDO $pdo, int $categoryId, int $excludeProductId, int $limit = 4): array
    {
        $stmt = $pdo->prepare(
            "SELECT p.ma_san_pham, p.ten_san_pham,
                CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100
                    THEN ROUND(MIN(v.don_gia) * (1 - MAX(promo.sale) / 100), 0) ELSE MIN(v.don_gia) END AS don_gia,
                CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100
                    THEN MIN(v.don_gia) ELSE NULL END AS gia_goc,
                MAX(promo.sale) AS sale,
                (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS hinh_anh,
                (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1, 1) AS hinh_anh_phu,
                (SELECT GROUP_CONCAT(DISTINCT sz.ten_kich_thuoc ORDER BY sz.ma_kich_thuoc SEPARATOR '|')
                 FROM chitietsanpham vs INNER JOIN kichthuoc sz ON sz.ma_kich_thuoc = vs.ma_kich_thuoc
                 WHERE vs.ma_san_pham = p.ma_san_pham AND (vs.tinh_trang IS NULL OR vs.tinh_trang = 'DANG_BAN')) AS sizes
             FROM sanpham p
             LEFT JOIN chitietsanpham v ON v.ma_san_pham = p.ma_san_pham
                 AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
             LEFT JOIN (
                 SELECT km.ma_san_pham, MAX(km.sale) AS sale
                 FROM chitietkhuyenmai km INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
                 WHERE km.sale > 0 AND km.sale < 100
                     AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
                     AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
                 GROUP BY km.ma_san_pham
             ) promo ON promo.ma_san_pham = p.ma_san_pham
             WHERE p.ma_danh_muc = :category_id
               AND p.ma_san_pham <> :exclude_id
               AND (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')
             GROUP BY p.ma_san_pham, p.ten_san_pham
             ORDER BY p.ma_san_pham DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeProductId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

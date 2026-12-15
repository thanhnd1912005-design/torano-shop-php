<?php

declare(strict_types=1);

namespace Torano\Product;

use InvalidArgumentException;
use PDO;
use Throwable;

final class AdminProductRepository
{
    /** @return array<int, array{id:int, name:string, brand:string, category:string}> */
    public static function suggest(PDO $pdo, string $query, int $limit = 8): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }
        $idQuery = preg_replace('/^#\s*/u', '', $query) ?? $query;

        $stmt = $pdo->prepare(
            'SELECT p.ma_san_pham AS id, p.ten_san_pham AS name,
                    p.thuong_hieu AS brand, d.ten_danh_muc AS category
             FROM sanpham p
             INNER JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc
             WHERE p.ten_san_pham LIKE :name
                OR p.thuong_hieu LIKE :brand
                OR CAST(p.ma_san_pham AS CHAR) LIKE :id
             ORDER BY CASE WHEN CAST(p.ma_san_pham AS CHAR) = :exact_id THEN 0 ELSE 1 END,
                      p.ma_san_pham DESC
             LIMIT :limit'
        );
        $like = '%' . $query . '%';
        $stmt->bindValue(':name', $like);
        $stmt->bindValue(':brand', $like);
        $stmt->bindValue(':id', '%' . $idQuery . '%');
        $stmt->bindValue(':exact_id', $idQuery);
        $stmt->bindValue(':limit', max(1, min(10, $limit)), PDO::PARAM_INT);
        $stmt->execute();

        return array_map(static fn (array $row): array => [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'brand' => (string) $row['brand'],
            'category' => (string) $row['category'],
        ], $stmt->fetchAll());
    }

    public static function count(PDO $pdo, string $query = '', string $status = '', int $categoryId = 0): int
    {
        $sql = 'SELECT COUNT(*) FROM sanpham p WHERE 1=1';
        $params = [];
        self::applyFilters($sql, $params, $query, $status, $categoryId);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int, array<string, mixed>> */
    public static function list(PDO $pdo, string $query, string $status, int $categoryId, int $limit, int $offset, string $sort = 'newest'): array
    {
        $orderByMap = [
            'newest' => 'p.ma_san_pham DESC',
            'oldest' => 'p.ma_san_pham ASC',
            'stock_desc' => 'total_stock DESC, p.ma_san_pham DESC',
            'stock_asc' => 'total_stock ASC, p.ma_san_pham DESC',
        ];
        $orderBy = $orderByMap[$sort] ?? $orderByMap['newest'];

        $sql = "SELECT p.ma_san_pham, p.ten_san_pham, p.thuong_hieu, p.tinh_trang,
                       d.ten_danh_muc, COALESCE(v.variant_count, 0) AS variant_count,
                       COALESCE(v.total_stock, 0) AS total_stock, v.min_price, v.max_price,
                       (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS image_url
                FROM sanpham p
                INNER JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc
                LEFT JOIN (SELECT ma_san_pham,
                                  SUM(CASE WHEN tinh_trang IS NULL OR tinh_trang = 'DANG_BAN' THEN 1 ELSE 0 END) AS variant_count,
                                  SUM(CASE WHEN tinh_trang IS NULL OR tinh_trang = 'DANG_BAN' THEN COALESCE(so_luong_ton, 0) ELSE 0 END) AS total_stock,
                                  MIN(CASE WHEN tinh_trang IS NULL OR tinh_trang = 'DANG_BAN' THEN don_gia END) AS min_price,
                                  MAX(CASE WHEN tinh_trang IS NULL OR tinh_trang = 'DANG_BAN' THEN don_gia END) AS max_price
                           FROM chitietsanpham GROUP BY ma_san_pham) v ON v.ma_san_pham = p.ma_san_pham
                WHERE 1=1";
        $params = [];
        self::applyFilters($sql, $params, $query, $status, $categoryId);
        $sql .= " ORDER BY {$orderBy} LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', max(1, min(100, $limit)), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(PDO $pdo, int $productId): ?array
    {
        $stmt = $pdo->prepare('SELECT p.*, d.ten_danh_muc FROM sanpham p INNER JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc WHERE p.ma_san_pham = :id LIMIT 1');
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();
        if (!is_array($product)) {
            return null;
        }

        $stmt = $pdo->prepare('SELECT v.id, v.don_gia, v.so_luong_ton, v.tinh_trang, v.ma_mau, m.ten_mau, v.ma_kich_thuoc, k.ten_kich_thuoc FROM chitietsanpham v INNER JOIN mau m ON m.ma_mau = v.ma_mau INNER JOIN kichthuoc k ON k.ma_kich_thuoc = v.ma_kich_thuoc WHERE v.ma_san_pham = :id ORDER BY v.id');
        $stmt->execute(['id' => $productId]);
        $product['variants'] = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT ma_anh, duong_dan, ten_anh FROM hinhanh WHERE ma_san_pham = :id ORDER BY ma_anh');
        $stmt->execute(['id' => $productId]);
        $product['images'] = $stmt->fetchAll();

        return $product;
    }

    /** @return array<string, mixed> */
    public static function catalogs(PDO $pdo): array
    {
        return [
            'categories' => $pdo->query('SELECT ma_danh_muc AS id, ten_danh_muc AS name FROM danhmuc ORDER BY ten_danh_muc')->fetchAll(),
            'colors' => $pdo->query('SELECT ma_mau AS id, ten_mau AS name FROM mau ORDER BY ten_mau')->fetchAll(),
            'sizes' => $pdo->query('SELECT ma_kich_thuoc AS id, ten_kich_thuoc AS name FROM kichthuoc ORDER BY ma_kich_thuoc')->fetchAll(),
        ];
    }

    /** @param array<string, mixed> $data */
    public static function save(PDO $pdo, array $data, ?int $productId = null, bool $requireImage = false): int
    {
        $name = trim((string) ($data['ten_san_pham'] ?? ''));
        $categoryId = filter_var($data['ma_danh_muc'] ?? null, FILTER_VALIDATE_INT);
        $brand = trim((string) ($data['thuong_hieu'] ?? ''));
        $description = trim((string) ($data['mo_ta'] ?? ''));
        $status = (string) ($data['tinh_trang'] ?? 'DANG_BAN');
        if ($name === '' || mb_strlen($name) > 255 || !$categoryId || !in_array($status, ['DANG_BAN', 'NGUNG_KINH_DOANH'], true)) {
            throw new InvalidArgumentException('Vui lòng nhập tên, danh mục và trạng thái hợp lệ.');
        }
        $variants = $data['variants'] ?? [];
        if (!is_array($variants) || count($variants) < 1) {
            throw new InvalidArgumentException('Cần tạo ít nhất một biến thể màu và kích cỡ.');
        }
        $images = preg_split('/\R/u', (string) ($data['image_urls'] ?? '')) ?: [];
        $images = array_values(array_unique(array_filter(array_map('trim', $images), static fn (string $url): bool => $url !== '')));
        if ($requireImage && !$images) {
            throw new InvalidArgumentException('Vui lòng nhập ít nhất một đường dẫn ảnh sản phẩm.');
        }
        foreach ($images as $url) {
            if (strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false || !in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                throw new InvalidArgumentException('Mỗi ảnh cần là URL http hoặc https hợp lệ (tối đa 500 ký tự).');
            }
        }
        $cleanVariants = [];
        foreach ($variants as $variant) {
            if (!is_array($variant)) {
                continue;
            }
            $colorId = filter_var($variant['color_id'] ?? null, FILTER_VALIDATE_INT);
            $sizeId = filter_var($variant['size_id'] ?? null, FILTER_VALIDATE_INT);
            $price = filter_var($variant['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $stock = filter_var($variant['stock'] ?? null, FILTER_VALIDATE_INT);
            if (!$colorId || !$sizeId || $price === false || $price < 0 || $stock === false || $stock < 0) {
                throw new InvalidArgumentException('Giá, số lượng tồn hoặc lựa chọn màu/kích cỡ không hợp lệ.');
            }
            $key = $colorId . ':' . $sizeId;
            if (isset($cleanVariants[$key])) {
                throw new InvalidArgumentException('Có tổ hợp màu và kích cỡ bị lặp.');
            }
            $cleanVariants[$key] = ['color_id' => $colorId, 'size_id' => $sizeId, 'price' => $price, 'stock' => $stock, 'active' => !empty($variant['active'])];
        }
        if (!$cleanVariants) {
            throw new InvalidArgumentException('Cần tạo ít nhất một biến thể hợp lệ.');
        }

        $ownsTransaction = !$pdo->inTransaction();
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }
        try {
            if ($productId === null) {
                $stmt = $pdo->prepare('INSERT INTO sanpham (ten_san_pham, mo_ta, thuong_hieu, tinh_trang, ma_danh_muc) VALUES (:name, :description, :brand, :status, :category)');
                $stmt->execute(['name' => $name, 'description' => $description, 'brand' => $brand ?: null, 'status' => $status, 'category' => $categoryId]);
                $productId = (int) $pdo->lastInsertId();
            } else {
                $stmt = $pdo->prepare('UPDATE sanpham SET ten_san_pham = :name, mo_ta = :description, thuong_hieu = :brand, tinh_trang = :status, ma_danh_muc = :category WHERE ma_san_pham = :id');
                $stmt->execute(['name' => $name, 'description' => $description, 'brand' => $brand ?: null, 'status' => $status, 'category' => $categoryId, 'id' => $productId]);
            }

            $stmt = $pdo->prepare('SELECT id, ma_mau, ma_kich_thuoc FROM chitietsanpham WHERE ma_san_pham = :id FOR UPDATE');
            $stmt->execute(['id' => $productId]);
            $existing = [];
            foreach ($stmt->fetchAll() as $row) {
                $existing[(int) $row['ma_mau'] . ':' . (int) $row['ma_kich_thuoc']] = (int) $row['id'];
            }
            $keepIds = [];
            foreach ($cleanVariants as $key => $variant) {
                if (isset($existing[$key])) {
                    $id = $existing[$key];
                    $stmt = $pdo->prepare('UPDATE chitietsanpham SET don_gia = :price, so_luong_ton = :stock, tinh_trang = :status WHERE id = :id');
                    $stmt->execute(['price' => $variant['price'], 'stock' => $variant['stock'], 'status' => $variant['active'] ? 'DANG_BAN' : 'NGUNG_KINH_DOANH', 'id' => $id]);
                    $keepIds[] = $id;
                } else {
                    $stmt = $pdo->prepare('INSERT INTO chitietsanpham (don_gia, so_luong_ton, tinh_trang, ma_kich_thuoc, ma_mau, ma_san_pham) VALUES (:price, :stock, :status, :size, :color, :product)');
                    $stmt->execute(['price' => $variant['price'], 'stock' => $variant['stock'], 'status' => $variant['active'] ? 'DANG_BAN' : 'NGUNG_KINH_DOANH', 'size' => $variant['size_id'], 'color' => $variant['color_id'], 'product' => $productId]);
                    $keepIds[] = (int) $pdo->lastInsertId();
                }
            }
            $deleteIds = array_values(array_diff(array_values($existing), $keepIds));
            if ($deleteIds) {
                $marks = implode(',', array_fill(0, count($deleteIds), '?'));
                $stmt = $pdo->prepare("UPDATE chitietsanpham SET tinh_trang = 'NGUNG_KINH_DOANH' WHERE id IN ($marks)");
                $stmt->execute($deleteIds);
            }

            $stmt = $pdo->prepare('DELETE FROM hinhanh WHERE ma_san_pham = :id');
            $stmt->execute(['id' => $productId]);
            $stmt = $pdo->prepare('INSERT INTO hinhanh (duong_dan, ten_anh, ma_san_pham) VALUES (:url, :name, :id)');
            foreach ($images as $url) {
                $stmt->execute(['url' => $url, 'name' => basename((string) parse_url($url, PHP_URL_PATH)), 'id' => $productId]);
            }
            if ($ownsTransaction) {
                $pdo->commit();
            }
        } catch (Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        return $productId;
    }

    private static function applyFilters(string &$sql, array &$params, string $query, string $status, int $categoryId): void
    {
        if ($query !== '') {
            $sql .= ' AND (p.ten_san_pham LIKE :query_name OR p.thuong_hieu LIKE :query_brand OR CAST(p.ma_san_pham AS CHAR) = :exact_id)';
            $params[':query_name'] = '%' . $query . '%';
            $params[':query_brand'] = '%' . $query . '%';
            $params[':exact_id'] = ctype_digit($query) ? $query : '-1';
        }
        if (in_array($status, ['DANG_BAN', 'NGUNG_KINH_DOANH'], true)) {
            $sql .= $status === 'DANG_BAN' ? " AND (p.tinh_trang IS NULL OR p.tinh_trang = :status)" : ' AND p.tinh_trang = :status';
            $params[':status'] = $status;
        }
        if ($categoryId > 0) {
            $sql .= ' AND p.ma_danh_muc = :category';
            $params[':category'] = $categoryId;
        }
    }
}

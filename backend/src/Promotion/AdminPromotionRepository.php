<?php

declare(strict_types=1);

namespace Torano\Promotion;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use PDOException;
use Throwable;

final class AdminPromotionRepository
{
    private const MAX_VOUCHER_QUANTITY = 2147483647;
    private const MAX_MONEY_AMOUNT = 999999999999.0;

    public static function summaryCampaigns(PDO $pdo): array
    {
        $row = $pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW()) AND (ngay_bat_dau IS NULL OR ngay_bat_dau <= NOW()) THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW()) AND ngay_bat_dau IS NOT NULL AND ngay_bat_dau > NOW() THEN 1 ELSE 0 END) AS upcoming,
                SUM(CASE WHEN ngay_ket_thuc IS NOT NULL AND ngay_ket_thuc < NOW() THEN 1 ELSE 0 END) AS expired
             FROM khuyenmai"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        $productLinks = (int) $pdo->query(
            "SELECT COUNT(DISTINCT ct.ma_san_pham)
             FROM chitietkhuyenmai ct
             INNER JOIN khuyenmai k ON k.ma_khuyen_mai = ct.ma_khuyen_mai
             INNER JOIN sanpham p ON p.ma_san_pham = ct.ma_san_pham
             WHERE ct.sale > 0 AND ct.sale < 100
               AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
               AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
               AND (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')"
        )->fetchColumn();

        return [
            'total' => (int) ($row['total'] ?? 0),
            'active' => (int) ($row['active'] ?? 0),
            'upcoming' => (int) ($row['upcoming'] ?? 0),
            'expired' => (int) ($row['expired'] ?? 0),
            'products' => $productLinks,
        ];
    }

    public static function countCampaigns(PDO $pdo, string $query = '', string $status = ''): int
    {
        [$whereSql, $params] = self::buildCampaignFilter($query, $status);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM khuyenmai k WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function listCampaigns(
        PDO $pdo,
        string $query = '',
        string $status = '',
        ?int $limit = null,
        int $offset = 0
    ): array {
        [$whereSql, $params] = self::buildCampaignFilter($query, $status);

        $sql = "SELECT
                    k.ma_khuyen_mai,
                    k.ten_khuyen_mai,
                    k.ngay_bat_dau,
                    k.ngay_ket_thuc,
                    COUNT(ct.id) AS product_count,
                    MIN(ct.sale) AS min_sale,
                    MAX(ct.sale) AS max_sale,
                    CASE
                        WHEN k.ngay_ket_thuc IS NOT NULL AND k.ngay_ket_thuc < NOW() THEN 'DA_KET_THUC'
                        WHEN k.ngay_bat_dau IS NOT NULL AND k.ngay_bat_dau > NOW() THEN 'SAP_DIEN_RA'
                        ELSE 'DANG_DIEN_RA'
                    END AS trang_thai
                FROM khuyenmai k
                LEFT JOIN chitietkhuyenmai ct ON ct.ma_khuyen_mai = k.ma_khuyen_mai
                WHERE $whereSql
                GROUP BY k.ma_khuyen_mai, k.ten_khuyen_mai, k.ngay_bat_dau, k.ngay_ket_thuc
                ORDER BY k.ma_khuyen_mai DESC";

        if ($limit !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
            $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findCampaign(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            "SELECT
                k.ma_khuyen_mai,
                k.ten_khuyen_mai,
                k.ngay_bat_dau,
                k.ngay_ket_thuc,
                CASE
                    WHEN k.ngay_ket_thuc IS NOT NULL AND k.ngay_ket_thuc < NOW() THEN 'DA_KET_THUC'
                    WHEN k.ngay_bat_dau IS NOT NULL AND k.ngay_bat_dau > NOW() THEN 'SAP_DIEN_RA'
                    ELSE 'DANG_DIEN_RA'
                END AS trang_thai
             FROM khuyenmai k
             WHERE k.ma_khuyen_mai = :id"
        );
        $stmt->execute(['id' => $id]);
        $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($campaign)) {
            return null;
        }

        $itemsStmt = $pdo->prepare(
            "SELECT
                ct.id,
                ct.ma_san_pham,
                ct.sale,
                p.ten_san_pham,
                p.tinh_trang,
                d.ten_danh_muc,
                (SELECT MIN(v.don_gia) FROM chitietsanpham v WHERE v.ma_san_pham = p.ma_san_pham AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')) AS min_price
             FROM chitietkhuyenmai ct
             INNER JOIN sanpham p ON p.ma_san_pham = ct.ma_san_pham
             LEFT JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc
             WHERE ct.ma_khuyen_mai = :id
             ORDER BY ct.id ASC"
        );
        $itemsStmt->execute(['id' => $id]);
        $campaign['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        return $campaign;
    }

    public static function allProducts(PDO $pdo, ?int $includeCampaignId = null): array
    {
        $sql = "SELECT
                    p.ma_san_pham,
                    p.ten_san_pham,
                    p.tinh_trang,
                    d.ten_danh_muc,
                    (SELECT MIN(v.don_gia) FROM chitietsanpham v WHERE v.ma_san_pham = p.ma_san_pham AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')) AS min_price
                FROM sanpham p
                LEFT JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc
                WHERE (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')";

        if ($includeCampaignId !== null && $includeCampaignId > 0) {
            $sql .= ' OR EXISTS (
                SELECT 1 FROM chitietkhuyenmai ct
                WHERE ct.ma_khuyen_mai = :campaignId AND ct.ma_san_pham = p.ma_san_pham
            )';
        }

        $sql .= " ORDER BY CASE WHEN p.tinh_trang = 'NGUNG_KINH_DOANH' THEN 1 ELSE 0 END ASC, p.ma_san_pham DESC";

        $stmt = $pdo->prepare($sql);
        if ($includeCampaignId !== null && $includeCampaignId > 0) {
            $stmt->bindValue(':campaignId', $includeCampaignId, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveCampaign(PDO $pdo, array $input, ?int $id = null): int
    {
        $name = trim((string) ($input['ten_khuyen_mai'] ?? ''));
        if ($name === '') {
            throw new InvalidArgumentException('Vui lòng nhập tên chương trình khuyến mãi.');
        }
        $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
        if ($nameLength > 255) {
            throw new InvalidArgumentException('Tên chương trình khuyến mãi không được vượt quá 255 ký tự.');
        }

        $startAt = self::parseDateTime((string) ($input['ngay_bat_dau'] ?? ''), 'Ngày bắt đầu');
        $endAt = self::parseDateTime((string) ($input['ngay_ket_thuc'] ?? ''), 'Ngày kết thúc');
        if ($startAt !== null && $endAt !== null && $endAt < $startAt) {
            throw new InvalidArgumentException('Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.');
        }

        $rawProductIds = (array) ($input['product_ids'] ?? []);
        $rawSales = (array) ($input['product_sales'] ?? []);
        $itemsByProduct = [];

        foreach ($rawProductIds as $rawProductId) {
            $productId = (int) $rawProductId;
            if ($productId <= 0) {
                continue;
            }
            $saleRaw = str_replace(',', '.', trim((string) ($rawSales[$productId] ?? '')));
            if ($saleRaw === '' || !is_numeric($saleRaw)) {
                throw new InvalidArgumentException('Vui lòng nhập % giảm giá hợp lệ cho từng sản phẩm được chọn.');
            }
            $sale = round((float) $saleRaw, 2);
            if ($sale <= 0 || $sale >= 100) {
                throw new InvalidArgumentException('Mức giảm giá sản phẩm phải lớn hơn 0% và nhỏ hơn 100%.');
            }
            $itemsByProduct[$productId] = $sale;
        }

        if (!$itemsByProduct) {
            throw new InvalidArgumentException('Vui lòng chọn ít nhất 1 sản phẩm áp dụng khuyến mãi.');
        }

        $pdo->beginTransaction();
        try {
            if ($id !== null) {
                $existsStmt = $pdo->prepare('SELECT ma_khuyen_mai FROM khuyenmai WHERE ma_khuyen_mai = :id FOR UPDATE');
                $existsStmt->execute(['id' => $id]);
                if ($existsStmt->fetchColumn() === false) {
                    throw new InvalidArgumentException('Không tìm thấy chương trình khuyến mãi cần cập nhật.');
                }
            }

            $productIds = array_keys($itemsByProduct);
            $marks = implode(',', array_fill(0, count($productIds), '?'));
            $productCheckStmt = $pdo->prepare(
                "SELECT ma_san_pham, ten_san_pham, tinh_trang
                 FROM sanpham
                 WHERE ma_san_pham IN ($marks)"
            );
            $productCheckStmt->execute($productIds);
            $foundProducts = $productCheckStmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($foundProducts) !== count($productIds)) {
                throw new InvalidArgumentException('Có sản phẩm được chọn không tồn tại trong hệ thống.');
            }
            foreach ($foundProducts as $productRow) {
                if (($productRow['tinh_trang'] ?? 'DANG_BAN') === 'NGUNG_KINH_DOANH') {
                    throw new InvalidArgumentException(
                        'Không thể áp dụng khuyến mãi cho sản phẩm đã ngừng kinh doanh: #'
                        . (int) $productRow['ma_san_pham'] . ' ' . (string) $productRow['ten_san_pham']
                        . '. Vui lòng bỏ chọn sản phẩm này.'
                    );
                }
            }

            if ($id !== null) {
                $stmt = $pdo->prepare(
                    'UPDATE khuyenmai
                     SET ten_khuyen_mai = :name, ngay_bat_dau = :startAt, ngay_ket_thuc = :endAt
                     WHERE ma_khuyen_mai = :id'
                );
                $stmt->execute([
                    'name' => $name,
                    'startAt' => $startAt,
                    'endAt' => $endAt,
                    'id' => $id,
                ]);
                $campaignId = $id;

                $deleteStmt = $pdo->prepare('DELETE FROM chitietkhuyenmai WHERE ma_khuyen_mai = :id');
                $deleteStmt->execute(['id' => $campaignId]);
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO khuyenmai (ten_khuyen_mai, ngay_bat_dau, ngay_ket_thuc)
                     VALUES (:name, :startAt, :endAt)'
                );
                $stmt->execute([
                    'name' => $name,
                    'startAt' => $startAt,
                    'endAt' => $endAt,
                ]);
                $campaignId = (int) $pdo->lastInsertId();
            }

            $insertItem = $pdo->prepare(
                'INSERT INTO chitietkhuyenmai (sale, ma_khuyen_mai, ma_san_pham)
                 VALUES (:sale, :campaignId, :productId)'
            );
            foreach ($itemsByProduct as $productId => $sale) {
                $insertItem->execute([
                    'sale' => $sale,
                    'campaignId' => $campaignId,
                    'productId' => $productId,
                ]);
            }

            $pdo->commit();
            return $campaignId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function deleteCampaign(PDO $pdo, int $id): void
    {
        $pdo->beginTransaction();
        try {
            $existsStmt = $pdo->prepare('SELECT ma_khuyen_mai FROM khuyenmai WHERE ma_khuyen_mai = :id FOR UPDATE');
            $existsStmt->execute(['id' => $id]);
            if ($existsStmt->fetchColumn() === false) {
                throw new InvalidArgumentException('Không tìm thấy chương trình khuyến mãi cần xóa.');
            }

            $delItems = $pdo->prepare('DELETE FROM chitietkhuyenmai WHERE ma_khuyen_mai = :id');
            $delItems->execute(['id' => $id]);

            $delCampaign = $pdo->prepare('DELETE FROM khuyenmai WHERE ma_khuyen_mai = :id');
            $delCampaign->execute(['id' => $id]);

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function summaryVouchers(PDO $pdo): array
    {
        $row = $pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW()) AND (so_luong IS NULL OR so_luong > 0) AND (ngay_bat_dau IS NULL OR ngay_bat_dau <= NOW()) THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW()) AND (so_luong IS NULL OR so_luong > 0) AND ngay_bat_dau IS NOT NULL AND ngay_bat_dau > NOW() THEN 1 ELSE 0 END) AS upcoming,
                SUM(CASE WHEN (ngay_ket_thuc IS NOT NULL AND ngay_ket_thuc < NOW()) OR (so_luong IS NOT NULL AND so_luong <= 0) THEN 1 ELSE 0 END) AS inactive
             FROM giamgia"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total' => (int) ($row['total'] ?? 0),
            'active' => (int) ($row['active'] ?? 0),
            'upcoming' => (int) ($row['upcoming'] ?? 0),
            'inactive' => (int) ($row['inactive'] ?? 0),
        ];
    }

    public static function countVouchers(PDO $pdo, string $query = '', string $status = ''): int
    {
        [$whereSql, $params] = self::buildVoucherFilter($query, $status);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM giamgia g WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function listVouchers(
        PDO $pdo,
        string $query = '',
        string $status = '',
        ?int $limit = null,
        int $offset = 0
    ): array {
        [$whereSql, $params] = self::buildVoucherFilter($query, $status);

        $sql = "SELECT
                    g.ma_giam_gia,
                    g.ma_code,
                    g.gia_tri_giam,
                    g.loai_hinh_giam_gia,
                    g.so_luong,
                    g.don_hang_toi_thieu,
                    g.ngay_bat_dau,
                    g.ngay_ket_thuc,
                    (SELECT COUNT(*) FROM donhang o WHERE o.ma_giam_gia = g.ma_giam_gia) AS used_count,
                    CASE
                        WHEN g.ngay_ket_thuc IS NOT NULL AND g.ngay_ket_thuc < NOW() THEN 'DA_KET_THUC'
                        WHEN g.so_luong IS NOT NULL AND g.so_luong <= 0 THEN 'HET_LUOT'
                        WHEN g.ngay_bat_dau IS NOT NULL AND g.ngay_bat_dau > NOW() THEN 'SAP_DIEN_RA'
                        ELSE 'DANG_DIEN_RA'
                    END AS trang_thai
                FROM giamgia g
                WHERE $whereSql
                ORDER BY g.ma_giam_gia DESC";

        if ($limit !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
            $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findVoucher(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM giamgia WHERE ma_giam_gia = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return is_array($row) ? $row : null;
    }

    public static function saveVoucher(PDO $pdo, array $input, ?int $id = null): int
    {
        $code = strtoupper(trim((string) ($input['ma_code'] ?? '')));
        if ($code === '' || !preg_match('/^[A-Z0-9_-]{3,50}$/', $code)) {
            throw new InvalidArgumentException('Mã voucher phải gồm 3–50 ký tự chữ in hoa, số, dấu gạch ngang hoặc gạch dưới.');
        }

        $type = (string) ($input['loai_hinh_giam_gia'] ?? 'GIA_TRI');
        if (!in_array($type, ['GIA_TRI', 'PHAN_TRAM'], true)) {
            throw new InvalidArgumentException('Loại hình giảm giá không hợp lệ.');
        }

        $valueRaw = str_replace(',', '.', trim((string) ($input['gia_tri_giam'] ?? '')));
        if ($valueRaw === '' || !is_numeric($valueRaw)) {
            throw new InvalidArgumentException('Giá trị giảm không hợp lệ.');
        }
        $value = round((float) $valueRaw, 2);
        if ($value <= 0) {
            throw new InvalidArgumentException('Giá trị giảm phải lớn hơn 0.');
        }
        if ($type === 'PHAN_TRAM' && $value >= 100) {
            throw new InvalidArgumentException('Giảm theo phần trăm phải lớn hơn 0% và nhỏ hơn 100%.');
        }
        if ($type === 'GIA_TRI' && $value > self::MAX_MONEY_AMOUNT) {
            throw new InvalidArgumentException('Giá trị giảm vượt quá giới hạn cho phép.');
        }

        $quantityRaw = trim((string) ($input['so_luong'] ?? '100'));
        $quantity = ctype_digit($quantityRaw)
            ? filter_var($quantityRaw, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => self::MAX_VOUCHER_QUANTITY],
            ])
            : false;
        if ($quantity === false) {
            throw new InvalidArgumentException('Số lượng voucher phải là số nguyên từ 0 đến 2.147.483.647.');
        }

        $minOrderRaw = str_replace(',', '.', trim((string) ($input['don_hang_toi_thieu'] ?? '0')));
        if ($minOrderRaw === '' || !is_numeric($minOrderRaw) || (float) $minOrderRaw < 0) {
            throw new InvalidArgumentException('Đơn hàng tối thiểu phải là số không âm.');
        }
        $minOrder = round((float) $minOrderRaw, 2);
        if ($minOrder > self::MAX_MONEY_AMOUNT) {
            throw new InvalidArgumentException('Đơn hàng tối thiểu vượt quá giới hạn cho phép.');
        }

        $startAt = self::parseDateTime((string) ($input['ngay_bat_dau'] ?? ''), 'Ngày bắt đầu');
        $endAt = self::parseDateTime((string) ($input['ngay_ket_thuc'] ?? ''), 'Ngày kết thúc');
        if ($startAt !== null && $endAt !== null && $endAt < $startAt) {
            throw new InvalidArgumentException('Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.');
        }

        $pdo->beginTransaction();
        try {
            if ($id !== null) {
                $existsStmt = $pdo->prepare('SELECT ma_giam_gia FROM giamgia WHERE ma_giam_gia = :id FOR UPDATE');
                $existsStmt->execute(['id' => $id]);
                if ($existsStmt->fetchColumn() === false) {
                    throw new InvalidArgumentException('Không tìm thấy mã giảm giá cần cập nhật.');
                }
            }

            $dupStmt = $pdo->prepare('SELECT ma_giam_gia FROM giamgia WHERE ma_code = :code' . ($id !== null ? ' AND ma_giam_gia <> :id' : ''));
            $dupParams = ['code' => $code];
            if ($id !== null) {
                $dupParams['id'] = $id;
            }
            $dupStmt->execute($dupParams);
            if ($dupStmt->fetchColumn() !== false) {
                throw new InvalidArgumentException('Mã voucher "' . $code . '" đã tồn tại.');
            }

            if ($id !== null) {
                $stmt = $pdo->prepare(
                    'UPDATE giamgia
                     SET ma_code = :code,
                         gia_tri_giam = :value,
                         loai_hinh_giam_gia = :type,
                         so_luong = :quantity,
                         don_hang_toi_thieu = :minOrder,
                         ngay_bat_dau = :startAt,
                         ngay_ket_thuc = :endAt
                     WHERE ma_giam_gia = :id'
                );
                $stmt->execute([
                    'code' => $code,
                    'value' => $value,
                    'type' => $type,
                    'quantity' => $quantity,
                    'minOrder' => $minOrder,
                    'startAt' => $startAt,
                    'endAt' => $endAt,
                    'id' => $id,
                ]);
                $pdo->commit();
                return $id;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO giamgia (ma_code, gia_tri_giam, loai_hinh_giam_gia, so_luong, don_hang_toi_thieu, ngay_bat_dau, ngay_ket_thuc)
                 VALUES (:code, :value, :type, :quantity, :minOrder, :startAt, :endAt)'
            );
            $stmt->execute([
                'code' => $code,
                'value' => $value,
                'type' => $type,
                'quantity' => $quantity,
                'minOrder' => $minOrder,
                'startAt' => $startAt,
                'endAt' => $endAt,
            ]);
            $voucherId = (int) $pdo->lastInsertId();
            $pdo->commit();

            return $voucherId;
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException('Mã voucher "' . $code . '" đã tồn tại.');
            }
            throw $exception;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function deleteVoucher(PDO $pdo, int $id): void
    {
        $pdo->beginTransaction();
        try {
            $existsStmt = $pdo->prepare('SELECT ma_giam_gia FROM giamgia WHERE ma_giam_gia = :id FOR UPDATE');
            $existsStmt->execute(['id' => $id]);
            if ($existsStmt->fetchColumn() === false) {
                throw new InvalidArgumentException('Không tìm thấy mã giảm giá cần xóa.');
            }

            $usedStmt = $pdo->prepare('SELECT COUNT(*) FROM donhang WHERE ma_giam_gia = :id');
            $usedStmt->execute(['id' => $id]);
            if ((int) $usedStmt->fetchColumn() > 0) {
                throw new InvalidArgumentException('Không thể xóa mã giảm giá đã được sử dụng trong đơn hàng. Hãy đặt số lượng về 0 để ngừng áp dụng.');
            }

            $stmt = $pdo->prepare('DELETE FROM giamgia WHERE ma_giam_gia = :id');
            $stmt->execute(['id' => $id]);

            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((int) ($exception->errorInfo[1] ?? 0) === 1451) {
                throw new InvalidArgumentException('Không thể xóa mã giảm giá vì đã có đơn hàng sử dụng. Hãy đặt số lượng về 0 để ngừng áp dụng.');
            }
            throw $exception;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** @return array{0: string, 1: array<string, int|string>} */
    private static function buildCampaignFilter(string $query, string $status): array
    {
        $where = ['1=1'];
        $params = [];

        if ($query !== '') {
            $cleanId = ltrim($query, '#');
            if (ctype_digit($cleanId)) {
                $where[] = '(k.ma_khuyen_mai = :exactId OR k.ten_khuyen_mai LIKE :q)';
                $params['exactId'] = (int) $cleanId;
                $params['q'] = '%' . $query . '%';
            } else {
                $where[] = 'k.ten_khuyen_mai LIKE :q';
                $params['q'] = '%' . $query . '%';
            }
        }

        if ($status === 'DANG_DIEN_RA') {
            $where[] = '(k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW()) AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())';
        } elseif ($status === 'SAP_DIEN_RA') {
            $where[] = '(k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW()) AND k.ngay_bat_dau IS NOT NULL AND k.ngay_bat_dau > NOW()';
        } elseif ($status === 'DA_KET_THUC') {
            $where[] = 'k.ngay_ket_thuc IS NOT NULL AND k.ngay_ket_thuc < NOW()';
        }

        return [implode(' AND ', $where), $params];
    }

    /** @return array{0: string, 1: array<string, int|string>} */
    private static function buildVoucherFilter(string $query, string $status): array
    {
        $where = ['1=1'];
        $params = [];

        if ($query !== '') {
            $cleanId = ltrim($query, '#');
            if (ctype_digit($cleanId)) {
                $where[] = '(g.ma_giam_gia = :exactId OR g.ma_code LIKE :q)';
                $params['exactId'] = (int) $cleanId;
                $params['q'] = '%' . $query . '%';
            } else {
                $where[] = 'g.ma_code LIKE :q';
                $params['q'] = '%' . $query . '%';
            }
        }

        if ($status === 'DANG_DIEN_RA') {
            $where[] = '(g.ngay_ket_thuc IS NULL OR g.ngay_ket_thuc >= NOW()) AND (g.so_luong IS NULL OR g.so_luong > 0) AND (g.ngay_bat_dau IS NULL OR g.ngay_bat_dau <= NOW())';
        } elseif ($status === 'SAP_DIEN_RA') {
            $where[] = '(g.ngay_ket_thuc IS NULL OR g.ngay_ket_thuc >= NOW()) AND (g.so_luong IS NULL OR g.so_luong > 0) AND g.ngay_bat_dau IS NOT NULL AND g.ngay_bat_dau > NOW()';
        } elseif ($status === 'DA_KET_THUC') {
            $where[] = '((g.ngay_ket_thuc IS NOT NULL AND g.ngay_ket_thuc < NOW()) OR (g.so_luong IS NOT NULL AND g.so_luong <= 0))';
        }

        return [implode(' AND ', $where), $params];
    }

    private static function parseDateTime(string $value, string $label): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        $normalized = str_replace('T', ' ', $value);
        if (strlen($normalized) === 16) {
            $normalized .= ':00';
        }

        $date = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $normalized);
        if ($date === false || $date->format('Y-m-d H:i:s') !== $normalized) {
            throw new InvalidArgumentException($label . ' không đúng định dạng ngày giờ.');
        }

        return $date->format('Y-m-d H:i:s');
    }
}

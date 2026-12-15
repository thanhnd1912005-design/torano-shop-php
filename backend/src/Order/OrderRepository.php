<?php

declare(strict_types=1);

namespace Torano\Order;

use PDO;
use RuntimeException;

final class OrderActionException extends RuntimeException
{
}

final class OrderRepository
{
    private const STATUSES = ['CHO_XAC_NHAN', 'DANG_XU_LY', 'DANG_GIAO', 'HOAN_THANH', 'DA_HUY'];

    /** @return array<int, array<string, mixed>> */
    public static function findAll(PDO $pdo, array $filters): array
    {
        $where = [];
        $params = [];
        $statuses = array_values(array_intersect(self::STATUSES, $filters['statuses'] ?? []));
        if (!empty($filters['filter_statuses'])) {
            if (!$statuses) $where[] = '1 = 0';
            else {
                $holders = [];
                foreach ($statuses as $i => $status) { $holders[] = ':status' . $i; $params['status' . $i] = $status; }
                $where[] = 'd.trang_thai IN (' . implode(',', $holders) . ')';
            }
        }
        $payments = array_values(array_intersect(['paid', 'unpaid', 'refunded'], $filters['payments'] ?? []));
        if (!empty($filters['filter_payments'])) {
            if (!$payments) $where[] = '1 = 0';
            else {
                $parts = [];
                if (in_array('paid', $payments, true)) $parts[] = "d.trang_thai_thanh_toan = 'DA_THANH_TOAN'";
                if (in_array('unpaid', $payments, true)) $parts[] = "(d.trang_thai_thanh_toan IS NULL OR d.trang_thai_thanh_toan = 'CHUA_THANH_TOAN')";
                if (in_array('refunded', $payments, true)) $parts[] = "d.trang_thai_thanh_toan = 'HOAN_TIEN'";
                $where[] = '(' . implode(' OR ', $parts) . ')';
            }
        }
        foreach (['date_from' => '>=', 'date_to' => '<'] as $key => $operator) {
            if (($filters[$key] ?? '') !== '') {
                $param = $key;
                $where[] = 'd.ngay_lap ' . $operator . ' :' . $param;
                $params[$param] = $key === 'date_to' ? date('Y-m-d', strtotime($filters[$key] . ' +1 day')) : $filters[$key] . ' 00:00:00';
            }
        }
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $where[] = '(CAST(d.ma_don_hang AS CHAR) LIKE :keyword_id OR kh.ten_khach_hang LIKE :keyword_name)';
            $params['keyword_id'] = '%' . ltrim($keyword, '#') . '%';
            $params['keyword_name'] = '%' . $keyword . '%';
        }
        $provinces = array_values(array_filter($filters['provinces'] ?? [], static function ($v) { return is_string($v) && trim($v) !== ''; }));
        if (!empty($filters['filter_provinces'])) {
            if (!$provinces) {
                $where[] = '1 = 0';
            } else {
                $parts = [];
                foreach ($provinces as $i => $province) { $parts[] = 'LOWER(dc.dia_chi_cu_the) LIKE :province' . $i; $params['province' . $i] = '%' . mb_strtolower(trim($province), 'UTF-8') . '%'; }
                $where[] = '(' . implode(' OR ', $parts) . ')';
            }
        }
        // Order numbers are the most reliable sequence for the admin list; database timestamps can be imported or edited independently.
        $orderBy = ($filters['sort'] ?? '') === 'amount' ? 'd.thanh_tien' : 'd.ma_don_hang';
        // Keep the default order-number sequence descending even if an old URL still carries direction=asc.
        $direction = ($orderBy === 'd.thanh_tien' && ($filters['direction'] ?? '') === 'asc') ? 'ASC' : 'DESC';
        $sql = 'SELECT d.ma_don_hang, d.ngay_lap, d.ghi_chu, d.thanh_tien, d.trang_thai, d.trang_thai_thanh_toan,
                       kh.ten_khach_hang, kh.so_dien_thoai, dc.dia_chi_cu_the, pt.ten_phuong_thuc_van_chuyen
                FROM donhang d
                INNER JOIN khachhang kh ON kh.ma_khach_hang = d.ma_khach_hang
                INNER JOIN diachi dc ON dc.ma_dia_chi = d.ma_dia_chi
                INNER JOIN phuongthucvanchuyen pt ON pt.ma_phuong_thuc_van_chuyen = d.ma_phuong_thuc_van_chuyen'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $orderBy $direction, d.ma_don_hang DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT d.*, kh.ten_khach_hang, kh.so_dien_thoai, kh.email, dc.dia_chi_cu_the,
                    pt.ten_phuong_thuc_thanh_toan, pv.ten_phuong_thuc_van_chuyen, pv.phi_van_chuyen,
                    gg.ma_code, gg.loai_hinh_giam_gia, gg.gia_tri_giam
             FROM donhang d INNER JOIN khachhang kh ON kh.ma_khach_hang = d.ma_khach_hang
             INNER JOIN diachi dc ON dc.ma_dia_chi = d.ma_dia_chi
             INNER JOIN phuongthucthanhtoan pt ON pt.ma_phuong_thuc_thanh_toan = d.ma_phuong_thuc_thanh_toan
             INNER JOIN phuongthucvanchuyen pv ON pv.ma_phuong_thuc_van_chuyen = d.ma_phuong_thuc_van_chuyen
             LEFT JOIN giamgia gg ON gg.ma_giam_gia = d.ma_giam_gia WHERE d.ma_don_hang = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();
        if (!is_array($order)) return null;
        $items = $pdo->prepare(
            'SELECT c.id, c.so_luong, c.gia_ban, v.id AS variant_id, p.ma_san_pham, p.ten_san_pham, m.ten_mau, k.ten_kich_thuoc
             FROM chitietdonhang c INNER JOIN chitietsanpham v ON v.id = c.chi_tiet_san_pham_id
             INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham
             INNER JOIN mau m ON m.ma_mau = v.ma_mau INNER JOIN kichthuoc k ON k.ma_kich_thuoc = v.ma_kich_thuoc
             WHERE c.ma_don_hang = :id ORDER BY c.id'
        );
        $items->execute(['id' => $id]);
        $order['items'] = $items->fetchAll();
        return $order;
    }

    public static function approve(PDO $pdo, int $id): void
    {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT trang_thai FROM donhang WHERE ma_don_hang = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $status = $stmt->fetchColumn();
            if ($status === false) throw new OrderActionException('Không tìm thấy đơn hàng.');
            if ($status !== 'CHO_XAC_NHAN') throw new OrderActionException('Chỉ đơn hàng chưa duyệt mới được duyệt.');
            $update = $pdo->prepare("UPDATE donhang SET trang_thai = 'DANG_XU_LY' WHERE ma_don_hang = :id");
            $update->execute(['id' => $id]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }

    public static function deletePending(PDO $pdo, int $id): void
    {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT trang_thai, ma_giam_gia FROM donhang WHERE ma_don_hang = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $order = $stmt->fetch();
            if (!is_array($order)) throw new OrderActionException('Không tìm thấy đơn hàng.');
            if ($order['trang_thai'] !== 'CHO_XAC_NHAN') throw new OrderActionException('Chỉ được xóa đơn hàng ở trạng thái Chưa duyệt.');
            $lines = $pdo->prepare('SELECT chi_tiet_san_pham_id, SUM(so_luong) AS so_luong FROM chitietdonhang WHERE ma_don_hang = :id GROUP BY chi_tiet_san_pham_id');
            $lines->execute(['id' => $id]);
            $stock = $pdo->prepare('UPDATE chitietsanpham SET so_luong_ton = COALESCE(so_luong_ton, 0) + :quantity WHERE id = :variant_id');
            foreach ($lines->fetchAll() as $line) $stock->execute(['quantity' => (int) $line['so_luong'], 'variant_id' => (int) $line['chi_tiet_san_pham_id']]);
            $deleteLines = $pdo->prepare('DELETE FROM chitietdonhang WHERE ma_don_hang = :id');
            $deleteLines->execute(['id' => $id]);
            $deleteOrder = $pdo->prepare('DELETE FROM donhang WHERE ma_don_hang = :id');
            $deleteOrder->execute(['id' => $id]);
            if ($order['ma_giam_gia'] !== null) {
                $voucher = $pdo->prepare('UPDATE giamgia SET so_luong = so_luong + 1 WHERE ma_giam_gia = :id AND so_luong IS NOT NULL');
                $voucher->execute(['id' => (int) $order['ma_giam_gia']]);
            }
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }
}

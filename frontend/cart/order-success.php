<?php
declare(strict_types=1);
$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Đặt hàng thành công | TORANO</title><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261208-menu"><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu"><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/cart.css?v=20261208-checkout"><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/checkout.css?v=20261208-menu"></head>
<body class="cart-checkout-page">
<?php require dirname(__DIR__) . '/partials/header.php'; ?>
<main class="checkout-success-page"><section class="checkout-success-card"><div class="checkout-success-mark">✓</div><span class="checkout-eyebrow">CẢM ƠN BẠN ĐÃ LỰA CHỌN TORANO</span><h1>Đặt hàng thành công</h1><p class="checkout-success-lead">Đơn hàng của bạn đang chờ xác nhận. Chúng tôi sẽ sớm liên hệ để cập nhật tình trạng giao hàng.</p><div class="checkout-success-code"><span>MÃ ĐƠN HÀNG</span><strong>#<?= (int) ($orderResult['id'] ?? 0) ?></strong></div><div class="checkout-success-totals"><div><span>Tổng tiền hàng</span><b><?= number_format((float) ($orderResult['subtotal'] ?? 0), 0, ',', '.') ?>₫</b></div><?php if ((float) ($orderResult['discount'] ?? 0) > 0): ?><div><span>Giảm giá <?= $e($orderResult['voucher_code'] ?? '') ?></span><b>−<?= number_format((float) $orderResult['discount'], 0, ',', '.') ?>₫</b></div><?php endif; ?><div><span>Phí vận chuyển</span><b><?= number_format((float) ($orderResult['shipping_fee'] ?? 0), 0, ',', '.') ?>₫</b></div><div class="checkout-success-grand"><strong>Tổng thanh toán</strong><strong><?= number_format((float) ($orderResult['total'] ?? 0), 0, ',', '.') ?>₫</strong></div></div><p class="checkout-success-payment">Trạng thái thanh toán: <strong>Chưa thanh toán</strong></p><a class="checkout-success-button" href="<?= $e($appBase) ?>/san-pham">TIẾP TỤC MUA SẮM <span>→</span></a></section></main>
<script>document.querySelector('.checkout-success-payment strong').textContent = <?= json_encode(!empty($orderResult['paid']) ? 'Đã thanh toán' : 'Chưa thanh toán', JSON_UNESCAPED_UNICODE) ?>;</script>
<script>try { localStorage.removeItem('torano_saved_voucher'); } catch (e) {}</script>
<script src="<?= $e($appBase) ?>/assets/home.js?v=20261208-menu" defer></script>
</body></html>

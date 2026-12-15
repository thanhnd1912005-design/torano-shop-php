<?php
declare(strict_types=1);
$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?><!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Quản lý sản phẩm | TORANO</title><link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/admin-products.css"></head><body class="ap-error"><main><a class="ap-brand" href="<?= $e($appBase ?? '') ?>/admin">TORANO</a><h1>Không thể mở trang</h1><p><?= $e($adminProductError ?? 'Đã xảy ra lỗi.') ?></p><a class="ap-button ap-button-gold" href="<?= $e($appBase ?? '') ?>/admin">Về trang quản trị</a></main></body></html>

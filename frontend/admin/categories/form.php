<?php

declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'categories';
$formId = (int) ($categoryEditing['ma_danh_muc'] ?? 0);
$oldValues = is_array($categoryOld ?? null) ? $categoryOld : [];
$formName = (string) ($oldValues['ten_danh_muc'] ?? $categoryEditing['ten_danh_muc'] ?? '');
$formImageUrl = (string) ($oldValues['image_url'] ?? $categoryEditing['image_url'] ?? '');
$formStoreGroup = (string) ($oldValues['store_group'] ?? $categoryEditing['store_group'] ?? '');
$categoryFieldErrors = is_array($categoryFieldErrors ?? null) ? $categoryFieldErrors : [];
$formImagePreviewUrl = $formImageUrl;
if ($formImagePreviewUrl === '' && !empty($categoryEditing['image_file'])) {
    $formImagePreviewUrl = $base . '/assets/banners/' . $categoryEditing['image_file'];
}
$formAction = $formId > 0 ? 'Cập nhật danh mục' : 'Thêm danh mục';
$storeGroups = ['Áo Nam', 'Quần Nam', 'Phụ Kiện'];
$categoryListQuery = [
    'q' => $query,
    'status' => $statusFilter,
    'store_group' => $storeGroupFilter,
    'sort' => $sortFilter,
    'page' => $page,
];
if ($query === '') unset($categoryListQuery['q']);
if ($statusFilter === '') unset($categoryListQuery['status']);
if ($storeGroupFilter === '') unset($categoryListQuery['store_group']);
if ($sortFilter === 'id_asc') unset($categoryListQuery['sort']);
if ($page === 1) unset($categoryListQuery['page']);
$categoryListUrl = $base . '/admin/danh-muc'
    . ($categoryListQuery !== [] ? '?' . http_build_query($categoryListQuery) : '');
$categoryFormUrl = $base . $categoryFormLocation;
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($categoryListUrl) . '">QUẢN LÝ DANH MỤC</a> <b>/</b> ' . mb_strtoupper($formAction, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $e($formAction) ?> | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
    <style>
        .category-field-error{margin:0;color:#b42318;font-size:12px;font-weight:600;letter-spacing:0}
        .category-field-error[hidden]{display:none}
        .category-image-preview{display:grid;gap:7px;margin-top:8px}
        .category-image-preview img{width:128px;height:96px;object-fit:cover;border:1px solid #e4e2dd;border-radius:8px;background:#fff}
        .category-invalid{border-color:#b42318!important}
    </style>
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>
        <section class="ap-content">
            <div class="ap-title-row">
                <div><h1><?= $e($formAction) ?></h1></div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold-outline" href="<?= $e($categoryListUrl) ?>">← QUAY LẠI DANH SÁCH</a>
                    <a class="ap-button ap-button-upper" href="<?= $e($categoryFormUrl) ?>">LÀM MỚI</a>
                </div>
            </div>
            <?php if (is_string($categoryError ?? null) && $categoryError !== ''): ?>
                <div class="ap-alert error" role="alert"><?= $e($categoryError) ?></div>
            <?php endif; ?>
            <section class="ap-panel ap-form-panel">
                <div class="ap-panel-head">
                    <h2>THÔNG TIN DANH MỤC</h2>
                    <?php if ($formId > 0): ?><span class="ap-id">Mã #<?= $formId ?></span><?php endif; ?>
                </div>
                <form class="ap-form" id="category-form" method="post" action="<?= $e($categoryFormUrl) ?>" novalidate>
                    <?= \Torano\Auth\Auth::csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= $formId ?>">
                    <input type="hidden" name="return_q" value="<?= $e($query) ?>">
                    <input type="hidden" name="return_status" value="<?= $e($statusFilter) ?>">
                    <input type="hidden" name="return_store_group" value="<?= $e($storeGroupFilter) ?>">
                    <input type="hidden" name="return_sort" value="<?= $e($sortFilter) ?>">
                    <input type="hidden" name="return_page" value="<?= (int) $page ?>">
                    <div class="ap-fields">
                        <label class="wide">Tên danh mục <em>*</em>
                            <input type="text" name="ten_danh_muc" value="<?= $e($formName) ?>" maxlength="255" required autofocus placeholder="Ví dụ: Áo Polo" aria-describedby="category-name-error"<?= isset($categoryFieldErrors['ten_danh_muc']) ? ' aria-invalid="true"' : '' ?>>
                            <p class="category-field-error" id="category-name-error" role="alert"<?= isset($categoryFieldErrors['ten_danh_muc']) ? '' : ' hidden' ?>><?= $e($categoryFieldErrors['ten_danh_muc'] ?? '') ?></p>
                        </label>
                        <label class="wide">Link ảnh <em>*</em>
                            <input type="text" inputmode="url" name="image_url" id="category-image-url" value="<?= $e($formImageUrl) ?>"<?= $formId === 0 ? ' required' : '' ?> placeholder="https://example.com/anh-danh-muc.jpg" aria-describedby="category-image-error"<?= isset($categoryFieldErrors['image_url']) ? ' aria-invalid="true"' : '' ?>>
                            <span class="category-image-preview">
                                <img id="category-image-preview" src="<?= $e($formImagePreviewUrl) ?>" alt="Xem trước ảnh danh mục"<?= $formImagePreviewUrl === '' ? ' hidden' : '' ?>>
                            </span>
                            <p class="category-field-error" id="category-image-error" role="alert"<?= isset($categoryFieldErrors['image_url']) ? '' : ' hidden' ?>><?= $e($categoryFieldErrors['image_url'] ?? '') ?></p>
                        </label>
                        <label class="wide">Nhóm cửa hàng <em>*</em>
                            <select name="store_group" required aria-describedby="category-group-error"<?= isset($categoryFieldErrors['store_group']) ? ' aria-invalid="true"' : '' ?>>
                                <option value="">Chọn nhóm cửa hàng</option>
                                <?php foreach ($storeGroups as $storeGroup): ?>
                                    <option value="<?= $e($storeGroup) ?>"<?= $formStoreGroup === $storeGroup ? ' selected' : '' ?>><?= $e($storeGroup) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="category-field-error" id="category-group-error" role="alert"<?= isset($categoryFieldErrors['store_group']) ? '' : ' hidden' ?>><?= $e($categoryFieldErrors['store_group'] ?? '') ?></p>
                        </label>
                    </div>
                    <div class="ap-form-actions">
                        <a class="ap-button" href="<?= $e($categoryListUrl) ?>">HỦY</a>
                        <button class="ap-button ap-button-gold" id="category-submit" type="submit"><?= $e($formAction) ?></button>
                    </div>
                </form>
            </section>
        </section>
    </main>
    <script>
        (function () {
            const form = document.getElementById('category-form');
            const nameField = form.querySelector('[name="ten_danh_muc"]');
            const imageField = form.querySelector('[name="image_url"]');
            const groupField = form.querySelector('[name="store_group"]');
            const preview = document.getElementById('category-image-preview');
            const submitButton = document.getElementById('category-submit');
            const categoryNamesByGroup = <?= json_encode($categoryNamesByGroup ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            const editingId = <?= $formId ?>;
            const duplicateNameMessage = 'Tên danh mục đã tồn tại trong nhóm này.';
            const imageUrlErrorMessage = 'Vui lòng nhập link ảnh phù hợp.';
            let previewLoaded = preview.complete && preview.naturalWidth > 0;
            let previewFailed = false;
            let previewRequestId = 0;
            let submittedAttempt = <?= $categoryFieldErrors !== [] ? 'true' : 'false' ?>;
            const existingPreviewUrl = preview.getAttribute('src') ? preview.src : '';

            preview.addEventListener('load', function () {
                if (editingId > 0 && imageField.value.trim() === '' && preview.src === existingPreviewUrl) {
                    previewLoaded = preview.naturalWidth > 0;
                    previewFailed = !previewLoaded;
                    if (submittedAttempt) showError(imageField, previewLoaded ? '' : imageUrlErrorMessage);
                }
            });
            preview.addEventListener('error', function () {
                if (editingId > 0 && imageField.value.trim() === '' && preview.src === existingPreviewUrl) {
                    previewLoaded = false;
                    previewFailed = true;
                    if (submittedAttempt) showError(imageField, imageUrlErrorMessage);
                }
            });

            function normalizeCategoryName(value) {
                return value.trim().toLocaleLowerCase('vi-VN');
            }

            function validateDuplicateName() {
                const name = normalizeCategoryName(nameField.value);
                const group = groupField.value;
                const error = document.getElementById('category-name-error');
                const existingNames = categoryNamesByGroup[group];
                const exists = Array.isArray(existingNames) && existingNames.some(function (category) {
                    return Number(category.id) !== editingId && normalizeCategoryName(category.name) === name;
                });

                if (exists) {
                    showError(nameField, duplicateNameMessage);
                } else if (error.textContent === duplicateNameMessage) {
                    showError(nameField, '');
                }
                submitButton.disabled = exists;
                return !exists;
            }

            function showError(field, message) {
                const error = document.getElementById(field.getAttribute('aria-describedby'));
                error.textContent = message;
                error.hidden = message === '';
                if (message) {
                    field.setAttribute('aria-invalid', 'true');
                    field.classList.add('category-invalid');
                } else {
                    field.removeAttribute('aria-invalid');
                    field.classList.remove('category-invalid');
                }
            }

            function isValidImageUrl(value) {
                try {
                    const url = new URL(value);
                    return (url.protocol === 'http:' || url.protocol === 'https:') && url.hostname !== '';
                } catch (error) {
                    return false;
                }
            }

            function updatePreview() {
                const requestId = ++previewRequestId;
                const url = imageField.value.trim();
                if (!url || !isValidImageUrl(url)) {
                    if (url === '' && editingId > 0 && existingPreviewUrl !== '') {
                        preview.hidden = false;
                        preview.src = existingPreviewUrl;
                        previewLoaded = preview.complete && preview.naturalWidth > 0;
                        previewFailed = !previewLoaded;
                        if (!preview.complete) {
                            const existingImage = new Image();
                            existingImage.addEventListener('load', function () {
                                if (requestId !== previewRequestId || imageField.value.trim() !== '') return;
                                previewLoaded = existingImage.naturalWidth > 0;
                                previewFailed = !previewLoaded;
                                if (submittedAttempt) showError(imageField, previewLoaded ? '' : imageUrlErrorMessage);
                            });
                            existingImage.addEventListener('error', function () {
                                if (requestId !== previewRequestId || imageField.value.trim() !== '') return;
                                previewLoaded = false;
                                previewFailed = true;
                                if (submittedAttempt) showError(imageField, imageUrlErrorMessage);
                            });
                            existingImage.src = existingPreviewUrl;
                        }
                        if (submittedAttempt && previewFailed) showError(imageField, imageUrlErrorMessage);
                        return;
                    }
                    previewLoaded = false;
                    previewFailed = true;
                    preview.hidden = true;
                    preview.removeAttribute('src');
                    if (submittedAttempt) showError(imageField, imageUrlErrorMessage);
                    return;
                }
                previewLoaded = false;
                previewFailed = false;
                preview.hidden = true;
                preview.removeAttribute('src');

                const candidate = new Image();
                candidate.addEventListener('load', function () {
                    if (requestId !== previewRequestId || imageField.value.trim() !== url) return;
                    if (candidate.naturalWidth > 0) {
                        previewLoaded = true;
                        previewFailed = false;
                        preview.src = url;
                        preview.hidden = false;
                        if (submittedAttempt) showError(imageField, '');
                    } else {
                        previewLoaded = false;
                        previewFailed = true;
                        preview.hidden = true;
                        if (submittedAttempt) showError(imageField, imageUrlErrorMessage);
                    }
                });
                candidate.addEventListener('error', function () {
                    if (requestId !== previewRequestId || imageField.value.trim() !== url) return;
                    previewLoaded = false;
                    previewFailed = true;
                    preview.hidden = true;
                    preview.removeAttribute('src');
                    if (submittedAttempt) showError(imageField, imageUrlErrorMessage);
                });
                candidate.src = url;
            }

            imageField.addEventListener('input', function () {
                updatePreview();
                if (submittedAttempt) {
                    const url = imageField.value.trim();
                    if (!url || !isValidImageUrl(url)) showError(imageField, imageUrlErrorMessage);
                    else if (previewFailed) showError(imageField, imageUrlErrorMessage);
                    else if (previewLoaded) showError(imageField, '');
                }
            });
            nameField.addEventListener('input', function () {
                const validUniqueName = validateDuplicateName();
                if (submittedAttempt && nameField.value.trim() === '') {
                    showError(nameField, 'Vui lòng nhập tên danh mục.');
                } else if (submittedAttempt && validUniqueName) {
                    showError(nameField, '');
                }
            });
            groupField.addEventListener('change', function () {
                if (submittedAttempt && groupField.value) showError(groupField, '');
                validateDuplicateName();
            });
            form.addEventListener('submit', function (event) {
                submittedAttempt = true;
                const name = nameField.value.trim();
                const imageUrl = imageField.value.trim();
                const validName = name !== '';
                const keepExistingImage = imageUrl === '' && editingId > 0 && existingPreviewUrl !== ''
                    && !preview.hidden && previewLoaded && !previewFailed;
                const validImage = keepExistingImage
                    || (imageUrl !== '' && isValidImageUrl(imageUrl) && previewLoaded && !previewFailed);
                const validGroup = groupField.value !== '';
                const validUniqueName = validateDuplicateName();
                if (!validName) showError(nameField, 'Vui lòng nhập tên danh mục.');
                else if (validUniqueName) showError(nameField, '');
                showError(imageField, validImage ? '' : imageUrlErrorMessage);
                showError(groupField, validGroup ? '' : 'Vui lòng chọn nhóm cửa hàng.');
                if (!validName || !validUniqueName || !validImage || !validGroup) {
                    event.preventDefault();
                    const firstInvalidField = form.querySelector('[aria-invalid="true"]');
                    if (firstInvalidField) firstInvalidField.focus();
                }
            });
            if (imageField.value.trim() !== '') updatePreview();
            validateDuplicateName();
        })();
    </script>
</body>
</html>

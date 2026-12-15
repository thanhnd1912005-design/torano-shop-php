<?php

declare(strict_types=1);

$modalBase = $appBase ?? '';
$modalEsc = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div class="ap-modal-backdrop" id="import-modal" hidden>
    <div class="ap-modal" role="dialog" aria-modal="true" aria-labelledby="import-modal-title">
        <header class="ap-modal-head">
            <div>
                <h2 id="import-modal-title">NHẬP SẢN PHẨM TỪ FILE EXCEL</h2>
                <p>Hỗ trợ định dạng <strong>.xlsx</strong> (Excel) hoặc <strong>.csv</strong> (tối đa 5MB).</p>
            </div>
            <button type="button" class="ap-close-btn" id="close-import-modal" aria-label="Đóng">×</button>
        </header>

        <form method="post" action="<?= $modalEsc($modalBase) ?>/admin/san-pham/nhap" enctype="multipart/form-data" class="ap-modal-body">
            <?= \Torano\Auth\Auth::csrfField() ?>

            <div class="ap-import-guide">
                <strong>Cấu trúc cột chuẩn trong file:</strong>
                <ul>
                    <li><b>Bắt buộc:</b> <code>ten_san_pham</code>, <code>danh_muc</code>, <code>mau_sac</code>, <code>kich_thuoc</code>, <code>so_luong_ton</code>, <code>don_gia</code></li>
                    <li><b>Tùy chọn:</b> <code>thuong_hieu</code>, <code>tinh_trang</code> (<code>DANG_BAN</code> / <code>NGUNG_KINH_DOANH</code>), <code>mo_ta</code>, <code>hinh_anh</code> (nhiều URL cách nhau bằng <code>;</code>)</li>
                    <li>Các dòng có cùng <code>ten_san_pham</code> và <code>danh_muc</code> sẽ tự động gộp thành 1 sản phẩm nhiều biến thể.</li>
                </ul>
                <a class="ap-button ap-button-soft" href="<?= $modalEsc($modalBase) ?>/admin/san-pham/mau-nhap">⬇ Tải file Excel mẫu (.xlsx)</a>
            </div>

            <label class="ap-file-drop" for="import-file-input">
                <input type="file" id="import-file-input" name="import_file" accept=".xlsx,.csv" required>
                <span class="ap-file-drop-title">Chọn tệp Excel (.xlsx) hoặc CSV từ máy tính</span>
                <span class="ap-file-drop-name" id="import-file-name">Chưa có tệp nào được chọn</span>
            </label>

            <footer class="ap-modal-foot">
                <button type="button" class="ap-button" id="cancel-import-modal">Hủy</button>
                <button type="submit" class="ap-button ap-button-gold">Nhập sản phẩm</button>
            </footer>
        </form>
    </div>
</div>
<script>
(() => {
    const modal = document.getElementById('import-modal');
    const openBtn = document.getElementById('open-import-modal');
    const closeBtn = document.getElementById('close-import-modal');
    const cancelBtn = document.getElementById('cancel-import-modal');
    const fileInput = document.getElementById('import-file-input');
    const fileName = document.getElementById('import-file-name');
    if (!modal || !openBtn) return;

    const close = () => { modal.hidden = true; };
    openBtn.addEventListener('click', () => { modal.hidden = false; });
    closeBtn?.addEventListener('click', close);
    cancelBtn?.addEventListener('click', close);
    modal.addEventListener('click', event => { if (event.target === modal) close(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) close(); });

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files && fileInput.files[0];
        if (fileName) fileName.textContent = file ? file.name : 'Chưa có tệp nào được chọn';
    });
})();
</script>


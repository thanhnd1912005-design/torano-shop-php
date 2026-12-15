document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
    if (!window.confirm(form.getAttribute('data-confirm') || 'Bạn có chắc muốn thực hiện thao tác này?')) {
        event.preventDefault();
    }
});

document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-filter-dialog]');
    if (trigger) {
        var dialog = document.getElementById('filter-' + trigger.dataset.filterDialog);
        if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
    }
    if (event.target.matches('[data-close-dialog]')) {
        var currentDialog = event.target.closest('dialog');
        if (currentDialog) currentDialog.close();
    }
});

document.querySelectorAll('dialog.order-filter-dialog').forEach(function (dialog) {
    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });
});

document.querySelectorAll('[data-select-all]').forEach(function (master) {
    master.addEventListener('change', function () {
        var dialog = master.closest('dialog');
        if (!dialog) return;
        dialog.querySelectorAll('input[name="' + master.dataset.selectAll + '[]"]').forEach(function (checkbox) {
            checkbox.checked = master.checked;
        });
    });
});

document.querySelectorAll('.order-filter-dialog input[type="checkbox"][name$="[]"]').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
        var master = checkbox.closest('dialog').querySelector('[data-select-all]');
        if (!master) return;
        var options = Array.from(checkbox.closest('dialog').querySelectorAll('input[name="' + master.dataset.selectAll + '[]"]'));
        master.checked = options.length > 0 && options.every(function (option) { return option.checked; });
        master.indeterminate = options.some(function (option) { return option.checked; }) && !master.checked;
    });
});

function syncSelectAll(dialog) {
    var master = dialog.querySelector('[data-select-all]');
    if (!master) return;
    var options = Array.from(dialog.querySelectorAll('input[name="' + master.dataset.selectAll + '[]"]'));
    var checkedCount = options.filter(function (option) { return option.checked; }).length;
    master.checked = options.length > 0 && checkedCount === options.length;
    master.indeterminate = checkedCount > 0 && checkedCount < options.length;
}

document.querySelectorAll('.order-filter-dialog').forEach(function (dialog) {
    dialog.addEventListener('toggle', function () { syncSelectAll(dialog); });
    dialog.addEventListener('click', function () { window.requestAnimationFrame(function () { syncSelectAll(dialog); }); });
    syncSelectAll(dialog);
});

document.querySelectorAll('#filter-date form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        var start = form.querySelector('[name="date_from"]').value;
        var end = form.querySelector('[name="date_to"]').value;
        if (start && end && start > end) {
            event.preventDefault();
            window.alert('Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.');
        }
    });
});

document.querySelectorAll('[data-live-search]').forEach(function (form) {
    var input = form.querySelector('input[name="keyword"]');
    var table = document.querySelector('.order-list tbody');
    if (!input || !table) return;
    var rows = Array.from(table.querySelectorAll('[data-order-row]'));
    var count = document.querySelector('[data-order-count]');
    var emptyRow = table.querySelector('.empty-state');
    if (emptyRow) emptyRow.dataset.serverEmpty = 'true';

    var normalize = function (value) { return value.toLocaleLowerCase('vi').trim(); };
    var applySearch = function () {
        var keyword = normalize(input.value).replace(/^#/, '');
        var visibleCount = 0;
        rows.forEach(function (row) {
            var orderNumber = normalize(row.cells[0] ? row.cells[0].textContent : '');
            var customerNameElement = row.cells[2] ? row.cells[2].querySelector('strong') : null;
            var customerName = normalize(customerNameElement ? customerNameElement.textContent : '');
            var matches = !keyword || orderNumber.includes(keyword) || customerName.includes(keyword);
            row.hidden = !matches;
            if (matches) visibleCount++;
        });

        if (!emptyRow || !emptyRow.dataset.serverEmpty) {
            if (visibleCount === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'empty-state live-empty-state';
                    emptyRow.innerHTML = '<td colspan="8">Không có đơn hàng phù hợp.</td>';
                    table.appendChild(emptyRow);
                }
                emptyRow.hidden = false;
            } else if (emptyRow) {
                emptyRow.hidden = true;
            }
        }
        if (count) count.textContent = visibleCount + ' đơn';
    };

    form.addEventListener('submit', function (event) { event.preventDefault(); });
    input.addEventListener('input', applySearch);
    applySearch();
});

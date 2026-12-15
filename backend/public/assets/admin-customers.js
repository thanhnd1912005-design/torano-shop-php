document.querySelectorAll('[data-customer-live-search]').forEach(function (form) {
    var input = form.querySelector('input[name="q"]');
    var table = document.querySelector('.customer-table tbody');
    if (!input || !table) return;

    var rows = Array.from(table.querySelectorAll('[data-customer-row]'));
    var count = document.querySelector('[data-customer-count]');
    var emptyRow = table.querySelector('[data-server-empty]');
    var tableEl = table.closest('table');
    var colCount = tableEl ? (tableEl.querySelectorAll('thead th').length || 8) : 8;

    var normalize = function (value) {
        return String(value || '')
            .toLocaleLowerCase('vi')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .trim();
    };

    var applySearch = function () {
        var rawKeyword = normalize(input.value);
        var strippedKeyword = rawKeyword.replace(/^#/, '');
        var visibleCount = 0;

        rows.forEach(function (row) {
            var haystack = normalize(row.dataset.search);
            var matches = !rawKeyword || haystack.includes(rawKeyword) || (strippedKeyword !== '' && haystack.includes(strippedKeyword));
            row.hidden = !matches;
            if (matches) visibleCount++;
        });

        if (!emptyRow || !emptyRow.dataset.serverEmpty) {
            if (visibleCount === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'live-empty-state';
                    emptyRow.innerHTML = '<td colspan="' + colCount + '" class="ap-empty">Không tìm thấy khách hàng phù hợp.</td>';
                    table.appendChild(emptyRow);
                }
                emptyRow.hidden = false;
            } else if (emptyRow) {
                emptyRow.hidden = true;
            }
        }

        if (count) count.textContent = visibleCount.toLocaleString('en-US');
    };

    form.addEventListener('submit', function (event) {
        event.preventDefault();
    });
    input.addEventListener('input', applySearch);
    input.addEventListener('search', applySearch);
    applySearch();
});

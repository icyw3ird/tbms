(function () {
    document.querySelectorAll('[data-admin-filters]').forEach(function (controls) {
        var table = document.getElementById(controls.dataset.adminFilters);
        if (!table) return;
        var rows = Array.from(table.querySelectorAll('[data-filter-row]'));
        var search = controls.querySelector('[data-filter-search]');
        var category = controls.querySelector('[data-filter-category]');
        var status = controls.querySelector('[data-filter-status]');
        var empty = controls.parentElement.querySelector('[data-filter-empty]');

        function filterRows() {
            var term = search ? search.value.trim().toLocaleLowerCase() : '';
            var count = 0;
            rows.forEach(function (row) {
                var matches = (!term || (row.dataset.search || '').toLocaleLowerCase().includes(term)) &&
                    (!category || !category.value || row.dataset.category === category.value) &&
                    (!status || !status.value || row.dataset.status === status.value);
                row.hidden = !matches;
                if (matches) count++;
            });
            if (empty) empty.hidden = !rows.length || count > 0;
        }

        controls.hidden = false;
        if (search) search.addEventListener('input', filterRows);
        if (category) category.addEventListener('change', filterRows);
        if (status) status.addEventListener('change', filterRows);
        filterRows();
    });
})();

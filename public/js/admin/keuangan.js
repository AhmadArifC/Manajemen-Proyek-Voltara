
document.addEventListener('DOMContentLoaded', function () {

    // ELEMENT
    const searchInput = document.getElementById('searchInput');
    const dateFilter = document.getElementById('dateFilter');

    const rows = Array.from(
        document.querySelectorAll('.transaction-row')
    );

    const emptyState = document.getElementById('emptyState');

    const allTab = document.getElementById('allTab');
    const paidTab = document.getElementById('paidTab');

    const downloadBtn = document.getElementById('downloadBtn');

    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');

    let activeStatus = 'all';

    // FORMAT TANGGAL
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    // FILTER TRANSAKSI
    function filterTransactions() {

        const keyword = searchInput.value.trim().toLowerCase();
        const selectedDate = dateFilter.value;

        const now = new Date();

        const today = new Date(
            now.getFullYear(),
            now.getMonth(),
            now.getDate()
        );

        let visibleCount = 0;

        rows.forEach(function (row) {

            const id = (row.dataset.id || '').toLowerCase();
            const driver = (row.dataset.driver || '').toLowerCase();
            const plate = (row.dataset.plate || '').toLowerCase();
            const passenger = (row.dataset.passenger || '').toLowerCase();

            const status = row.dataset.status || '';
            const transactionDate = row.dataset.date || '';

            // PENCARIAN
            const matchesSearch =
                id.includes(keyword) ||
                driver.includes(keyword) ||
                plate.includes(keyword) ||
                passenger.includes(keyword);

            // FILTER STATUS
            const matchesStatus =
                activeStatus === 'all' ||
                status === 'Lunas Tunai';

            // FILTER TANGGAL
            const rowDate = new Date(transactionDate + 'T00:00:00');

            let matchesDate = true;

            if (selectedDate === 'today') {
                matchesDate = transactionDate === formatDate(today);
            }

            if (selectedDate === '7days') {

                const sevenDaysAgo = new Date(today);
                sevenDaysAgo.setDate(today.getDate() - 6);

                matchesDate =
                    rowDate >= sevenDaysAgo &&
                    rowDate <= today;
            }

            if (selectedDate === 'month') {
                matchesDate =
                    rowDate.getMonth() === today.getMonth() &&
                    rowDate.getFullYear() === today.getFullYear();
            }

            const visible =
                matchesSearch &&
                matchesStatus &&
                matchesDate;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }

        });

        emptyState.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    // TAB SEMUA TRANSAKSI
    allTab.addEventListener('click', function () {

        activeStatus = 'all';

        allTab.classList.add('active');
        paidTab.classList.remove('active');

        filterTransactions();
    });

    // TAB LUNAS TUNAI
    paidTab.addEventListener('click', function () {

        activeStatus = 'paid';

        paidTab.classList.add('active');
        allTab.classList.remove('active');

        filterTransactions();
    });

    // PENCARIAN
    searchInput.addEventListener('input', filterTransactions);

    // FILTER TANGGAL
    dateFilter.addEventListener('change', filterTransactions);

    // DOWNLOAD CSV
    downloadBtn.addEventListener('click', function () {

        const params = new URLSearchParams({
            export: 'csv',
            search: searchInput.value.trim(),
            status: activeStatus,
            date: dateFilter.value
        });

        window.location.href =
            window.location.pathname + '?' + params.toString();
    });

    // MOBILE SIDEBAR
    mobileMenuBtn.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });

    document.addEventListener('click', function (event) {

        if (
            window.innerWidth <= 700 &&
            !sidebar.contains(event.target) &&
            !mobileMenuBtn.contains(event.target)
        ) {
            sidebar.classList.remove('show');
        }

    });

    // JALANKAN FILTER AWAL
    filterTransactions();

});

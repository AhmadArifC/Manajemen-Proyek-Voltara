
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ELEMENT HTML SESUAI keuangan.php
    // ==========================================

    const tabButtons = document.querySelectorAll('.tab-button');

    const rows = Array.from(
        document.querySelectorAll('#transactionTable tr[data-status]')
    );

    const transactionSearch = document.getElementById('transactionSearch');
    const globalSearch = document.getElementById('globalSearch');

    const dateFilter = document.getElementById('dateFilter');
    const emptyRow = document.getElementById('emptyRow');
    const transactionCount = document.getElementById('transactionCount');

    const mobileMenu = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('sidebar');

    // Status awal: semua transaksi
    let activeStatus = 'semua';


    // ==========================================
    // FORMAT TANGGAL
    // ==========================================

    function getTodayDate() {
        const today = new Date();

        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }


    // ==========================================
    // FILTER TRANSAKSI
    // ==========================================

    function filterTransactions() {

        const transactionKeyword = transactionSearch
            ? transactionSearch.value.trim().toLowerCase()
            : '';

        const globalKeyword = globalSearch
            ? globalSearch.value.trim().toLowerCase()
            : '';

        const selectedDate = dateFilter
            ? dateFilter.value
            : 'semua';

        // Gabungkan pencarian dari topbar dan tabel
        const keyword = [
            transactionKeyword,
            globalKeyword
        ].filter(Boolean);

        let visibleCount = 0;

        rows.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();

            const status = (row.dataset.status || '')
                .toLowerCase()
                .trim();

            const transactionDate = row.dataset.date || '';

            // FILTER PENCARIAN
            const matchesSearch = keyword.every(function (word) {
                return rowText.includes(word);
            });

            // FILTER STATUS
            const matchesStatus =
                activeStatus === 'semua' ||
                status === activeStatus;

            // FILTER TANGGAL
            let matchesDate = true;

            if (selectedDate === 'hari-ini') {
                matchesDate = transactionDate === getTodayDate();
            }

            // HASIL AKHIR FILTER
            const isVisible =
                matchesSearch &&
                matchesStatus &&
                matchesDate;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }

        });


        // TAMPILKAN PESAN JIKA DATA KOSONG
        if (emptyRow) {
            emptyRow.style.display =
                visibleCount === 0 ? '' : 'none';
        }


        // UPDATE JUMLAH TRANSAKSI
        if (transactionCount) {
            transactionCount.textContent =
                `Menampilkan ${visibleCount} transaksi`;
        }

    }


    // ==========================================
    // TAB SEMUA TRANSAKSI DAN LUNAS TUNAI
    // ==========================================

    tabButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            // Ambil status dari tombol yang diklik
            activeStatus = this.dataset.filter;

            // Hilangkan active dari semua tombol
            tabButtons.forEach(function (tab) {
                tab.classList.remove('active');
            });

            // Aktifkan tombol yang diklik
            this.classList.add('active');

            // Jalankan filter
            filterTransactions();

        });

    });


    // ==========================================
    // PENCARIAN TRANSAKSI
    // ==========================================

    if (transactionSearch) {
        transactionSearch.addEventListener(
            'input',
            filterTransactions
        );
    }

    if (globalSearch) {
        globalSearch.addEventListener(
            'input',
            filterTransactions
        );
    }


    // ==========================================
    // FILTER TANGGAL
    // ==========================================

    if (dateFilter) {
        dateFilter.addEventListener(
            'change',
            filterTransactions
        );
    }


    // ==========================================
    // MOBILE SIDEBAR
    // ==========================================

    if (mobileMenu && sidebar) {

        mobileMenu.addEventListener('click', function (event) {

            event.stopPropagation();
            sidebar.classList.toggle('show');

        });

        document.addEventListener('click', function (event) {

            if (
                window.innerWidth <= 700 &&
                !sidebar.contains(event.target) &&
                !mobileMenu.contains(event.target)
            ) {
                sidebar.classList.remove('show');
            }

        });

    }


    // ==========================================
    // FILTER AWAL SAAT HALAMAN DIBUKA
    // ==========================================

    filterTransactions();

});

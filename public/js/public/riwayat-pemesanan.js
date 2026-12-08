
document.addEventListener('DOMContentLoaded', function () {

    const historyTabs = document.querySelectorAll('.history-tab');
    const historyItems = document.querySelectorAll('.history-item');

    const searchInput = document.getElementById('historySearch');
    const dateFilter = document.getElementById('historyDateFilter');

    const emptyMessage = document.getElementById('historyEmpty');
    const historyCount = document.getElementById('historyCount');

    let activeFilter = 'Semua';


    // =====================================
    // FILTER DAN SEARCH
    // =====================================

    function filterHistory() {

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedDate = dateFilter.value;

        let visibleCount = 0;

        historyItems.forEach(function (item) {

            const status = item.dataset.status;
            const searchData = item.dataset.search || '';

            const matchesStatus =
                activeFilter === 'Semua' ||
                status === activeFilter;

            const matchesSearch =
                searchData.includes(keyword);

            const matchesDate =
                selectedDate === 'all' ||
                item.textContent.includes('Nov 2025');

            const isVisible =
                matchesStatus &&
                matchesSearch &&
                matchesDate;

            item.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }

        });


        // EMPTY STATE

        if (visibleCount === 0) {
            emptyMessage.style.display = 'block';
        } else {
            emptyMessage.style.display = 'none';
        }


        // UPDATE COUNT

        if (visibleCount > 0) {

            historyCount.textContent =
                'Menampilkan ' +
                visibleCount +
                ' dari total 28 riwayat perjalanan';

        } else {

            historyCount.textContent =
                'Tidak ada riwayat perjalanan yang ditemukan';

        }

    }


    // =====================================
    // STATUS TAB
    // =====================================

    historyTabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            historyTabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            activeFilter = this.dataset.filter;

            filterHistory();

        });

    });


    // =====================================
    // SEARCH INPUT
    // =====================================

    searchInput.addEventListener('input', filterHistory);


    // =====================================
    // DATE FILTER
    // =====================================

    dateFilter.addEventListener('change', filterHistory);


    // =====================================
    // INITIALIZE
    // =====================================

    filterHistory();

});


// =========================================
// NOTIFIKASI FITUR FRONT-END
// =========================================

function showHistoryMessage(message) {

    alert(message);

}


// =========================================
// E-RECEIPT DEMO
// =========================================

function showReceipt(index) {

    const receiptData = [
        {
            id: '#VLT-20251116-44',
            driver: 'Pak Joko Santoso',
            route: 'Grand City Mall → Stasiun Surabaya Gubeng',
            price: 'Rp35.000',
            payment: 'Tunai'
        },
        {
            id: '#VLT-20251112-18',
            driver: 'Ibu Rina Wulandari',
            route: 'Terminal Juanda → Pakuwon Mall',
            price: 'Rp110.000',
            payment: 'QRIS'
        },
        {
            id: '#VLT-20251108-72',
            driver: 'Pak Dimas Wahyu',
            route: 'Tunjungan Plaza → Graha Family',
            price: 'Rp52.000',
            payment: 'Tunai'
        }
    ];

    const receipt = receiptData[index];

    if (!receipt) {
        alert('E-Receipt belum tersedia untuk transaksi ini.');
        return;
    }

    alert(
        'E-RECEIPT VOLTARA\n\n' +
        'ID Transaksi: ' + receipt.id + '\n' +
        'Pengemudi: ' + receipt.driver + '\n' +
        'Rute: ' + receipt.route + '\n' +
        'Total Pembayaran: ' + receipt.price + '\n' +
        'Metode Pembayaran: ' + receipt.payment
    );

}

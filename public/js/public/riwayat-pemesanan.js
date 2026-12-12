document.addEventListener('DOMContentLoaded', function () {

    const historyTabs = document.querySelectorAll('.history-tab');
    const historyItems = document.querySelectorAll('.history-item');

    const searchInput = document.getElementById('historySearch');
    const dateFilter = document.getElementById('historyDateFilter');

    const emptyMessage = document.getElementById('historyEmpty');
    const historyCount = document.getElementById('historyCount');

    const totalHistory = historyCount ? Number(historyCount.dataset.total || historyItems.length) : historyItems.length;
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
                item.dataset.month === selectedDate;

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

        if (visibleCount === 0 && totalHistory > 0) {
            emptyMessage.style.display = 'block';
        } else {
            emptyMessage.style.display = 'none';
        }


        // UPDATE COUNT

        if (visibleCount > 0) {

            historyCount.textContent =
                'Menampilkan ' +
                visibleCount +
                ' dari total ' + totalHistory + ' riwayat perjalanan';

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
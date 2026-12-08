
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // TOAST NOTIFICATION
    // =========================================

    const toast = document.getElementById('toast');
    let toastTimer;

    function notify(message) {
        if (!toast) return;

        toast.textContent = message;
        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2600);
    }


    // =========================================
    // CHART TREN TRANSAKSI
    // =========================================

    const trendCanvas = document.getElementById('trendChart');

    if (trendCanvas && typeof Chart !== 'undefined') {

        new Chart(trendCanvas, {
            type: 'bar',

            data: {
                labels: [
                    'Rab', 'Kam', 'Jum', 'Sab',
                    'Min', 'Sen', 'Hari Ini'
                ],

                datasets: [
                    {
                        type: 'bar',
                        label: 'Uang Tunai (Juta Rp)',
                        data: [27, 34, 43, 39, 52, 58, 68],
                        backgroundColor: 'rgba(190,217,76,.58)',
                        borderRadius: 2,
                        barPercentage: .34,
                        order: 2
                    },
                    {
                        type: 'line',
                        label: 'Volume Trip',
                        data: [19, 26, 33, 28, 41, 46, 54],
                        borderColor: '#003f2e',
                        backgroundColor: '#003f2e',
                        borderWidth: 2.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#c9f34d',
                        pointBorderColor: '#003f2e',
                        tension: .25,
                        fill: false,
                        order: 1
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            display: false
                        },
                        border: {
                            display: false
                        }
                    },

                    y: {
                        display: false,
                        beginAtZero: true,
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }


    // =========================================
    // CHART STATUS DRIVER
    // =========================================

    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas && typeof Chart !== 'undefined') {

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Siap / Standby',
                    'Sedang On-Trip',
                    'Menunggu Verifikasi'
                ],

                datasets: [{
                    data: [314, 28, 18],

                    backgroundColor: [
                        '#003f2e',
                        '#bed94c',
                        '#bd242b'
                    ],

                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',

                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }


    // =========================================
    // FILTER TAB PERIODE
    // =========================================

    const tabs = document.querySelectorAll('.tab');

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            tab.classList.add('active');

            notify(
                'Rentang ringkasan: ' + tab.dataset.range
            );
        });
    });


    // =========================================
    // SEARCH DRIVER DAN TRANSAKSI
    // =========================================

    const search = document.getElementById('globalSearch');

    if (search) {

        search.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            const tables = [
                'driverTable',
                'transactionTable'
            ];

            tables.forEach(function (tableId) {

                const table = document.getElementById(tableId);

                if (!table) return;

                const rows = table.querySelectorAll('tbody tr');

                rows.forEach(function (row) {

                    const text = row.textContent.toLowerCase();

                    row.style.display =
                        text.includes(keyword) ? '' : 'none';

                });
            });
        });
    }


    // =========================================
    // SETUJUI DRIVER
    // =========================================

    document.querySelectorAll('.approve-btn').forEach(function (btn) {

        btn.addEventListener('click', function () {

            const row = this.closest('tr');

            const name = row.querySelector(
                '.driver-cell strong'
            ).textContent;

            if (confirm('Setujui verifikasi akun ' + name + '?')) {

                row.remove();

                notify(
                    'Verifikasi ' + name + ' berhasil disetujui (simulasi).'
                );
            }
        });
    });


    // =========================================
    // TOLAK DRIVER
    // =========================================

    document.querySelectorAll('.reject-btn').forEach(function (btn) {

        btn.addEventListener('click', function () {

            const row = this.closest('tr');

            const name = row.querySelector(
                '.driver-cell strong'
            ).textContent;

            if (confirm('Tolak pengajuan ' + name + '?')) {

                row.remove();

                notify(
                    'Pengajuan ' + name + ' ditolak (simulasi).'
                );
            }
        });
    });


    // =========================================
    // EXPORT TRANSAKSI CSV
    // =========================================

    const exportBtn = document.getElementById('exportBtn');

    if (exportBtn) {

        exportBtn.addEventListener('click', function () {

            const table = document.getElementById('transactionTable');

            if (!table) return;

            const rows = [];

            const headers = [
                'ID Trip',
                'Mitra Driver',
                'Rute Perjalanan',
                'Nominal Tunai',
                'Status Kas'
            ];

            rows.push(headers);

            table.querySelectorAll('tbody tr').forEach(function (tr) {

                if (tr.style.display === 'none') return;

                const cells = Array.from(tr.cells);

                rows.push([
                    cells[0].innerText.trim(),
                    cells[1].innerText.replace(/\n/g, ' ').trim(),
                    cells[2].innerText.trim(),
                    cells[3].innerText.trim(),
                    cells[4].innerText.trim()
                ]);
            });

            const csv = rows.map(function (row) {

                return row.map(function (value) {

                    return '"' +
                        value.replace(/"/g, '""') +
                        '"';

                }).join(',');

            }).join('\n');

            const blob = new Blob(
                ['\ufeff' + csv],
                {
                    type: 'text/csv;charset=utf-8;'
                }
            );

            const url = URL.createObjectURL(blob);

            const link = document.createElement('a');

            link.href = url;
            link.download = 'rekap-transaksi-voltara.csv';

            document.body.appendChild(link);
            link.click();
            link.remove();

            URL.revokeObjectURL(url);

            notify('Rekap transaksi berhasil diekspor.');
        });
    }


    // =========================================
    // LOGOUT
    // =========================================

    const logoutBtn = document.getElementById('logoutBtn');

    if (logoutBtn) {

        logoutBtn.addEventListener('click', function () {

            if (confirm('Apakah kamu yakin ingin keluar dari sistem?')) {

                notify('Fitur logout belum terhubung ke autentikasi.');

            }
        });
    }


    // =========================================
    // SIDEBAR MOBILE
    // =========================================

    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menuBtn');

    if (sidebar && menuBtn) {

        menuBtn.addEventListener('click', function () {

            sidebar.classList.toggle('open');

        });

        document.addEventListener('click', function (event) {

            if (
                window.innerWidth <= 760 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(event.target) &&
                !menuBtn.contains(event.target)
            ) {
                sidebar.classList.remove('open');
            }
        });
    }

});

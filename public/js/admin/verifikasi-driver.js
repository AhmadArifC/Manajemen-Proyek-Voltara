
/* =====================================================
   VOLTARA - VERIFIKASI DRIVER
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // ================================================
    // ELEMENT
    // ================================================

    const searchInput = document.getElementById('verificationSearch');
    const table = document.getElementById('verificationTable');
    const selectAll = document.getElementById('selectAll');
    const toast = document.getElementById('toast');

    const rows = table
        ? Array.from(table.querySelectorAll('tbody tr'))
        : [];

    const filterTabs = document.querySelectorAll('.filter-tab');

    let activeFilter = 'all';
    let currentPage = 1;
    const perPage = 7;

    let toastTimer;


    // ================================================
    // TOAST
    // ================================================

    function showToast(message) {

        if (!toast) {
            alert(message);
            return;
        }

        toast.textContent = message;
        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2800);
    }


    // ================================================
    // NORMALISASI STATUS
    // ================================================

    function getStatus(row) {

        return (
            row.dataset.status ||
            row.querySelector('.status-pill')?.dataset.status ||
            'pending'
        ).toLowerCase();
    }


    // ================================================
    // FILTER DAN SEARCH
    // ================================================

    function filterRows() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        const filtered = rows.filter(function (row) {

            const text = row.textContent.toLowerCase();
            const status = getStatus(row);

            const matchSearch = text.includes(keyword);

            let matchStatus = true;

            if (activeFilter === 'pending') {
                matchStatus = status === 'pending';
            }

            if (activeFilter === 'revision') {
                matchStatus = status === 'revision';
            }

            if (activeFilter === 'approved') {
                matchStatus = status === 'approved';
            }

            if (activeFilter === 'rejected') {
                matchStatus = status === 'rejected';
            }

            return matchSearch && matchStatus;
        });

        renderPagination(filtered);
        updateSelectAll();
    }


    // ================================================
    // TAB FILTER
    // ================================================

    filterTabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            filterTabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            activeFilter = this.dataset.filter || 'all';

            currentPage = 1;

            filterRows();
        });
    });


    // ================================================
    // SEARCH
    // ================================================

    if (searchInput) {

        searchInput.addEventListener('input', function () {

            currentPage = 1;

            filterRows();

        });
    }


    // ================================================
    // PAGINATION
    // ================================================

    function renderPagination(filteredRows) {

        const totalPages = Math.max(
            1,
            Math.ceil(filteredRows.length / perPage)
        );

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach(function (row) {
            row.style.display = 'none';
        });

        filteredRows.slice(start, end).forEach(function (row) {
            row.style.display = '';
        });

        const info = document.getElementById('tableInfo');

        if (info) {

            const first = filteredRows.length ? start + 1 : 0;
            const last = Math.min(end, filteredRows.length);

            info.textContent =
                `Menampilkan ${first} - ${last} dari ${filteredRows.length} pengajuan antrean`;
        }

        const pagination = document.getElementById('pagination');

        if (!pagination) return;

        pagination.innerHTML = '';

        // Tombol sebelumnya
        const previous = createPageButton(
            '‹ Sebelumnya',
            currentPage === 1,
            function () {
                currentPage--;
                filterRows();
            }
        );

        pagination.appendChild(previous);

        // Nomor halaman
        for (let i = 1; i <= totalPages; i++) {

            const button = createPageButton(
                i,
                false,
                function () {
                    currentPage = i;
                    filterRows();
                }
            );

            if (i === currentPage) {
                button.classList.add('active');
            }

            pagination.appendChild(button);
        }

        // Tombol selanjutnya
        const next = createPageButton(
            'Berikutnya ›',
            currentPage === totalPages,
            function () {
                currentPage++;
                filterRows();
            }
        );

        pagination.appendChild(next);
    }


    function createPageButton(label, disabled, callback) {

        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'page-btn';
        button.textContent = label;
        button.disabled = disabled;

        button.addEventListener('click', callback);

        return button;
    }


    // ================================================
    // CHECKBOX PILIH SEMUA
    // ================================================

    function getVisibleRows() {

        return rows.filter(function (row) {
            return row.style.display !== 'none';
        });
    }


    if (selectAll) {

        selectAll.addEventListener('change', function () {

            getVisibleRows().forEach(function (row) {

                const checkbox = row.querySelector('.row-check');

                if (checkbox) {
                    checkbox.checked = this.checked;
                }

            }.bind(this));

            updateSelectAll();
        });
    }


    document.addEventListener('change', function (event) {

        if (event.target.classList.contains('row-check')) {
            updateSelectAll();
        }

    });


    function updateSelectAll() {

        if (!selectAll) return;

        const visible = getVisibleRows();

        const checked = visible.filter(function (row) {

            const checkbox = row.querySelector('.row-check');

            return checkbox && checkbox.checked;

        });

        selectAll.checked =
            visible.length > 0 &&
            checked.length === visible.length;

        selectAll.indeterminate =
            checked.length > 0 &&
            checked.length < visible.length;
    }


    function getSelectedRows() {

        return rows.filter(function (row) {

            const checkbox = row.querySelector('.row-check');

            return checkbox && checkbox.checked;
        });
    }


    // ================================================
    // UPDATE STATUS DRIVER VIA API
    // ================================================

    const API = (window.VOLTARA_BASE || '') + '/api/index.php';

    async function submitDriverDecision(driverId, keputusan, catatan) {
        const res = await fetch(API + '?r=admin/review-driver', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id_drivers: Number(driverId),
                keputusan: keputusan,
                catatan: catatan || ''
            })
        });
        const json = await res.json();
        if (!json.ok) {
            throw new Error(json.message || 'Gagal memperbarui status driver.');
        }
        return json.data;
    }

    function updateDriverStatus(row, status, label) {

        row.dataset.status = status;

        const statusElement = row.querySelector('.status-pill');

        if (statusElement) {
            statusElement.className = 'status-pill ' + status;
            statusElement.innerHTML = '<i class="fa-solid fa-circle"></i> ' + label;
            statusElement.dataset.status = status;
        }

        const checkbox = row.querySelector('.row-check');

        if (checkbox) {
            checkbox.checked = false;
        }

        const actionBtns = row.querySelectorAll('.approve-btn, .revision-btn, .reject-btn');
        if (status === 'approved' || status === 'rejected') {
            actionBtns.forEach(function (btn) { btn.remove(); });
        }

        updateCounters();
        filterRows();
    }


    // ================================================
    // APPROVE DRIVER
    // ================================================

    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.approve-btn');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;

        const driverId = row.dataset.driverId;
        const name =
            row.querySelector('.driver-details strong')?.textContent.trim() ||
            'Driver';

        if (!confirm('Apakah kamu yakin menyetujui ' + name + '?')) {
            return;
        }

        button.disabled = true;
        try {
            await submitDriverDecision(driverId, 'disetujui', '');
            updateDriverStatus(row, 'approved', 'Disetujui');
            showToast(name + ' berhasil disetujui & aktif sebagai Mitra Driver.');
        } catch (err) {
            showToast(err.message);
            button.disabled = false;
        }

    });


    // ================================================
    // REJECT DRIVER
    // ================================================

    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.reject-btn');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;

        const driverId = row.dataset.driverId;
        const name =
            row.querySelector('.driver-details strong')?.textContent.trim() ||
            'Driver';

        const reason = prompt('Masukkan alasan penolakan untuk ' + name + ':');
        if (reason === null) return;
        if (!reason.trim()) {
            showToast('Alasan penolakan wajib diisi.');
            return;
        }

        button.disabled = true;
        try {
            await submitDriverDecision(driverId, 'ditolak', reason.trim());
            updateDriverStatus(row, 'rejected', 'Ditolak');
            showToast('Pengajuan ' + name + ' ditolak.');
        } catch (err) {
            showToast(err.message);
            button.disabled = false;
        }

    });


    // ================================================
    // REVISI DOKUMEN
    // ================================================

    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.revision-btn');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;

        const driverId = row.dataset.driverId;
        const name =
            row.querySelector('.driver-details strong')?.textContent.trim() ||
            'Driver';

        const reason = prompt(
            'Masukkan alasan revisi dokumen untuk ' + name + ':'
        );

        if (reason === null) return;

        if (!reason.trim()) {
            showToast('Alasan revisi harus diisi.');
            return;
        }

        button.disabled = true;
        try {
            await submitDriverDecision(driverId, 'ditolak', reason.trim());
            updateDriverStatus(row, 'revision', 'Perlu Cek Berkas');
            showToast('Permintaan revisi berhasil dikirim ke driver.');
        } catch (err) {
            showToast(err.message);
            button.disabled = false;
        }

    });


    // ================================================
    // BATCH VERIFICATION
    // ================================================

    const batchButton = document.getElementById('batchVerifyBtn');

    if (batchButton) {

        batchButton.addEventListener('click', async function () {

            const selected = getSelectedRows();

            if (selected.length === 0) {
                showToast('Pilih driver terlebih dahulu.');
                return;
            }

            if (!confirm(
                'Setujui ' + selected.length + ' pengajuan terpilih?'
            )) {
                return;
            }

            let okCount = 0;
            for (const row of selected) {
                try {
                    await submitDriverDecision(row.dataset.driverId, 'disetujui', '');
                    updateDriverStatus(row, 'approved', 'Disetujui');
                    okCount++;
                } catch (err) {
                    const name = row.querySelector('.driver-details strong')?.textContent.trim() || 'Driver';
                    showToast(name + ': ' + err.message);
                }
            }

            if (okCount > 0) {
                showToast(okCount + ' driver berhasil disetujui.');
            }
        });
    }

    // ================================================
// DETAIL DRIVER
// ================================================

document.addEventListener('click', function (event) {

    const button = event.target.closest('.review-btn');

    if (!button) return;

    const row = button.closest('tr');

    if (!row) return;

    // Ambil nomor antrean
    const queueNumber =
        row.querySelector('.queue-number')?.textContent.trim();

    if (!queueNumber) {
        showToast('ID antrean driver tidak ditemukan.');
        return;
    }

    // Arahkan ke halaman detail
    window.location.href =
        'detail-verifikasi-driver.php?id=' +
        encodeURIComponent(queueNumber);

});

    // ================================================
    // EXPORT CSV
    // ================================================

    const exportButton = document.getElementById('exportQueueBtn');

    if (exportButton) {

        exportButton.addEventListener('click', function () {

            const visibleRows = rows.filter(function (row) {

                return row.dataset.status !== 'rejected' ||
                    activeFilter === 'rejected';

            });

            const csvData = [
                [
                    'Nomor Antrean',
                    'Nama Driver',
                    'Armada',
                    'Nomor Plat',
                    'Dokumen',
                    'Skor AI OCR',
                    'Status'
                ]
            ];

            visibleRows.forEach(function (row) {

                const cells = Array.from(row.cells);

                csvData.push([
                    cells[1]?.innerText.trim() || '',
                    cells[2]?.innerText.replace(/\n/g, ' ').trim() || '',
                    cells[3]?.innerText.replace(/\n/g, ' ').trim() || '',
                    cells[3]?.innerText.trim() || '',
                    cells[4]?.innerText.replace(/\n/g, ', ').trim() || '',
                    cells[5]?.innerText.replace(/\n/g, ' ').trim() || '',
                    cells[6]?.innerText.replace(/\n/g, ' ').trim() || ''
                ]);

            });

            const csv = csvData.map(function (row) {

                return row.map(function (value) {

                    return '"' +
                        String(value).replace(/"/g, '""') +
                        '"';

                }).join(',');

            }).join('\r\n');

            const blob = new Blob(
                ['\ufeff' + csv],
                { type: 'text/csv;charset=utf-8;' }
            );

            const url = URL.createObjectURL(blob);

            const link = document.createElement('a');

            link.href = url;
            link.download = 'laporan-verifikasi-driver.csv';

            document.body.appendChild(link);

            link.click();

            link.remove();

            URL.revokeObjectURL(url);

            showToast('Laporan berhasil diekspor.');
        });
    }


    // ================================================
    // UPDATE COUNTER FILTER
    // ================================================

    function updateCounters() {

        const counts = {
            all: rows.length,
            pending: 0,
            revision: 0,
            approved: 0,
            rejected: 0
        };

        rows.forEach(function (row) {

            const status = getStatus(row);

            if (counts[status] !== undefined) {
                counts[status]++;
            }
        });

        document.querySelectorAll('.filter-tab').forEach(function (tab) {

            const filter = tab.dataset.filter || 'all';

            const number = tab.querySelector('.number');

            if (number && counts[filter] !== undefined) {
                number.textContent = counts[filter];
            }
        });
    }


    // ================================================
    // SIDEBAR MOBILE
    // ================================================

    const sidebar = document.getElementById('sidebar');

    const menuButton = document.getElementById('menuBtn');

    if (sidebar && menuButton) {

        menuButton.addEventListener('click', function () {

            sidebar.classList.toggle('open');

        });

        document.addEventListener('click', function (event) {

            if (
                window.innerWidth <= 760 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(event.target) &&
                !menuButton.contains(event.target)
            ) {

                sidebar.classList.remove('open');

            }

        });
    }


    // ================================================
    // LOGOUT
    // ================================================

    const logoutButton = document.getElementById('logoutBtn');

    if (logoutButton) {

        logoutButton.addEventListener('click', function () {

            if (confirm('Apakah kamu yakin ingin keluar?')) {

                window.location.href = 'logout.php';

            }

        });
    }


    // ================================================
    // INITIALIZATION
    // ================================================

    updateCounters();

    filterRows();

});

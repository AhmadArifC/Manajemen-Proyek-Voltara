
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");
    const menuBtn = document.getElementById("menuBtn");
    const toast = document.getElementById("toast");

    const table = document.getElementById("driverTable");
    const tbody = table?.querySelector("tbody");
    const searchInput = document.getElementById("driverSearch");
    const globalSearch = document.getElementById("globalSearch");
    const filterTabs = document.querySelectorAll(".filter-tab");
    const tableInfo = document.getElementById("tableInfo");
    const pagination = document.getElementById("pagination");

    const selectAll = document.getElementById("selectAll");

    const detailModal = document.getElementById("detailModal");
    const detailContent = document.getElementById("detailContent");
    const detailSubtitle = document.getElementById("detailSubtitle");

    let activeFilter = "all";
    let currentPage = 1;
    const perPage = 8;

    // TOAST
    function showToast(message) {
        if (!toast) return;

        toast.textContent = message;
        toast.classList.add("show");

        clearTimeout(showToast.timer);

        showToast.timer = setTimeout(() => {
            toast.classList.remove("show");
        }, 2800);
    }

    // MOBILE SIDEBAR
    menuBtn?.addEventListener("click", function () {
        sidebar?.classList.toggle("open");
    });

    document.addEventListener("click", function (event) {
        if (
            window.innerWidth <= 760 &&
            sidebar?.classList.contains("open") &&
            !sidebar.contains(event.target) &&
            !menuBtn?.contains(event.target)
        ) {
            sidebar.classList.remove("open");
        }
    });

    // DATA TABLE
    function getRows() {
        return Array.from(tbody?.querySelectorAll("tr") || []);
    }

    function getFilteredRows() {
        const keyword = (searchInput?.value || "").toLowerCase().trim();

        return getRows().filter(row => {
            const status = row.dataset.status;
            const text = row.innerText.toLowerCase();

            const matchesFilter =
                activeFilter === "all" || status === activeFilter;

            const matchesSearch =
                !keyword || text.includes(keyword);

            return matchesFilter && matchesSearch;
        });
    }

    function renderTable() {
        if (!tbody) return;

        const allRows = getRows();
        const filteredRows = getFilteredRows();

        const totalPages = Math.max(
            1,
            Math.ceil(filteredRows.length / perPage)
        );

        currentPage = Math.min(currentPage, totalPages);

        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        allRows.forEach(row => {
            row.style.display = "none";
        });

        filteredRows.slice(start, end).forEach(row => {
            row.style.display = "";
        });

        if (tableInfo) {
            if (filteredRows.length === 0) {
                tableInfo.textContent = "Tidak ada data driver ditemukan.";
            } else {
                tableInfo.textContent =
                    `Menampilkan ${start + 1}-${Math.min(end, filteredRows.length)} dari ${filteredRows.length} driver`;
            }
        }

        renderPagination(totalPages);

        if (selectAll) {
            selectAll.checked = false;
        }
    }

    // PAGINATION
    function renderPagination(totalPages) {
        if (!pagination) return;

        pagination.innerHTML = "";

        function createButton(label, page, disabled = false, active = false) {
            const button = document.createElement("button");

            button.type = "button";
            button.className = "page-btn";
            button.textContent = label;
            button.disabled = disabled;

            if (active) {
                button.classList.add("active");
            }

            button.addEventListener("click", function () {
                currentPage = page;
                renderTable();
            });

            pagination.appendChild(button);
        }

        createButton(
            "‹ Sebelumnya",
            currentPage - 1,
            currentPage === 1
        );

        for (let i = 1; i <= totalPages; i++) {
            createButton(
                i,
                i,
                false,
                i === currentPage
            );
        }

        createButton(
            "Berikutnya ›",
            currentPage + 1,
            currentPage === totalPages
        );
    }

    // SEARCH
    searchInput?.addEventListener("input", function () {
        currentPage = 1;
        renderTable();
    });

    globalSearch?.addEventListener("input", function () {
        if (searchInput) {
            searchInput.value = this.value;
            currentPage = 1;
            renderTable();
        }
    });

    // FILTER
    filterTabs.forEach(tab => {
        tab.addEventListener("click", function () {

            filterTabs.forEach(item => {
                item.classList.remove("active");
            });

            this.classList.add("active");

            activeFilter = this.dataset.filter;
            currentPage = 1;

            renderTable();
        });
    });

    // SELECT ALL
    selectAll?.addEventListener("change", function () {
        const visibleRows = getRows().filter(row => {
            return row.style.display !== "none";
        });

        visibleRows.forEach(row => {
            const checkbox = row.querySelector(".row-check");

            if (checkbox) {
                checkbox.checked = this.checked;
            }
        });
    });

    // UPDATE SELECT ALL
    tbody?.addEventListener("change", function (event) {
        if (!event.target.classList.contains("row-check")) return;

        const visibleCheckboxes = getRows()
            .filter(row => row.style.display !== "none")
            .map(row => row.querySelector(".row-check"))
            .filter(Boolean);

        if (selectAll) {
            selectAll.checked =
                visibleCheckboxes.length > 0 &&
                visibleCheckboxes.every(item => item.checked);
        }
    });

    // DETAIL MODAL
    function closeModal() {
        detailModal?.classList.remove("show");
    }

    function openDetail(row) {
        const cells = row.querySelectorAll("td");

        if (!cells.length) return;

        const driverName =
            cells[1]?.querySelector(".driver-details strong")?.textContent.trim() || "-";

        const driverID =
            cells[1]?.querySelector(".driver-id")?.textContent.trim() || "-";

        const phone =
            cells[2]?.querySelector("strong")?.textContent.trim() || "-";

        const location =
            cells[2]?.innerText.trim() || "-";

        const vehicle =
            cells[3]?.querySelector("strong")?.textContent.trim() || "-";

        const plate =
            cells[3]?.querySelector(".plate")?.textContent.trim() || "-";

        const status =
            cells[4]?.innerText.trim() || "-";

        const rating =
            cells[5]?.innerText.trim() || "-";

        detailSubtitle.textContent = driverName;

        detailContent.innerHTML = `
            <p><strong>Nama Driver:</strong> ${escapeHTML(driverName)}</p>
            <p><strong>ID Mitra:</strong> ${escapeHTML(driverID)}</p>
            <p><strong>Nomor WhatsApp:</strong> ${escapeHTML(phone)}</p>
            <p><strong>Pangkalan:</strong> ${escapeHTML(location)}</p>
            <p><strong>Armada:</strong> ${escapeHTML(vehicle)}</p>
            <p><strong>Nomor Plat:</strong> ${escapeHTML(plate)}</p>
            <p><strong>Status Operasional:</strong> ${escapeHTML(status)}</p>
            <p><strong>Rating:</strong> ${escapeHTML(rating)}</p>
        `;

        detailModal.classList.add("show");
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[char];
        });
    }

    tbody?.addEventListener("click", function (event) {

        const detailButton = event.target.closest(".detail-btn");
        const messageButton = event.target.closest(".message-btn");
        const moreButton = event.target.closest(".more-btn");

        const row = event.target.closest("tr");

        if (!row) return;

        if (detailButton) {
            openDetail(row);
        }

        if (messageButton) {
            const phone = row.querySelector(".contact-info strong")
                ?.textContent.trim();

            if (phone) {
                const cleanPhone = phone.replace(/\D/g, "");
                const whatsappNumber = cleanPhone.startsWith("0")
                    ? "62" + cleanPhone.substring(1)
                    : cleanPhone;

                window.open(
                    "https://wa.me/" + whatsappNumber,
                    "_blank",
                    "noopener"
                );
            }
        }

        if (moreButton) {
            showToast("Menu tambahan driver belum dikonfigurasi.");
        }
    });

    document.querySelectorAll(".modal-close").forEach(button => {
        button.addEventListener("click", closeModal);
    });

    detailModal?.addEventListener("click", function (event) {
        if (event.target === detailModal) {
            closeModal();
        }
    });

    // EXPORT CSV
    document.getElementById("exportBtn")?.addEventListener("click", function () {

        const rows = getFilteredRows();

        if (!rows.length) {
            showToast("Tidak ada data untuk diekspor.");
            return;
        }

        const header = [
            "Nama Driver",
            "ID Mitra",
            "Nomor WhatsApp",
            "Pangkalan",
            "Armada",
            "Plat Nomor",
            "Status",
            "Rating",
            "Total Trip"
        ];

        const csvRows = [header];

        rows.forEach(row => {
            const cells = row.querySelectorAll("td");

            csvRows.push([
                cells[1]?.querySelector(".driver-details strong")?.textContent.trim(),
                cells[1]?.querySelector(".driver-id")?.textContent.trim(),
                cells[2]?.querySelector("strong")?.textContent.trim(),
                cells[2]?.innerText.trim(),
                cells[3]?.querySelector("strong")?.textContent.trim(),
                cells[3]?.querySelector(".plate")?.textContent.trim(),
                cells[4]?.innerText.trim(),
                cells[5]?.innerText.trim()
            ]);
        });

        const csv = "\uFEFF" + csvRows.map(row =>
            row.map(value => {
                const safe = String(value ?? "").replace(/"/g, '""');
                return `"${safe}"`;
            }).join(",")
        ).join("\n");

        const blob = new Blob([csv], {
            type: "text/csv;charset=utf-8;"
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");

        link.href = url;
        link.download = "daftar-driver-volt ara.csv".replace(" ", "");

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast("Laporan CSV berhasil dibuat.");
    });

    // ADD DRIVER
    document.getElementById("addDriverBtn")?.addEventListener("click", function () {
        window.location.href = "tambah-driver.php";
    });

    // LOGOUT
    document.getElementById("logoutBtn")?.addEventListener("click", function () {

        const confirmLogout = confirm(
            "Apakah kamu yakin ingin keluar dari sistem VOLTARA?"
        );

        if (confirmLogout) {
            window.location.href = "logout.php";
        }
    });

    // INITIALIZE
    renderTable();

});

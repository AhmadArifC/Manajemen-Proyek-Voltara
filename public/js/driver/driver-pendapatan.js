(function () {
  function initializeDriverIncome() {
    const filterButtons = document.querySelectorAll(".dp-filter-tabs button");

    const searchInput = document.getElementById("dpTransactionSearch");

    const transactionRows = document.querySelectorAll(".dp-transaction-row");

    const noResults = document.getElementById("dpNoResults");

    const periodButtons = document.querySelectorAll(".dp-period-tabs button");

    const chartColumns = document.querySelectorAll(".dp-chart-column");

    const printButton = document.getElementById("dpPrintButton");

    const toast = document.getElementById("dpToast");

    let activeFilter = "all";
    let searchQuery = "";

    // =====================================
    // TOAST
    // =====================================

    let toastTimeout;

    function showToast(message) {
      if (!toast) return;

      toast.textContent = message;
      toast.classList.add("show");

      clearTimeout(toastTimeout);

      toastTimeout = setTimeout(function () {
        toast.classList.remove("show");
      }, 2500);
    }

    // =====================================
    // FILTER TRANSAKSI
    // =====================================

    function filterTransactions() {
      let visibleCount = 0;

      transactionRows.forEach(function (row) {
        const category = row.dataset.category || "";
        const searchText = row.dataset.search || "";

        const matchesFilter =
          activeFilter === "all" || category === activeFilter;

        const matchesSearch = searchText.includes(searchQuery);

        const visible = matchesFilter && matchesSearch;

        row.style.display = visible ? "" : "none";

        if (visible) {
          visibleCount++;
        }
      });

      if (noResults) {
        noResults.hidden = visibleCount !== 0;
      }
    }

    filterButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        filterButtons.forEach(function (item) {
          item.classList.remove("active");
        });

        button.classList.add("active");

        activeFilter = button.dataset.filter || "all";

        filterTransactions();
      });
    });

    // =====================================
    // PENCARIAN TRANSAKSI
    // =====================================

    if (searchInput) {
      searchInput.addEventListener("input", function () {
        searchQuery = searchInput.value.trim().toLowerCase();

        filterTransactions();
      });
    }

    // =====================================
    // PERIODE LAPORAN
    // =====================================

    periodButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        periodButtons.forEach(function (item) {
          item.classList.remove("active");
        });

        button.classList.add("active");

        const period = button.dataset.period;

        if (period === "today") {
          showToast("Menampilkan laporan hari ini.");
        } else if (period === "week") {
          showToast("Menampilkan laporan minggu ini.");
        } else if (period === "month") {
          showToast("Menampilkan laporan bulan ini.");
        }
      });
    });

    // =====================================
    // GRAFIK PENDAPATAN
    // =====================================

    chartColumns.forEach(function (column) {
      column.addEventListener("click", function () {
        const amount = Number(column.dataset.amount || 0);
        const day = column.dataset.day || "";

        const formattedAmount = new Intl.NumberFormat("id-ID").format(amount);

        showToast(day + ": Rp " + formattedAmount);
      });
    });

    // =====================================
    // CETAK / SIMPAN PDF
    // =====================================

    if (printButton) {
      printButton.addEventListener("click", function () {
        window.print();
      });
    }

    // =====================================
    // INISIALISASI
    // =====================================

    filterTransactions();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverIncome);
  } else {
    initializeDriverIncome();
  }
})();

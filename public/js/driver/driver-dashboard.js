(function () {
  function initializeDriverDashboard() {
    const sidebar = document.getElementById("ddSidebar");
    const toast = document.getElementById("ddToast");
    const offerList = document.querySelector(".dd-offer-list");
    const emptyOrders = document.getElementById("ddEmptyOrders");

    let toastTimer = null;

    // NOTIFIKASI
    function showToast(message) {
      if (!toast) return;

      toast.textContent = message;
      toast.classList.add("show");

      clearTimeout(toastTimer);

      toastTimer = setTimeout(function () {
        toast.classList.remove("show");
      }, 2800);
    }

    // Status online dibaca dari driver-header.js
    function isDriverOnline() {
      return window.voltaraDriver ? window.voltaraDriver.isOnline() : true;
    }

    // LINK SIDEBAR
    document.querySelectorAll(".dd-side-link").forEach(function (link) {
      link.addEventListener("click", function () {
        document.querySelectorAll(".dd-side-link").forEach(function (item) {
          item.classList.remove("active");
        });

        link.classList.add("active");

        if (sidebar) {
          sidebar.classList.remove("show");
        }
      });
    });

    // AKSI TAWARAN PENUMPANG
    if (offerList) {
      offerList.addEventListener("click", function (event) {
        const button = event.target.closest("button[data-action]");

        if (!button) return;

        const card = button.closest(".dd-offer-card");

        if (!card) return;

        const passengerName =
          card
            .querySelector(".dd-passenger-info > strong")
            ?.textContent.trim() || "Penumpang";

        const action = button.dataset.action;

        if (action === "accept") {
          if (!isDriverOnline()) {
            showToast("Aktifkan status Online terlebih dahulu.");
            return;
          }

          showToast(
            "Order " +
              passengerName +
              " diterima. Ini masih simulasi tampilan.",
          );

          card.remove();
        }

        if (action === "counter") {
          if (!isDriverOnline()) {
            showToast("Aktifkan status Online terlebih dahulu.");
            return;
          }

          const counter = Number(button.dataset.counter || 0);
          const formatted = new Intl.NumberFormat("id-ID").format(counter);

          showToast(
            "Tawaran Rp" +
              formatted +
              " untuk " +
              passengerName +
              " disiapkan. Pengiriman tawaran belum terhubung ke sistem.",
          );
        }

        if (action === "skip") {
          showToast("Order " + passengerName + " diabaikan.");
          card.remove();
        }

        // CEK APAKAH ORDER MASIH ADA
        if (offerList.querySelectorAll(".dd-offer-card").length === 0) {
          if (emptyOrders) {
            emptyOrders.hidden = false;
          }
        }
      });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverDashboard);
  } else {
    initializeDriverDashboard();
  }
})();

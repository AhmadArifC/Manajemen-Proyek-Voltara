(function () {
  function initializeDriverDashboard() {
    const onlineSwitch = document.getElementById("ddOnlineSwitch");
    const onlineText = document.getElementById("ddOnlineText");
    const radarStatus = document.querySelector(".dd-radar-status");
    const radarTitle = document.getElementById("ddRadarTitle");
    const radarOnline = document.getElementById("ddRadarOnline");

    const sidebar = document.getElementById("ddSidebar");
    const mobileMenu = document.getElementById("ddMobileMenu");

    const toast = document.getElementById("ddToast");
    const offerList = document.querySelector(".dd-offer-list");
    const emptyOrders = document.getElementById("ddEmptyOrders");

    let isOnline = true;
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

    // STATUS ONLINE / OFFLINE
    function updateStatus() {
      onlineSwitch.classList.toggle("is-on", isOnline);

      onlineSwitch.setAttribute("aria-pressed", isOnline ? "true" : "false");

      onlineText.textContent = isOnline ? "ONLINE" : "OFFLINE";

      if (radarTitle) {
        radarTitle.textContent = isOnline
          ? "Siap Menerima Order"
          : "Tidak Menerima Order";
      }

      if (radarOnline) {
        radarOnline.textContent = isOnline ? "◉ ONLINE" : "○ OFFLINE";
      }

      if (radarStatus) {
        radarStatus.classList.toggle("is-offline", !isOnline);
      }

      showToast(
        isOnline
          ? "Status Online aktif. Siap menerima order."
          : "Status Offline aktif. Order baru tidak diterima.",
      );
    }

    if (onlineSwitch) {
      onlineSwitch.addEventListener("click", function () {
        isOnline = !isOnline;
        updateStatus();
      });
    }

    // MENU MOBILE
    if (mobileMenu && sidebar) {
      mobileMenu.addEventListener("click", function () {
        sidebar.classList.toggle("show");
      });
    }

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
          if (!isOnline) {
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
          if (!isOnline) {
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

    // NOTIFIKASI HEADER
    const notificationButton = document.getElementById("ddNotification");

    if (notificationButton) {
      notificationButton.addEventListener("click", function () {
        showToast("Belum ada notifikasi baru.");
      });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverDashboard);
  } else {
    initializeDriverDashboard();
  }
})();

(function () {
  function initializeDriverHeader() {
    // ELEMEN HEADER
    const mobileMenu = document.getElementById("ddMobileMenu");
    const onlineSwitch = document.getElementById("ddOnlineSwitch");
    const onlineText = document.getElementById("ddOnlineText");
    const notificationButton = document.getElementById("ddNotification");

    // ELEMEN SIDEBAR (ID sama di semua halaman driver)
    const sidebar = document.getElementById("ddSidebar");

    // ELEMEN OPSIONAL (hanya ada di dashboard)
    const radarStatus = document.querySelector(".dd-radar-status");
    const radarTitle = document.getElementById("ddRadarTitle");
    const radarOnline = document.getElementById("ddRadarOnline");

    let isOnline = localStorage.getItem("voltaraDriverOnline") !== "false";
    let toastTimer = null;

    // TOAST (pakai toast yang ada di halaman; kalau tidak ada, buat sendiri)
    function getToast() {
      let toast =
        document.getElementById("ddToast") ||
        document.getElementById("dbToast") ||
        document.getElementById("dpToast") ||
        document.getElementById("dhToast");

      if (!toast) {
        toast = document.createElement("div");
        toast.id = "dhToast";
        toast.className = "dd-toast";
        toast.setAttribute("role", "status");
        document.body.appendChild(toast);
      }

      return toast;
    }

    function showToast(message) {
      const toast = getToast();

      toast.textContent = message;
      toast.classList.add("show");

      clearTimeout(toastTimer);

      toastTimer = setTimeout(function () {
        toast.classList.remove("show");
      }, 2800);
    }

    // STATUS ONLINE / OFFLINE
    function renderStatus() {
      if (onlineSwitch) {
        onlineSwitch.classList.toggle("is-on", isOnline);
        onlineSwitch.setAttribute("aria-pressed", isOnline ? "true" : "false");
      }

      if (onlineText) {
        onlineText.textContent = isOnline ? "ONLINE" : "OFFLINE";
      }

      if (radarTitle) {
        radarTitle.textContent = isOnline
          ? "Siap Menerima Order"
          : "Tidak Menerima Order";
      }

      if (radarOnline) {
        radarOnline.innerHTML = isOnline
          ? '<i class="status-dot"></i> ONLINE'
          : '<i class="status-dot"></i> OFFLINE';
      }

      if (radarStatus) {
        radarStatus.classList.toggle("is-offline", !isOnline);
      }
    }

    function setOnline(value) {
      isOnline = value;

      try {
        localStorage.setItem("voltaraDriverOnline", String(isOnline));
      } catch (error) {
        // localStorage tidak tersedia, abaikan
      }

      renderStatus();

      showToast(
        isOnline
          ? "Status Online aktif. Siap menerima order."
          : "Status Offline aktif. Order baru tidak diterima.",
      );
    }

    // Tampilkan status awal tanpa toast
    renderStatus();

    // Beri tahu skrip halaman (mis. dashboard) tentang status saat ini
    window.voltaraDriver = {
      isOnline: function () {
        return isOnline;
      },
    };

    if (onlineSwitch) {
      onlineSwitch.addEventListener("click", function () {
        setOnline(!isOnline);
      });
    }

    // HAMBURGER / SIDEBAR MOBILE
    if (mobileMenu && sidebar) {
      mobileMenu.addEventListener("click", function (event) {
        event.stopPropagation();
        sidebar.classList.toggle("show");
      });

      // Tutup saat klik di luar sidebar
      document.addEventListener("click", function (event) {
        if (
          sidebar.classList.contains("show") &&
          !sidebar.contains(event.target) &&
          !mobileMenu.contains(event.target)
        ) {
          sidebar.classList.remove("show");
        }
      });

      // Tutup saat memilih menu
      sidebar.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
          sidebar.classList.remove("show");
        });
      });

      // Tutup dengan tombol Escape
      document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
          sidebar.classList.remove("show");
        }
      });

      // Reset saat layar kembali lebar
      window.addEventListener("resize", function () {
        if (window.innerWidth > 900) {
          sidebar.classList.remove("show");
        }
      });
    }

    // NOTIFIKASI
    if (notificationButton) {
      notificationButton.addEventListener("click", function () {
        showToast("Belum ada notifikasi baru.");
      });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverHeader);
  } else {
    initializeDriverHeader();
  }
})();

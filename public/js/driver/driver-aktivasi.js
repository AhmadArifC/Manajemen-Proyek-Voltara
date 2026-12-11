(function () {
  function initializeDriverActivation() {
    // ANIMASI IKON LANGKAH 3
    const activeIcon = document.querySelector(
      ".activation-progress-step.active .activation-step-icon",
    );

    if (activeIcon) {
      activeIcon.animate(
        [
          { transform: "rotate(0deg)" },
          { transform: "rotate(180deg)" },
          { transform: "rotate(360deg)" },
        ],
        {
          duration: 1800,
          iterations: Infinity,
        },
      );
    }

    // AMBIL ELEMEN HALAMAN
    const successMessage = document.getElementById("activationSuccessMessage");
    const waitingButton = document.getElementById("waitingButton");
    const enterDriverButton = document.getElementById("enterDriverButton");

    if (!successMessage || !waitingButton || !enterDriverButton) {
      return;
    }

    // Jika sudah disetujui saat halaman dimuat, tidak perlu polling
    if (!enterDriverButton.hidden) {
      return;
    }

    // Cek berkala ke backend apakah admin sudah menyetujui akun driver
    const API = (window.VOLTARA_BASE || "") + "/api/index.php";

    async function checkApprovalStatus() {
      try {
        const res = await fetch(API + "?r=driver/status");
        const json = await res.json();
        if (json.ok && json.data && json.data.driver && json.data.driver.status_verifikasi === "disetujui") {
          successMessage.hidden = false;
          waitingButton.hidden = true;
          enterDriverButton.hidden = false;
          return true;
        }
      } catch (e) {
        // Abaikan error jaringan sementara
      }
      return false;
    }

    const poll = setInterval(async function () {
      const done = await checkApprovalStatus();
      if (done) {
        clearInterval(poll);
      }
    }, 5000);
  }

  // PASTIKAN SCRIPT TETAP BERJALAN
  // BAIK SEBELUM MAUPUN SESUDAH DOMCONTENTLOADED
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverActivation);
  } else {
    initializeDriverActivation();
  }
})();

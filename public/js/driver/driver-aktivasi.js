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

    // PASTIKAN ELEMEN DITEMUKAN
    if (!successMessage || !waitingButton || !enterDriverButton) {
      console.error(
        "Elemen aktivasi driver tidak ditemukan. Periksa ID pada PHP.",
      );
      return;
    }

    // KONDISI AWAL
    successMessage.hidden = true;
    waitingButton.hidden = false;
    enterDriverButton.hidden = true;

    // SIMULASI PROSES SELAMA 3 DETIK
    setTimeout(function () {
      // TAMPILKAN NOTIFIKASI SELAMAT
      successMessage.hidden = false;

      // HILANGKAN TOMBOL LOADING
      waitingButton.hidden = true;

      // TAMPILKAN TOMBOL MASUK DRIVER
      enterDriverButton.hidden = false;
    }, 3000);
  }

  // PASTIKAN SCRIPT TETAP BERJALAN
  // BAIK SEBELUM MAUPUN SESUDAH DOMCONTENTLOADED
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverActivation);
  } else {
    initializeDriverActivation();
  }
})();

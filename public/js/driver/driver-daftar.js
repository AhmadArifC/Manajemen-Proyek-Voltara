document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("driverRegisterForm");
  const phoneInput = document.getElementById("driverPhone");
  const nameInput = document.getElementById("driverName");
  const cityInput = document.getElementById("driverCity");

  const methodOptions = document.querySelectorAll(".otp-method-option");
  const methodRadios = document.querySelectorAll('input[name="otp_method"]');

  // FORMAT NOMOR HP
  if (phoneInput) {
    phoneInput.addEventListener("input", function () {
      let number = this.value.replace(/\D/g, "");

      // Hilangkan angka 0 di depan karena kode negara sudah +62
      if (number.startsWith("0")) {
        number = number.substring(1);
      }

      // Maksimal 13 digit nomor lokal
      number = number.substring(0, 13);

      this.value = number;
    });
  }

  // PILIHAN WHATSAPP / SMS
  function updateMethodSelection() {
    methodOptions.forEach((option) => {
      const radio = option.querySelector('input[type="radio"]');

      option.classList.toggle("selected", radio && radio.checked);
    });
  }

  methodRadios.forEach((radio) => {
    radio.addEventListener("change", updateMethodSelection);
  });

  methodOptions.forEach((option) => {
    option.addEventListener("click", function () {
      const radio = this.querySelector('input[type="radio"]');

      if (radio) {
        radio.checked = true;
        updateMethodSelection();
      }
    });
  });

  updateMethodSelection();

  // VALIDASI FORM
  if (form) {
    form.addEventListener("submit", function (event) {
      const name = nameInput.value.trim();
      const city = cityInput.value.trim();
      const phone = phoneInput.value.replace(/\D/g, "");

      if (name === "") {
        event.preventDefault();
        alert("Nama lengkap wajib diisi.");
        nameInput.focus();
        return;
      }

      if (city === "") {
        event.preventDefault();
        alert("Silakan pilih kota operasional.");
        cityInput.focus();
        return;
      }

      if (phone.length < 9) {
        event.preventDefault();
        alert("Nomor HP belum lengkap. Periksa kembali nomor kamu.");
        phoneInput.focus();
        return;
      }

      const selectedMethod = document.querySelector(
        'input[name="otp_method"]:checked',
      );

      if (!selectedMethod) {
        event.preventDefault();
        alert("Silakan pilih metode pengiriman OTP.");
        return;
      }
    });
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const inputs = document.querySelectorAll(".otp-digit");
  const hiddenCode = document.getElementById("otpCode");
  const status = document.getElementById("otpStatus");
  const form = document.querySelector(".otp-form");

  function updateOtp() {
    const code = Array.from(inputs)
      .map((input) => input.value)
      .join("");

    hiddenCode.value = code;

    const complete = code.length === 4;

    status.classList.toggle("complete", complete);

    return complete;
  }

  // Input OTP otomatis berpindah
  inputs.forEach((input, index) => {
    input.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "").slice(0, 1);

      if (this.value && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }

      updateOtp();
    });

    // Kembali ke kotak sebelumnya dengan Backspace
    input.addEventListener("keydown", function (event) {
      if (event.key === "Backspace" && !this.value && index > 0) {
        inputs[index - 1].focus();
      }
    });

    // Mendukung paste kode OTP
    input.addEventListener("paste", function (event) {
      event.preventDefault();

      const pasted = (event.clipboardData || window.clipboardData)
        .getData("text")
        .replace(/\D/g, "")
        .slice(0, 4);

      pasted.split("").forEach((digit, i) => {
        inputs[i].value = digit;
      });

      const nextEmpty = Array.from(inputs).find((input) => !input.value);

      if (nextEmpty) {
        nextEmpty.focus();
      } else {
        inputs[3].focus();
      }

      updateOtp();
    });
  });

  // Countdown kirim ulang OTP
  let seconds = 48;

  const countdown = document.getElementById("countdown");
  const resendButton = document.getElementById("resendOtp");

  const timer = setInterval(function () {
    seconds--;

    const minute = String(Math.floor(seconds / 60)).padStart(2, "0");
    const second = String(seconds % 60).padStart(2, "0");

    countdown.textContent = minute + ":" + second;

    if (seconds <= 0) {
      clearInterval(timer);
      countdown.textContent = "00:00";
      resendButton.disabled = false;
    }
  }, 1000);

  // Kirim ulang OTP
  resendButton.addEventListener("click", function () {
    alert("Fitur kirim ulang OTP perlu dihubungkan ke backend.");
  });

  // Pengiriman OTP melalui SMS
  document.getElementById("smsFallback").addEventListener("click", function () {
    alert("Fitur pengiriman SMS perlu dihubungkan ke backend.");
  });

  // Validasi sebelum submit
  form.addEventListener("submit", function (event) {
    if (!updateOtp()) {
      event.preventDefault();
      alert("Masukkan 4 digit kode OTP terlebih dahulu.");
    }
  });
});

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
  const API = (window.VOLTARA_BASE || "") + "/api/index.php";
  const countdown = document.getElementById("countdown");
  const resendButton = document.getElementById("resendOtp");
  let timer = null;

  function startCountdown(total) {
    let seconds = total;
    clearInterval(timer);
    resendButton.disabled = true;
    render();

    timer = setInterval(function () {
      seconds--;
      render();
      if (seconds <= 0) {
        clearInterval(timer);
        resendButton.disabled = false;
      }
    }, 1000);

    function render() {
      const m = String(Math.floor(Math.max(0, seconds) / 60)).padStart(2, "0");
      const s = String(Math.max(0, seconds) % 60).padStart(2, "0");
      countdown.textContent = m + ":" + s;
    }
  }

  async function resendOtp(method) {
    try {
      const response = await fetch(API + "?r=auth/resend-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ otp_method: method }),
      });
      const json = await response.json();
      if (!json.ok) throw new Error(json.message);
      startCountdown(json.data.cooldown);
    } catch (error) {
      alert(error.message);
    }
  }

  startCountdown(48);
  resendButton.addEventListener("click", function () { resendOtp("whatsapp"); });
  document.getElementById("smsFallback").addEventListener("click", function () { resendOtp("sms"); });

  // Validasi sebelum submit
  form.addEventListener("submit", function (event) {
    if (!updateOtp()) {
      event.preventDefault();
      alert("Masukkan 4 digit kode OTP terlebih dahulu.");
    }
  });
});

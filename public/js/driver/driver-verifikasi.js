document.addEventListener("DOMContentLoaded", function () {
  const inputs = Array.from(document.querySelectorAll(".otp-digit"));
  const hiddenCode = document.getElementById("otpCode");
  const status = document.getElementById("otpStatus");
  const form = document.getElementById("driverOtpForm");

  const countdown = document.getElementById("countdown");
  const resendButton = document.getElementById("resendOtp");
  const smsFallback = document.getElementById("smsFallback");
  const otpMethod = document.getElementById("otpMethod");

  if (!inputs.length || !hiddenCode || !form) return;

  // UPDATE KODE OTP
  function updateOtp() {
    const code = inputs.map((input) => input.value).join("");

    hiddenCode.value = code;

    const complete = code.length === 4;

    if (status) {
      status.classList.toggle("complete", complete);
    }

    return complete;
  }

  // INPUT OTP OTOMATIS BERPINDAH
  inputs.forEach((input, index) => {
    input.addEventListener("input", function () {
      // Hanya menerima angka
      this.value = this.value.replace(/\D/g, "").slice(-1);

      // Otomatis pindah ke kotak berikutnya
      if (this.value && index < inputs.length - 1) {
        inputs[index + 1].focus();
        inputs[index + 1].select();
      }

      updateOtp();
    });

    // BACKSPACE
    input.addEventListener("keydown", function (event) {
      if (event.key === "Backspace") {
        if (this.value) {
          this.value = "";
          updateOtp();
        } else if (index > 0) {
          inputs[index - 1].focus();
          inputs[index - 1].value = "";
          updateOtp();
        }

        event.preventDefault();
      }

      // PANAH KIRI
      if (event.key === "ArrowLeft" && index > 0) {
        inputs[index - 1].focus();
      }

      // PANAH KANAN
      if (event.key === "ArrowRight" && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }
    });

    // PASTE 4 DIGIT OTP
    input.addEventListener("paste", function (event) {
      event.preventDefault();

      const pasted = (event.clipboardData || window.clipboardData)
        .getData("text")
        .replace(/\D/g, "")
        .slice(0, 4);

      pasted.split("").forEach((digit, i) => {
        if (inputs[i]) {
          inputs[i].value = digit;
        }
      });

      const nextEmpty = inputs.find((input) => !input.value);

      if (nextEmpty) {
        nextEmpty.focus();
      } else {
        inputs[inputs.length - 1].focus();
      }

      updateOtp();
    });
  });

  // COUNTDOWN KIRIM ULANG OTP
  let timer = null;

  function startCountdown(total) {
    if (!countdown || !resendButton) return;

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
      const minutes = String(Math.floor(Math.max(0, seconds) / 60)).padStart(
        2,
        "0",
      );

      const remainingSeconds = String(Math.max(0, seconds) % 60).padStart(
        2,
        "0",
      );

      countdown.textContent = minutes + ":" + remainingSeconds;
    }
  }

  // MULAI COUNTDOWN
  const API = (window.VOLTARA_BASE || "") + "/api/index.php";

  async function resendOtp(method) {
    try {
      const response = await fetch(API + "?r=auth/resend-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ otp_method: method }),
      });
      const json = await response.json();
      if (!json.ok) throw new Error(json.message);
      startCountdown(json.data.cooldown || 48);
    } catch (error) {
      alert(error.message || "Gagal mengirim ulang OTP.");
    }
  }

  if (countdown && resendButton) {
    startCountdown(48);

    resendButton.addEventListener("click", function () {
      resendOtp(otpMethod ? otpMethod.value : "whatsapp");
    });
  }

  // PILIH SMS
  if (smsFallback && otpMethod) {
    smsFallback.addEventListener("click", function () {
      otpMethod.value = "sms";
      resendOtp("sms");
      this.textContent = "Metode pengiriman dipilih: SMS";
    });
  }

  // VALIDASI SEBELUM SUBMIT
  form.addEventListener("submit", function (event) {
    if (!updateOtp()) {
      event.preventDefault();
      alert("Masukkan 4 digit kode OTP terlebih dahulu.");

      const firstEmpty = inputs.find((input) => !input.value);

      if (firstEmpty) {
        firstEmpty.focus();
      }
    }
  });

  // Fokus otomatis ke kotak pertama
  inputs[0].focus();
});

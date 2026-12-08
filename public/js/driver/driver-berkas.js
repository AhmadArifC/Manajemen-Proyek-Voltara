document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("driverDocumentForm");

  if (!form) return;

  // TAMPILKAN NAMA FILE SETELAH DIPILIH
  const fileInputs = [
    {
      input: "ktpFile",
      label: "ktpFileName",
      defaultText: "Klik untuk Unggah Foto KTP",
    },
    {
      input: "simFile",
      label: "simFileName",
      defaultText: "Klik untuk Unggah atau Tarik Berkas SIM",
    },
    {
      input: "stnkFile",
      label: "stnkFileName",
      defaultText: "Unggah Foto STNK Sisi Lembar Pajak Aktif",
    },
    {
      input: "photoFile",
      label: "photoFileName",
      defaultText: "Pilih / Ambil Foto",
    },
    {
      input: "skckFile",
      label: "skckFileName",
      defaultText: "Unggah Lembar SKCK",
    },
  ];

  fileInputs.forEach((item) => {
    const input = document.getElementById(item.input);
    const label = document.getElementById(item.label);

    if (!input || !label) return;

    input.addEventListener("change", function () {
      const file = this.files[0];

      if (!file) {
        label.textContent = item.defaultText;
        return;
      }

      if (file.size > 10 * 1024 * 1024) {
        alert("Ukuran file maksimal 10 MB.");
        this.value = "";
        label.textContent = item.defaultText;
        return;
      }

      const allowedExtensions = ["jpg", "jpeg", "png", "pdf"];
      const extension = file.name.split(".").pop().toLowerCase();

      if (!allowedExtensions.includes(extension)) {
        alert("Format file harus JPG, PNG, atau PDF.");
        this.value = "";
        label.textContent = item.defaultText;
        return;
      }

      label.textContent = file.name;
    });
  });

  // NIK HANYA ANGKA, MAKSIMAL 16 DIGIT
  const nikInput = document.getElementById("nik");

  if (nikInput) {
    nikInput.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "").slice(0, 16);
    });
  }

  // NOMOR PLAT OTOMATIS HURUF BESAR
  const plateInput = document.getElementById("plateNumber");

  if (plateInput) {
    plateInput.addEventListener("input", function () {
      this.value = this.value.toUpperCase();
    });
  }

  // VALIDASI SIM MINIMAL 3 BULAN KE DEPAN
  const simExpiry = document.getElementById("simExpiry");

  if (simExpiry) {
    const minDate = new Date();
    minDate.setMonth(minDate.getMonth() + 3);

    const year = minDate.getFullYear();
    const month = String(minDate.getMonth() + 1).padStart(2, "0");
    const day = String(minDate.getDate()).padStart(2, "0");

    simExpiry.min = `${year}-${month}-${day}`;
  }

  // VALIDASI SEBELUM FORM DIKIRIM
  form.addEventListener("submit", function (event) {
    const nik = nikInput.value.trim();
    const expiry = simExpiry.value;

    if (!/^\d{16}$/.test(nik)) {
      event.preventDefault();
      alert("NIK harus terdiri dari 16 digit angka.");
      nikInput.focus();
      return;
    }

    if (expiry) {
      const expiryDate = new Date(expiry + "T00:00:00");
      const minDate = new Date();

      minDate.setHours(0, 0, 0, 0);
      minDate.setMonth(minDate.getMonth() + 3);

      if (expiryDate < minDate) {
        event.preventDefault();
        alert("Masa berlaku SIM harus minimal 3 bulan ke depan.");
        simExpiry.focus();
        return;
      }
    }
  });
});

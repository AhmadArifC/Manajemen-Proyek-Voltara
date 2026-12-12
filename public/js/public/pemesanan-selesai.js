/*
 * public/js/public/pemesanan-selesai.js
 * Struk perjalanan dari database (window.VOLTARA_RECEIPT diisi oleh pemesanan-selesai.php)
 * dan pengiriman ulasan lewat API review/create.
 */
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const receipt = window.VOLTARA_RECEIPT;
  const recent = window.VOLTARA_RECENT || [];
  if (!receipt) return;

  function formatRupiah(value) {
    return "Rp" + (Number(value) || 0).toLocaleString("id-ID");
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el && value !== undefined && value !== null && String(value).trim() !== "") {
      el.textContent = value;
    }
  }

  // ---------- Struk ----------
  // Alamat dari Nominatim panjang. Bagian sebelum koma pertama dipakai sebagai judul.
  const pickupTitle = String(receipt.pickup).split(",")[0];
  const destTitle = String(receipt.dest).split(",")[0];

  setText("receiptNumber", receipt.receiptNumber);
  setText("receiptPickupTimeBadge", receipt.pickupTime);
  setText("receiptDateTime", receipt.dateLabel + " • " + receipt.finishTime);
  setText("receiptVehicleName", receipt.vehicle);
  setText("receiptPlateNumber", receipt.plate);
  setText("receiptPickupLabel", "TITIK JEMPUT (" + receipt.pickupTime + ")");
  setText("receiptPickupTitle", pickupTitle);
  setText("receiptPickupAddress", receipt.pickup);
  setText("receiptDestLabel", "TITIK ANTAR (" + receipt.finishTime + ")");
  setText("receiptDestTitle", destTitle);
  setText("receiptDestAddress", receipt.dest);
  setText("receiptDistance", receipt.distance);
  setText("receiptDuration", receipt.duration);
  setText("receiptDriverName", receipt.driverName);
  setText("receiptNegotiatedFare", formatRupiah(receipt.price));
  setText("receiptFinalTotal", formatRupiah(receipt.price));
  setText(
    "receiptCashNote",
    receipt.method === "Tunai"
      ? "Dibayarkan langsung ke " + receipt.driverName + " di lokasi"
      : "Dibayar via " + receipt.method + " langsung ke " + receipt.driverName,
  );

  // ---------- Riwayat terkini ----------
  const historyListEl = document.getElementById("recentHistoryList");
  if (historyListEl) {
    historyListEl.innerHTML = "";

    recent.forEach(function (item) {
      const card = document.createElement("div");
      card.className = "history-item-card" + (item.current ? " is-current" : "");

      const icon = document.createElement("div");
      icon.className = "history-item-icon";
      icon.setAttribute("aria-hidden", "true");
      const i = document.createElement("i");
      i.className = "fa-solid " + (item.current ? "fa-car" : "fa-car-side");
      icon.appendChild(i);

      const info = document.createElement("div");
      info.className = "history-item-info";
      const route = document.createElement("strong");
      route.textContent = item.route;
      const meta = document.createElement("p");
      meta.textContent = item.meta;
      const status = document.createElement("span");
      status.className = "history-status-text";
      status.textContent = item.status;
      info.appendChild(route);
      info.appendChild(meta);
      info.appendChild(status);

      const price = document.createElement("strong");
      price.className = "history-item-price";
      price.textContent = item.price;

      card.appendChild(icon);
      card.appendChild(info);
      card.appendChild(price);
      historyListEl.appendChild(card);
    });
  }

  // ---------- Tombol struk ----------
  const downloadPdfBtn = document.getElementById("downloadPdfBtn");
  if (downloadPdfBtn) {
    downloadPdfBtn.addEventListener("click", function () {
      window.print();
    });
  }

  const sendEmailBtn = document.getElementById("sendEmailBtn");
  if (sendEmailBtn) {
    sendEmailBtn.addEventListener("click", function () {
      // Pengiriman email belum dibuat di backend, jadi jangan berpura-pura terkirim.
      alert("Fitur kirim struk lewat email belum tersedia. Gunakan tombol Unduh PDF.");
    });
  }

  // ---------- Ulasan (review/create) ----------
  const stars = Array.from(document.querySelectorAll(".review-star"));
  const submit = document.getElementById("reviewSubmit");
  const comment = document.getElementById("reviewComment");
  const message = document.getElementById("reviewMessage");
  if (!stars.length || !submit) return;

  let rating = 0;

  function paintStars(value) {
    stars.forEach(function (star) {
      star.classList.toggle("active", Number(star.dataset.value) <= value);
    });
  }

  stars.forEach(function (star) {
    star.addEventListener("click", function () {
      rating = Number(star.dataset.value);
      paintStars(rating);
      submit.disabled = false;
    });
  });

  submit.addEventListener("click", async function () {
    if (rating < 1) return;
    submit.disabled = true;
    message.textContent = "Mengirim ulasan...";

    try {
      const response = await fetch((window.VOLTARA_BASE || "") + "/api/index.php?r=review/create", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "same-origin",
        body: JSON.stringify({
          id_pesanan: receipt.id_pesanan,
          rating: rating,
          komentar: comment ? comment.value.trim() : "",
        }),
      });
      const json = await response.json();

      if (!json.ok) {
        message.textContent = json.message || "Ulasan gagal dikirim.";
        // 409 = sudah pernah mengulas, tombol tidak perlu aktif lagi
        submit.disabled = response.status === 409;
        return;
      }

      message.textContent = json.data.message || "Terima kasih atas ulasanmu.";
      stars.forEach(function (star) { star.disabled = true; });
      if (comment) comment.disabled = true;
    } catch (error) {
      message.textContent = "Koneksi bermasalah. Coba kirim lagi.";
      submit.disabled = false;
    }
  });
});
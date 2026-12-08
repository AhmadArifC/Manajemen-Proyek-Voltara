document.addEventListener("DOMContentLoaded", function () {
  function formatRupiah(value) {
    const num = Number(value) || 0;
    return "Rp" + num.toLocaleString("id-ID");
  }

  function escapeHtml(text) {
    return String(text || "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  // Ambil data orderan aktif dari sessionStorage / localStorage
  let activeOrder = null;
  try {
    const raw =
      sessionStorage.getItem("voltara_completed_order") ||
      localStorage.getItem("voltara_completed_order");
    if (raw) {
      activeOrder = JSON.parse(raw);
    }
  } catch (err) {
    activeOrder = null;
  }

  const defaultOrder = {
    receiptNumber: "VOL-20251113-882",
    dateLabel: "13 Nov 2025",
    pickupTime: "10:30 WIB",
    finishTime: "11:45 WIB",
    vehicle: "Toyota Innova Zenix EV",
    vehicleShort: "VOLTARA Car",
    plate: "B 3552 EV",
    pickupTitle: "Kopi Kenangan Merr",
    pickupAddress: "Jl. Diponegoro No. 1, Kaliwungu, Kec. Jombang",
    destTitle: "UPN Veteran Jawa Timur",
    destAddress: "Jl. Rungkut Madya No. 1, Gunung Anyar, Surabaya",
    distance: "72.4 km",
    duration: "1j 15m",
    driverName: "Pak Hendra",
    price: 38000,
    statusLabel: "SELESAI (TUNAI)"
  };

  const order = Object.assign({}, defaultOrder, activeOrder || {});

  // Isi elemen struk sesuai orderan aktif
  const setText = function (id, val) {
    const el = document.getElementById(id);
    if (el && val !== undefined && val !== null && String(val).trim() !== "") {
      el.textContent = val;
    }
  };

  setText("receiptNumber", order.receiptNumber);
  setText("receiptPickupTimeBadge", order.pickupTime);
  setText("receiptDateTime", order.dateLabel + " • " + order.finishTime);
  setText("receiptVehicleName", order.vehicle);
  setText("receiptPlateNumber", order.plate);
  setText("receiptPickupLabel", "TITIK JEMPUT (" + order.pickupTime + ")");
  setText("receiptPickupTitle", order.pickupTitle);
  setText("receiptPickupAddress", order.pickupAddress);
  setText("receiptDestLabel", "TITIK ANTAR (" + order.finishTime + ")");
  setText("receiptDestTitle", order.destTitle);
  setText("receiptDestAddress", order.destAddress);
  setText("receiptDistance", order.distance);
  setText("receiptDuration", order.duration);
  setText("receiptDriverName", order.driverName);
  setText("receiptNegotiatedFare", formatRupiah(order.price));
  setText("receiptFinalTotal", formatRupiah(order.price));
  setText("receiptCashNote", "Dibayarkan langsung ke " + order.driverName + " di lokasi");

  // Render Riwayat Perjalanan Terkini (orderan aktif di paling atas)
  const historyListEl = document.getElementById("recentHistoryList");
  if (historyListEl) {
    let historyItems = [];
    try {
      const savedHistory = localStorage.getItem("voltara_trip_history");
      if (savedHistory) {
        historyItems = JSON.parse(savedHistory);
      }
    } catch (e) {
      historyItems = [];
    }

    const currentItem = {
      route: order.pickupTitle + " → " + order.destTitle,
      meta: "Hari Ini, " + order.pickupTime + " • " + (order.vehicleShort || "VOLTARA Car"),
      status: "● SELESAI (TUNAI)",
      price: formatRupiah(order.price),
      isCurrent: true
    };

    const previousSample = {
      route: "SCBD Jakarta → Pondok Indah",
      meta: "10 Nov 2025, 17:15 WIB • VOLTARA Car",
      status: "● SELESAI",
      price: "Rp35.000",
      isCurrent: false
    };

    const combined = [currentItem].concat(
      Array.isArray(historyItems) && historyItems.length > 0
        ? historyItems.slice(0, 3)
        : [previousSample]
    );

    historyListEl.innerHTML = combined
      .map(function (item, idx) {
        return `
          <div class="history-item-card ${idx === 0 ? "is-current" : ""}">
            <div class="history-item-icon" aria-hidden="true">
              <i class="fa-solid ${idx === 0 ? "fa-car" : "fa-car-side"}"></i>
            </div>
            <div class="history-item-info">
              <strong>${escapeHtml(item.route)}</strong>
              <p>${escapeHtml(item.meta)}</p>
              <span class="history-status-text">${escapeHtml(item.status)}</span>
            </div>
            <strong class="history-item-price">${escapeHtml(item.price)}</strong>
          </div>
        `;
      })
      .join("");
  }

  // Tombol Unduh Struk PDF (print dialog)
  const downloadPdfBtn = document.getElementById("downloadPdfBtn");
  if (downloadPdfBtn) {
    downloadPdfBtn.addEventListener("click", function () {
      window.print();
    });
  }

  // Tombol Kirim ke Email (front-end feedback)
  const sendEmailBtn = document.getElementById("sendEmailBtn");
  if (sendEmailBtn) {
    sendEmailBtn.addEventListener("click", function () {
      alert("Struk perjalanan " + order.receiptNumber + " telah dijadwalkan untuk dikirim ke email akun kamu.");
    });
  }
});
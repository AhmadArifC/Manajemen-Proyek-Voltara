/*
 * public/js/driver/driver-dashboard.js
 * Dashboard driver, tersambung ke API:
 *   driver/status, driver/online, driver/location, driver/nearby-orders,
 *   driver/offer (terima harga awal atau tawar balik), driver/trip (tiba -> mulai -> selesai)
 *
 * Mode simulasi lokasi (untuk demo di laptop tanpa GPS di Surabaya):
 *   driver-dashboard.php?lat=-7.3230&lng=112.7410
 */
(function () {
  "use strict";

  const BASE = window.VOLTARA_BASE || "";
  const API_URL = BASE + "/api/index.php";

  const LOOP_MS = 4000;             // jeda polling order dan status
  const LOCATION_PUSH_MS = 10000;   // jeda kirim lokasi ke server
  const COUNTER_STEP = 1000;        // langkah tombol +/- pada tawaran balik
  const COUNTER_DEFAULT_RAISE = 3000;

  // ---------- Elemen ----------
  const $ = function (id) { return document.getElementById(id); };

  const onlineSwitch = $("ddOnlineSwitch");
  const onlineText = $("ddOnlineText");
  const radarStatus = document.querySelector(".dd-radar-status");
  const radarTitle = $("ddRadarTitle");
  const radarOnline = $("ddRadarOnline");
  const onlineDuration = $("ddOnlineDuration");
  const sidebar = $("ddSidebar");
  const mobileMenu = $("ddMobileMenu");
  const toast = $("ddToast");
  const offerList = $("ddOfferList");
  const emptyOrders = $("ddEmptyOrders");
  const jobPanel = $("ddActiveJob");

  // ---------- State ----------
  let online = onlineSwitch ? onlineSwitch.classList.contains("is-on") : false;
  let position = null;              // { lat, lng }
  let lastPush = 0;
  let loopTimer = null;
  let loopBusy = false;
  let toastTimer = null;
  let activeJob = null;
  let ordersSignature = "";
  let currentOrders = [];
  const skipped = new Set();        // id_pesanan yang diabaikan di sesi ini
  const counters = {};              // id_pesanan -> nominal tawar balik

  // ---------- Utilitas ----------
  function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toast.classList.remove("show"); }, 3200);
  }

  function rupiah(value) {
    return "Rp" + Number(value).toLocaleString("id-ID");
  }

  function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  function initialsOf(name) {
    const w = String(name || "").trim().split(/\s+/);
    return w.length >= 2 ? (w[0][0] + w[1][0]).toUpperCase() : (w[0] || "?").slice(0, 2).toUpperCase();
  }

  function parseServerTime(text) {
    const t = Date.parse(String(text || "").replace(" ", "T") + "+07:00");
    return isNaN(t) ? Date.now() : t;
  }

  function agoText(createdAt) {
    const sec = Math.max(0, Math.round((Date.now() - parseServerTime(createdAt)) / 1000));
    if (sec < 60) return "Masuk " + sec + " detik yang lalu";
    return "Masuk " + Math.round(sec / 60) + " menit yang lalu";
  }

  function digitsOnly(value) {
    let d = String(value || "").replace(/\D/g, "");
    if (d.startsWith("0")) d = "62" + d.slice(1);
    return d;
  }

  async function api(route, options) {
    const opt = options || {};
    const query = new URLSearchParams(Object.assign({ r: route }, opt.params || {}));
    const response = await fetch(API_URL + "?" + query.toString(), {
      method: opt.body ? "POST" : "GET",
      headers: opt.body ? { "Content-Type": "application/json" } : undefined,
      body: opt.body ? JSON.stringify(opt.body) : undefined,
      credentials: "same-origin",
    });

    let json;
    try {
      json = await response.json();
    } catch (e) {
      const err = new Error("Respons server tidak valid.");
      err.status = response.status;
      throw err;
    }
    if (!json.ok) {
      const err = new Error(json.message || "Terjadi kesalahan pada server.");
      err.status = response.status;
      throw err;
    }
    return json.data;
  }

  function handleAuthError(error) {
    if (error && error.status === 401) {
      window.location.href = BASE + "/views/pages/driver/driver.php";
      return true;
    }
    return false;
  }

  // =========================================================
  // LOKASI GPS
  // =========================================================

  const fixedLat = parseFloat(new URLSearchParams(window.location.search).get("lat"));
  const fixedLng = parseFloat(new URLSearchParams(window.location.search).get("lng"));
  const useFixedPosition = !isNaN(fixedLat) && !isNaN(fixedLng);

  function startWatchingPosition() {
    if (useFixedPosition) {
      position = { lat: fixedLat, lng: fixedLng };
      return;
    }
    if (!navigator.geolocation) return;

    navigator.geolocation.watchPosition(
      function (p) {
        position = { lat: p.coords.latitude, lng: p.coords.longitude };
      },
      function () { /* izin ditolak: ditangani saat driver menekan Online */ },
      { enableHighAccuracy: true, maximumAge: 5000, timeout: 20000 },
    );
  }

  function getPosition() {
    if (position) return Promise.resolve(position);
    return new Promise(function (resolve, reject) {
      if (!navigator.geolocation) {
        reject(new Error("Browser tidak mendukung GPS."));
        return;
      }
      navigator.geolocation.getCurrentPosition(
        function (p) {
          position = { lat: p.coords.latitude, lng: p.coords.longitude };
          resolve(position);
        },
        function () { reject(new Error("Izin lokasi ditolak atau GPS tidak tersedia.")); },
        { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 },
      );
    });
  }

  // =========================================================
  // STATUS ONLINE / OFFLINE
  // =========================================================

  function paintOnline() {
    if (onlineSwitch) {
      onlineSwitch.classList.toggle("is-on", online);
      onlineSwitch.setAttribute("aria-pressed", online ? "true" : "false");
    }
    if (onlineText) onlineText.textContent = online ? "ONLINE" : "OFFLINE";
    if (radarTitle) {
      radarTitle.textContent = activeJob
        ? "Sedang Menjalankan Pesanan"
        : online ? "Siap Menerima Order" : "Tidak Menerima Order";
    }
    if (radarOnline) radarOnline.textContent = online ? "◉ ONLINE" : "○ OFFLINE";
    if (radarStatus) radarStatus.classList.toggle("is-offline", !online);
  }

  function markOnlineSince(on) {
    if (on) {
      if (!sessionStorage.getItem("voltara_online_since")) {
        sessionStorage.setItem("voltara_online_since", String(Date.now()));
      }
    } else {
      sessionStorage.removeItem("voltara_online_since");
    }
  }

  function paintOnlineDuration() {
    if (!onlineDuration) return;
    const since = Number(sessionStorage.getItem("voltara_online_since")) || 0;
    if (!online || !since) {
      onlineDuration.textContent = "0m";
      return;
    }
    const minutes = Math.floor((Date.now() - since) / 60000);
    onlineDuration.textContent = minutes >= 60 ? Math.floor(minutes / 60) + "j " + (minutes % 60) + "m" : minutes + "m";
  }

  async function setOnline(next) {
    onlineSwitch.disabled = true;
    try {
      if (next) {
        let coords = null;
        try {
          coords = await getPosition();
        } catch (gpsError) {
          // GPS gagal: coba pakai lokasi terakhir yang tersimpan di server.
          showToast(gpsError.message + " Mencoba memakai lokasi terakhir...");
        }
        await api("driver/online", { body: coords ? { online: true, lat: coords.lat, lng: coords.lng } : { online: true } });
        lastPush = Date.now();
      } else {
        await api("driver/online", { body: { online: false } });
      }

      online = next;
      markOnlineSince(next);
      showToast(next ? "Status Online aktif. Siap menerima order." : "Status Offline aktif. Order baru tidak diterima.");

      if (!next) {
        renderOffers([]);
      } else {
        runLoop();
      }
    } catch (error) {
      if (handleAuthError(error)) return;
      showToast(error.message);
    } finally {
      paintOnline();
      paintOnlineDuration();
      onlineSwitch.disabled = false;
    }
  }

  if (onlineSwitch) {
    onlineSwitch.addEventListener("click", function () {
      setOnline(!online);
    });
  }

  // =========================================================
  // PERJALANAN AKTIF (tiba -> mulai -> selesai)
  // =========================================================

  const JOB_STEPS = {
    diterima: { label: "MENUJU TITIK JEMPUT", button: "✓ Saya Sudah Tiba", aksi: "tiba", target: "pickup" },
    tiba: { label: "MENUNGGU PENUMPANG NAIK", button: "▶ Mulai Perjalanan", aksi: "mulai", target: "pickup" },
    berjalan: { label: "MENUJU TUJUAN", button: "■ Selesaikan Perjalanan", aksi: "selesai", target: "destination" },
  };

  function renderJob() {
    if (!jobPanel) return;

    if (!activeJob) {
      jobPanel.hidden = true;
      return;
    }

    const step = JOB_STEPS[activeJob.status];
    if (!step) {
      jobPanel.hidden = true;
      return;
    }

    jobPanel.hidden = false;
    $("ddJobStatus").textContent = "PERJALANAN AKTIF • " + step.label;
    $("ddJobPassenger").textContent = activeJob.nama_penumpang;
    $("ddJobFare").textContent = rupiah(activeJob.harga_sepakat);
    $("ddJobPickup").textContent = activeJob.alamat_jemput;
    $("ddJobDestination").textContent = activeJob.alamat_tujuan;

    const lat = step.target === "pickup" ? activeJob.jemput_lat : activeJob.tujuan_lat;
    const lng = step.target === "pickup" ? activeJob.jemput_lng : activeJob.tujuan_lng;
    $("ddJobNavigate").href = "https://www.google.com/maps/dir/?api=1&destination=" + encodeURIComponent(lat + "," + lng);

    const phone = digitsOnly(activeJob.hp_penumpang);
    $("ddJobWhatsapp").href = phone ? "https://wa.me/" + phone : "#";

    $("ddJobPaymentWrap").hidden = step.aksi !== "selesai";

    const button = $("ddJobAction");
    button.textContent = step.button;
    button.dataset.aksi = step.aksi;
    button.dataset.idPesanan = activeJob.id_pesanan;
  }

  const jobButton = $("ddJobAction");
  if (jobButton) {
    jobButton.addEventListener("click", async function () {
      const aksi = jobButton.dataset.aksi;
      const idPesanan = Number(jobButton.dataset.idPesanan);
      if (!aksi || !idPesanan) return;

      if (aksi === "selesai" && !window.confirm("Selesaikan perjalanan dan catat pembayaran?")) return;

      const body = { id_pesanan: idPesanan, aksi: aksi };
      if (aksi === "selesai") body.metode_bayar = $("ddJobPayment").value;

      jobButton.disabled = true;
      try {
        await api("driver/trip", { body: body });

        if (aksi === "selesai") {
          showToast("Perjalanan selesai. Tunai " + rupiah(activeJob.harga_sepakat) + " tercatat.");
          // Muat ulang supaya ringkasan pendapatan dari server ikut diperbarui.
          setTimeout(function () { window.location.reload(); }, 1400);
          return;
        }
        showToast(aksi === "tiba" ? "Penumpang diberi tahu kamu sudah tiba." : "Perjalanan dimulai. Hati-hati di jalan.");
        await runLoop();
      } catch (error) {
        if (handleAuthError(error)) return;
        showToast(error.message);
        runLoop();
      } finally {
        jobButton.disabled = false;
      }
    });
  }

  // =========================================================
  // DAFTAR ORDER DI SEKITAR (nearby-orders)
  // =========================================================

  function counterFor(order) {
    const min = Number(order.tarif_min);
    const max = Number(order.tarif_max);
    if (counters[order.id_pesanan] === undefined) {
      const base = order.tawaran_saya ? Number(order.tawaran_saya) : Number(order.harga_awal) + COUNTER_DEFAULT_RAISE;
      counters[order.id_pesanan] = Math.min(max, Math.max(min, base));
    }
    return counters[order.id_pesanan];
  }

  function jemputDistanceText(km) {
    const n = Number(km);
    return n < 1 ? Math.round(n * 1000) + "M DARI ANDA" : n.toLocaleString("id-ID") + " KM DARI ANDA";
  }

  async function sendOffer(order, price) {
    try {
      await api("driver/offer", { body: { id_pesanan: order.id_pesanan, harga_tawar: price } });
      showToast("Tawaran " + rupiah(price) + " untuk " + order.nama_penumpang + " terkirim. Tunggu penumpang memilih.");
      ordersSignature = "";
      await runLoop();
    } catch (error) {
      if (handleAuthError(error)) return;
      showToast(error.message);
      ordersSignature = "";
      runLoop();
    }
  }

  function buildOfferCard(order) {
    const card = el("article", "dd-offer-card");
    card.dataset.orderId = order.id_pesanan;

    // Header: penumpang dan tawaran awal
    const header = el("div", "dd-offer-header");
    const passenger = el("div", "dd-passenger");
    passenger.appendChild(el("div", "dd-passenger-avatar", initialsOf(order.nama_penumpang)));

    const info = el("div", "dd-passenger-info");
    info.appendChild(el("strong", "", order.nama_penumpang));
    const meta = el("div", "dd-passenger-meta");
    meta.appendChild(el("span", "", "◷"));
    const ago = el("span", "", " " + agoText(order.created_at));
    ago.dataset.created = order.created_at;
    meta.appendChild(ago);
    info.appendChild(meta);
    passenger.appendChild(info);

    if (order.tawaran_saya) {
      passenger.appendChild(el("span", "dd-rating", "Tawaranmu " + rupiah(order.tawaran_saya)));
    }

    const fare = el("div", "dd-fare");
    fare.appendChild(el("small", "", "TAWARAN PENUMPANG"));
    fare.appendChild(el("strong", "", rupiah(order.harga_awal)));
    fare.appendChild(el("span", "", "▣ Tunai Pas di Tempat"));

    header.appendChild(passenger);
    header.appendChild(fare);

    // Rute
    const route = el("div", "dd-route-box");
    const p1 = el("div", "dd-route-point");
    p1.appendChild(el("span", "dd-route-marker pickup"));
    const p1t = el("div");
    p1t.appendChild(el("small", "", "TITIK JEMPUT (" + jemputDistanceText(order.jarak_jemput_km) + ")"));
    p1t.appendChild(el("strong", "", order.alamat_jemput));
    p1.appendChild(p1t);

    const p2 = el("div", "dd-route-point");
    p2.appendChild(el("span", "dd-route-marker destination"));
    const p2t = el("div");
    p2t.appendChild(el("small", "", "TUJUAN AKHIR"));
    p2t.appendChild(el("strong", "", order.alamat_tujuan));
    p2.appendChild(p2t);

    const footer = el("div", "dd-route-footer");
    const f1 = el("span", "", "Jarak Tempuh: ");
    f1.appendChild(el("strong", "", Number(order.jarak_km).toLocaleString("id-ID") + " km"));
    const f2 = el("span", "", "Rentang Tarif: ");
    f2.appendChild(el("strong", "", rupiah(order.tarif_min) + " - " + rupiah(order.tarif_max)));
    footer.appendChild(f1);
    footer.appendChild(f2);

    route.appendChild(p1);
    route.appendChild(el("div", "dd-route-divider"));
    route.appendChild(p2);
    route.appendChild(footer);

    // Aksi
    const actions = el("div", "dd-offer-actions");

    const accept = el("button", "dd-accept-button", "✓ Terima " + rupiah(order.harga_awal));
    accept.type = "button";
    accept.addEventListener("click", function () {
      accept.disabled = true;
      sendOffer(order, Number(order.harga_awal));
    });
    actions.appendChild(accept);

    const min = Number(order.tarif_min);
    const max = Number(order.tarif_max);

    if (max > min) {
      const stepper = el("div", "dd-counter-stepper");
      const minus = el("button", "dd-counter-step", "−");
      const plus = el("button", "dd-counter-step", "+");
      minus.type = plus.type = "button";

      const counter = el("button", "dd-counter-button");
      counter.type = "button";

      function paintCounter() {
        const value = counterFor(order);
        counter.textContent = (order.tawaran_saya ? "↗ Ubah tawaran " : "↗ Tawar ") + rupiah(value);
        minus.disabled = value <= min;
        plus.disabled = value >= max;
      }

      minus.addEventListener("click", function () {
        counters[order.id_pesanan] = Math.max(min, counterFor(order) - COUNTER_STEP);
        paintCounter();
      });
      plus.addEventListener("click", function () {
        counters[order.id_pesanan] = Math.min(max, counterFor(order) + COUNTER_STEP);
        paintCounter();
      });
      counter.addEventListener("click", function () {
        counter.disabled = true;
        sendOffer(order, counterFor(order));
      });

      paintCounter();
      stepper.appendChild(minus);
      stepper.appendChild(counter);
      stepper.appendChild(plus);
      actions.appendChild(stepper);
    }

    const skip = el("button", "dd-skip-button", "Abaikan");
    skip.type = "button";
    skip.addEventListener("click", function () {
      skipped.add(order.id_pesanan);
      showToast("Order " + order.nama_penumpang + " diabaikan.");
      ordersSignature = "";
      renderOffers(currentOrders);
    });
    actions.appendChild(skip);

    card.appendChild(header);
    card.appendChild(route);
    card.appendChild(actions);
    return card;
  }

  function renderOffers(orders) {
    currentOrders = orders;
    const visible = orders.filter(function (o) { return !skipped.has(o.id_pesanan); });

    const signature = JSON.stringify(visible.map(function (o) {
      return [o.id_pesanan, o.harga_awal, o.tawaran_saya, o.jarak_jemput_km, o.tarif_min, o.tarif_max];
    }));

    if (signature !== ordersSignature) {
      ordersSignature = signature;
      offerList.innerHTML = "";
      visible.forEach(function (order) {
        offerList.appendChild(buildOfferCard(order));
      });
    }

    if (emptyOrders) {
      emptyOrders.hidden = visible.length > 0 || Boolean(activeJob);
      const title = emptyOrders.querySelector("strong");
      const text = emptyOrders.querySelector("p");
      if (title && text) {
        title.textContent = online ? "Belum ada permintaan aktif" : "Kamu sedang offline";
        text.textContent = online
          ? "Permintaan penumpang dalam radius 5 km akan muncul di sini."
          : "Aktifkan status Online untuk menerima permintaan penumpang.";
      }
    }
  }

  function refreshAgoLabels() {
    offerList.querySelectorAll("[data-created]").forEach(function (node) {
      node.textContent = " " + agoText(node.dataset.created);
    });
  }

  // =========================================================
  // LOOP: kirim lokasi, cek status, ambil order
  // =========================================================

  async function runLoop() {
    if (loopBusy) return;
    loopBusy = true;

    try {
      if (position && Date.now() - lastPush >= LOCATION_PUSH_MS && online) {
        lastPush = Date.now();
        api("driver/location", { body: { lat: position.lat, lng: position.lng } }).catch(function () {});
      }

      const status = await api("driver/status");
      activeJob = status.pesanan_aktif || null;

      // Server sebagai sumber kebenaran untuk status online
      if (status.driver) {
        const serverOnline = status.driver.status_online === "online";
        if (serverOnline !== online) {
          online = serverOnline;
          markOnlineSince(online);
        }
      }
      paintOnline();
      paintOnlineDuration();
      renderJob();

      if (!online || activeJob) {
        renderOffers([]);
        return;
      }

      const nearby = await api("driver/nearby-orders");
      renderOffers(nearby.orders || []);
      refreshAgoLabels();
    } catch (error) {
      if (handleAuthError(error)) return;
      console.warn("Polling dashboard gagal:", error.message);
    } finally {
      loopBusy = false;
    }
  }

  // =========================================================
  // MENU MOBILE DAN NOTIFIKASI
  // =========================================================

  if (mobileMenu && sidebar) {
    mobileMenu.addEventListener("click", function () {
      sidebar.classList.toggle("show");
    });
  }

  document.querySelectorAll(".dd-side-link").forEach(function (link) {
    link.addEventListener("click", function () {
      document.querySelectorAll(".dd-side-link").forEach(function (item) {
        item.classList.remove("active");
      });
      link.classList.add("active");
      if (sidebar) sidebar.classList.remove("show");
    });
  });

  const notificationButton = $("ddNotification");
  if (notificationButton) {
    notificationButton.addEventListener("click", function () {
      showToast("Belum ada notifikasi baru.");
    });
  }

  // =========================================================
  // JALANKAN
  // =========================================================

  function init() {
    if (!offerList) return;
    startWatchingPosition();
    markOnlineSince(online);
    paintOnline();
    paintOnlineDuration();

    runLoop();
    loopTimer = setInterval(runLoop, LOOP_MS);
    setInterval(paintOnlineDuration, 30000);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
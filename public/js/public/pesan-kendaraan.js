/*
 * public/js/public/pesan-kendaraan.js
 * Halaman Pesan Kendaraan (penumpang), tersambung ke API:
 *   order/create, order/status (polling), order/choose-offer, order/cancel
 *
 * Alur status pesanan dari server:
 *   mencari -> menawar -> diterima -> tiba -> berjalan -> selesai   (atau dibatalkan)
 */
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  // =========================================================
  // 1. KONFIGURASI
  // =========================================================

  const BASE = window.VOLTARA_BASE || "";
  const API_URL = BASE + "/api/index.php";
  const LOGIN_URL = BASE + "/views/pages/public/login.php";

  // Aturan tarif datang dari config/app.php (lihat window.VOLTARA_FARE di pesan-kendaraan.php).
  // Nilai di bawah hanya cadangan kalau config gagal dimuat.
  const FARE = Object.assign(
    { rate_per_km: 1500, minimum: 15000, step: 1000, floor_ratio: 0.9, ceil_ratio: 1.5 },
    window.VOLTARA_FARE || {},
  );

  const DEFAULT_CENTER = [-7.545, 112.233];
  const POLL_MS = 3000;          // jeda polling order/status
  const NET_TIMEOUT_MS = 8000;   // batas waktu Nominatim dan OSRM
  const DETOUR_FACTOR = 1.3;     // jarak jalan kira-kira 1,3x garis lurus (dipakai saat OSRM gagal)
  const AVG_SPEED_KMH = 30;      // untuk estimasi waktu tiba
  const WAIT_SECONDS = 5 * 60;   // waktu tunggu gratis setelah driver tiba

  // =========================================================
  // 2. ELEMEN HTML
  // =========================================================

  const $ = function (id) {
    return document.getElementById(id);
  };

  const bookingPage = document.querySelector(".booking-page");
  const pickupInput = $("pickup");
  const destinationInput = $("destination");
  const bookingForm = $("bookingForm");
  const searchButton = $("searchDriverButton");
  const currentLocationButton = $("currentLocation");
  const swapLocationButton = $("swapLocation");
  const distanceDisplay = $("routeDistance");
  const durationDisplay = $("routeDuration");
  const routeStatus = $("routeStatus");
  const mapStatus = $("mapStatus");
  const fareDisplay = $("fareDisplay");
  const fareInput = $("fareInput");
  const recommendedFare = $("recommendedFare");
  const decreaseFareButton = $("decreaseFare");
  const increaseFareButton = $("increaseFare");

  const driverSearchCard = $("driverSearchCard");
  const driverSearchTitle = $("driverSearchTitle");
  const driverSearchDescription = $("driverSearchDescription");
  const driverSearchMessage = $("driverSearchMessage");
  const searchTimer = $("searchTimer");
  const cancelBookingButton = $("cancelBookingButton");

  const incomingOffersSection = $("incomingOffersSection");
  const offersDescription = $("offersDescription");
  const offersStatus = $("offersStatus");
  const driverOffersList = $("driverOffersList");
  const selectedDriverSection = $("selectedDriverSection");
  const selectedDriverInfo = $("selectedDriverInfo");
  const confirmBookingButton = $("confirmBookingButton");
  const cancelSelectedButton = $("cancelSelectedButton");
  const bookingStatusMessage = $("bookingStatusMessage");

  const driverArrivalView = $("driverArrivalView");
  const driverArrivedView = $("driverArrivedView");
  const passengerOnboardView = $("passengerOnboardView");
  const arrivalCancelButton = $("arrivalCancelButton");

  const essential = [
    bookingPage, pickupInput, destinationInput, bookingForm, searchButton,
    currentLocationButton, swapLocationButton, distanceDisplay, durationDisplay,
    routeStatus, mapStatus, fareDisplay, fareInput, recommendedFare,
    decreaseFareButton, increaseFareButton, driverSearchCard, incomingOffersSection,
    driverOffersList, driverArrivalView, driverArrivedView, passengerOnboardView,
  ];
  if (essential.some(function (el) { return !el; })) {
    console.error("Ada elemen HTML yang tidak ditemukan. Periksa ID pada pesan-kendaraan.php.");
    return;
  }

  // =========================================================
  // 3. STATE
  // =========================================================

  let map = null;
  let pickupMarker = null;
  let destinationMarker = null;
  let routeLayer = null;
  let driverMarker = null;
  let driverRouteLayer = null;
  let driverRouteStage = null;      // "pickup" saat driver menuju jemput

  let currentFare = Number(fareInput.value) || 45000;
  let recommendedFareValue = 0;
  let minimumFare = 0;
  let maximumFare = 0;
  let routeCalculated = false;
  let calculatingRoute = false;
  let lastRoute = null;             // { pickup:{lat,lon,name}, destination:{...}, distanceKm, estimated }
  let routeTimer = null;
  let requestNumber = 0;
  let lastGeocodeTime = 0;

  let activeOrderId = 0;            // > 0 berarti ada pesanan berjalan di server
  let pollTimer = null;
  let pollBusy = false;
  let pollFailures = 0;
  let searchStartedAt = 0;
  let searchClock = null;
  let waitClock = null;
  let shownStage = "form";          // form | searching | arriving | arrived | onboard
  let offersSignature = "";
  let selectedOffer = null;
  let lastDriverPos = null;         // { lat, lng, at } untuk menghitung kecepatan
  let lastSpeed = null;

  // =========================================================
  // 4. UTILITAS
  // =========================================================

  function setText(id, value) {
    const el = $(id);
    if (el) el.textContent = value;
  }

  function formatRupiah(value) {
    return "Rp" + Number(value).toLocaleString("id-ID");
  }

  function formatDistance(meters) {
    return (meters / 1000).toLocaleString("id-ID", {
      minimumFractionDigits: 1,
      maximumFractionDigits: 1,
    }) + " km";
  }

  function formatDuration(seconds) {
    const totalMinutes = Math.max(1, Math.round(seconds / 60));
    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;
    return hours > 0 ? hours + "j " + minutes + "m" : minutes + " menit";
  }

  function formatClock(seconds) {
    const m = String(Math.floor(seconds / 60)).padStart(2, "0");
    const s = String(seconds % 60).padStart(2, "0");
    return m + ":" + s;
  }

  function haversineKm(lat1, lng1, lat2, lng2) {
    const rad = Math.PI / 180;
    const dLat = (lat2 - lat1) * rad;
    const dLng = (lng2 - lng1) * rad;
    const a =
      Math.sin(dLat / 2) ** 2 +
      Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.sin(dLng / 2) ** 2;
    return 6371 * 2 * Math.asin(Math.min(1, Math.sqrt(a)));
  }

  /** Waktu dari MySQL ("2026-11-18 15:10:00", WIB) menjadi timestamp. */
  function parseServerTime(text) {
    if (!text) return Date.now();
    const t = Date.parse(String(text).replace(" ", "T") + "+07:00");
    return isNaN(t) ? Date.now() : t;
  }

  /** Nomor tersimpan "6281200000001" menjadi tautan WhatsApp dan telepon. */
  function contactLinks(phone) {
    let digits = String(phone || "").replace(/\D/g, "");
    if (digits.startsWith("0")) digits = "62" + digits.slice(1);
    return digits
      ? { wa: "https://wa.me/" + digits, tel: "tel:+" + digits }
      : { wa: "#", tel: "#" };
  }

  function setContact(waId, telId, phone) {
    const wa = $(waId);
    const tel = $(telId);
    const links = contactLinks(phone);
    [[wa, links.wa], [tel, links.tel]].forEach(function (pair) {
      if (!pair[0]) return;
      pair[0].href = pair[1];
      if (pair[1] === "#") pair[0].setAttribute("aria-disabled", "true");
      else pair[0].removeAttribute("aria-disabled");
    });
  }

  // =========================================================
  // 5. RUMUS TARIF (sama dengan fareCalculate() di order_controller.php)
  // =========================================================

  function fareCalc(distanceKm) {
    const step = FARE.step;
    const rec = Math.max(
      FARE.minimum,
      Math.ceil((distanceKm * FARE.rate_per_km) / step) * step,
    );
    return {
      rekomendasi: rec,
      min: Math.ceil((rec * FARE.floor_ratio) / step) * step,
      max: Math.ceil((rec * FARE.ceil_ratio) / step) * step,
    };
  }

  function updateFareDisplay() {
    fareDisplay.textContent = formatRupiah(currentFare);
    fareInput.value = currentFare;
  }

  function updateRecommendationStatus() {
    if (!routeCalculated) return;
    recommendedFare.classList.remove("minimum-reached");

    if (currentFare <= minimumFare) {
      recommendedFare.textContent = "Tarif minimum tercapai";
      recommendedFare.classList.add("minimum-reached");
    } else if (currentFare >= maximumFare) {
      recommendedFare.textContent = "Tarif maksimum tercapai";
      recommendedFare.classList.add("minimum-reached");
    } else {
      recommendedFare.textContent = "Rekomendasi: " + formatRupiah(recommendedFareValue);
    }
  }

  decreaseFareButton.addEventListener("click", function () {
    if (activeOrderId) return;
    const floor = routeCalculated ? minimumFare : 1000;
    currentFare = Math.max(floor, currentFare - FARE.step);
    updateFareDisplay();
    updateRecommendationStatus();
  });

  increaseFareButton.addEventListener("click", function () {
    if (activeOrderId) return;
    const ceil = routeCalculated ? maximumFare : Infinity;
    currentFare = Math.min(ceil, currentFare + FARE.step);
    updateFareDisplay();
    updateRecommendationStatus();
  });

  updateFareDisplay();

  // =========================================================
  // 6. PEMANGGIL API VOLTARA
  // =========================================================

  function apiError(message, status) {
    const error = new Error(message);
    error.status = status;
    return error;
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
      throw apiError("Respons server tidak valid.", response.status);
    }
    if (!json.ok) {
      throw apiError(json.message || "Terjadi kesalahan pada server.", response.status);
    }
    return json.data;
  }

  function goToLogin() {
    window.location.href = LOGIN_URL;
  }

  // =========================================================
  // 7. PETA LEAFLET
  // =========================================================

  function loadLeaflet() {
    return new Promise(function (resolve, reject) {
      if (window.L) {
        resolve();
        return;
      }
      const script = document.createElement("script");
      script.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
      script.onload = resolve;
      script.onerror = function () {
        reject(new Error("Gagal memuat peta. Periksa koneksi internet."));
      };
      document.head.appendChild(script);
    });
  }

  function initializeMap() {
    const mapElement = $("driverMap");
    if (!mapElement || !window.L || map) return;

    map = L.map(mapElement, { center: DEFAULT_CENTER, zoom: 11 });
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: "&copy; OpenStreetMap contributors",
    }).addTo(map);

    requestAnimationFrame(function () { map.invalidateSize(true); });
    setTimeout(function () { map.invalidateSize(true); }, 500);
    mapStatus.textContent = "Peta berhasil dimuat";
  }

  function createMarkerIcon(type, symbol) {
    return L.divIcon({
      className: "leaflet-div-icon",
      html: '<div class="custom-map-marker ' + type + '">' + symbol + "</div>",
      iconSize: [34, 34],
      iconAnchor: [17, 17],
    });
  }

  function clearMapRoute() {
    if (!map) return;
    [pickupMarker, destinationMarker, routeLayer].forEach(function (layer) {
      if (layer) map.removeLayer(layer);
    });
    pickupMarker = destinationMarker = routeLayer = null;
  }

  function clearDriverLayers() {
    if (map) {
      if (driverMarker) map.removeLayer(driverMarker);
      if (driverRouteLayer) map.removeLayer(driverRouteLayer);
    }
    driverMarker = null;
    driverRouteLayer = null;
    driverRouteStage = null;
  }

  function displayRoute(pickup, destination, coordinates) {
    if (!map) return;
    clearMapRoute();

    pickupMarker = L.marker([pickup.lat, pickup.lon], {
      icon: createMarkerIcon("pickup", "A"),
    }).addTo(map);
    pickupMarker.bindPopup("<strong>Titik Jemput</strong>");

    destinationMarker = L.marker([destination.lat, destination.lon], {
      icon: createMarkerIcon("destination", "B"),
    }).addTo(map);
    destinationMarker.bindPopup("<strong>Tujuan Antar</strong>");

    routeLayer = L.polyline(
      coordinates.map(function (point) { return [point[1], point[0]]; }),
      { color: "#164e3b", weight: 5, opacity: 0.85 },
    ).addTo(map);

    map.fitBounds(
      L.featureGroup([pickupMarker, destinationMarker, routeLayer]).getBounds(),
      { padding: [55, 55] },
    );
  }

  /** Marker driver dari koordinat GPS asli (drivers.lat dan drivers.lng). */
  function updateDriverMarker(lat, lng, label) {
    if (!map || lat === null || lng === null || isNaN(lat) || isNaN(lng)) return;

    if (!driverMarker) {
      driverMarker = L.marker([lat, lng], {
        icon: L.divIcon({
          className: "leaflet-div-icon",
          html: '<div class="custom-map-marker driver">🚙</div>',
          iconSize: [38, 38],
          iconAnchor: [19, 19],
        }),
        zIndexOffset: 1000,
      }).addTo(map);
    } else {
      driverMarker.setLatLng([lat, lng]);
    }
    driverMarker.bindPopup("<strong>" + label + "</strong>");

    if (!map.getBounds().contains([lat, lng])) {
      map.panTo([lat, lng], { animate: true });
    }
  }

  // =========================================================
  // 8. GEOCODING DAN RUTE (dengan batas waktu dan cadangan)
  // =========================================================

  async function fetchJson(url, timeoutMs) {
    const controller = new AbortController();
    const timer = setTimeout(function () { controller.abort(); }, timeoutMs || NET_TIMEOUT_MS);
    try {
      const response = await fetch(url, {
        headers: { Accept: "application/json" },
        signal: controller.signal,
      });
      if (!response.ok) throw new Error("HTTP " + response.status);
      return await response.json();
    } catch (error) {
      if (error.name === "AbortError") {
        throw new Error("Layanan peta terlalu lama merespons.");
      }
      throw error;
    } finally {
      clearTimeout(timer);
    }
  }

  async function withRetry(task, attempts) {
    let lastError;
    for (let i = 0; i < attempts; i++) {
      try {
        return await task();
      } catch (error) {
        lastError = error;
        await new Promise(function (r) { setTimeout(r, 600); });
      }
    }
    throw lastError;
  }

  async function geocodeAddress(address) {
    const wait = Math.max(0, 1100 - (Date.now() - lastGeocodeTime));
    if (wait > 0) await new Promise(function (r) { setTimeout(r, wait); });

    const url = new URL("https://nominatim.openstreetmap.org/search");
    url.searchParams.set("format", "jsonv2");
    url.searchParams.set("q", address);
    url.searchParams.set("limit", "1");
    url.searchParams.set("countrycodes", "id");
    url.searchParams.set("accept-language", "id");

    let results;
    try {
      results = await withRetry(function () { return fetchJson(url.toString()); }, 2);
    } catch (error) {
      throw new Error("Pencarian lokasi sedang bermasalah. Coba lagi sebentar lagi.");
    } finally {
      lastGeocodeTime = Date.now();
    }

    if (!results.length) throw new Error("Lokasi tidak ditemukan: " + address);
    return {
      lat: Number(results[0].lat),
      lon: Number(results[0].lon),
      name: results[0].display_name,
    };
  }

  /**
   * Rute lewat OSRM. Kalau OSRM lambat atau gagal, pakai garis lurus x 1,3
   * supaya pemesanan tetap bisa jalan (hasil ditandai estimated = true).
   * Hasil estimasi tetap lolos validasi jarak di order_controller.php.
   */
  async function calculateRoute(from, to) {
    const url =
      "https://router.project-osrm.org/route/v1/driving/" +
      from.lon + "," + from.lat + ";" + to.lon + "," + to.lat +
      "?overview=full&geometries=geojson&steps=false";

    try {
      const data = await withRetry(function () { return fetchJson(url); }, 2);
      if (data.code !== "Ok" || !data.routes.length) {
        throw new Error("Rute tidak ditemukan.");
      }
      const route = data.routes[0];
      return {
        distance: route.distance,
        duration: route.duration,
        geometry: route.geometry,
        estimated: false,
      };
    } catch (error) {
      console.warn("OSRM gagal, memakai perkiraan garis lurus:", error.message);
      const meters = haversineKm(from.lat, from.lon, to.lat, to.lon) * 1000 * DETOUR_FACTOR;
      return {
        distance: meters,
        duration: (meters / 1000 / AVG_SPEED_KMH) * 3600,
        geometry: { coordinates: [[from.lon, from.lat], [to.lon, to.lat]] },
        estimated: true,
      };
    }
  }

  async function processRoute() {
    const current = ++requestNumber;
    const pickupAddress = pickupInput.value.trim();
    const destinationAddress = destinationInput.value.trim();
    if (!pickupAddress || !destinationAddress) return;

    if (!map) {
      routeStatus.textContent = "Peta sedang disiapkan. Tunggu sebentar.";
      return;
    }

    calculatingRoute = true;
    routeCalculated = false;
    clearMapRoute();
    distanceDisplay.textContent = "-- km";
    durationDisplay.textContent = "--";
    recommendedFare.textContent = "Menghitung rekomendasi...";
    routeStatus.textContent = "Sedang mencari koordinat lokasi...";
    mapStatus.textContent = "Mencari lokasi";
    searchButton.disabled = true;

    try {
      const pickup = await geocodeAddress(pickupAddress);
      if (current !== requestNumber) return;
      const destination = await geocodeAddress(destinationAddress);
      if (current !== requestNumber) return;

      routeStatus.textContent = "Menghitung jarak dan estimasi perjalanan...";
      const route = await calculateRoute(pickup, destination);
      if (current !== requestNumber) return;

      const distanceKm = route.distance / 1000;
      lastRoute = { pickup: pickup, destination: destination, distanceKm: distanceKm, estimated: route.estimated };

      displayRoute(pickup, destination, route.geometry.coordinates);
      distanceDisplay.textContent = formatDistance(route.distance);
      durationDisplay.textContent = formatDuration(route.duration);

      const fare = fareCalc(distanceKm);
      recommendedFareValue = fare.rekomendasi;
      minimumFare = fare.min;
      maximumFare = fare.max;
      currentFare = fare.rekomendasi;
      updateFareDisplay();

      routeCalculated = true;
      calculatingRoute = false;
      updateRecommendationStatus();

      routeStatus.textContent = route.estimated
        ? "Layanan rute sedang lambat, jarak dihitung perkiraan. Atur nominal penawaranmu."
        : "Rute berhasil dihitung. Atur nominal penawaranmu.";
      mapStatus.textContent = route.estimated ? "Rute perkiraan" : "Rute ditemukan";
    } catch (error) {
      if (current !== requestNumber) return;
      console.error("Kesalahan rute:", error);
      routeStatus.textContent = error.message;
      mapStatus.textContent = "Rute belum tersedia";
      routeCalculated = false;
      calculatingRoute = false;
      recommendedFare.textContent = "Rekomendasi: --";
    } finally {
      if (current === requestNumber && !activeOrderId) searchButton.disabled = false;
    }
  }

  function scheduleRouteCalculation() {
    if (activeOrderId) return;   // lokasi dikunci selama ada pesanan berjalan

    clearTimeout(routeTimer);
    requestNumber++;
    routeCalculated = false;
    calculatingRoute = false;
    lastRoute = null;
    clearMapRoute();

    distanceDisplay.textContent = "-- km";
    durationDisplay.textContent = "--";
    recommendedFare.textContent = "Rekomendasi: --";
    recommendedFare.classList.remove("minimum-reached");
    recommendedFareValue = minimumFare = maximumFare = 0;
    searchButton.disabled = false;

    if (!pickupInput.value.trim() || !destinationInput.value.trim()) {
      routeStatus.textContent = "Isi lokasi jemput dan tujuan untuk menghitung rute.";
      mapStatus.textContent = "Menunggu lokasi";
      return;
    }
    routeStatus.textContent = "Menunggu input lokasi selesai...";
    routeTimer = setTimeout(processRoute, 1200);
  }

  [pickupInput, destinationInput].forEach(function (input) {
    input.addEventListener("input", scheduleRouteCalculation);
  });

  swapLocationButton.addEventListener("click", function () {
    if (activeOrderId) return;
    const tmp = pickupInput.value;
    pickupInput.value = destinationInput.value;
    destinationInput.value = tmp;
    scheduleRouteCalculation();
  });

  currentLocationButton.addEventListener("click", function () {
    if (activeOrderId) return;
    if (!navigator.geolocation) {
      routeStatus.textContent = "Browser tidak mendukung fitur lokasi.";
      return;
    }
    routeStatus.textContent = "Mengambil lokasi GPS...";
    navigator.geolocation.getCurrentPosition(
      async function (position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        try {
          const url = new URL("https://nominatim.openstreetmap.org/reverse");
          url.searchParams.set("format", "jsonv2");
          url.searchParams.set("lat", lat);
          url.searchParams.set("lon", lon);
          url.searchParams.set("accept-language", "id");
          const data = await fetchJson(url.toString());
          pickupInput.value = data.display_name || lat + ", " + lon;
        } catch (error) {
          // Alamat gagal dibaca, koordinat tetap bisa dipakai sebagai teks lokasi.
          pickupInput.value = lat.toFixed(6) + ", " + lon.toFixed(6);
        }
        scheduleRouteCalculation();
      },
      function () {
        routeStatus.textContent = "Tidak dapat mengambil lokasi. Izinkan akses GPS pada browser.";
      },
      { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 },
    );
  });

  // =========================================================
  // 9. TAMPILAN PER TAHAP
  // =========================================================

  function lockForm(locked) {
    [pickupInput, destinationInput].forEach(function (input) {
      input.readOnly = locked;
    });
    [currentLocationButton, swapLocationButton, decreaseFareButton, increaseFareButton].forEach(function (btn) {
      btn.disabled = locked;
    });
    searchButton.disabled = locked;
  }

  function stopClocks() {
    clearInterval(searchClock);
    clearInterval(waitClock);
    searchClock = waitClock = null;
  }

  function showStage(stage) {
    if (shownStage === stage) return;
    shownStage = stage;

    driverSearchCard.hidden = stage !== "searching";
    driverArrivalView.hidden = stage !== "arriving";
    driverArrivedView.hidden = stage !== "arrived";
    passengerOnboardView.hidden = stage !== "onboard";
    if (stage !== "searching") incomingOffersSection.hidden = true;

    bookingPage.classList.toggle("driver-arriving", stage === "arriving" || stage === "arrived");
    bookingPage.classList.toggle("driver-arrived", stage === "arrived");
    bookingPage.classList.toggle("passenger-onboard", stage === "onboard");

    if (stage !== "searching") clearInterval(searchClock);
    if (stage !== "arrived") clearInterval(waitClock);
    if (stage === "arriving" || stage === "arrived" || stage === "onboard") {
      // Rute driver menuju jemput hanya untuk tahap "arriving"
      if (stage !== "arriving" && driverRouteLayer && map) {
        map.removeLayer(driverRouteLayer);
        driverRouteLayer = null;
        driverRouteStage = null;
      }
      const target = stage === "arriving" ? driverArrivalView : stage === "arrived" ? driverArrivedView : passengerOnboardView;
      target.scrollIntoView({ behavior: "smooth", block: "start" });
    }
  }

  function resetAll(message) {
    clearInterval(pollTimer);
    pollTimer = null;
    stopClocks();

    activeOrderId = 0;
    selectedOffer = null;
    offersSignature = "";
    lastDriverPos = null;
    lastSpeed = null;
    shownStage = "";   // paksa showStage menerapkan ulang
    showStage("form");

    driverOffersList.innerHTML = "";
    selectedDriverSection.hidden = true;
    bookingStatusMessage.textContent = "";
    clearDriverLayers();
    lockForm(false);

    searchButton.textContent = "CARI TAWARAN";
    if (message) routeStatus.textContent = message;
    mapStatus.textContent = routeCalculated ? "Rute ditemukan" : "Menunggu lokasi";

    if (lastRoute && routeLayer && map) {
      map.fitBounds(routeLayer.getBounds(), { padding: [55, 55] });
    }
  }

  // ----- Tahap 1: mencari driver dan tawaran masuk -----

  function startSearchClock(startedAt) {
    clearInterval(searchClock);
    searchStartedAt = startedAt || Date.now();
    function tick() {
      const sec = Math.max(0, Math.floor((Date.now() - searchStartedAt) / 1000));
      searchTimer.textContent = "(" + formatClock(sec) + ")";
    }
    tick();
    searchClock = setInterval(tick, 1000);
  }

  function offerEtaMinutes(km) {
    return Math.max(1, Math.round(((Number(km) * DETOUR_FACTOR) / AVG_SPEED_KMH) * 60));
  }

  function offerRatingText(offer) {
    return offer.rating !== null && Number(offer.jumlah_ulasan) > 0
      ? "★ " + offer.rating + " (" + offer.jumlah_ulasan + " ulasan)"
      : "Belum ada ulasan";
  }

  function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  function renderOffers(offers) {
    const signature = JSON.stringify(offers.map(function (o) {
      return [o.id_penawaran, o.harga_tawar, o.jarak_jemput_km];
    }));
    if (signature === offersSignature) return;
    offersSignature = signature;

    // Tawaran yang dipilih hilang (driver diambil pesanan lain)? Batalkan pilihan.
    if (selectedOffer && !offers.some(function (o) { return o.id_penawaran === selectedOffer.id_penawaran; })) {
      selectedOffer = null;
      selectedDriverSection.hidden = true;
      bookingStatusMessage.textContent = "Tawaran yang kamu pilih sudah tidak tersedia. Pilih tawaran lain.";
    }

    driverOffersList.innerHTML = "";

    if (!offers.length) {
      driverOffersList.appendChild(el("p", "no-offers-message", "Belum ada penawaran."));
      return;
    }

    offers.forEach(function (offer) {
      const card = el("div", "driver-offer-item");
      card.dataset.offerId = offer.id_penawaran;
      if (selectedOffer && selectedOffer.id_penawaran === offer.id_penawaran) {
        card.classList.add("selected");
      }

      const top = el("div", "driver-offer-top");
      const profile = el("div", "driver-profile");
      profile.appendChild(el("div", "driver-avatar", initialsOf(offer.nama_driver)));

      const details = el("div", "driver-details");
      details.appendChild(el("strong", "", offer.nama_driver));
      details.appendChild(el("p", "", offer.merek_tipe + " • " + offer.plat_nomor));
      details.appendChild(el("span", "driver-rating", offerRatingText(offer)));
      profile.appendChild(details);

      const fare = el("div", "driver-fare");
      fare.appendChild(el("small", "", "TAWARAN"));
      fare.appendChild(el("strong", "", formatRupiah(offer.harga_tawar)));

      top.appendChild(profile);
      top.appendChild(fare);

      const arrival = el(
        "div",
        "driver-arrival",
        "Tiba ± " + offerEtaMinutes(offer.jarak_jemput_km) + " menit (" +
          Number(offer.jarak_jemput_km).toLocaleString("id-ID") + " km dari titik jemput)",
      );

      const button = el("button", "choose-offer-button", "Pilih Penawaran");
      button.type = "button";
      button.addEventListener("click", function () {
        selectOffer(offer);
      });

      card.appendChild(top);
      card.appendChild(arrival);
      card.appendChild(button);
      driverOffersList.appendChild(card);
    });
  }

  function initialsOf(name) {
    const words = String(name || "").trim().split(/\s+/);
    if (words.length >= 2) return (words[0][0] + words[1][0]).toUpperCase();
    return (words[0] || "?").slice(0, 2).toUpperCase();
  }

  function selectOffer(offer) {
    selectedOffer = offer;
    bookingStatusMessage.textContent = "";

    driverOffersList.querySelectorAll(".driver-offer-item").forEach(function (card) {
      card.classList.toggle("selected", Number(card.dataset.offerId) === offer.id_penawaran);
    });

    selectedDriverInfo.innerHTML = "";
    const box = el("div", "selected-driver-info");
    box.appendChild(el("strong", "", offer.nama_driver));
    box.appendChild(el("p", "", offer.merek_tipe + " • " + offer.plat_nomor));
    box.appendChild(el("p", "", "Harga disepakati: " + formatRupiah(offer.harga_tawar)));
    selectedDriverInfo.appendChild(box);

    selectedDriverSection.hidden = false;
    confirmBookingButton.disabled = false;
    selectedDriverSection.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }

  confirmBookingButton.addEventListener("click", async function () {
    if (!selectedOffer || !activeOrderId) return;

    confirmBookingButton.disabled = true;
    bookingStatusMessage.textContent = "Mengonfirmasi driver...";

    try {
      await api("order/choose-offer", {
        body: { id_pesanan: activeOrderId, id_penawaran: selectedOffer.id_penawaran },
      });
      bookingStatusMessage.textContent = "";
      selectedOffer = null;
      await pollOnce();   // langsung pindah ke tahap "driver menuju lokasi"
    } catch (error) {
      if (error.status === 401) return goToLogin();
      bookingStatusMessage.textContent = error.message;
      confirmBookingButton.disabled = false;
      if (error.status === 404 || error.status === 409) {
        selectedOffer = null;
        selectedDriverSection.hidden = true;
        offersSignature = "";
        pollOnce();
      }
    }
  });

  function renderSearching(data) {
    const offers = data.offers || [];
    showStage("searching");

    if (offers.length) {
      driverSearchTitle.textContent = offers.length + " Penawaran Driver Masuk";
      setText("driverSearchHeading", "◎ " + offers.length + " penawaran masuk");
      driverSearchDescription.textContent = "Pilih salah satu penawaran dari mitra pengemudi";
      driverSearchMessage.textContent = "Driver di sekitar lokasi jemput mengirim penawaran harga. Pilih yang kamu inginkan.";
      offersDescription.textContent = "Pilih penawaran dari mitra pengemudi";
      offersStatus.textContent = offers.length + " PENAWARAN";
      incomingOffersSection.hidden = false;
      routeStatus.textContent = offers.length + " driver mengirim tawaran. Silakan pilih salah satu.";
    } else {
      driverSearchTitle.textContent = "Mencari Driver EV...";
      setText("driverSearchHeading", "◎ Belum ada penawaran");
      driverSearchDescription.textContent = "Menghubungi mitra pengemudi terdekat";
      driverSearchMessage.textContent = "Sedang mencari driver di sekitar lokasi jemput...";
      incomingOffersSection.hidden = true;
      routeStatus.textContent = "Pesanan terkirim. Menunggu tawaran driver...";
    }
    renderOffers(offers);
  }

  // ----- Tahap 2 sampai 4: driver menuju, tiba, perjalanan -----

  function driverCardData(driver) {
    const d = driver || {};
    const ratingText = d.rating !== null && d.rating !== undefined && Number(d.jumlah_ulasan) > 0
      ? "★ " + d.rating + " · " + d.jumlah_trip + " trip sukses"
      : "Mitra baru · " + (d.jumlah_trip || 0) + " trip sukses";
    return {
      name: d.nama || "Driver VOLTARA",
      rating: ratingText,
      vehicle: d.merek_tipe || "Kendaraan VOLTARA",
      plate: d.plat_nomor || "-",
      phone: d.no_hp || "",
      lat: d.lat !== null && d.lat !== undefined ? Number(d.lat) : null,
      lng: d.lng !== null && d.lng !== undefined ? Number(d.lng) : null,
    };
  }

  /** Kecepatan dari dua posisi GPS berurutan, dalam km/jam. */
  function driverSpeed(lat, lng) {
    if (lat === null) return lastSpeed;
    const now = Date.now();
    if (lastDriverPos && (lastDriverPos.lat !== lat || lastDriverPos.lng !== lng)) {
      const hours = (now - lastDriverPos.at) / 3600000;
      if (hours > 0) {
        const kmh = haversineKm(lastDriverPos.lat, lastDriverPos.lng, lat, lng) / hours;
        lastSpeed = Math.min(120, Math.round(kmh));
      }
      lastDriverPos = { lat: lat, lng: lng, at: now };
    } else if (!lastDriverPos) {
      lastDriverPos = { lat: lat, lng: lng, at: now };
    }
    return lastSpeed;
  }

  function etaMinutes(fromLat, fromLng, toLat, toLng) {
    if (fromLat === null) return null;
    const km = haversineKm(fromLat, fromLng, toLat, toLng) * DETOUR_FACTOR;
    return Math.max(0, Math.round((km / AVG_SPEED_KMH) * 60));
  }

  function fillRouteTexts(prefix, order) {
    setText(prefix + "Pickup", order.alamat_jemput);
    setText(prefix + "PickupDetail", order.alamat_jemput);
    setText(prefix + "Destination", order.alamat_tujuan);
    setText(prefix + "DestinationDetail", order.alamat_tujuan);
    setText(prefix + "Passenger", (bookingPage.dataset.passenger || "Kamu") + " (1 Orang)");
  }

  async function drawDriverRouteToPickup(d, order) {
    if (!map || d.lat === null || driverRouteStage === "pickup") return;
    driverRouteStage = "pickup";   // tandai dulu supaya polling berikutnya tidak menggambar dua kali

    const pickup = { lat: Number(order.jemput_lat), lon: Number(order.jemput_lng) };
    const route = await calculateRoute({ lat: d.lat, lon: d.lng }, pickup);

    if (driverRouteStage !== "pickup") return;   // tahap sudah berganti selagi menunggu
    if (driverRouteLayer) map.removeLayer(driverRouteLayer);

    const points = route.geometry.coordinates.map(function (p) { return [p[1], p[0]]; });
    driverRouteLayer = L.polyline(points, {
      color: "#164e3b", weight: 5, opacity: 0.8, dashArray: "9, 7",
    }).addTo(map);

    map.fitBounds(L.latLngBounds(points.concat([[pickup.lat, pickup.lon]])), { padding: [55, 55] });
  }

  function renderArriving(data) {
    const order = data.order;
    const d = driverCardData(data.driver);
    showStage("arriving");

    setText("arrivalDriverPhoto", "🧑");
    setText("arrivalDriverName", d.name);
    setText("arrivalDriverRating", d.rating);
    setText("arrivalDriverVehicle", d.vehicle);
    setText("arrivalDriverPlate", d.plate);
    setContact("arrivalWhatsapp", "arrivalPhone", d.phone);
    fillRouteTexts("arrival", order);
    setText("arrivalStatusTitle", "Driver menuju lokasi kamu");

    const eta = etaMinutes(d.lat, d.lng, Number(order.jemput_lat), Number(order.jemput_lng));
    setText("arrivalETA", eta === null ? "-- mnt" : Math.max(1, eta) + " mnt");
    const speed = driverSpeed(d.lat, d.lng);
    setText("arrivalSpeed", speed === null ? "-- km/jam" : speed + " km/jam");

    mapStatus.textContent = "Driver menuju titik jemput";
    routeStatus.textContent = d.name + " sedang menuju lokasi jemput.";
    updateDriverMarker(d.lat, d.lng, d.name);
    drawDriverRouteToPickup(d, order);
  }

  function ensureWaitClock(idPesanan) {
    const key = "voltara_arrived_" + idPesanan;
    let startedAt = Number(sessionStorage.getItem(key)) || 0;
    if (!startedAt) {
      startedAt = Date.now();
      sessionStorage.setItem(key, String(startedAt));
    }
    clearInterval(waitClock);

    function tick() {
      const left = Math.max(0, WAIT_SECONDS - Math.floor((Date.now() - startedAt) / 1000));
      setText("arrivalWaitingTimer", formatClock(left));
      if (left === 0) clearInterval(waitClock);
    }
    tick();
    waitClock = setInterval(tick, 1000);
    return startedAt;
  }

  function renderArrived(data) {
    const order = data.order;
    const d = driverCardData(data.driver);
    showStage("arrived");

    setText("arrivedDriverPhoto", "🧑");
    setText("arrivedDriverName", d.name);
    setText("arrivedDriverRating", d.rating);
    setText("arrivedDriverVehicle", d.vehicle);
    setText("arrivedDriverPlate", d.plate);
    setContact("arrivedWhatsapp", "arrivedPhone", d.phone);
    fillRouteTexts("arrived", order);
    setText("arrivedStatusTitle", "Driver sampai di titik jemput");

    const startedAt = ensureWaitClock(order.id_pesanan);
    const when = new Date(startedAt);
    setText("arrivedTimeText", d.name + " sudah tiba di titik jemput");
    setText("arrivedClockText", String(when.getHours()).padStart(2, "0") + ":" + String(when.getMinutes()).padStart(2, "0"));

    mapStatus.textContent = "Driver tiba di titik jemput";
    routeStatus.textContent = d.name + " sudah tiba. Temui driver di titik jemput.";
    updateDriverMarker(d.lat, d.lng, d.name);
  }

  function renderOnboard(data) {
    const order = data.order;
    const d = driverCardData(data.driver);
    showStage("onboard");

    setText("onboardDriverPhoto", "🧑");
    setText("onboardDriverName", d.name);
    setText("onboardDriverRating", d.rating);
    setText("onboardDriverVehicle", d.vehicle);
    setText("onboardDriverPlate", d.plate);
    setContact("onboardWhatsapp", "onboardPhone", d.phone);
    fillRouteTexts("onboard", order);

    const eta = etaMinutes(d.lat, d.lng, Number(order.tujuan_lat), Number(order.tujuan_lng));
    setText("onboardETA", eta === null ? "-- mnt" : Math.max(1, eta) + " mnt");
    const speed = driverSpeed(d.lat, d.lng);
    setText("onboardSpeed", speed === null ? "-- km/jam" : speed + " km/jam");

    setText("onboardAgreedPrice", formatRupiah(order.harga_sepakat || order.harga_awal));
    setText("onboardRecommendedFare", "Saran: " + formatRupiah(fareCalc(Number(order.jarak_km)).rekomendasi));

    mapStatus.textContent = "Perjalanan menuju tujuan berlangsung";
    routeStatus.textContent = "Perjalanan sedang berlangsung.";
    updateDriverMarker(d.lat, d.lng, d.name);
  }

  // =========================================================
  // 10. POLLING order/status
  // =========================================================

  function applyState(data) {
    const order = data.order;
    if (!order) {
      resetAll();
      return;
    }

    switch (order.status) {
      case "mencari":
      case "menawar":
        renderSearching(data);
        break;
      case "diterima":
        renderArriving(data);
        break;
      case "tiba":
        renderArrived(data);
        break;
      case "berjalan":
        renderOnboard(data);
        break;
      case "selesai":
        clearInterval(pollTimer);
        routeStatus.textContent = "Perjalanan selesai. Membuka struk...";
        window.location.href = "pemesanan-selesai.php?id=" + order.id_pesanan;
        break;
      case "dibatalkan":
        resetAll("Pesanan dibatalkan.");
        break;
    }
  }

  async function pollOnce() {
    if (!activeOrderId || pollBusy) return;
    pollBusy = true;
    try {
      const data = await api("order/status", { params: { id_pesanan: activeOrderId } });
      pollFailures = 0;
      applyState(data);
    } catch (error) {
      if (error.status === 401) return goToLogin();
      if (error.status === 404) {
        resetAll("Pesanan tidak ditemukan.");
        return;
      }
      pollFailures++;
      routeStatus.textContent = "Koneksi bermasalah, mencoba menghubungkan lagi...";
    } finally {
      pollBusy = false;
    }
  }

  function startPolling(idPesanan) {
    activeOrderId = idPesanan;
    clearInterval(pollTimer);
    pollTimer = setInterval(pollOnce, POLL_MS);
    pollOnce();
  }

  // =========================================================
  // 11. BUAT PESANAN
  // =========================================================

  bookingForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    if (activeOrderId) return;

    if (calculatingRoute) {
      routeStatus.textContent = "Tunggu hingga perhitungan rute selesai.";
      return;
    }
    if (!routeCalculated || !lastRoute) {
      routeStatus.textContent = "Masukkan lokasi jemput dan tujuan terlebih dahulu.";
      return;
    }

    const price = Number(fareInput.value);
    if (price < minimumFare || price > maximumFare) {
      routeStatus.textContent =
        "Tawaran harus antara " + formatRupiah(minimumFare) + " dan " + formatRupiah(maximumFare) + ".";
      return;
    }

    searchButton.disabled = true;
    routeStatus.textContent = "Mengirim pesananmu...";

    try {
      const created = await api("order/create", {
        body: {
          alamat_jemput: pickupInput.value.trim(),
          jemput_lat: lastRoute.pickup.lat,
          jemput_lng: lastRoute.pickup.lon,
          alamat_tujuan: destinationInput.value.trim(),
          tujuan_lat: lastRoute.destination.lat,
          tujuan_lng: lastRoute.destination.lon,
          jarak_km: lastRoute.distanceKm,
          harga_awal: price,
        },
      });

      lockForm(true);
      searchButton.textContent = "PENCARIAN BERLANGSUNG";
      startSearchClock(Date.now());
      startPolling(created.id_pesanan);
    } catch (error) {
      if (error.status === 401) return goToLogin();
      routeStatus.textContent = error.message;
      searchButton.disabled = false;

      // 409: sudah ada pesanan berjalan, pulihkan tampilannya.
      if (error.status === 409) restoreActiveOrder();
    }
  });

  // =========================================================
  // 12. PEMBATALAN
  // =========================================================

  async function cancelOrder() {
    if (!activeOrderId) return;
    if (!window.confirm("Batalkan pesanan ini?")) return;

    [cancelBookingButton, cancelSelectedButton, arrivalCancelButton].forEach(function (btn) {
      if (btn) btn.disabled = true;
    });

    try {
      await api("order/cancel", { body: { id_pesanan: activeOrderId } });
      resetAll("Pesanan dibatalkan.");
    } catch (error) {
      if (error.status === 401) return goToLogin();
      routeStatus.textContent = error.message;   // misalnya perjalanan sudah berjalan
      pollOnce();
    } finally {
      [cancelBookingButton, cancelSelectedButton, arrivalCancelButton].forEach(function (btn) {
        if (btn) btn.disabled = false;
      });
    }
  }

  [cancelBookingButton, cancelSelectedButton, arrivalCancelButton].forEach(function (btn) {
    if (btn) btn.addEventListener("click", cancelOrder);
  });

  // =========================================================
  // 13. TOMBOL TAHAP TIBA DAN PERJALANAN
  // =========================================================

  const readyButton = $("passengerReadyButton");
  if (readyButton) {
    readyButton.addEventListener("click", function () {
      // Server tidak punya status "penumpang menuju lokasi", jadi ini hanya penanda tampilan.
      // Tampilan perjalanan baru muncul saat driver menekan "Mulai Perjalanan".
      readyButton.disabled = true;
      readyButton.textContent = "Silakan naik, driver akan memulai perjalanan";
    });
  }

  const sosButton = $("onboardSosButton");
  if (sosButton) {
    sosButton.addEventListener("click", function () {
      window.alert("Bantuan SOS VOLTARA aktif. Hubungi 112 jika membutuhkan bantuan segera.");
    });
  }

  const shareButton = $("onboardShareButton");
  if (shareButton) {
    shareButton.addEventListener("click", function () {
      const text =
        "Perjalanan VOLTARA dari " + pickupInput.value.trim() + " ke " + destinationInput.value.trim() +
        " bersama " + ($("onboardDriverName") ? $("onboardDriverName").textContent : "driver") +
        " (" + ($("onboardDriverPlate") ? $("onboardDriverPlate").textContent : "-") + ").";
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).catch(function () {});
      }
      window.alert("Info rute perjalanan disalin:\n" + text);
    });
  }

  // =========================================================
  // 14. PULIHKAN PESANAN AKTIF SAAT HALAMAN DIBUKA ULANG
  // =========================================================

  async function restoreActiveOrder() {
    let data;
    try {
      data = await api("order/status");
    } catch (error) {
      if (error.status === 401) goToLogin();
      return false;
    }
    if (!data.order) return false;

    const o = data.order;
    pickupInput.value = o.alamat_jemput;
    destinationInput.value = o.alamat_tujuan;

    const pickup = { lat: Number(o.jemput_lat), lon: Number(o.jemput_lng), name: o.alamat_jemput };
    const destination = { lat: Number(o.tujuan_lat), lon: Number(o.tujuan_lng), name: o.alamat_tujuan };
    lastRoute = { pickup: pickup, destination: destination, distanceKm: Number(o.jarak_km), estimated: false };

    const fare = fareCalc(Number(o.jarak_km));
    recommendedFareValue = fare.rekomendasi;
    minimumFare = Number(o.tarif_min);
    maximumFare = Number(o.tarif_max);
    currentFare = Number(o.harga_awal);
    routeCalculated = true;
    updateFareDisplay();
    updateRecommendationStatus();

    distanceDisplay.textContent = Number(o.jarak_km).toLocaleString("id-ID", { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + " km";

    lockForm(true);
    searchButton.textContent = "PESANAN BERJALAN";
    startSearchClock(parseServerTime(o.created_at));

    // Gambar rute pesanan (geometri tidak disimpan di database, jadi dihitung ulang)
    calculateRoute(pickup, destination).then(function (route) {
      durationDisplay.textContent = formatDuration(route.duration);
      displayRoute(pickup, destination, route.geometry.coordinates);
    });

    activeOrderId = Number(o.id_pesanan);
    applyState(data);
    startPolling(activeOrderId);
    return true;
  }

  // =========================================================
  // 15. JALANKAN
  // =========================================================

  loadLeaflet()
    .then(function () {
      initializeMap();
      return restoreActiveOrder();
    })
    .then(function (restored) {
      // Tidak ada pesanan aktif: pakai lokasi dari tautan (?pickup=...&destination=...) jika ada.
      if (!restored && pickupInput.value.trim() && destinationInput.value.trim()) {
        scheduleRouteCalculation();
      }
    })
    .catch(function (error) {
      console.error("Kesalahan peta:", error);
      mapStatus.textContent = "Peta gagal dimuat";
      routeStatus.textContent = error.message || "Gagal memuat peta. Periksa koneksi internet.";
    });
});
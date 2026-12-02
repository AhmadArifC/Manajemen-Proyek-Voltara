document.addEventListener("DOMContentLoaded", function () {
  const pickupInput = document.getElementById("pickup");
  const destinationInput = document.getElementById("destination");

  const bookingForm = document.getElementById("bookingForm");
  const searchButton = document.getElementById("searchDriverButton");

  const currentLocationButton = document.getElementById("currentLocation");
  const swapLocationButton = document.getElementById("swapLocation");

  const distanceDisplay = document.getElementById("routeDistance");
  const durationDisplay = document.getElementById("routeDuration");
  const routeStatus = document.getElementById("routeStatus");
  const mapStatus = document.getElementById("mapStatus");

  const fareDisplay = document.getElementById("fareDisplay");
  const fareInput = document.getElementById("fareInput");
  const recommendedFare = document.getElementById("recommendedFare");

  const decreaseFareButton = document.getElementById("decreaseFare");
  const increaseFareButton = document.getElementById("increaseFare");

  // VALIDASI ELEMEN HTML
  const requiredElements = [
    pickupInput,
    destinationInput,
    bookingForm,
    searchButton,
    currentLocationButton,
    swapLocationButton,
    distanceDisplay,
    durationDisplay,
    routeStatus,
    mapStatus,
    fareDisplay,
    fareInput,
    recommendedFare,
    decreaseFareButton,
    increaseFareButton,
  ];

  if (requiredElements.some((element) => !element)) {
    console.error("Ada elemen HTML yang tidak ditemukan. Periksa ID pada PHP.");
    return;
  }

  // KONFIGURASI
  const DEFAULT_CENTER = [-7.545, 112.233];

  const RATE_PER_KM = 1500;
  const MINIMUM_FARE = 15000;
  const FARE_STEP = 1000;

  let map = null;
  let pickupMarker = null;
  let destinationMarker = null;
  let routeLayer = null;

  let currentFare = Number(fareInput.value) || 45000;
  let recommendedFareValue = 0;
  let minimumFare = 0;

  let routeCalculated = false;
  let lastRoute = null;
  let pollTimer = null;
  let calculatingRoute = false;

  let routeTimer = null;
  let requestNumber = 0;
  let lastGeocodeTime = 0;

  // FORMAT RUPIAH
  function formatRupiah(value) {
    return "Rp" + Number(value).toLocaleString("id-ID");
  }

  // FORMAT JARAK
  function formatDistance(meters) {
    return (
      (meters / 1000).toLocaleString("id-ID", {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
      }) + " km"
    );
  }

  // FORMAT DURASI
  function formatDuration(seconds) {
    const totalMinutes = Math.round(seconds / 60);
    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;

    if (hours > 0) {
      return hours + "j " + minutes + "m";
    }

    return minutes + " menit";
  }

  // UPDATE TAMPILAN HARGA
  function updateFareDisplay() {
    fareDisplay.textContent = formatRupiah(currentFare);
    fareInput.value = currentFare;
  }

  // UPDATE REKOMENDASI
  function updateRecommendationStatus() {
    if (!routeCalculated) return;

    if (currentFare <= minimumFare) {
      recommendedFare.textContent = "Tarif minimum tercapai";
      recommendedFare.classList.add("minimum-reached");
    } else {
      recommendedFare.textContent =
        "Rekomendasi: " + formatRupiah(recommendedFareValue);

      recommendedFare.classList.remove("minimum-reached");
    }
  }

  // HITUNG REKOMENDASI TARIF
  function calculateRecommendedFare(distanceKm) {
    const calculatedFare = distanceKm * RATE_PER_KM;

    return Math.max(MINIMUM_FARE, Math.ceil(calculatedFare / 1000) * 1000);
  }

  // HAPUS MARKER DAN RUTE
  function clearMapRoute() {
    if (!map) return;

    if (pickupMarker) {
      map.removeLayer(pickupMarker);
      pickupMarker = null;
    }

    if (destinationMarker) {
      map.removeLayer(destinationMarker);
      destinationMarker = null;
    }

    if (routeLayer) {
      map.removeLayer(routeLayer);
      routeLayer = null;
    }
  }

  // RESET INFORMASI RUTE
  function resetRoute() {
    lastRoute = null;
    requestNumber++;

    routeCalculated = false;
    calculatingRoute = false;

    clearTimeout(routeTimer);
    clearMapRoute();

    distanceDisplay.textContent = "-- km";
    durationDisplay.textContent = "--";

    recommendedFare.textContent = "Rekomendasi: --";
    recommendedFare.classList.remove("minimum-reached");

    recommendedFareValue = 0;
    minimumFare = 0;

    routeStatus.textContent = "Menunggu lokasi jemput dan tujuan.";

    mapStatus.textContent = "Menunggu lokasi";

    searchButton.textContent = "CARI TAWARAN";
    searchButton.disabled = false;
  }

  // TOMBOL KURANG HARGA
  decreaseFareButton.addEventListener("click", function () {
    if (routeCalculated) {
      currentFare = Math.max(minimumFare, currentFare - FARE_STEP);
    } else {
      currentFare = Math.max(1000, currentFare - FARE_STEP);
    }

    updateFareDisplay();
    updateRecommendationStatus();
  });

  // TOMBOL TAMBAH HARGA
  increaseFareButton.addEventListener("click", function () {
    currentFare += FARE_STEP;

    updateFareDisplay();
    updateRecommendationStatus();
  });

  updateFareDisplay();

  // LOAD LEAFLET
  function loadLeaflet() {
    return new Promise(function (resolve, reject) {
      if (window.L) {
        resolve();
        return;
      }

      if (!document.getElementById("leaflet-css")) {
        const css = document.createElement("link");

        css.id = "leaflet-css";
        css.rel = "stylesheet";
        css.href = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css";

        document.head.appendChild(css);
      }

      const existingScript = document.getElementById("leaflet-js");

      if (existingScript) {
        existingScript.addEventListener("load", resolve, {
          once: true,
        });

        existingScript.addEventListener(
          "error",
          function () {
            reject(new Error("Gagal memuat Leaflet."));
          },
          {
            once: true,
          },
        );

        return;
      }

      const script = document.createElement("script");

      script.id = "leaflet-js";
      script.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";

      script.onload = resolve;

      script.onerror = function () {
        reject(new Error("Gagal memuat Leaflet. Periksa koneksi internet."));
      };

      document.head.appendChild(script);
    });
  }

  // INISIALISASI PETA
  function initializeMap() {
    const mapElement = document.getElementById("driverMap");

    if (!mapElement) {
      throw new Error("Elemen #driverMap tidak ditemukan.");
    }

    if (!window.L) {
      throw new Error("Library Leaflet belum dimuat.");
    }

    if (map) return;

    map = L.map(mapElement, {
      center: DEFAULT_CENTER,
      zoom: 11,
    });

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: "&copy; OpenStreetMap contributors",
    }).addTo(map);

    requestAnimationFrame(function () {
      map.invalidateSize(true);
    });

    setTimeout(function () {
      map.invalidateSize(true);
    }, 500);

    mapStatus.textContent = "Peta berhasil dimuat";
  }

  // ICON MARKER
  function createMarkerIcon(type) {
    const symbol = type === "pickup" ? "A" : "B";

    return L.divIcon({
      className: "leaflet-div-icon",
      html: '<div class="custom-map-marker ' + type + '">' + symbol + "</div>",
      iconSize: [34, 34],
      iconAnchor: [17, 17],
    });
  }

  // TAMPILKAN RUTE DI PETA
  function displayRoute(pickup, destination, coordinates) {
    if (!map) {
      throw new Error("Peta belum berhasil diinisialisasi.");
    }

    clearMapRoute();

    pickupMarker = L.marker([pickup.lat, pickup.lon], {
      icon: createMarkerIcon("pickup"),
    }).addTo(map);

    pickupMarker.bindPopup("<strong>Titik Jemput</strong><br>" + pickup.name);

    destinationMarker = L.marker([destination.lat, destination.lon], {
      icon: createMarkerIcon("destination"),
    }).addTo(map);

    destinationMarker.bindPopup(
      "<strong>Tujuan Antar</strong><br>" + destination.name,
    );

    const routeCoordinates = coordinates.map(function (point) {
      return [point[1], point[0]];
    });

    routeLayer = L.polyline(routeCoordinates, {
      color: "#164e3b",
      weight: 5,
      opacity: 0.85,
    }).addTo(map);

    const bounds = L.featureGroup([
      pickupMarker,
      destinationMarker,
      routeLayer,
    ]);

    map.fitBounds(bounds.getBounds(), {
      padding: [55, 55],
    });
  }

  // GEOCODING LOKASI
  async function geocodeAddress(address) {
    const elapsed = Date.now() - lastGeocodeTime;
    const waitTime = Math.max(0, 1100 - elapsed);

    if (waitTime > 0) {
      await new Promise(function (resolve) {
        setTimeout(resolve, waitTime);
      });
    }

    const url = new URL("https://nominatim.openstreetmap.org/search");

    url.searchParams.set("format", "jsonv2");
    url.searchParams.set("q", address);
    url.searchParams.set("limit", "1");
    url.searchParams.set("countrycodes", "id");
    url.searchParams.set("accept-language", "id");

    const response = await fetch(url.toString(), {
      headers: {
        Accept: "application/json",
      },
    });

    lastGeocodeTime = Date.now();

    if (!response.ok) {
      throw new Error("Layanan pencarian lokasi tidak tersedia.");
    }

    const results = await response.json();

    if (!results.length) {
      throw new Error("Lokasi tidak ditemukan: " + address);
    }

    return {
      lat: Number(results[0].lat),
      lon: Number(results[0].lon),
      name: results[0].display_name,
    };
  }

  // HITUNG RUTE KENDARAAN
  async function calculateRoute(pickup, destination) {
    const url =
      "https://router.project-osrm.org/route/v1/driving/" +
      pickup.lon +
      "," +
      pickup.lat +
      ";" +
      destination.lon +
      "," +
      destination.lat +
      "?overview=full&geometries=geojson&steps=false";

    const response = await fetch(url);

    if (!response.ok) {
      throw new Error("Layanan perhitungan rute tidak tersedia.");
    }

    const data = await response.json();

    if (data.code !== "Ok" || !data.routes.length) {
      throw new Error("Rute kendaraan tidak ditemukan.");
    }

    return data.routes[0];
  }

  // PROSES PERHITUNGAN RUTE OTOMATIS
  async function processRoute() {
    const currentRequest = ++requestNumber;

    const pickupAddress = pickupInput.value.trim();
    const destinationAddress = destinationInput.value.trim();

    if (!pickupAddress || !destinationAddress) {
      return;
    }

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
    recommendedFare.classList.remove("minimum-reached");

    routeStatus.textContent = "Sedang mencari koordinat lokasi...";
    mapStatus.textContent = "Mencari lokasi";

    searchButton.disabled = true;

    try {
      const pickup = await geocodeAddress(pickupAddress);

      if (currentRequest !== requestNumber) return;

      const destination = await geocodeAddress(destinationAddress);

      if (currentRequest !== requestNumber) return;

      routeStatus.textContent = "Menghitung jarak dan estimasi perjalanan...";

      const route = await calculateRoute(pickup, destination);
            lastRoute = { pickup: pickup, destination: destination, distanceKm: route.distance / 1000 };

      if (currentRequest !== requestNumber) return;

      displayRoute(pickup, destination, route.geometry.coordinates);

      distanceDisplay.textContent = formatDistance(route.distance);

      durationDisplay.textContent = formatDuration(route.duration);

      const distanceKm = route.distance / 1000;

      recommendedFareValue = calculateRecommendedFare(distanceKm);

      // BATAS MINIMUM 90% DARI TARIF REKOMENDASI
      minimumFare =
        Math.ceil((recommendedFareValue * 0.9) / FARE_STEP) * FARE_STEP;

      currentFare = recommendedFareValue;

      updateFareDisplay();

      routeCalculated = true;
      calculatingRoute = false;

      updateRecommendationStatus();

      routeStatus.textContent =
        "Rute berhasil dihitung. Atur nominal penawaranmu.";

      mapStatus.textContent = "Rute ditemukan";
    } catch (error) {
      if (currentRequest !== requestNumber) return;

      console.error("Kesalahan rute:", error);

      routeStatus.textContent = error.message;
      mapStatus.textContent = "Rute belum tersedia";

      routeCalculated = false;
      calculatingRoute = false;

      recommendedFare.textContent = "Rekomendasi: --";
      recommendedFare.classList.remove("minimum-reached");
    } finally {
      if (currentRequest === requestNumber) {
        searchButton.disabled = false;
      }
    }
  }

  // OTOMATIS HITUNG RUTE SETELAH INPUT SELESAI
  function scheduleRouteCalculation() {
    clearTimeout(routeTimer);

    resetRoute();

    const pickupAddress = pickupInput.value.trim();
    const destinationAddress = destinationInput.value.trim();

    if (!pickupAddress || !destinationAddress) {
      routeStatus.textContent =
        "Isi lokasi jemput dan tujuan untuk menghitung rute.";

      return;
    }

    routeStatus.textContent = "Menunggu input lokasi selesai...";

    routeTimer = setTimeout(function () {
      processRoute();
    }, 1200);
  }

  // PANTAU PERUBAHAN INPUT LOKASI
  [pickupInput, destinationInput].forEach(function (input) {
    input.addEventListener("input", scheduleRouteCalculation);
  });

  // TUKAR LOKASI
  swapLocationButton.addEventListener("click", function () {
    const temporaryValue = pickupInput.value;

    pickupInput.value = destinationInput.value;
    destinationInput.value = temporaryValue;

    scheduleRouteCalculation();
  });

  // GPS PENGGUNA
  currentLocationButton.addEventListener("click", function () {
    if (!navigator.geolocation) {
      routeStatus.textContent = "Browser tidak mendukung fitur lokasi.";

      return;
    }

    routeStatus.textContent = "Mengambil lokasi GPS...";

    navigator.geolocation.getCurrentPosition(
      async function (position) {
        try {
          const latitude = position.coords.latitude;
          const longitude = position.coords.longitude;

          const url = new URL("https://nominatim.openstreetmap.org/reverse");

          url.searchParams.set("format", "jsonv2");
          url.searchParams.set("lat", latitude);
          url.searchParams.set("lon", longitude);
          url.searchParams.set("accept-language", "id");

          const response = await fetch(url.toString());

          if (!response.ok) {
            throw new Error("Gagal membaca alamat GPS.");
          }

          const data = await response.json();

          pickupInput.value = data.display_name || latitude + ", " + longitude;

          scheduleRouteCalculation();
        } catch (error) {
          routeStatus.textContent = error.message;
        }
      },

      function () {
        routeStatus.textContent =
          "Tidak dapat mengambil lokasi. Izinkan akses GPS pada browser.";
      },

      {
        enableHighAccuracy: true,
        timeout: 15000,
        maximumAge: 0,
      },
    );
  });

  const API = "/voltara-app/api/index.php";

  async function apiCall(route, body) {
    const options = body
      ? { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(body) }
      : {};
    const response = await fetch(API + "?r=" + route, options);
    const json = await response.json();
    if (!json.ok) {
      const error = new Error(json.message);
      error.status = response.status;
      throw error;
    }
    return json.data;
  }

  async function submitOrder(pickupText, destinationText, price) {
    if (!lastRoute) return;

    searchButton.disabled = true;
    routeStatus.textContent = "Mengirim pesananmu...";

    try {
      const order = await apiCall("order/create", {
        alamat_jemput: pickupText,
        jemput_lat: lastRoute.pickup.lat,
        jemput_lng: lastRoute.pickup.lon,
        alamat_tujuan: destinationText,
        tujuan_lat: lastRoute.destination.lat,
        tujuan_lng: lastRoute.destination.lon,
        jarak_km: lastRoute.distanceKm,
        harga_awal: price,
      });

      routeStatus.textContent = "Pesanan terkirim. Menunggu tawaran driver...";
      pollOrder(order.id_pesanan);
    } catch (error) {
      if (error.status === 401 || error.status === 403) {
        window.location.href = "/voltara-app/views/pages/public/login.php";
        return;
      }
      routeStatus.textContent = error.message;
      searchButton.disabled = false;
    }
  }

  function pollOrder(idPesanan) {
    clearInterval(pollTimer);

    pollTimer = setInterval(async function () {
      try {
        const data = await apiCall("order/status&id_pesanan=" + idPesanan);
        const status = data.order.status;

        if (status === "menawar") {
          routeStatus.textContent = data.offers.length + " driver mengirim tawaran.";
          // TODO tim frontend: tampilkan data.offers sebagai kartu, tombol pilih memanggil
          // apiCall("order/choose-offer", { id_pesanan: idPesanan, id_penawaran: ... })
        }

        if (status !== "mencari" && status !== "menawar") {
          clearInterval(pollTimer);
          routeStatus.textContent = "Status pesanan: " + status;
        }
      } catch (error) {
        clearInterval(pollTimer);
        routeStatus.textContent = error.message;
      }
    }, 4000);
  }

  // TOMBOL CARI TAWARAN: UNTUK MENCARI DRIVER
  bookingForm.addEventListener("submit", function (event) {
    event.preventDefault();

    if (calculatingRoute) {
      routeStatus.textContent = "Tunggu hingga perhitungan rute selesai.";

      return;
    }

    if (!routeCalculated) {
      routeStatus.textContent =
        "Masukkan lokasi jemput dan tujuan terlebih dahulu.";

      return;
    }

    const pickup = pickupInput.value.trim();
    const destination = destinationInput.value.trim();
    const price = Number(fareInput.value);

    if (price < minimumFare) {
      routeStatus.textContent =
        "Nominal penawaran tidak boleh di bawah tarif minimum.";

      return;
    }

    submitOrder(pickup, destination, price);
  });

  // JALANKAN PETA
  loadLeaflet()
    .then(function () {
      initializeMap();

      // Jika kedua lokasi sudah terisi, hitung rute
      if (pickupInput.value.trim() && destinationInput.value.trim()) {
        scheduleRouteCalculation();
      }
    })
    .catch(function (error) {
      console.error("Kesalahan Leaflet:", error);

      mapStatus.textContent = "Peta gagal dimuat";

      routeStatus.textContent =
        error.message || "Gagal memuat peta. Periksa koneksi internet.";
    });
});

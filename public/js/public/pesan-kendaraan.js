document.addEventListener("DOMContentLoaded", function () {
  // =========================================================
  // 1. ELEMEN HTML
  // =========================================================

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

  const driverArrivalView = document.getElementById("driverArrivalView");

  const arrivalDriverPhoto = document.getElementById("arrivalDriverPhoto");
  const arrivalDriverName = document.getElementById("arrivalDriverName");
  const arrivalDriverRating = document.getElementById("arrivalDriverRating");
  const arrivalDriverVehicle = document.getElementById("arrivalDriverVehicle");
  const arrivalDriverPlate = document.getElementById("arrivalDriverPlate");

  const arrivalPickup = document.getElementById("arrivalPickup");
  const arrivalDestination = document.getElementById("arrivalDestination");

  const arrivalETA = document.getElementById("arrivalETA");
  const arrivalSpeed = document.getElementById("arrivalSpeed");

  const arrivalWhatsapp = document.getElementById("arrivalWhatsapp");
  const arrivalPhone = document.getElementById("arrivalPhone");

  const arrivalStatusTitle = document.getElementById("arrivalStatusTitle");

  const arrivalCancelButton = document.getElementById("arrivalCancelButton");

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
    driverArrivalView,
    arrivalDriverPhoto,
    arrivalDriverName,
    arrivalDriverRating,
    arrivalDriverVehicle,
    arrivalDriverPlate,
    arrivalPickup,
    arrivalDestination,
    arrivalETA,
    arrivalSpeed,
    arrivalWhatsapp,
    arrivalPhone,
    arrivalCancelButton,
  ];

  let arrivedDriverData = null;
  let arrivedWaitingInterval = null;

  if (requiredElements.some((element) => !element)) {
    console.error("Ada elemen HTML yang tidak ditemukan. Periksa ID pada PHP.");
    return;
  }

  // =========================================================
  // 2. PANEL PENCARIAN DAN TAWARAN DRIVER
  // Dibuat otomatis agar tidak perlu menambahkan HTML baru.
  // =========================================================

  function createDriverSearchPanel() {
    let panel = document.getElementById("driverSearchCard");
    if (!panel) {
      panel = document.createElement("section");
      panel.id = "driverSearchCard";
      panel.className = "driver-search-card";
      panel.hidden = true;

      const bookingLeft = document.querySelector(".booking-left");

      if (bookingLeft) {
        bookingLeft.appendChild(panel);
      } else {
        bookingForm.parentElement.appendChild(panel);
      }
    }

    panel.innerHTML = `
      <div class="driver-search-heading">
        <div>
          <strong id="driverSearchTitle">Mencari Driver EV...</strong>
          <p id="driverSearchDescription">
            Menghubungi mitra pengemudi terdekat
          </p>
        </div>

        <span id="searchTimer">(00:00)</span>
      </div>

      <div class="driver-search-illustration" id="driverSearchIllustration">
        <img
          class="search-illustration-image"
          src="/voltara-app/public/images/cari.png"
          alt="Mencari driver"
        >
      </div>
      
      <div id="driverSearchMessage" class="driver-search-message">
        Sedang mencari driver di sekitar lokasi jemput...
      </div>

      <div id="driverOfferList" class="driver-offer-list"></div>

      <div id="driverBookingAction" class="driver-booking-action" hidden>
        <button type="button" id="confirmDriverButton">
          Konfirmasi & Tunggu Driver
        </button>
      </div>

      <button
        type="button"
        id="cancelBookingButton"
        class="cancel-booking-button"
      >
        Batalkan Pesanan
      </button>
    `;

    return {
      panel: panel,
      title: panel.querySelector("#driverSearchTitle"),
      description: panel.querySelector("#driverSearchDescription"),
      timer: panel.querySelector("#searchTimer"),
      message: panel.querySelector("#driverSearchMessage"),
      offerList: panel.querySelector("#driverOfferList"),
      bookingAction: panel.querySelector("#driverBookingAction"),
      confirmButton: panel.querySelector("#confirmDriverButton"),
      cancelButton: panel.querySelector("#cancelBookingButton"),
      illustration: panel.querySelector("#driverSearchIllustration"),
    };
  }

  const driverPanel = createDriverSearchPanel();

  const driverSearchCard = driverPanel.panel;
  const driverSearchTitle = driverPanel.title;
  const driverSearchDescription = driverPanel.description;
  const searchTimer = driverPanel.timer;
  const driverSearchMessage = driverPanel.message;
  const driverOfferList = driverPanel.offerList;
  const driverBookingAction = driverPanel.bookingAction;
  const confirmDriverButton = driverPanel.confirmButton;
  const cancelBookingButton = driverPanel.cancelButton;
  const driverSearchIllustration = driverPanel.illustration;

  // =========================================================
  // 3. CSS PANEL DRIVER
  // =========================================================

  function addDriverPanelStyles() {
    if (document.getElementById("driver-search-dynamic-style")) return;

    const style = document.createElement("style");
    style.id = "driver-search-dynamic-style";

    style.textContent = `
      .driver-search-card {
        padding: 22px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 2px 8px #163d2008;
      }

            .driver-search-card[hidden],
      .driver-booking-action[hidden],
      .driver-search-illustration[hidden] {
        display: none !important;
      }
        
      .driver-search-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
      }

      .driver-search-heading strong {
        color: #073c2d;
        font-size: 17px;
      }

      .driver-search-heading p {
        margin: 5px 0 0;
        color: #647168;
        font-size: 12px;
      }

      #searchTimer {
        padding: 5px 9px;
        border-radius: 20px;
        background: #e8ece5;
        color: #164e3b;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
      }

      .driver-search-message {
        margin-bottom: 14px;
        padding: 12px;
        border-radius: 9px;
        background: #f1f5ec;
        color: #164e3b;
        font-size: 12px;
        line-height: 1.5;
      }

      .driver-offer-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
      }

      .driver-offer-item {
        padding: 14px;
        border: 1px solid #e5ebe2;
        border-radius: 12px;
        background: #fbfcf9;
      }

      .driver-offer-item.selected {
        border: 2px solid #164e3b;
        background: #f0f8e9;
      }

      .driver-offer-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
      }

      .driver-offer-name {
        color: #1f2923;
        font-size: 14px;
        font-weight: 800;
      }

      .driver-offer-rating {
        margin-top: 4px;
        color: #647168;
        font-size: 11px;
      }

      .driver-offer-price {
        color: #073c2d;
        font-size: 19px;
        font-weight: 800;
        white-space: nowrap;
      }

      .driver-offer-info {
        margin-top: 8px;
        color: #647168;
        font-size: 11px;
        line-height: 1.6;
      }

      .driver-offer-button {
        width: 100%;
        margin-top: 11px;
        padding: 9px;
        border: 0;
        border-radius: 8px;
        background: #164e3b;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
      }

      .driver-offer-button:hover {
        background: #073c2d;
      }

      .driver-offer-button:disabled {
        background: #9aa99e;
        cursor: not-allowed;
      }

      .driver-booking-action {
        margin-top: 14px;
      }

      #confirmDriverButton {
        width: 100%;
        padding: 13px;
        border: 0;
        border-radius: 9px;
        background: #c5f34a;
        color: #073c2d;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
      }

      #confirmDriverButton:hover {
        background: #b5e638;
      }

      .cancel-booking-button {
        width: 100%;
        margin-top: 10px;
        padding: 11px;
        border: 0;
        border-radius: 9px;
        background: #fff0f0;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
      }

      .cancel-booking-button:hover {
        background: #fee2e2;
      }

      @media (max-width: 600px) {
        .driver-search-card {
          padding: 18px;
        }

        .driver-offer-price {
          font-size: 16px;
        }
      }

            .driver-search-illustration {
        display: flex;
        justify-content: center;
        margin-bottom: 14px;
      }

      .search-illustration-image {
        width: 100%;
        max-width: 220px;
        height: auto;
        display: block;
        object-fit: contain;
        animation: searchFloat 2s ease-in-out infinite;
      }

      @keyframes searchFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
      }
    `;

    document.head.appendChild(style);
  }

  addDriverPanelStyles();

  // =========================================================
  // 4. KONFIGURASI
  // =========================================================

  const DEFAULT_CENTER = [-7.545, 112.233];

  const RATE_PER_KM = 1500;
  const MINIMUM_FARE = 15000;
  const FARE_STEP = 1000;

  const DRIVER_SEARCH_DELAY = 4000;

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

  let searchInterval = null;
  let offerTimeout = null;
  let searchSeconds = 0;

  let searchingDriver = false;
  let selectedDriver = null;
  let bookingConfirmed = false;

  let driverMarker = null;
  let driverRouteLayer = null;
  let driverMovementTimer = null;
  // =========================================================
  // 5. DATA SIMULASI DRIVER
  // =========================================================

  const availableDrivers = [
    {
      id: 1,
      name: "Pak Hendra",
      rating: "4.9",
      reviews: "1.2k",
      vehicle: "Innova Zenix EV",
      plate: "B 3552 EV",
      arrival: "3 menit",
      distance: "450 m",
      price: 38000,
      photo: "👨🏻",
    },
    {
      id: 2,
      name: "Pak Joko",
      rating: "4.8",
      reviews: "950",
      vehicle: "Innova Zenix EV",
      plate: "B 1908 EV",
      arrival: "6 menit",
      distance: "1.1 km",
      price: 40000,
      photo: "👨🏽",
    },
    {
      id: 3,
      name: "Ibu Rina",
      rating: "5.0",
      reviews: "870",
      vehicle: "Innova Zenix EV",
      plate: "B 2741 EV",
      arrival: "8 menit",
      distance: "1.4 km",
      price: 37000,
      photo: "👩🏻",
    },
  ];

  // =========================================================
  // 6. FORMAT DATA
  // =========================================================

  function formatRupiah(value) {
    return "Rp" + Number(value).toLocaleString("id-ID");
  }

  function formatDistance(meters) {
    return (
      (meters / 1000).toLocaleString("id-ID", {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
      }) + " km"
    );
  }

  function formatDuration(seconds) {
    const totalMinutes = Math.round(seconds / 60);
    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;

    if (hours > 0) {
      return hours + "j " + minutes + "m";
    }

    return minutes + " menit";
  }

  function formatSearchTime(seconds) {
    const minutes = String(Math.floor(seconds / 60)).padStart(2, "0");
    const remainingSeconds = String(seconds % 60).padStart(2, "0");

    return "(" + minutes + ":" + remainingSeconds + ")";
  }

  // =========================================================
  // 7. PENGATURAN HARGA
  // =========================================================

  function updateFareDisplay() {
    fareDisplay.textContent = formatRupiah(currentFare);
    fareInput.value = currentFare;
  }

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
    if (searchingDriver || bookingConfirmed) return;

    if (routeCalculated) {
      currentFare = Math.max(minimumFare, currentFare - FARE_STEP);
    } else {
      currentFare = Math.max(1000, currentFare - FARE_STEP);
    }

    updateFareDisplay();
    updateRecommendationStatus();
  });

  increaseFareButton.addEventListener("click", function () {
    if (searchingDriver || bookingConfirmed) return;

    currentFare += FARE_STEP;

    updateFareDisplay();
    updateRecommendationStatus();
  });

  updateFareDisplay();

  // =========================================================
  // 8. PANEL PENCARIAN DRIVER
  // =========================================================

  function stopSearchTimers() {
    clearInterval(searchInterval);
    clearTimeout(offerTimeout);

    searchInterval = null;
    offerTimeout = null;
  }

  function resetDriverPanel() {
    stopSearchTimers();

    searchingDriver = false;
    selectedDriver = null;
    bookingConfirmed = false;
    searchSeconds = 0;

    driverSearchCard.hidden = true;
    driverSearchIllustration.hidden = false;

    driverSearchTitle.textContent = "Mencari Driver EV...";

    driverSearchDescription.textContent =
      "Menghubungi mitra pengemudi terdekat";

    searchTimer.textContent = "(00:00)";

    driverSearchMessage.textContent =
      "Sedang mencari driver di sekitar lokasi jemput...";

    driverOfferList.innerHTML = "";
    driverBookingAction.hidden = true;

    confirmDriverButton.textContent = "Konfirmasi & Tunggu Driver";

    searchButton.disabled = false;
    searchButton.textContent = "CARI TAWARAN";
  }

  function startDriverSearch() {
    if (searchingDriver || bookingConfirmed) return;

    searchingDriver = true;
    selectedDriver = null;

    searchSeconds = 0;

    driverSearchCard.hidden = false;
    driverSearchIllustration.hidden = false;

    driverOfferList.innerHTML = "";
    driverBookingAction.hidden = true;

    driverSearchTitle.textContent = "Mencari Driver EV...";

    driverSearchDescription.textContent =
      "Menghubungi mitra pengemudi terdekat";

    driverSearchMessage.textContent =
      "Sedang mencari driver di sekitar lokasi jemput...";

    searchTimer.textContent = "(00:00)";

    searchButton.disabled = true;
    searchButton.textContent = "PENCARIAN BERLANGSUNG";

    routeStatus.textContent =
      "Pencarian driver sedang berlangsung untuk perjalananmu.";

    searchInterval = setInterval(function () {
      searchSeconds++;
      searchTimer.textContent = formatSearchTime(searchSeconds);
    }, 1000);

    // Simulasi tawaran masuk setelah beberapa detik.
    offerTimeout = setTimeout(function () {
      if (!searchingDriver) return;

      driverSearchIllustration.hidden = true;

      showDriverOffers();
    }, DRIVER_SEARCH_DELAY);

    driverSearchCard.scrollIntoView({
      behavior: "smooth",
      block: "nearest",
    });
  }

  // =========================================================
  // 9. MENAMPILKAN TAWARAN DRIVER
  // =========================================================

  function showDriverOffers() {
    if (!searchingDriver) return;

    driverSearchTitle.textContent = "3 Penawaran Driver Masuk";

    driverSearchDescription.textContent =
      "Pilih salah satu penawaran dari mitra pengemudi";

    driverSearchMessage.textContent =
      "Driver di sekitar lokasi jemput telah mengirimkan penawaran harga. Pilih driver yang kamu inginkan.";

    driverOfferList.innerHTML = "";

    availableDrivers.forEach(function (driver) {
      const offerCard = document.createElement("div");

      offerCard.className = "driver-offer-item";
      offerCard.dataset.driverId = driver.id;

      const top = document.createElement("div");
      top.className = "driver-offer-top";

      const information = document.createElement("div");

      const name = document.createElement("div");
      name.className = "driver-offer-name";
      name.textContent = driver.photo + " " + driver.name;

      const rating = document.createElement("div");
      rating.className = "driver-offer-rating";
      rating.textContent =
        "★ " + driver.rating + " (" + driver.reviews + " ulasan)";

      information.appendChild(name);
      information.appendChild(rating);

      const price = document.createElement("div");
      price.className = "driver-offer-price";
      price.textContent = formatRupiah(driver.price);

      top.appendChild(information);
      top.appendChild(price);

      const details = document.createElement("div");
      details.className = "driver-offer-info";
      details.textContent =
        "🚙 " +
        driver.vehicle +
        " • " +
        driver.plate +
        " | " +
        driver.arrival +
        " (" +
        driver.distance +
        ")";

      const chooseButton = document.createElement("button");
      chooseButton.type = "button";
      chooseButton.className = "driver-offer-button";
      chooseButton.dataset.driverId = driver.id;
      chooseButton.textContent = "Pilih Penawaran";

      offerCard.appendChild(top);
      offerCard.appendChild(details);
      offerCard.appendChild(chooseButton);

      driverOfferList.appendChild(offerCard);
    });

    routeStatus.textContent =
      "Tawaran dari 3 driver telah masuk. Silakan pilih salah satu.";

    // Event klik untuk memilih penawaran.
    driverOfferList
      .querySelectorAll(".driver-offer-button")
      .forEach(function (button) {
        button.addEventListener("click", function () {
          const driverId = Number(button.dataset.driverId);
          selectDriverOffer(driverId);
        });
      });
  }

  // =========================================================
  // 10. MEMILIH TAWARAN DRIVER
  // =========================================================

  function selectDriverOffer(driverId) {
    if (!searchingDriver) return;

    const driver = availableDrivers.find(function (item) {
      return item.id === driverId;
    });

    if (!driver) return;

    selectedDriver = driver;

    // Hentikan timer pencarian.
    stopSearchTimers();

    searchingDriver = false;

    // Tandai penawaran yang dipilih.
    driverOfferList
      .querySelectorAll(".driver-offer-item")
      .forEach(function (card) {
        const isSelected = Number(card.dataset.driverId) === driverId;

        card.classList.toggle("selected", isSelected);

        const button = card.querySelector(".driver-offer-button");

        if (isSelected) {
          button.textContent = "Penawaran Dipilih";
        } else {
          button.textContent = "Tidak Dipilih";
          button.disabled = true;
        }
      });

    driverSearchTitle.textContent = "Driver Berhasil Dipilih";

    driverSearchDescription.textContent =
      driver.name + " siap menerima perjalananmu";

    driverSearchMessage.textContent =
      driver.name +
      " menawarkan harga " +
      formatRupiah(driver.price) +
      ". Tekan tombol konfirmasi untuk melanjutkan pemesanan.";

    driverBookingAction.hidden = false;

    searchButton.disabled = true;
    searchButton.textContent = "DRIVER DIPILIH";

    routeStatus.textContent =
      "Kamu memilih " +
      driver.name +
      " dengan penawaran " +
      formatRupiah(driver.price) +
      ".";

    driverBookingAction.scrollIntoView({
      behavior: "smooth",
      block: "nearest",
    });
  }

  // =========================================================
  // TAMPILAN DRIVER MENUJU LOKASI PENUMPANG
  // =========================================================

  function showDriverArrivalView(driver) {
    const bookingPage = document.querySelector(".booking-page");

    if (!bookingPage || !driverArrivalView) return;

    // Tampilkan halaman perjalanan
    bookingPage.classList.add("driver-arriving");
    driverArrivalView.hidden = false;

    // Informasi driver
    arrivalDriverPhoto.textContent = driver.photo;
    arrivalDriverName.textContent = driver.name;
    arrivedDriverData = driver;
    arrivalDriverRating.textContent =
      "★ " + driver.rating + " · " + driver.reviews + " trip sukses";

    arrivalDriverVehicle.textContent = "Toyota " + driver.vehicle + " Putih";

    arrivalDriverPlate.textContent = driver.plate;

    // Informasi perjalanan
    arrivalPickup.textContent = pickupInput.value.trim();
    arrivalDestination.textContent = destinationInput.value.trim();

    // Status
    document.getElementById("arrivalStatusTitle").textContent =
      "Driver menuju lokasi kamu";

    arrivalSpeed.textContent = "52 km/h";

    // Informasi kontak
    const phone = (driver.phone || "").replace(/\D/g, "");

    if (phone) {
      const whatsappNumber = phone.startsWith("0")
        ? "62" + phone.substring(1)
        : phone;

      arrivalWhatsapp.href = "https://wa.me/" + whatsappNumber;

      arrivalPhone.href = "tel:+" + whatsappNumber;

      arrivalWhatsapp.removeAttribute("aria-disabled");
      arrivalPhone.removeAttribute("aria-disabled");
    } else {
      arrivalWhatsapp.href = "#";
      arrivalPhone.href = "#";

      arrivalWhatsapp.setAttribute("aria-disabled", "true");
      arrivalPhone.setAttribute("aria-disabled", "true");
    }

    // Ubah informasi peta
    mapStatus.textContent = "Driver menuju titik jemput";

    // Mulai pergerakan marker
    startDriverMovement();

    // Pindahkan tampilan ke bagian atas
    driverArrivalView.scrollIntoView({
      behavior: "smooth",
      block: "start",
    });
  }

  // =========================================================
  // TAMPILAN DRIVER SUDAH SAMPAI
  // =========================================================

  function startArrivedWaitingTimer(totalSeconds = 300) {
    if (arrivedWaitingInterval) {
      clearInterval(arrivedWaitingInterval);
      arrivedWaitingInterval = null;
    }

    const timerEl = document.getElementById("arrivalWaitingTimer");
    let remaining = Math.max(0, Number(totalSeconds) || 300);

    function renderTimer() {
      if (!timerEl) return;
      const mins = String(Math.floor(remaining / 60)).padStart(2, "0");
      const secs = String(remaining % 60).padStart(2, "0");
      timerEl.textContent = mins + ":" + secs;
    }

    renderTimer();

    arrivedWaitingInterval = setInterval(function () {
      if (remaining <= 0) {
        clearInterval(arrivedWaitingInterval);
        arrivedWaitingInterval = null;
        showPassengerOnboardView(arrivedDriverData);
        return;
      }
      remaining--;
      renderTimer();
    }, 1000);
  }

  // =========================================================
  // TAMPILAN PENUMPANG SUDAH NAIK MOBIL
  // =========================================================

  function showPassengerOnboardView(driver) {
    const data = driver || arrivedDriverData || selectedDriver || {};
    const bookingPage = document.querySelector(".booking-page");
    const arrivedView = document.getElementById("driverArrivedView");
    const onboardView = document.getElementById("passengerOnboardView");

    if (!onboardView) return;

    if (bookingPage) {
      bookingPage.classList.remove("driver-arriving", "driver-arrived");
      bookingPage.classList.add("passenger-onboard");
    }

    if (driverArrivalView) {
      driverArrivalView.hidden = true;
    }

    if (arrivedView) {
      arrivedView.hidden = true;
    }

    onboardView.hidden = false;

    const photoEl = document.getElementById("onboardDriverPhoto");
    const nameEl = document.getElementById("onboardDriverName");
    const ratingEl = document.getElementById("onboardDriverRating");
    const vehicleEl = document.getElementById("onboardDriverVehicle");
    const plateEl = document.getElementById("onboardDriverPlate");
    const pickupEl = document.getElementById("onboardPickup");
    const pickupDetailEl = document.getElementById("onboardPickupDetail");
    const destEl = document.getElementById("onboardDestination");
    const destDetailEl = document.getElementById("onboardDestinationDetail");
    const etaEl = document.getElementById("onboardETA");
    const speedEl = document.getElementById("onboardSpeed");
    const waEl = document.getElementById("onboardWhatsapp");
    const phoneEl = document.getElementById("onboardPhone");
    const agreedPriceEl = document.getElementById("onboardAgreedPrice");
    const recFareEl = document.getElementById("onboardRecommendedFare");

    if (photoEl) photoEl.textContent = data.photo || "👨🏻";
    if (nameEl) nameEl.textContent = data.name || "Pak Hendra";
    if (ratingEl) {
      ratingEl.textContent =
        "★ " +
        (data.rating || "4.9") +
        " · " +
        (data.reviews || "1.240") +
        " trip sukses";
    }
    if (vehicleEl) {
      vehicleEl.textContent = data.vehicle
        ? "Toyota " + data.vehicle + " Putih"
        : "Toyota Innova Zenix EV Putih";
    }
    if (plateEl) plateEl.textContent = data.plate || "B 3552 EV";

    const pickupVal = pickupInput.value.trim() || "Lokasi Penjemputan";
    const destVal = destinationInput.value.trim() || "Tujuan Perjalanan";

    if (pickupEl) pickupEl.textContent = pickupVal;
    if (pickupDetailEl) pickupDetailEl.textContent = pickupVal;
    if (destEl) destEl.textContent = destVal;
    if (destDetailEl) destDetailEl.textContent = destVal;

    if (etaEl && durationDisplay && durationDisplay.textContent !== "--") {
      etaEl.textContent = durationDisplay.textContent;
    }
    if (speedEl) {
      speedEl.textContent = "52 km/h";
    }

    const cleanPhone = (data.phone || "").replace(/\D/g, "");
    if (waEl && phoneEl) {
      if (cleanPhone) {
        const waNum = cleanPhone.startsWith("0")
          ? "62" + cleanPhone.substring(1)
          : cleanPhone;
        waEl.href = "https://wa.me/" + waNum;
        phoneEl.href = "tel:+" + waNum;
        waEl.removeAttribute("aria-disabled");
        phoneEl.removeAttribute("aria-disabled");
      } else {
        waEl.href = "#";
        phoneEl.href = "#";
        waEl.setAttribute("aria-disabled", "true");
        phoneEl.setAttribute("aria-disabled", "true");
      }
    }

    const finalPrice = Number(data.price || currentFare || 38000);
    if (agreedPriceEl) {
      agreedPriceEl.textContent = formatRupiah(finalPrice);
    }
    if (recFareEl && recommendedFareValue > 0) {
      recFareEl.textContent = "Saran: " + formatRupiah(recommendedFareValue);
    }

    const sosBtn = document.getElementById("onboardSosButton");
    if (sosBtn && !sosBtn.dataset.bound) {
      sosBtn.dataset.bound = "true";
      sosBtn.addEventListener("click", function () {
        alert(
          "Bantuan SOS VOLTARA aktif. Hubungi darurat 112 jika membutuhkan bantuan segera.",
        );
      });
    }

    const shareBtn = document.getElementById("onboardShareButton");
    if (shareBtn && !shareBtn.dataset.bound) {
      shareBtn.dataset.bound = "true";
      shareBtn.addEventListener("click", function () {
        const shareText =
          "Perjalanan VOLTARA aktif dari " +
          pickupVal +
          " ke " +
          destVal +
          " bersama " +
          (data.name || "Driver") +
          " (" +
          (data.plate || "B 3552 EV") +
          ").";
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(shareText).catch(function () {});
        }
        alert("Info rute perjalanan disalin:\n" + shareText);
      });
    }

    if (mapStatus) {
      mapStatus.textContent = "Perjalanan menuju tujuan berlangsung";
    }

    onboardView.scrollIntoView({
      behavior: "smooth",
      block: "start",
    });
  }

  function completeOrderAndRedirect() {
    const now = new Date();
    const hh = String(now.getHours()).padStart(2, "0");
    const mm = String(now.getMinutes()).padStart(2, "0");
    const finishClock = hh + ":" + mm + " WIB";

    const driverObj = arrivedDriverData || selectedDriver || {};
    const agreedPrice = Number(driverObj.price || currentFare || 38000);

    const completedOrder = {
      receiptNumber:
        "VOL-" +
        now.getFullYear() +
        String(now.getMonth() + 1).padStart(2, "0") +
        String(now.getDate()).padStart(2, "0") +
        "-" +
        String(Math.floor(100 + Math.random() * 900)),
      dateLabel: now.toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
      }),
      pickupTime: "10:30 WIB",
      finishTime: finishClock,
      vehicle: driverObj.vehicle
        ? "Toyota " + driverObj.vehicle
        : "Toyota Innova Zenix EV",
      vehicleShort: "VOLTARA Car",
      plate: driverObj.plate || "B 3552 EV",
      pickupTitle:
        (pickupInput && pickupInput.value.trim()) || "Kopi Kenangan Merr",
      pickupAddress:
        (pickupInput && pickupInput.value.trim()) || "Titik Penjemputan",
      destTitle:
        (destinationInput && destinationInput.value.trim()) ||
        "UPN Veteran Jawa Timur",
      destAddress:
        (destinationInput && destinationInput.value.trim()) ||
        "Tujuan Perjalanan",
      distance:
        distanceDisplay && distanceDisplay.textContent !== "-- km"
          ? distanceDisplay.textContent
          : "72.4 km",
      duration:
        durationDisplay && durationDisplay.textContent !== "--"
          ? durationDisplay.textContent
          : "1j 15m",
      driverName: driverObj.name || "Pak Hendra",
      price: agreedPrice,
      statusLabel: "SELESAI (TUNAI)",
    };

    try {
      sessionStorage.setItem(
        "voltara_completed_order",
        JSON.stringify(completedOrder),
      );
      localStorage.setItem(
        "voltara_completed_order",
        JSON.stringify(completedOrder),
      );
    } catch (e) {}

    window.location.href = "pemesanan-selesai.php";
  }

  // =========================================================
  // PERGERAKAN DRIVER PADA PETA
  // =========================================================

  async function startDriverMovement() {
    if (!map || !lastRoute) return;

    clearInterval(driverMovementTimer);

    if (driverMarker) {
      map.removeLayer(driverMarker);
      driverMarker = null;
    }

    if (driverRouteLayer) {
      map.removeLayer(driverRouteLayer);
      driverRouteLayer = null;
    }

    const pickup = lastRoute.pickup;

    /*
       POSISI AWAL DRIVER SIMULASI

       Posisi ini hanya untuk demonstrasi.
       Nantinya diganti dengan koordinat GPS driver
       yang dikirim melalui API.
    */

    const driverStart = {
      lat: pickup.lat + 0.012,
      lon: pickup.lon - 0.012,
    };

    let coordinates = [];

    try {
      // Cari rute dari driver menuju titik jemput
      const route = await calculateRoute(driverStart, pickup);

      coordinates = route.geometry.coordinates;

      const estimatedMinutes = Math.max(1, Math.ceil(route.duration / 60));

      arrivalETA.textContent = estimatedMinutes + " mnt";
    } catch (error) {
      console.warn("Rute driver tidak tersedia:", error);

      // Garis lurus sebagai alternatif demonstrasi
      coordinates = [
        [driverStart.lon, driverStart.lat],
        [pickup.lon, pickup.lat],
      ];

      arrivalETA.textContent = "-- mnt";
    }

    if (!coordinates.length) return;

    // Gambar jalur driver menuju titik jemput
    const latLngs = coordinates.map(function (point) {
      return [point[1], point[0]];
    });

    driverRouteLayer = L.polyline(latLngs, {
      color: "#164e3b",
      weight: 5,
      opacity: 0.8,
      dashArray: "9, 7",
    }).addTo(map);

    // Buat ikon kendaraan driver
    const driverIcon = L.divIcon({
      className: "leaflet-div-icon",
      html: '<div class="custom-map-marker driver">🚙</div>',
      iconSize: [38, 38],
      iconAnchor: [19, 19],
    });

    // Posisi awal marker
    driverMarker = L.marker(latLngs[0], {
      icon: driverIcon,
      zIndexOffset: 1000,
    }).addTo(map);

    driverMarker.bindPopup(
      "<strong>" +
        arrivalDriverName.textContent +
        "</strong><br>Driver menuju titik jemput",
    );

    // Sesuaikan tampilan peta
    const bounds = L.latLngBounds([...latLngs, [pickup.lat, pickup.lon]]);

    map.fitBounds(bounds, {
      padding: [55, 55],
    });

    /*
       SIMULASI PERGERAKAN DRIVER

       Marker bergerak mengikuti koordinat rute.
       Durasi demonstrasi: 60 detik.
    */

    let currentIndex = 0;

    const totalPoints = latLngs.length;
    const movementDuration = 60000;

    const intervalDuration = Math.max(
      250,
      movementDuration / Math.max(totalPoints - 1, 1),
    );

    driverMovementTimer = setInterval(function () {
      if (currentIndex >= totalPoints - 1) {
        clearInterval(driverMovementTimer);

        arrivalStatusTitle.textContent =
          "Driver telah tiba di lokasi penjemputan";

        arrivalETA.textContent = "0 mnt";

        mapStatus.textContent = "Driver tiba di titik jemput";

        // Tampilkan halaman DRIVER SUDAH SAMPAI
        showDriverArrivedView(arrivedDriverData);

        return;
      }

      currentIndex++;

      driverMarker.setLatLng(latLngs[currentIndex]);

      map.panTo(latLngs[currentIndex], {
        animate: true,
        duration: 0.5,
      });
    }, intervalDuration);
  }

  // =========================================================
  // 11. KONFIRMASI DRIVER
  // =========================================================

  confirmDriverButton.addEventListener("click", function () {
    if (!selectedDriver || bookingConfirmed) return;

    bookingConfirmed = true;

    const driver = selectedDriver;
    // Tampilkan halaman driver menuju penumpang
    showDriverArrivalView(driver);

    driverSearchTitle.textContent = "Pesanan Berhasil Dikonfirmasi";

    driverSearchDescription.textContent =
      driver.name + " sedang menuju titik jemput";

    driverSearchMessage.textContent =
      "Driver " +
      driver.name +
      " telah dipilih. Kendaraan " +
      driver.vehicle +
      " dengan nomor " +
      driver.plate +
      " diperkirakan tiba dalam " +
      driver.arrival +
      ".";

    confirmDriverButton.disabled = true;
    confirmDriverButton.textContent = "Driver Menuju Lokasi";

    driverOfferList
      .querySelectorAll(".driver-offer-button")
      .forEach(function (button) {
        button.disabled = true;
      });

    searchButton.disabled = true;
    searchButton.textContent = "PESANAN DIKONFIRMASI";

    routeStatus.textContent =
      "Pesanan dikonfirmasi. " + driver.name + " sedang menuju lokasi jemput.";

    console.log("Pemesanan dikonfirmasi:", {
      driver: driver.name,
      vehicle: driver.vehicle,
      plate: driver.plate,
      driverFare: driver.price,
      pickup: pickupInput.value.trim(),
      destination: destinationInput.value.trim(),
      distance: distanceDisplay.textContent,
      duration: durationDisplay.textContent,
      paymentMethod: "TUNAI",
    });
  });

  // =========================================================
  // 12. MEMBATALKAN PESANAN
  // =========================================================

  function cancelDriverBooking() {
    resetDriverPanel();

    routeStatus.textContent =
      "Pencarian atau pemesanan driver telah dibatalkan.";

    console.log("Pemesanan driver dibatalkan.");

    // Kembalikan tampilan pemesanan awal
    const bookingPage = document.querySelector(".booking-page");

    if (bookingPage) {
      bookingPage.classList.remove("driver-arriving");
      bookingPage.classList.remove("driver-arrived");
    }

    if (driverArrivalView) {
      driverArrivalView.hidden = true;
    }

    // Hentikan pergerakan driver
    clearInterval(driverMovementTimer);

    // Hapus marker driver
    if (driverMarker && map) {
      map.removeLayer(driverMarker);
      driverMarker = null;
    }

    // Hapus garis rute driver
    if (driverRouteLayer && map) {
      map.removeLayer(driverRouteLayer);
      driverRouteLayer = null;
    }

    // Hentikan timer tunggu gratis
    if (arrivedWaitingInterval) {
      clearInterval(arrivedWaitingInterval);
      arrivedWaitingInterval = null;
    }

    // Sembunyikan tampilan driver sudah sampai
    const arrivedView = document.getElementById("driverArrivedView");

    if (arrivedView) {
      arrivedView.hidden = true;
    }

    // Reset tombol penumpang
    const readyButton = document.getElementById("passengerReadyButton");

    if (readyButton) {
      readyButton.disabled = false;

      readyButton.innerHTML =
        '<i class="fa-solid fa-person-walking"></i> Saya Menuju Lokasi';

      readyButton.style.background = "";
    }

    // Reset data driver
    arrivedDriverData = null;
  }

  cancelBookingButton.addEventListener("click", function () {
    cancelDriverBooking();
  });
  arrivalCancelButton.addEventListener("click", function () {
    cancelDriverBooking();
  });

  // =========================================================
  // 13. PETA LEAFLET
  // =========================================================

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
          { once: true },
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

  function createMarkerIcon(type) {
    const symbol = type === "pickup" ? "A" : "B";

    return L.divIcon({
      className: "leaflet-div-icon",
      html: '<div class="custom-map-marker ' + type + '">' + symbol + "</div>",
      iconSize: [34, 34],
      iconAnchor: [17, 17],
    });
  }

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

  // =========================================================
  // 14. GEOCODING LOKASI
  // =========================================================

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

  // =========================================================
  // 15. MENGHITUNG RUTE KENDARAAN
  // =========================================================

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

  // =========================================================
  // 16. PROSES PERHITUNGAN RUTE
  // =========================================================

  async function processRoute() {
    const currentRequest = ++requestNumber;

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
      lastRoute = {
        pickup: pickup,
        destination: destination,
        distanceKm: route.distance / 1000,
      };

      if (currentRequest !== requestNumber) return;

      displayRoute(pickup, destination, route.geometry.coordinates);

      distanceDisplay.textContent = formatDistance(route.distance);
      durationDisplay.textContent = formatDuration(route.duration);

      const distanceKm = route.distance / 1000;

      recommendedFareValue = calculateRecommendedFare(distanceKm);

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

  // =========================================================
  // 17. OTOMATIS MENGHITUNG RUTE
  // =========================================================

  function scheduleRouteCalculation() {
    clearTimeout(routeTimer);

    // Jika lokasi berubah, pencarian/pesanan sebelumnya dibatalkan.
    resetDriverPanel();

    requestNumber++;

    routeCalculated = false;
    calculatingRoute = false;

    clearMapRoute();

    distanceDisplay.textContent = "-- km";
    durationDisplay.textContent = "--";

    recommendedFare.textContent = "Rekomendasi: --";
    recommendedFare.classList.remove("minimum-reached");

    recommendedFareValue = 0;
    minimumFare = 0;

    searchButton.disabled = false;
    searchButton.textContent = "CARI TAWARAN";

    const pickupAddress = pickupInput.value.trim();
    const destinationAddress = destinationInput.value.trim();

    if (!pickupAddress || !destinationAddress) {
      routeStatus.textContent =
        "Isi lokasi jemput dan tujuan untuk menghitung rute.";

      mapStatus.textContent = "Menunggu lokasi";

      return;
    }

    routeStatus.textContent = "Menunggu input lokasi selesai...";

    routeTimer = setTimeout(function () {
      processRoute();
    }, 1200);
  }

  [pickupInput, destinationInput].forEach(function (input) {
    input.addEventListener("input", scheduleRouteCalculation);
  });

  // =========================================================
  // 18. TUKAR LOKASI
  // =========================================================

  swapLocationButton.addEventListener("click", function () {
    const temporaryValue = pickupInput.value;

    pickupInput.value = destinationInput.value;
    destinationInput.value = temporaryValue;

    scheduleRouteCalculation();
  });

  // =========================================================
  // 19. GPS PENGGUNA
  // =========================================================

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
      ? {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(body),
        }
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
          routeStatus.textContent =
            data.offers.length + " driver mengirim tawaran.";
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
  // =========================================================
  // 20. TOMBOL CARI TAWARAN
  // =========================================================

  bookingForm.addEventListener("submit", function (event) {
    event.preventDefault();

    if (searchingDriver || bookingConfirmed) return;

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

    if (!pickup || !destination) {
      routeStatus.textContent = "Lokasi jemput dan tujuan wajib diisi.";
      return;
    }

    submitOrder(pickup, destination, price);
    if (price < minimumFare) {
      routeStatus.textContent =
        "Nominal penawaran tidak boleh di bawah tarif minimum.";
      return;
    }

    startDriverSearch();

    console.log("Data pencarian driver:", {
      pickup: pickup,
      destination: destination,
      distance: distanceDisplay.textContent,
      duration: durationDisplay.textContent,
      fare: price,
      paymentMethod: "TUNAI",
    });
  });

  // =========================================================
  // 21. JALANKAN PETA
  // =========================================================

  loadLeaflet()
    .then(function () {
      initializeMap();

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

  /* ==========================================
   DRIVER SUDAH SAMPAI DI TITIK JEMPUT
========================================== */

  function showDriverArrivedView(driver) {
    const arrivingView = document.getElementById("driverArrivalView");
    const arrivedView = document.getElementById("driverArrivedView");

    if (!arrivedView) return;

    // Simpan data driver
    arrivedDriverData = driver || arrivedDriverData || {};

    // Sembunyikan tampilan driver menuju lokasi
    if (arrivingView) {
      arrivingView.hidden = true;
    }

    // Tampilkan tampilan driver sudah sampai
    arrivedView.hidden = false;

    // Tetap pertahankan status halaman
    const bookingPage = document.querySelector(".booking-page");
    if (bookingPage) {
      bookingPage.classList.add("driver-arriving");
      bookingPage.classList.add("driver-arrived");
    }

    const selectedDriver = arrivedDriverData;

    // Isi informasi driver
    const photo = document.getElementById("arrivedDriverPhoto");
    const name = document.getElementById("arrivedDriverName");
    const rating = document.getElementById("arrivedDriverRating");
    const trips = document.getElementById("arrivedDriverTrips");
    const vehicle = document.getElementById("arrivedDriverVehicle");
    const plate = document.getElementById("arrivedDriverPlate");

    if (photo) {
      photo.removeAttribute("src");
      photo.alt = selectedDriver.name || "Foto pengemudi";
      photo.style.display = "none";

      const avatar = photo.parentElement;

      if (avatar) {
        avatar.textContent = selectedDriver.photo || "👨🏻";
      }
    }

    if (name) {
      name.textContent = selectedDriver.name || "Pengemudi VOLTARA";
    }

    if (rating) {
      rating.textContent = selectedDriver.rating || "5.0";
    }

    if (trips) {
      trips.textContent = selectedDriver.reviews
        ? `• ${selectedDriver.reviews} ulasan`
        : "• Mitra VOLTARA";
    }

    if (vehicle) {
      vehicle.textContent = selectedDriver.vehicle || "Kendaraan VOLTARA";
    }

    if (plate) {
      plate.textContent = selectedDriver.plate || "Nomor polisi belum tersedia";
    }

    // Isi informasi lokasi perjalanan
    const pickupValue = document.getElementById("pickup")?.value || "-";

    const destinationValue =
      document.getElementById("destination")?.value || "-";

    const pickupLocation = document.getElementById("arrivedPickupLocation");

    const pickupAddress = document.getElementById("arrivedPickupAddress");

    const destinationLocation = document.getElementById(
      "arrivedDestinationLocation",
    );

    const destinationAddress = document.getElementById(
      "arrivedDestinationAddress",
    );

    if (pickupLocation) pickupLocation.textContent = pickupValue;
    if (pickupAddress) pickupAddress.textContent = pickupValue;
    if (destinationLocation) destinationLocation.textContent = destinationValue;
    if (destinationAddress) destinationAddress.textContent = destinationValue;

    // Tombol WhatsApp dan telepon
    const phoneNumber = String(selectedDriver.phone || "").replace(/\D/g, "");

    const whatsappButton = document.getElementById("arrivedWhatsappButton");

    const phoneButton = document.getElementById("arrivedPhoneButton");

    if (whatsappButton) {
      whatsappButton.href = phoneNumber ? `https://wa.me/${phoneNumber}` : "#";

      whatsappButton.style.opacity = phoneNumber ? "1" : ".5";
      whatsappButton.onclick = phoneNumber
        ? null
        : function (event) {
            event.preventDefault();
            alert("Nomor WhatsApp driver belum tersedia.");
          };
    }

    if (phoneButton) {
      phoneButton.href = phoneNumber ? `tel:${phoneNumber}` : "#";

      phoneButton.style.opacity = phoneNumber ? "1" : ".5";
      phoneButton.onclick = phoneNumber
        ? null
        : function (event) {
            event.preventDefault();
            alert("Nomor telepon driver belum tersedia.");
          };
    }

    // Catat waktu driver sampai
    const arrivedTimeText = document.getElementById("arrivedTimeText");

    if (arrivedTimeText) {
      arrivedTimeText.textContent = "Pengemudi sudah sampai di titik jemput";
    }

    // Mulai timer tunggu gratis 5 menit
    startArrivedWaitingTimer();

    // Tombol "Saya Menuju Lokasi"
    const readyButton = document.getElementById("passengerReadyButton");

    if (readyButton) {
      readyButton.onclick = function () {
        // Cegah klik berulang
        readyButton.disabled = true;

        // Hentikan timer tunggu gratis
        if (arrivedWaitingInterval) {
          clearInterval(arrivedWaitingInterval);
          arrivedWaitingInterval = null;
        }

        // Tampilkan halaman penumpang seperti screenshot
        showPassengerOnboardView(arrivedDriverData || selectedDriver || driver);
      };
    }
  }

  /* ==========================================
   TIMER TUNGGU GRATIS 5 MENIT
========================================== */

  function startArrivedWaitingTimer() {
    const timerElement = document.getElementById("arrivalWaitingTimer");

    if (!timerElement) return;

    // Hentikan timer sebelumnya jika ada
    if (arrivedWaitingInterval) {
      clearInterval(arrivedWaitingInterval);
    }

    let remainingSeconds = 5 * 60;

    function updateTimer() {
      const minutes = Math.floor(remainingSeconds / 60);
      const seconds = remainingSeconds % 60;

      timerElement.textContent = `${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;

      if (remainingSeconds <= 0) {
        clearInterval(arrivedWaitingInterval);
        arrivedWaitingInterval = null;

        timerElement.textContent = "00:00";

        const waitingInfo = timerElement.closest(".waiting-info");

        if (waitingInfo) {
          const description = waitingInfo.querySelector("p");

          if (description) {
            description.textContent =
              "Waktu tunggu gratis telah berakhir. Silakan hubungi pengemudi.";
          }
        }

        return;
      }

      remainingSeconds--;
    }

    updateTimer();

    arrivedWaitingInterval = setInterval(updateTimer, 1000);
  }
});

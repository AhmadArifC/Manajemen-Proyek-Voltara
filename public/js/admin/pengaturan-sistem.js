
/* =========================================
   VOLTARA - PENGATURAN SISTEM JS
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const $ = (id) => document.getElementById(id);

    const saveButton = $("saveSettings");
    const resetButton = $("resetSettings");
    const toast = $("toast");
    const toastMessage = $("toastMessage");

    let toastTimer;


    /* =====================================
       TOAST NOTIFICATION
    ===================================== */

    function showToast(message, type = "success") {

        toastMessage.textContent = message;

        toast.classList.remove("error", "show");

        if (type === "error") {
            toast.classList.add("error");
        }

        requestAnimationFrame(() => {
            toast.classList.add("show");
        });

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {
            toast.classList.remove("show");
        }, 3500);
    }


    /* =====================================
       TAB NAVIGATION
    ===================================== */

    const tabButtons = document.querySelectorAll(".tab-button");
    const tabContents = document.querySelectorAll(".tab-content");

    function activateTab(tabName) {

        const target = document.getElementById("tab-" + tabName);

        if (!target) return;

        tabButtons.forEach(button => {
            button.classList.toggle(
                "active",
                button.dataset.tab === tabName
            );
        });

        tabContents.forEach(content => {
            content.classList.toggle(
                "active",
                content.id === "tab-" + tabName
            );
        });

        sessionStorage.setItem("volt_active_tab", tabName);
    }

    tabButtons.forEach(button => {

        button.addEventListener("click", function () {

            activateTab(this.dataset.tab);

        });

    });


    // Tab terakhir tetap terbuka selama sesi browser.

    const savedTab = sessionStorage.getItem("volt_active_tab");

    if (savedTab && document.getElementById("tab-" + savedTab)) {
        activateTab(savedTab);
    }


    /* =====================================
       RANGE TOLERANCE
    ===================================== */

    const toleranceMin = $("tolerance_min");
    const toleranceMax = $("tolerance_max");

    function updateTolerance() {

        const min = Number(toleranceMin.value);
        const max = Number(toleranceMax.value);

        $("minToleranceText").textContent = min + "%";

        $("maxToleranceText").textContent = "+" + max + "%";

        $("toleranceValue").textContent =
            min + "% s/d +" + max + "%";
    }

    toleranceMin.addEventListener("input", updateTolerance);

    toleranceMax.addEventListener("input", updateTolerance);


    /* =====================================
       OCR SLIDER
    ===================================== */

    const ocrSlider = $("ocr_threshold");

    ocrSlider.addEventListener("input", function () {

        $("ocrValue").textContent = this.value + "%";

    });


    /* =====================================
       OTP ROUTE OPTIONS
    ===================================== */

    const otpProvider = $("otp_provider");

    const routeOptions = document.querySelectorAll(".route-option");

    function updateRouteUI() {

        routeOptions.forEach((option, index) => {

            const selected =
                (index === 0 && otpProvider.value === "whatsapp") ||
                (index === 1 && otpProvider.value === "sms");

            option.classList.toggle("selected", selected);

            const icon = option.querySelector("i");

            icon.className = selected
                ? "fa-solid fa-circle-dot"
                : "fa-regular fa-circle";

        });

    }

    routeOptions.forEach((option, index) => {

        option.style.cursor = "pointer";

        option.addEventListener("click", function () {

            otpProvider.value = index === 0 ? "whatsapp" : "sms";

            updateRouteUI();

        });

    });

    otpProvider.addEventListener("change", updateRouteUI);

    updateRouteUI();


    /* =====================================
       COLLECT FORM SETTINGS
    ===================================== */

    function collectSettings() {

        return {

            min_bid: Number($("min_bid").value),

            max_counter: Number($("max_counter").value),

            tolerance_min: Number($("tolerance_min").value),

            tolerance_max: Number($("tolerance_max").value),

            ocr_threshold: Number($("ocr_threshold").value),

            mandatory_plate: $("mandatory_plate").checked,

            selfie_verification: $("selfie_verification").checked,

            max_vehicle_age: Number($("max_vehicle_age").value),

            otp_provider: $("otp_provider").value,

            otp_expiry: Number($("otp_expiry").value),

            otp_attempts: Number($("otp_attempts").value),

            two_factor: $("two_factor").checked,

            idle_logout: Number($("idle_logout").value)

        };

    }


    /* =====================================
       VALIDATION
    ===================================== */

    function validateSettings(settings) {

        if (!Number.isFinite(settings.min_bid) ||
            settings.min_bid < 1000 ||
            settings.min_bid > 100000000) {

            activateTab("tarif");

            $("min_bid").focus();

            showToast("Minimal tawaran harus antara Rp1.000 dan Rp100.000.000.", "error");

            return false;
        }

        if (settings.tolerance_min > 0 ||
            settings.tolerance_max < 0) {

            activateTab("tarif");

            showToast("Rentang toleransi tidak valid.", "error");

            return false;
        }

        if (settings.ocr_threshold < 50 ||
            settings.ocr_threshold > 100) {

            activateTab("verifikasi");

            showToast("Nilai OCR harus antara 50% dan 100%.", "error");

            return false;
        }

        if (settings.otp_attempts < 1 ||
            settings.otp_attempts > 10) {

            activateTab("otp");

            showToast("Batas percobaan OTP tidak valid.", "error");

            return false;
        }

        return true;
    }


    /* =====================================
       SAVE TO PHP
    ===================================== */

    async function sendRequest(action, settings = null) {

        const response = await fetch(window.location.href, {

            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },

            credentials: "same-origin",

            body: JSON.stringify({

                action: action,

                csrf: window.VOLTARA_CSRF,

                settings: settings

            })

        });

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || "Terjadi kesalahan pada server."
            );

        }

        return result;

    }


    /* =====================================
       SAVE BUTTON
    ===================================== */

    saveButton.addEventListener("click", async function () {

        const settings = collectSettings();

        if (!validateSettings(settings)) {
            return;
        }

        const originalHTML = saveButton.innerHTML;

        saveButton.disabled = true;

        saveButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

        try {

            const result = await sendRequest("save", settings);

            showToast(result.message, "success");

        } catch (error) {

            showToast(error.message, "error");

        } finally {

            saveButton.disabled = false;

            saveButton.innerHTML = originalHTML;

        }

    });


    /* =====================================
       RESET DEFAULT
    ===================================== */

    resetButton.addEventListener("click", async function () {

        const confirmed = confirm(
            "Apakah kamu yakin ingin mengembalikan semua pengaturan ke nilai default?"
        );

        if (!confirmed) return;

        const originalHTML = resetButton.innerHTML;

        resetButton.disabled = true;

        resetButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Mereset...';

        try {

            const result = await sendRequest("reset");

            const settings = result.data;

            if (settings) {

                $("min_bid").value = settings.min_bid;

                $("max_counter").value = settings.max_counter;

                $("tolerance_min").value = settings.tolerance_min;

                $("tolerance_max").value = settings.tolerance_max;

                $("ocr_threshold").value = settings.ocr_threshold;

                $("mandatory_plate").checked = settings.mandatory_plate;

                $("selfie_verification").checked =
                    settings.selfie_verification;

                $("max_vehicle_age").value = settings.max_vehicle_age;

                $("otp_provider").value = settings.otp_provider;

                $("otp_expiry").value = settings.otp_expiry;

                $("otp_attempts").value = settings.otp_attempts;

                $("two_factor").checked = settings.two_factor;

                $("idle_logout").value = settings.idle_logout;

                updateTolerance();

                $("ocrValue").textContent =
                    settings.ocr_threshold + "%";

                updateRouteUI();

            }

            showToast("Semua pengaturan berhasil direset.", "success");

        } catch (error) {

            showToast(error.message, "error");

        } finally {

            resetButton.disabled = false;

            resetButton.innerHTML = originalHTML;

        }

    });


    /* =====================================
       MOBILE SIDEBAR
    ===================================== */

    const mobileMenu = $("mobileMenu");

    const sidebar = document.querySelector(".sidebar");

    if (mobileMenu && sidebar) {

        mobileMenu.addEventListener("click", function () {

            sidebar.classList.toggle("open");

        });

        document.addEventListener("click", function (event) {

            if (
                window.innerWidth <= 760 &&
                !sidebar.contains(event.target) &&
                !mobileMenu.contains(event.target)
            ) {

                sidebar.classList.remove("open");

            }

        });

        sidebar.querySelectorAll(".nav-link").forEach(link => {

            link.addEventListener("click", function () {

                sidebar.classList.remove("open");

            });

        });

    }


    /* =====================================
       EXPORT CONFIGURATION CSV
    ===================================== */

    const exportButton = $("exportLog");

    exportButton.addEventListener("click", function () {

        const settings = collectSettings();

        const rows = [
            ["Nama Pengaturan", "Nilai"],
            ["Minimal Tawaran", settings.min_bid],
            ["Maksimal Counter Offer", settings.max_counter],
            ["Toleransi Minimum", settings.tolerance_min + "%"],
            ["Toleransi Maksimum", settings.tolerance_max + "%"],
            ["OCR Threshold", settings.ocr_threshold + "%"],
            ["Wajib Plat EV", settings.mandatory_plate ? "Aktif" : "Nonaktif"],
            ["Verifikasi Selfie", settings.selfie_verification ? "Aktif" : "Nonaktif"],
            ["Usia Kendaraan", settings.max_vehicle_age + " Tahun"],
            ["Provider OTP", settings.otp_provider],
            ["Masa Berlaku OTP", settings.otp_expiry + " Detik"],
            ["Percobaan OTP", settings.otp_attempts],
            ["Two Factor", settings.two_factor ? "Aktif" : "Nonaktif"],
            ["Auto Logout", settings.idle_logout + " Menit"]
        ];

        const csv = "\uFEFF" + rows.map(row =>

            row.map(value =>

                '"' + String(value).replace(/"/g, '""') + '"'

            ).join(",")

        ).join("\r\n");

        const blob = new Blob([csv], {
            type: "text/csv;charset=utf-8;"
        });

        const url = URL.createObjectURL(blob);

        const link = document.createElement("a");

        link.href = url;

        link.download = "volt​​ara-pengaturan-sistem.csv";

        document.body.appendChild(link);

        link.click();

        link.remove();

        URL.revokeObjectURL(url);

        showToast("File konfigurasi berhasil diekspor.", "success");

    });


    /* =====================================
       CLEAR CACHE
    ===================================== */

    const clearCacheButton = $("clearCache");

    clearCacheButton.addEventListener("click", function () {

        const confirmed = confirm(
            "Bersihkan data cache sementara browser untuk halaman ini?"
        );

        if (!confirmed) return;

        try {

            sessionStorage.removeItem("volt_active_tab");

            showToast(
                "Preferensi tab sementara berhasil dibersihkan. Cache server tidak diubah.",
                "success"
            );

        } catch (error) {

            showToast("Tidak dapat membersihkan penyimpanan browser.", "error");

        }

    });


    /* =====================================
       ADMIN ACTION PLACEHOLDERS
    ===================================== */

    const addAdmin = $("addAdmin");

    if (addAdmin) {

        addAdmin.addEventListener("click", function () {

            showToast(
                "Manajemen penambahan akun memerlukan modul administrasi pengguna.",
                "error"
            );

        });

    }


    /* =====================================
       INITIALIZATION
    ===================================== */

    updateTolerance();

    updateRouteUI();

});

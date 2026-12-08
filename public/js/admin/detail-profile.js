
document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // ELEMENT
    // ==========================================

    const sidebar = document.getElementById("sidebar");
    const menuBtn = document.getElementById("menuBtn");
    const logoutBtn = document.getElementById("logoutBtn");

    const revisionBtn = document.getElementById("revisionBtn");
    const rejectBtn = document.getElementById("rejectBtn");
    const approveBtn = document.getElementById("approveBtn");

    const driverStatus = document.getElementById("driverStatus");

    const saveNoteBtn = document.getElementById("saveNoteBtn");
    const internalNote = document.getElementById("internalNote");

    const toast = document.getElementById("toast");

    const documentTabs = document.querySelectorAll(".document-tab");
    const documentTitle = document.querySelector(".section-heading h2");

    let toastTimer;


    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================

    function showToast(message, type = "success") {

        if (!toast) return;

        clearTimeout(toastTimer);

        toast.textContent = message;

        toast.className = "toast";

        if (type === "error") {
            toast.classList.add("error");
        }

        if (type === "warning") {
            toast.classList.add("warning");
        }

        toast.classList.add("show");

        toastTimer = setTimeout(function () {
            toast.classList.remove("show");
        }, 3000);
    }


    // ==========================================
    // MOBILE SIDEBAR
    // ==========================================

    if (menuBtn && sidebar) {

        menuBtn.addEventListener("click", function () {
            sidebar.classList.toggle("open");
        });

        document.addEventListener("click", function (event) {

            const clickedMenu = menuBtn.contains(event.target);
            const clickedSidebar = sidebar.contains(event.target);

            if (
                window.innerWidth <= 850 &&
                !clickedMenu &&
                !clickedSidebar
            ) {
                sidebar.classList.remove("open");
            }

        });

    }


    // ==========================================
    // STATUS DRIVER
    // ==========================================

    function updateDriverStatus(status, message, type) {

        if (!driverStatus) return;

        driverStatus.classList.remove(
            "approved",
            "rejected",
            "revision"
        );

        if (type) {
            driverStatus.classList.add(type);
        }

        driverStatus.innerHTML = `
            <i class="fa-solid fa-circle"></i>
            ${status}
        `;

        showToast(message, type === "rejected" ? "error" : "success");

    }


    // ==========================================
    // MINTA REVISI
    // ==========================================

    if (revisionBtn) {

        revisionBtn.addEventListener("click", function () {

            updateDriverStatus(
                "Menunggu Revisi Driver",
                "Status pengajuan diubah menjadi menunggu revisi.",
                "revision"
            );

        });

    }


    // ==========================================
    // TOLAK PENGAJUAN
    // ==========================================

    if (rejectBtn) {

        rejectBtn.addEventListener("click", function () {

            updateDriverStatus(
                "Pengajuan Ditolak",
                "Pengajuan driver ditandai sebagai ditolak.",
                "rejected"
            );

        });

    }


    // ==========================================
    // SETUJUI DAN AKTIFKAN AKUN
    // ==========================================

    if (approveBtn) {

        approveBtn.addEventListener("click", function () {

            updateDriverStatus(
                "Akun Driver Aktif",
                "Pengajuan ditandai disetujui dan akun driver aktif.",
                "approved"
            );

        });

    }


    // ==========================================
    // DOCUMENT TABS
    // ==========================================

    const documentNames = {
        "1": "Pemeriksaan Berkas: e-KTP Asli",
        "2": "Pemeriksaan Berkas: SIM A Umum",
        "3": "Pemeriksaan Berkas: STNK & EV Plat Lis Biru",
        "4": "Pemeriksaan Berkas: Foto Profil & Selfie"
    };

    documentTabs.forEach(function (tab) {

        tab.addEventListener("click", function () {

            documentTabs.forEach(function (item) {
                item.classList.remove("active");
            });

            tab.classList.add("active");

            const documentNumber = tab.dataset.document;

            if (documentTitle && documentNames[documentNumber]) {
                documentTitle.textContent = documentNames[documentNumber];
            }

            showToast(
                "Tab dokumen " + documentNumber + " dipilih."
            );

        });

    });


    // ==========================================
    // SIMPAN CATATAN INTERNAL
    // ==========================================

    if (saveNoteBtn) {

        saveNoteBtn.addEventListener("click", function () {

            if (!internalNote) return;

            if (!internalNote.value.trim()) {
                showToast(
                    "Catatan internal belum diisi.",
                    "warning"
                );
                return;
            }

            showToast(
                "Catatan berhasil diperbarui pada tampilan."
            );

        });

    }


    // ==========================================
    // LOGOUT
    // ==========================================

    if (logoutBtn) {

        logoutBtn.addEventListener("click", function () {

            window.location.href = "logout.php";

        });

    }


    // ==========================================
    // NOTIFICATION
    // ==========================================

    const notificationBtn = document.querySelector(".notification");

    if (notificationBtn) {

        notificationBtn.addEventListener("click", function () {

            showToast("Belum ada notifikasi baru.");

        });

    }


});

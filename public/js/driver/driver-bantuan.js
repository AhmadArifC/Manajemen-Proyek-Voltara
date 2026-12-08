(function () {
  function initializeDriverHelp() {
    const sidebar = document.getElementById("dbSidebar");
    const mobileMenu = document.getElementById("dbMobileMenu");
    const toast = document.getElementById("dbToast");

    const searchForm = document.getElementById("dbSearchForm");
    const searchInput = document.getElementById("dbSearchInput");
    const guideCards = document.querySelectorAll(".db-guide-card");
    const emptySearch = document.getElementById("dbEmptySearch");

    const topicModal = document.getElementById("dbTopicModal");
    const ticketModal = document.getElementById("dbTicketModal");

    let toastTimer;

    // TOAST / NOTIFIKASI
    function showToast(message) {
      if (!toast) return;

      toast.textContent = message;
      toast.classList.add("show");

      clearTimeout(toastTimer);

      toastTimer = setTimeout(function () {
        toast.classList.remove("show");
      }, 3000);
    }

    // SIDEBAR MOBILE
    if (mobileMenu && sidebar) {
      mobileMenu.addEventListener("click", function () {
        sidebar.classList.toggle("show");
      });
    }

    // PENCARIAN TOPIK PANDUAN
    function searchGuides(keyword) {
      const query = keyword.trim().toLowerCase();
      let found = 0;

      guideCards.forEach(function (card) {
        const text = card.dataset.search || "";
        const visible = text.includes(query);

        card.hidden = !visible;

        if (visible) {
          found++;
        }
      });

      if (emptySearch) {
        emptySearch.hidden = found !== 0;
      }
    }

    if (searchForm && searchInput) {
      searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        searchGuides(searchInput.value);

        const resultCount = Array.from(guideCards).filter(function (card) {
          return !card.hidden;
        }).length;

        if (resultCount > 0) {
          document.getElementById("dbGuideGrid").scrollIntoView({
            behavior: "smooth",
            block: "start",
          });
        } else {
          showToast("Topik bantuan tidak ditemukan.");
        }
      });

      searchInput.addEventListener("input", function () {
        searchGuides(searchInput.value);
      });
    }

    // TOPIK HANGAT
    document.querySelectorAll("[data-search]").forEach(function (button) {
      button.addEventListener("click", function () {
        const keyword = button.dataset.search || "";

        searchInput.value = keyword.replace("#", "");
        searchGuides(searchInput.value);

        document.getElementById("dbGuideGrid").scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      });
    });

    // BUKA DETAIL PANDUAN
    document.querySelectorAll("[data-topic]").forEach(function (button) {
      button.addEventListener("click", function () {
        const card = button.closest(".db-guide-card");

        if (!card || !topicModal) return;

        const title = card.querySelector("h3");
        const description = card.querySelector(".db-topic-content");

        document.getElementById("dbModalTitle").textContent = title
          ? title.textContent
          : "Panduan Mitra";

        document.getElementById("dbModalDescription").textContent = description
          ? description.textContent
          : "";

        topicModal.hidden = false;
        document.body.style.overflow = "hidden";
      });
    });

    // FAQ ACCORDION
    document.querySelectorAll(".db-faq-question").forEach(function (button) {
      button.addEventListener("click", function () {
        const currentItem = button.closest(".db-faq-item");
        const answer = currentItem.querySelector(".db-faq-answer");

        const isExpanded = button.getAttribute("aria-expanded") === "true";

        // Tutup FAQ lain
        document
          .querySelectorAll(".db-faq-question")
          .forEach(function (otherButton) {
            otherButton.setAttribute("aria-expanded", "false");

            const otherAnswer = otherButton
              .closest(".db-faq-item")
              .querySelector(".db-faq-answer");

            otherAnswer.hidden = true;
          });

        // Buka FAQ yang dipilih
        if (!isExpanded) {
          button.setAttribute("aria-expanded", "true");
          answer.hidden = false;
        }
      });
    });

    // MODAL TIKET BANTUAN
    const createTicket = document.getElementById("dbCreateTicket");

    if (createTicket && ticketModal) {
      createTicket.addEventListener("click", function () {
        ticketModal.hidden = false;
        document.body.style.overflow = "hidden";
      });
    }

    // TUTUP MODAL
    document.querySelectorAll("[data-close-modal]").forEach(function (button) {
      button.addEventListener("click", function () {
        const modal = button.closest(".db-modal");

        if (modal) {
          modal.hidden = true;
        }

        document.body.style.overflow = "";
      });
    });

    // KIRIM TIKET DEMO
    const ticketForm = document.getElementById("dbTicketForm");

    if (ticketForm) {
      ticketForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const category = document.getElementById("dbTicketCategory").value;

        const description = document
          .getElementById("dbTicketDescription")
          .value.trim();

        if (!category || !description) {
          showToast("Lengkapi kategori dan deskripsi bantuan.");
          return;
        }

        ticketModal.hidden = true;
        document.body.style.overflow = "";

        ticketForm.reset();

        showToast(
          "Form tiket berhasil diisi. Pengiriman ke admin belum terhubung.",
        );
      });
    }

    // TOMBOL KONTAK YANG BELUM DIATUR
    document.querySelectorAll("[data-message]").forEach(function (button) {
      button.addEventListener("click", function () {
        showToast(button.dataset.message);
      });
    });

    // NOTIFIKASI
    const notification = document.getElementById("dbNotification");

    if (notification) {
      notification.addEventListener("click", function () {
        showToast("Belum ada notifikasi bantuan baru.");
      });
    }

    // CETAK SOP / SIMPAN PDF
    const printButton = document.getElementById("dbPrintSop");

    if (printButton) {
      printButton.addEventListener("click", function () {
        window.print();
      });
    }

    // TUTUP SIDEBAR SAAT KLIK DI LUAR
    document.addEventListener("click", function (event) {
      if (
        window.innerWidth <= 760 &&
        sidebar &&
        sidebar.classList.contains("show") &&
        !sidebar.contains(event.target) &&
        !mobileMenu.contains(event.target)
      ) {
        sidebar.classList.remove("show");
      }
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDriverHelp);
  } else {
    initializeDriverHelp();
  }
})();

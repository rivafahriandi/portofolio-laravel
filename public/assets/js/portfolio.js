(function () {
  "use strict";

  // Preloader removal with fallback
  const preloader = document.querySelector("#preloader");
  if (preloader) {
    const removePreloader = () => {
      if (preloader.isConnected) {
        preloader.remove();
      }
    };
    if (document.readyState === "complete") {
      removePreloader();
    } else {
      window.addEventListener("load", removePreloader, { once: true });
      setTimeout(removePreloader, 1500);
    }
  }

  // Mobile navigation toggle
  const mobileBtn = document.querySelector(".mobile-menu-btn");
  const navLinks = document.querySelector(".nav-links");
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener("click", () => {
      navLinks.classList.toggle("is-open");
      const icon = mobileBtn.querySelector("i");
      if (icon) {
        icon.classList.toggle("bi-list");
        icon.classList.toggle("bi-x");
      }
    });

    navLinks.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        if (navLinks.classList.contains("is-open")) {
          navLinks.classList.remove("is-open");
          const icon = mobileBtn.querySelector("i");
          if (icon) {
            icon.classList.add("bi-list");
            icon.classList.remove("bi-x");
          }
        }
      });
    });
  }

  // Scroll-to-top button
  const scrollTopBtn = document.querySelector("#scroll-top");
  if (scrollTopBtn) {
    const toggleScrollTop = () => {
      window.scrollY > 120
        ? scrollTopBtn.classList.add("active")
        : scrollTopBtn.classList.remove("active");
    };
    window.addEventListener("load", toggleScrollTop);
    document.addEventListener("scroll", toggleScrollTop);
    scrollTopBtn.addEventListener("click", (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Active nav link on scroll
  const sectionLinks = document.querySelectorAll('.nav-links a[href^="#"]');
  function updateActiveNav() {
    const pos = window.scrollY + 180;
    sectionLinks.forEach((link) => {
      const target = document.querySelector(link.getAttribute("href"));
      if (!target) return;
      if (pos >= target.offsetTop && pos <= target.offsetTop + target.offsetHeight) {
        sectionLinks.forEach((l) => l.classList.remove("active"));
        link.classList.add("active");
      }
    });
  }
  window.addEventListener("load", updateActiveNav);
  document.addEventListener("scroll", updateActiveNav);

  // AOS initialization
  if (typeof AOS !== "undefined") {
    window.addEventListener("load", () => {
      AOS.init({ duration: 600, easing: "ease-in-out", once: true, mirror: false });
    });
  }

  // GLightbox initialization
  if (typeof GLightbox !== "undefined") {
    GLightbox({ selector: ".glightbox" });
  }

  // Portfolio category filter (Isotope)
  document.querySelectorAll(".isotope-layout").forEach((container) => {
    const grid = container.querySelector(".isotope-container");
    if (!grid || typeof Isotope === "undefined" || typeof imagesLoaded === "undefined") return;

    let iso;
    imagesLoaded(grid, () => {
      iso = new Isotope(grid, {
        itemSelector: ".isotope-item",
        layoutMode: "fitRows",
      });
    });

    container.querySelectorAll(".portfolio-filter-bar li").forEach((btn) => {
      btn.addEventListener("click", function () {
        const active = container.querySelector(".portfolio-filter-bar .filter-active");
        if (active) active.classList.remove("filter-active");
        this.classList.add("filter-active");
        if (iso) {
          iso.arrange({ filter: this.getAttribute("data-filter") });
        }
      });
    });
  });
})();

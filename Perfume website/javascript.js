(function () {
  "use strict";

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Navbar scroll effect
  const navbar = document.getElementById("mainNavbar");
  if (navbar) {
    let queued = false;
    const syncNavbar = () => {
      queued = false;
      navbar.classList.toggle("scrolled", window.scrollY > 50);
    };
    window.addEventListener("scroll", () => {
      if (queued) return;
      queued = true;
      window.requestAnimationFrame(syncNavbar);
    });
    syncNavbar();
  }

  // Hero slider
  const hero = document.querySelector(".hero");
  const sliderImages = ["pic1.jpg", "pic2.jpg", "pic3.jpg", "pic4.jpg"];
  const SLIDE_MS = 5000;
  const FADE_MS = 1000;

  if (hero && !reduceMotion && sliderImages.length > 1) {
    sliderImages.forEach((src) => { new Image().src = src; });

    let current = 0;
    const advance = () => {
      if (document.hidden) return;
      const next = (current + 1) % sliderImages.length;
      hero.style.setProperty("--hero-next", `url("${sliderImages[next]}")`);
      hero.classList.add("fading");
      window.setTimeout(() => {
        hero.style.backgroundImage = `url("${sliderImages[next]}")`;
        hero.classList.remove("fading");
        current = next;
      }, FADE_MS);
    };
    window.setInterval(advance, SLIDE_MS);
  }

  // Contact form validation + confirmation
  const form = document.getElementById("contactForm");
  const alertBox = document.getElementById("formAlert");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        if (alertBox) alertBox.style.display = "none";
        return;
      }
      if (alertBox) {
        alertBox.style.display = "block";
        alertBox.className = "mt-3 alert alert-success";
        alertBox.textContent =
          "Thanks! This demo site has no mail server yet, so nothing was sent \u2014 " +
          "please email us at hello@perfumestudio.example instead.";
      }
      form.reset();
      form.classList.remove("was-validated");
    });
  }

  // Footer year
  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();
})();

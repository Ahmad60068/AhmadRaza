// Each feature is initialised independently so that a failure in one
// (e.g. a missing element after a markup change) cannot stop the others.
function initFeature(name, fn) {
  try {
    fn();
  } catch (err) {
    console.error(`[Perfume Studio] "${name}" failed to initialise:`, err);
  }
}

function requireElement(selector) {
  const el = document.querySelector(selector);
  if (!el) throw new Error(`Element not found: ${selector}`);
  return el;
}

// Navbar scroll effect
initFeature("navbar scroll effect", () => {
  const navbar = requireElement("#mainNavbar");
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
  });
});

// Hero slider images
initFeature("hero slider", () => {
  const sliderImages = [
    "https://source.unsplash.com/1600x900/?perfume,luxury",
    "https://source.unsplash.com/1600x900/?perfume,bottle",
    "https://source.unsplash.com/1600x900/?fragrance,rose",
    "https://source.unsplash.com/1600x900/?perfume,collection"
  ];
  const hero = requireElement(".hero");

  function loadImage(url) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => resolve(url);
      img.onerror = () => reject(new Error(`Failed to load slider image: ${url}`));
      img.src = url;
    });
  }

  let index = 0;
  let failures = 0;
  const timer = setInterval(async () => {
    index = (index + 1) % sliderImages.length;
    const url = sliderImages[index];
    try {
      await loadImage(url);
      hero.style.backgroundImage = `url(${url})`;
      failures = 0;
    } catch (err) {
      // Keep the previously shown image rather than blanking the hero.
      console.warn("[Perfume Studio]", err.message);
      if (++failures >= sliderImages.length) {
        clearInterval(timer);
        console.error("[Perfume Studio] hero slider stopped: no image could be loaded.");
      }
    }
  }, 2000);
});

// Contact form validation + submission feedback
initFeature("contact form", () => {
  const form = requireElement("#contactForm");
  const alertBox = requireElement("#formAlert");
  const submitButton = form.querySelector('button[type="submit"]');

  function showAlert(type, text) {
    alertBox.style.display = "block";
    alertBox.className = `alert alert-${type}`;
    alertBox.textContent = text;
  }

  // Replace with a real endpoint; rejects so failures surface to the user.
  function sendMessage(payload) {
    const endpoint = form.dataset.endpoint;
    if (!endpoint) return Promise.resolve();
    return fetch(endpoint, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    }).then((response) => {
      if (!response.ok) {
        throw new Error(`Request failed with status ${response.status}`);
      }
    });
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      showAlert("danger", "Please correct the highlighted fields and try again.");
      return;
    }

    if (submitButton) submitButton.disabled = true;
    try {
      await sendMessage({
        name: form.querySelector("#name")?.value ?? "",
        email: form.querySelector("#email")?.value ?? "",
        message: form.querySelector("#message")?.value ?? ""
      });
      showAlert("success", "Thank you! Your message has been sent.");
      form.reset();
      form.classList.remove("was-validated");
    } catch (err) {
      console.error("[Perfume Studio] contact form submission failed:", err);
      showAlert("danger", "Sorry, your message could not be sent. Please try again later.");
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  });
});

// Footer year
initFeature("footer year", () => {
  requireElement("#year").textContent = new Date().getFullYear();
});

// Surface broken content images instead of leaving empty gaps.
initFeature("image error reporting", () => {
  function reportFailure(img) {
    console.error(`[Perfume Studio] Image failed to load: ${img.getAttribute("src")}`);
    img.classList.add("img-load-error");
    if (img.alt) img.setAttribute("title", `Image unavailable: ${img.alt}`);
  }

  document.querySelectorAll("img").forEach((img) => {
    img.addEventListener("error", () => reportFailure(img));
    // Images that already failed before this listener was attached.
    if (img.complete && img.naturalWidth === 0) reportFailure(img);
  });
});

// Last-resort reporting so unexpected errors are never fully silent.
window.addEventListener("error", (event) => {
  console.error("[Perfume Studio] Uncaught error:", event.message, event.error);
});
window.addEventListener("unhandledrejection", (event) => {
  console.error("[Perfume Studio] Unhandled promise rejection:", event.reason);
});

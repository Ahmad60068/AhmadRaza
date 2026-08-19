// Shared UI utilities for Perfume Studio

function createElement(tag, attributes = {}, children = []) {
  const node = document.createElement(tag);
  Object.entries(attributes).forEach(([name, value]) => {
    if (value === undefined || value === null) return;
    if (name === "text") node.textContent = value;
    else node.setAttribute(name, value);
  });
  children.forEach((child) => node.appendChild(child));
  return node;
}

function createCard({ image, alt, title, subtitle, cardClass, bodyClass, titleTag }) {
  const body = createElement("div", { class: bodyClass }, [
    createElement(titleTag, { text: title }),
    createElement("p", { text: subtitle })
  ]);
  return createElement("div", { class: `card ${cardClass}` }, [
    createElement("img", { src: image, class: "card-img-top", alt: alt || title }),
    body
  ]);
}

function renderCards(container, items, options) {
  if (!container) return;
  container.replaceChildren(
    ...items.map((item) =>
      createElement("div", { class: options.columnClass }, [
        createCard({ ...options.card, ...item })
      ])
    )
  );
}

function renderFormFields(container, fields) {
  if (!container) return;
  container.replaceChildren(
    ...fields.map((field) => {
      const input = createElement(field.multiline ? "textarea" : "input", {
        class: "form-control",
        id: field.id,
        type: field.multiline ? null : field.type || "text",
        rows: field.rows,
        required: ""
      });
      return createElement("div", { class: "mb-3" }, [
        createElement("label", { class: "form-label", for: field.id, text: field.label }),
        input,
        createElement("div", { class: "invalid-feedback", text: field.feedback })
      ]);
    })
  );
}

function initNavbarScroll(navbar, offset = 50) {
  if (!navbar) return;
  window.addEventListener("scroll", () => {
    navbar.classList.toggle("scrolled", window.scrollY > offset);
  });
}

function initBackgroundSlider(element, images, intervalMs) {
  if (!element || images.length === 0) return;
  let index = 0;
  setInterval(() => {
    index = (index + 1) % images.length;
    element.style.backgroundImage = `url(${images[index]})`;
  }, intervalMs);
}

function initValidatedForm(form, alertBox, successMessage) {
  if (!form) return;
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      return;
    }
    if (alertBox) {
      alertBox.style.display = "block";
      alertBox.className = "alert alert-success";
      alertBox.textContent = successMessage;
    }
    form.reset();
    form.classList.remove("was-validated");
  });
}

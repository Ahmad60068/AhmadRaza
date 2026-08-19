// Navbar scroll effect
const navbar = document.getElementById("mainNavbar");
window.addEventListener("scroll", () => {
  if (window.scrollY > 50) navbar.classList.add("scrolled");
  else navbar.classList.remove("scrolled");
});

// Hero slider images
const sliderImages = [
  "https://source.unsplash.com/1600x900/?perfume,luxury",
  "https://source.unsplash.com/1600x900/?perfume,bottle",
  "https://source.unsplash.com/1600x900/?fragrance,rose",
  "https://source.unsplash.com/1600x900/?perfume,collection"
];
let index = 0;
const hero = document.querySelector(".hero");
setInterval(() => {
  index = (index + 1) % sliderImages.length;
  hero.style.backgroundImage = `url("${encodeURI(sliderImages[index])}")`;
}, 2000);

// Contact form validation + success
const form = document.getElementById("contactForm");
const alertBox = document.getElementById("formAlert");
form.addEventListener("submit", function(e){
  e.preventDefault();
  if(!form.checkValidity()){
    form.classList.add('was-validated');
    return;
  }
  alertBox.style.display = 'block';
  alertBox.className = 'alert alert-success';
  alertBox.textContent = 'Thank you! Your message has been sent.';
  form.reset();
  form.classList.remove('was-validated');
});

// Footer year
document.getElementById("year").textContent = new Date().getFullYear();

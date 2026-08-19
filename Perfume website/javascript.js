const services = [
  { image: "pic2.jpg", title: "Premium Collections", subtitle: "Exclusive perfumes curated for every taste and occasion." },
  { image: "pic4.jpg", title: "Custom Blends", subtitle: "Create your own signature fragrance with expert guidance." },
  { image: "puic3.jpg", title: "Gift Sets", subtitle: "Beautifully packaged gift sets for special occasions." }
];

const topSellers = [
  { image: "pic5.jpg", title: "Ocean Mist", subtitle: "Rs. 2,300" },
  { image: "pic6.jpg", title: "Night Intense", subtitle: "Rs. 2,800" },
  { image: "pic5.jpg", title: "Romantic Rose", subtitle: "Rs. 2,500" },
  { image: "pic7.jpg", title: "Royal Oud", subtitle: "Rs. 3,200" }
];

const contactFields = [
  { id: "name", label: "Name", feedback: "Please enter your name." },
  { id: "email", label: "Email", type: "email", feedback: "Please enter a valid email." },
  { id: "message", label: "Message", multiline: true, rows: "4", feedback: "Please enter a message." }
];

const sliderImages = [
  "https://source.unsplash.com/1600x900/?perfume,luxury",
  "https://source.unsplash.com/1600x900/?perfume,bottle",
  "https://source.unsplash.com/1600x900/?fragrance,rose",
  "https://source.unsplash.com/1600x900/?perfume,collection"
];

renderCards(document.getElementById("servicesGrid"), services, {
  columnClass: "col-md-4",
  card: { cardClass: "service-card h-100", bodyClass: "card-body", titleTag: "h5" }
});

renderCards(document.getElementById("topSellersGrid"), topSellers, {
  columnClass: "col-md-3",
  card: { cardClass: "perfume-card", bodyClass: "card-body text-center", titleTag: "h6" }
});

renderFormFields(document.getElementById("contactFields"), contactFields);

initNavbarScroll(document.getElementById("mainNavbar"));
initBackgroundSlider(document.querySelector(".hero"), sliderImages, 2000);
initValidatedForm(
  document.getElementById("contactForm"),
  document.getElementById("formAlert"),
  "Thank you! Your message has been sent."
);

document.getElementById("year").textContent = new Date().getFullYear();

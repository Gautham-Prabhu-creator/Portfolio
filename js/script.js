document.querySelectorAll(".year").forEach(el => el.textContent = new Date().getFullYear());
const menuButton = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");
if (menuButton && navLinks) {
  menuButton.addEventListener("click", () => {
    const isOpen = navLinks.classList.toggle("open");
    menuButton.setAttribute("aria-expanded", String(isOpen));
  });
}
const contactForm = document.getElementById("contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", event => {
    event.preventDefault();
    document.getElementById("contactFeedback").textContent =
      "Thank you! Your message has been prepared. (This demo does not send email.)";
    contactForm.reset();
  });
}

const ball = document.querySelector(".toggle-ball");
const items = document.querySelectorAll(
    "body, .toggle, header, .logo, .nav a, .socialIcon .bx, .faqSection, .faqQuestion, .faqAnswer p, " +
    ".box .content, .box .content p, h3, label, textarea, option, #category, input, " +
    "input[type='email'], input[type='text'], input[type='tel'], select, input[type='date'], " +
    "h1, form, form input, form label, form input[type='text']::placeholder, " +
    "form input[type='email']::placeholder, .profile-toggle"
);

ball.addEventListener("click", () => {
    items.forEach((item) => {
        item.classList.toggle("active");
    })
    ball.classList.toggle("active");
})
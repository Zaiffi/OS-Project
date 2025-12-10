// AOS init
AOS.init({ duration: 800, once: true });

// Preloader
window.addEventListener('load', () => {
    const pre = document.getElementById('preloader');
    pre.style.transition = 'opacity .4s ease';
    pre.style.opacity = '0';
    setTimeout(() => pre.remove(), 450);

    // animate gantt bars
    document.querySelectorAll('.gantt .bar').forEach((b, i) => {
        const w = b.style.width;
        b.style.width = '0%';
        setTimeout(() => b.style.width = w, 120 + i * 160);
    });

    // hero visual subtle animation
    gsap.from('.hero-visual', { y: 20, duration: 1.2, opacity: 0, ease: 'power3.out' });

    // start testimonial autoplay (pause on hover handled by bootstrap)
    var carousel = document.querySelector('#testCarousel');
    if (carousel) {
        var bs = bootstrap.Carousel.getOrCreateInstance(carousel, { interval: 3500, ride: 'carousel' });
    }
});
// Modal open
modalEl.addEventListener('show.bs.modal', function () {
    document.body.classList.add('glass-bg');
});

// Modal close
modalEl.addEventListener('hidden.bs.modal', function () {
    document.body.classList.remove('glass-bg');
});
// smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
        const href = a.getAttribute('href');
        if (href.length > 1) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// glass effect on modal
const modals = ['loginModal', 'registerModal'];

modals.forEach(modalId => {
    const modalEl = document.getElementById(modalId);
    if (!modalEl) return;

    // Modal open
    modalEl.addEventListener('show.bs.modal', function () {
        document.body.classList.add('glass-bg');
    });

    // Modal close
    modalEl.addEventListener('hidden.bs.modal', function () {
        document.body.classList.remove('glass-bg');
    });
});

// **Login/Register modal open via buttons**
const loginBtn = document.getElementById('loginBtn');
const registerBtn = document.getElementById('registerBtn');

if (loginBtn) {
    loginBtn.addEventListener('click', () => {
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    });
}

if (registerBtn) {
    registerBtn.addEventListener('click', () => {
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    });
}

// spinner on form submit
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.submit-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const form = btn.closest('form');
            if (!form) return;

            e.preventDefault(); // prevent default submit to show spinner

            const spinner = btn.querySelector('.spinner-border');
            const btnText = btn.querySelector('.btn-text');

            spinner.classList.remove('d-none');
            btnText.textContent = 'Processing...';
            btn.disabled = true; // disable button

            setTimeout(() => form.submit(), 2000); // 2 sec delay
        });
    });
});

// simulation javascript
const cpuForm = document.getElementById("cpuForm");
if (cpuForm) {
    cpuForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const processes = document.getElementById("processes").value.split(",");
        const burstTimes = document.getElementById("burstTimes").value.split(",").map(Number);
        let gantt = "";
        let currentTime = 0;

        for (let i = 0; i < processes.length; i++) {
            gantt += `[${currentTime}] ${processes[i]} `;
            currentTime += burstTimes[i];
        }
        gantt += `[${currentTime}]`;

        document.getElementById("output").innerHTML = `
            <h3>Gantt Chart:</h3>
            <p>${gantt}</p>
        `;
    });
}

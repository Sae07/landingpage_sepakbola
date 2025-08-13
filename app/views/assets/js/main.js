// Smooth scroll to sections
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Toggle navigation for mobile (if needed)
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });
}

// Dynamic "Available Tickets" Update (Simulated Data)
const matches = [
    { id: 1, name: "Jakarta United vs Surabaya Rovers", ticketsAvailable: 1500 },
    { id: 2, name: "Bandung Lions vs Bali Warriors", ticketsAvailable: 2000 },
    { id: 3, name: "Medan Tigers vs Makassar Crew", ticketsAvailable: 1800 },
];

matches.forEach((match, index) => {
    const matchElement = document.querySelectorAll('.match-card')[index];
    if (matchElement) {
        const ticketInfo = matchElement.querySelector('.match-header span');
        ticketInfo.textContent = `${match.ticketsAvailable} Tiket Tersedia`;
    }
});

// Highlight Current Section in Navigation
const sections = document.querySelectorAll('section');
const navItems = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
    let currentSection = "";

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 50; // Adjust for header height
        const sectionHeight = section.offsetHeight;
        if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
            currentSection = section.getAttribute('id');
        }
    });

    navItems.forEach(nav => {
        nav.classList.remove('active');
        if (nav.getAttribute('href') === `#${currentSection}`) {
            nav.classList.add('active');
        }
    });
});

// Tooltip for Buttons (Example Feature)
document.querySelectorAll('.match-cta a').forEach(button => {
    button.addEventListener('mouseenter', () => {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = "Klik untuk pesan tiket!";
        button.appendChild(tooltip);
    });

    button.addEventListener('mouseleave', () => {
        const tooltip = button.querySelector('.tooltip');
        if (tooltip) tooltip.remove();
    });
});

// Optional: Lazy Load Images (If Applicable)
const images = document.querySelectorAll('[data-src]');
const loadImage = (image) => {
    image.src = image.dataset.src;
    image.removeAttribute('data-src');
};

const imageObserver = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                loadImage(entry.target);
                observer.unobserve(entry.target);
            }
        });
    },
    { rootMargin: '0px 0px 50px 0px' }
);

images.forEach(image => imageObserver.observe(image));

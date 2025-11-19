// Animasi scroll reveal, counter, dan ilustrasi


document.addEventListener('DOMContentLoaded', function () {
  // Scroll reveal animasi
  const revealEls = document.querySelectorAll('section, .feature-card');
  const revealOptions = { threshold: 0.1 };
  const revealOnScroll = new IntersectionObserver(function (entries, observer) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('opacity-100', 'translate-y-0');
        observer.unobserve(entry.target);
      }
    });
  }, revealOptions);
  revealEls.forEach(el => {
    el.classList.add('opacity-0', 'translate-y-8', 'transition', 'duration-700');
    revealOnScroll.observe(el);
  });

  // Smooth scroll navbar
  document.querySelectorAll('nav a, footer a').forEach(link => {
    link.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href.startsWith('#')) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Hover effect di card fitur
  document.querySelectorAll('.feature-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
      card.classList.add('scale-105', 'shadow-lg');
    });
    card.addEventListener('mouseleave', () => {
      card.classList.remove('scale-105', 'shadow-lg');
    });
  });

  // Hover effect tombol CTA
  document.querySelectorAll('a[href="#cta"], #cta a').forEach(btn => {
    btn.addEventListener('mouseenter', () => {
      btn.classList.add('scale-105', 'shadow-2xl');
    });
    btn.addEventListener('mouseleave', () => {
      btn.classList.remove('scale-105', 'shadow-2xl');
    });
  });
});

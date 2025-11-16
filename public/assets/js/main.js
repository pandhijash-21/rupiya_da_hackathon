document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Animated counters (only when elements are visible)
    const counters = document.querySelectorAll('[data-counter]');
    const counterObserver = 'IntersectionObserver' in window ? new IntersectionObserver(
        (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.65 }
    ) : null;

    counters.forEach(counter => {
        if (counterObserver) {
            counterObserver.observe(counter);
        } else {
            animateCounter(counter);
        }
    });

    function animateCounter(counter) {
        const target = parseFloat(counter.dataset.target || '0');
        const duration = 1200;
        const start = performance.now();

        const step = now => {
            const progress = Math.min((now - start) / duration, 1);
            const value = Math.floor(progress * target);
            counter.textContent = value.toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    }

    // Reveal-on-scroll animations
    const revealEls = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            },
            { threshold: 0.2 }
        );
        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }

    // Hero parallax movement
    if (!prefersReducedMotion) {
        const heroSection = document.querySelector('.hero');
        const heroImage = document.querySelector('[data-parallax]');
        if (heroSection && heroImage) {
            heroSection.addEventListener('pointermove', event => {
                const rect = heroSection.getBoundingClientRect();
                const x = ((event.clientX - rect.left) / rect.width - 0.5) * 10;
                const y = ((event.clientY - rect.top) / rect.height - 0.5) * 10;
                heroImage.style.transform = `scale(1.05) translate(${x}px, ${y}px)`;
            });
            heroSection.addEventListener('pointerleave', () => {
                heroImage.style.transform = '';
            });
        }
    }

    // Audience insight interactive panel
    const insightButtons = document.querySelectorAll('[data-insight-button]');
    const titleField = document.querySelector('[data-insight-field="title"]');
    const descriptionField = document.querySelector('[data-insight-field="description"]');
    const metricsField = document.querySelector('[data-insight-field="metrics"]');
    const imageField = document.querySelector('[data-insight-field="image"]');

    if (insightButtons.length && titleField && descriptionField && metricsField && imageField) {
        insightButtons.forEach(button => {
            button.addEventListener('click', () => {
                insightButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                titleField.textContent = button.dataset.title || '';
                descriptionField.textContent = button.dataset.description || '';
                imageField.src = button.dataset.image || '';
                imageField.alt = button.dataset.title || 'Audience visual';

                metricsField.innerHTML = '';
                const metrics = (button.dataset.metrics || '').split('|').map(metric => metric.trim()).filter(Boolean);
                metrics.forEach(metric => {
                    const [label, value] = metric.split(':');
                    const metricCard = document.createElement('div');
                    metricCard.className = 'insight-metric-card';
                    metricCard.innerHTML = `
                        <h6>${label || ''}</h6>
                        <p>${value || ''}</p>
                    `;
                    metricsField.appendChild(metricCard);
                });
            });
        });

        // Trigger initial state
        insightButtons[0].click();
    }

    // Contact form demo submission (prevents accidental resubmits without server)
    const contactForm = document.querySelector('#contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', () => {
            contactForm.classList.add('was-validated');
        });
    }
});

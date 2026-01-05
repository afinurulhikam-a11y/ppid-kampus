document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('header');
    const searchContainer = document.querySelector('.search-container');
    const searchButton = document.querySelector('.search-button');
    const searchInput = document.querySelector('.search-box');

    // Header color change on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            header.style.background = 'rgba(0, 0, 0, 0.95)';
        } else {
            header.style.background = '#03428B';
        }
    });

    // Search toggle
    searchButton?.addEventListener('click', e => {
        e.preventDefault();
        searchContainer.classList.toggle('active');
        if (searchContainer.classList.contains('active')) {
            setTimeout(() => searchInput.focus(), 300);
        }
    });

    document.addEventListener('click', e => {
        if (!searchContainer.contains(e.target)) {
            searchContainer.classList.remove('active');
        }
    });

    // Animate feature cards on scroll
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.feature-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `all 0.6s ease ${i * 0.1}s`;
        observer.observe(card);
    });
});

document.addEventListener('DOMContentLoaded', () => {
    let fontScale = 1;
    const increaseFont = document.getElementById('increase-font');
    const decreaseFont = document.getElementById('decrease-font');
    const contrastToggle = document.getElementById('toggle-contrast');

    increaseFont?.addEventListener('click', () => {
        fontScale += 0.1;
        document.body.style.transform = `scale(${fontScale})`;
        document.body.style.transformOrigin = '0 0';
    });

    decreaseFont?.addEventListener('click', () => {
        fontScale = Math.max(0.8, fontScale - 0.1);
        document.body.style.transform = `scale(${fontScale})`;
        document.body.style.transformOrigin = '0 0';
    });

    contrastToggle?.addEventListener('click', () => {
        document.body.classList.toggle('high-contrast');
    });
});


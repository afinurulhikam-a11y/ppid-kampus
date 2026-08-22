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

    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const hasDropdowns = document.querySelectorAll('.has-dropdown');

    mobileMenuBtn?.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        const icon = mobileMenuBtn.querySelector('i') || mobileMenuBtn;
        if (navLinks.classList.contains('active')) {
            icon.innerHTML = '✕';
        } else {
            icon.innerHTML = '☰';
        }
    });

    // Mobile dropdown toggle
    hasDropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        link?.addEventListener('click', (e) => {
            if (window.innerWidth <= 968) {
                e.preventDefault();
                dropdown.classList.toggle('active');
            }
        });
    });

    // Language dropdown switcher
    const langOptions = document.querySelectorAll('.lang-option');
    const currentFlag = document.querySelector('.current-flag');
    const currentLang = document.querySelector('.current-lang');
    
    langOptions.forEach(option => {
        option.addEventListener('click', (event) => {
            const href = option.getAttribute('href');
            if (href) {
                return;
            }
            // Remove active class from all options
            langOptions.forEach(opt => opt.classList.remove('active'));
            
            // Add active class to clicked option
            option.classList.add('active');
            
            // Get selected language
            const lang = option.getAttribute('data-lang');
            const flag = option.getAttribute('data-flag');
            const name = option.getAttribute('data-name');
            
            // Update button display
            if (currentFlag) currentFlag.textContent = flag;
            if (currentLang) currentLang.textContent = name;
            
            // Get current path without locale
            const currentPath = window.location.pathname;
            const pathParts = currentPath.split('/').filter(part => part !== '');
            
            // Remove current locale if exists
            const supportedLocales = ['id', 'en', 'zh', 'ar'];
            if (pathParts.length > 0 && supportedLocales.includes(pathParts[0])) {
                pathParts.shift();
            }
            
            // Build new URL with selected locale
            const newPath = '/' + lang + (pathParts.length > 0 ? '/' + pathParts.join('/') : '');
            
            // Redirect to new URL
            window.location.href = newPath;
        });
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 968) {
            if (!e.target.closest('nav')) {
                navLinks.classList.remove('active');
                if (mobileMenuBtn) {
                    const icon = mobileMenuBtn.querySelector('i') || mobileMenuBtn;
                    icon.innerHTML = '☰';
                }
            }
        }
    });

    // Close mobile menu on window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 968) {
            navLinks.classList.remove('active');
            hasDropdowns.forEach(dropdown => dropdown.classList.remove('active'));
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

// Comprehensive Accessibility Features
document.addEventListener('DOMContentLoaded', () => {
    // Accessibility panel toggle
    const accessBtn = document.getElementById('accessibility-btn');
    const accessPanel = document.getElementById('accessibility-panel');
    const closeBtn = document.getElementById('close-accessibility');
    const siteShell = document.getElementById('site-shell');

    const filterClasses = new Set(['high-contrast', 'grayscale', 'invert-colors']);
    const getTargetForClass = (className) => (filterClasses.has(className) ? (siteShell || document.body) : document.body);

    accessBtn?.addEventListener('click', () => {
        accessPanel.classList.toggle('active');
        const isExpanded = accessPanel.classList.contains('active');
        accessBtn.setAttribute('aria-expanded', isExpanded);
    });

    closeBtn?.addEventListener('click', () => {
        accessPanel.classList.remove('active');
        accessBtn.setAttribute('aria-expanded', 'false');
    });

    // Close panel when clicking outside
    document.addEventListener('click', (e) => {
        if (!accessPanel?.contains(e.target) && !accessBtn?.contains(e.target)) {
            accessPanel?.classList.remove('active');
            accessBtn?.setAttribute('aria-expanded', 'false');
        }
    });

    // Font size controls
    let currentFontSize = 16;
    const fontSizes = [12, 14, 16, 18, 20, 22, 24];
    const minFontSize = 12;
    const maxFontSize = 24;

    // Helper function to apply font size
    const applyFontSize = (size) => {
        // Remove all font size classes
        fontSizes.forEach(fs => {
            document.body.classList.remove(`font-size-${fs}`);
        });
        
        // Apply new font size class (except for default 16px)
        if (size !== 16) {
            document.body.classList.add(`font-size-${size}`);
        }
        
        currentFontSize = size;
    };

    // Initialize accessibility settings from localStorage
    const loadAccessibilitySettings = () => {
        const settings = JSON.parse(localStorage.getItem('accessibilitySettings') || '{}');
        
        if (settings.fontSize) {
            applyFontSize(parseInt(settings.fontSize));
        }
        
        Object.keys(settings).forEach(key => {
            if (settings[key] === true && key !== 'fontSize') {
                const className = key.replace(/([A-Z])/g, '-$1').toLowerCase();
                const target = getTargetForClass(className);
                target.classList.add(className);

                const btn = document.getElementById(className);
                btn?.setAttribute('aria-pressed', 'true');
            }
        });

        if (settings.readingGuide) {
            const guide = document.getElementById('reading-guide-overlay');
            guide?.classList.add('active');
            const btn = document.getElementById('reading-guide');
            btn?.setAttribute('aria-pressed', 'true');
        }
    };

    // Save settings to localStorage
    const saveSettings = () => {
        const settings = {
            fontSize: currentFontSize,
            highContrast: (siteShell || document.body).classList.contains('high-contrast'),
            grayscale: (siteShell || document.body).classList.contains('grayscale'),
            invertColors: (siteShell || document.body).classList.contains('invert-colors'),
            dyslexiaFont: document.body.classList.contains('dyslexia-font'),
            wideLineHeight: document.body.classList.contains('wide-line-height'),
            wideLetterSpacing: document.body.classList.contains('wide-letter-spacing'),
            highlightLinks: document.body.classList.contains('highlight-links'),
            bigCursor: document.body.classList.contains('big-cursor'),
            reduceAnimations: document.body.classList.contains('reduce-animations'),
            readingGuide: document.getElementById('reading-guide-overlay')?.classList.contains('active')
        };
        localStorage.setItem('accessibilitySettings', JSON.stringify(settings));
    };

    // Load settings on page load
    loadAccessibilitySettings();

    document.getElementById('increase-font')?.addEventListener('click', () => {
        if (currentFontSize < maxFontSize) {
            const newSize = currentFontSize + 2;
            applyFontSize(newSize);
            saveSettings();
        }
    });

    document.getElementById('decrease-font')?.addEventListener('click', () => {
        if (currentFontSize > minFontSize) {
            const newSize = currentFontSize - 2;
            applyFontSize(newSize);
            saveSettings();
        }
    });

    document.getElementById('reset-font')?.addEventListener('click', () => {
        applyFontSize(16);
        saveSettings();
    });

    // Toggle accessibility options
    const toggleOption = (id, className) => {
        const btn = document.getElementById(id);
        btn?.addEventListener('click', () => {
            const target = getTargetForClass(className);
            target.classList.toggle(className);
            const isActive = target.classList.contains(className);
            btn.setAttribute('aria-pressed', isActive);
            saveSettings();
        });
    };

    // Display modes
    toggleOption('high-contrast', 'high-contrast');
    toggleOption('grayscale', 'grayscale');
    toggleOption('invert-colors', 'invert-colors');

    // Readability
    toggleOption('dyslexia-font', 'dyslexia-font');
    toggleOption('wide-line-height', 'wide-line-height');
    toggleOption('wide-letter-spacing', 'wide-letter-spacing');

    // Navigation
    toggleOption('highlight-links', 'highlight-links');
    toggleOption('big-cursor', 'big-cursor');
    toggleOption('reduce-animations', 'reduce-animations');

    // Reading guide
    document.getElementById('reading-guide')?.addEventListener('click', function() {
        const guide = document.getElementById('reading-guide-overlay');
        guide?.classList.toggle('active');
        const isActive = guide?.classList.contains('active');
        this.setAttribute('aria-pressed', isActive);
        saveSettings();
    });

    // Update reading guide position on mouse move
    document.addEventListener('mousemove', (e) => {
        const guide = document.getElementById('reading-guide-overlay');
        if (guide?.classList.contains('active')) {
            guide.style.top = e.clientY + 'px';
        }
    });

    // Reset all accessibility settings
    document.getElementById('reset-all-accessibility')?.addEventListener('click', () => {
        // Remove all classes
        document.body.className = '';
        
        // Reset font size
        applyFontSize(16);
        
        // Reset reading guide
        document.getElementById('reading-guide-overlay')?.classList.remove('active');
        
        // Reset all button states
        document.querySelectorAll('.access-option').forEach(btn => {
            btn.setAttribute('aria-pressed', 'false');
        });
        
        // Clear localStorage
        localStorage.removeItem('accessibilitySettings');
        
        // Show confirmation
        alert('Semua pengaturan aksesibilitas telah direset');
    });

    // Keyboard accessibility - ESC to close panel
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && accessPanel?.classList.contains('active')) {
            accessPanel.classList.remove('active');
            accessBtn?.setAttribute('aria-expanded', 'false');
            accessBtn?.focus();
        }
    });
});

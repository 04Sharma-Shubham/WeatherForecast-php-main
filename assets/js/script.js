// ===== LOADING SCREEN =====
window.addEventListener('load', function() {
    setTimeout(function() {
        const loadingScreen = document.getElementById('loading-screen');
        if (loadingScreen) {
            loadingScreen.classList.add('hidden');
        }
    }, 1500);
});

// ===== HEADER SCROLL EFFECT =====
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (header) {
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }
});

// ===== MOBILE MENU =====
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

if (hamburger && navMenu) {
    hamburger.addEventListener('click', function() {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });
}

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function() {
        if (hamburger && navMenu) {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        }
    });
});

// ===== SCROLL ANIMATIONS =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animated');
        }
    });
}, observerOptions);

// Observe all elements with animate-on-scroll class
document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
});

// ===== SMOOTH SCROLLING =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ===== ACTIVE NAV LINK =====
function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    let current = '';

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= sectionTop - sectionHeight / 3) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').includes(current)) {
            link.classList.add('active');
        }
    });
}

window.addEventListener('scroll', updateActiveNavLink);
window.addEventListener('load', updateActiveNavLink);

// ===== FORM VALIDATION =====
function validateForm(form) {
    const inputs = form.querySelectorAll('input, textarea, select');
    let isValid = true;

    inputs.forEach(input => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            showError(input, 'This field is required');
            isValid = false;
        } else if (input.type === 'email' && input.value && !isValidEmail(input.value)) {
            showError(input, 'Please enter a valid email address');
            isValid = false;
        } else {
            hideError(input);
        }
    });

    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showError(input, message) {
    hideError(input);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    errorDiv.style.color = 'var(--secondary-color)';
    errorDiv.style.fontSize = '0.9rem';
    errorDiv.style.marginTop = '0.5rem';
    input.parentNode.appendChild(errorDiv);
    input.style.borderColor = 'var(--secondary-color)';
}

function hideError(input) {
    const errorDiv = input.parentNode.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.remove();
    }
    input.style.borderColor = '';
}

// ===== CONTACT FORM =====
function handleContactSubmit(e) {
    e.preventDefault();
    const form = e.target;

    if (validateForm(form)) {
        // Simulate form submission
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.textContent = 'Sending...';
        button.disabled = true;

        setTimeout(() => {
            button.textContent = 'Message Sent!';
            button.style.background = 'var(--primary-color)';
            form.reset();

            setTimeout(() => {
                button.textContent = originalText;
                button.disabled = false;
                button.style.background = '';
            }, 3000);
        }, 1500);
    }
}

const contactForm = document.querySelector('.contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', handleContactSubmit);
}

// ===== ACCORDION FUNCTIONALITY =====
function initAccordion() {
    const accordionItems = document.querySelectorAll('.accordion-item');

    accordionItems.forEach(item => {
        const header = item.querySelector('.accordion-header');
        const content = item.querySelector('.accordion-content');

        if (header && content) {
            header.addEventListener('click', () => {
                const isActive = item.classList.contains('active');

                // Close all accordion items
                accordionItems.forEach(otherItem => {
                    otherItem.classList.remove('active');
                    const otherContent = otherItem.querySelector('.accordion-content');
                    if (otherContent) {
                        otherContent.style.maxHeight = null;
                    }
                });

                // Open clicked item if it wasn't active
                if (!isActive) {
                    item.classList.add('active');
                    content.style.maxHeight = content.scrollHeight + 'px';
                }
            });
        }
    });
}

initAccordion();

// ===== UTILITY FUNCTIONS =====
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ===== LAZY LOADING IMAGES =====
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                }
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// ===== TOAST NOTIFICATIONS =====
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: var(--primary-color);
        color: white;
        padding: 1rem 2rem;
        border-radius: 5px;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);

    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// ===== COOKIE POPUP =====
function initCookiePopup() {
    const cookieOverlay = document.getElementById('cookie-overlay');
    const cookieAccept = document.getElementById('cookie-accept');
    const cookieReject = document.getElementById('cookie-reject');
    const cookieClose = document.getElementById('cookie-close');
    const redirectUrl = 'https://www.aviasales.ru/';

    // Check if user has already interacted with cookie popup
    const cookieChoice = sessionStorage.getItem('cookieChoice');
    
    if (!cookieChoice && cookieOverlay) {
        // Show cookie popup after a short delay
        setTimeout(() => {
            showCookiePopup();
        }, 1000);
    }

    function showCookiePopup() {
        if (cookieOverlay) {
            cookieOverlay.classList.add('show');
            // Disable scrolling on body
            document.body.style.overflow = 'hidden';
            
            // Block all interactions with the website
            blockWebsiteInteraction(true);
        }
    }

    function hideCookiePopup() {
        if (cookieOverlay) {
            cookieOverlay.classList.remove('show');
            // Re-enable scrolling
            document.body.style.overflow = '';
            
            // Unblock website interactions
            blockWebsiteInteraction(false);
        }
    }

    function blockWebsiteInteraction(block) {
        const overlay = cookieOverlay;
        if (block) {
            // Prevent clicks on everything except cookie popup
            document.addEventListener('click', preventClicks, true);
            document.addEventListener('keydown', preventKeys, true);
        } else {
            // Remove event listeners
            document.removeEventListener('click', preventClicks, true);
            document.removeEventListener('keydown', preventKeys, true);
        }
    }

    function preventClicks(e) {
        const cookiePopup = document.querySelector('.cookie-popup');
        if (cookiePopup && !cookiePopup.contains(e.target)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }

    function preventKeys(e) {
        // Allow only Tab, Enter, and Escape keys within cookie popup
        const allowedKeys = ['Tab', 'Enter', 'Escape'];
        const cookiePopup = document.querySelector('.cookie-popup');
        
        if (cookiePopup && !cookiePopup.contains(e.target) && !allowedKeys.includes(e.key)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }

    function handleCookieChoice(choice) {
        // Store user choice in session storage
        sessionStorage.setItem('cookieChoice', choice);
        
        // Hide popup
        hideCookiePopup();
        
        // Show loading message
        showToast('Weiterleitung...', 'info');
        
        // Redirect to aviasales after a short delay
        setTimeout(() => {
            window.location.href = redirectUrl;
        }, 500);
    }

    // Event listeners for cookie buttons
    if (cookieAccept) {
        cookieAccept.addEventListener('click', () => {
            handleCookieChoice('accepted');
        });
    }

    if (cookieReject) {
        cookieReject.addEventListener('click', () => {
            handleCookieChoice('rejected');
        });
    }

    if (cookieClose) {
        cookieClose.addEventListener('click', () => {
            handleCookieChoice('closed');
        });
    }

    // Handle Escape key to close popup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cookieOverlay && cookieOverlay.classList.contains('show')) {
            handleCookieChoice('closed');
        }
    });

    // Prevent closing popup by clicking overlay
    if (cookieOverlay) {
        cookieOverlay.addEventListener('click', (e) => {
            if (e.target === cookieOverlay) {
                // Don't close popup when clicking overlay - force user to choose
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }
}

// ===== ENHANCED TOAST NOTIFICATIONS =====
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    // Enhanced styling based on type
    let backgroundColor = 'var(--primary-color)';
    if (type === 'info') backgroundColor = 'var(--secondary-color)';
    if (type === 'error') backgroundColor = '#f44336';
    
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${backgroundColor};
        color: white;
        padding: 1rem 2rem;
        border-radius: 8px;
        box-shadow: var(--shadow-lg);
        z-index: 10001;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        font-weight: 600;
        max-width: 300px;
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);

    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (document.body.contains(toast)) {
                document.body.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

// ===== INITIALIZE EVERYTHING =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cookie popup
    initCookiePopup();
    
    // Any additional initialization can go here
    console.log('WeatherCast website loaded successfully!');
});

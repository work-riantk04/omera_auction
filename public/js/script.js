// ========================================
// OMERA AUCTION - INTERACTIVE FEATURES
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Highlight active nav link
    const currentPath = window.location.pathname;
    document.querySelectorAll('nav a').forEach(link => {
        if (link.getAttribute('href') && link.getAttribute('href').includes(currentPath.split('/').pop())) {
            link.style.color = '#F39C12';
        }
    });

    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Format currency input
    const currencyInputs = document.querySelectorAll('input[type="number"][name*="nominal"], input[type="number"][name*="harga"]');
    currencyInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const value = this.value;
            if (value && !isNaN(value)) {
                this.value = parseInt(value).toLocaleString('id-ID');
            }
        });
        input.addEventListener('focus', function() {
            this.value = this.value.replace(/\./g, '');
        });
    });

    // Success message auto-hide
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        }
    });

    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function() {
            const isOpen = mainNav.classList.toggle('active');
            navToggle.classList.toggle('active', isOpen);
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    mainNav.classList.remove('active');
                    navToggle.classList.remove('active');
                    navToggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    const form = document.querySelector('.auction-form');
    if (form) {
        const titleInput = document.getElementById('judul');
        const categorySelect = document.getElementById('id_kategori');
        const priceInput = document.getElementById('harga_awal');
        const previewTitle = document.getElementById('previewTitle');
        const previewCategory = document.getElementById('previewCategory');
        const previewEstimate = document.getElementById('previewEstimate');
        const previewStatus = document.getElementById('previewStatus');
        const previewStatusBadge = document.getElementById('previewStatusBadge');
        const previewImage = document.getElementById('previewImage');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const fileInput = document.getElementById('foto_utama');

        const formatRupiah = (value) => {
            const num = Number(value || 0);
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(num);
        };

        const updatePreview = () => {
            const title = titleInput && titleInput.value.trim() ? titleInput.value.trim() : 'Judul Barang';
            const category = categorySelect && categorySelect.options[categorySelect.selectedIndex]
                ? categorySelect.options[categorySelect.selectedIndex].text.trim()
                : 'Kategori';
            const statusText = 'Draft';

            if (previewTitle) previewTitle.textContent = title;
            if (previewCategory) previewCategory.textContent = category;
            if (previewStatus) previewStatus.textContent = statusText;
            if (previewStatusBadge) {
                previewStatusBadge.textContent = statusText;
                previewStatusBadge.className = 'status-badge status-draft';
            }
            if (previewEstimate) previewEstimate.textContent = formatRupiah(priceInput ? priceInput.value : 0);
        };

        [titleInput, categorySelect, priceInput].forEach(el => {
            if (el) {
                el.addEventListener('input', updatePreview);
                el.addEventListener('change', updatePreview);
            }
        });

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                const file = this.files && this.files[0];
                if (!file) {
                    if (previewImage) {
                        previewImage.src = '';
                        previewImage.hidden = true;
                    }
                    if (previewPlaceholder) previewPlaceholder.style.display = 'flex';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImage) {
                        previewImage.src = e.target.result;
                        previewImage.hidden = false;
                    }
                    if (previewPlaceholder) previewPlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            });
        }

        updatePreview();
    }
});

// Countdown timer
function startCountdown(endTime, elementId) {
    const updateCountdown = () => {
        const now = new Date().getTime();
        const endDate = new Date(endTime).getTime();
        const distance = endDate - now;

        if (distance <= 0) {
            document.getElementById(elementId).textContent = 'Selesai';
            document.getElementById(elementId).style.color = 'var(--error-color)';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const element = document.getElementById(elementId);
        if (element) {
            if (distance < 3600000) { // Less than 1 hour
                element.style.color = 'var(--error-color)';
                element.textContent = `⏰ ${hours}h ${minutes}m ${seconds}s`;
            } else {
                element.textContent = `${days}d ${hours}h ${minutes}m`;
            }
        }
    };

    updateCountdown();
    setInterval(updateCountdown, 1000);
}

// ========================================
// MODAL FUNCTIONS FOR AUTH
// ========================================

function openLoginModal() {
    document.getElementById('loginModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeLoginModal() {
    document.getElementById('loginModal').classList.remove('show');
    document.body.style.overflow = 'auto';
}

function openRegisterModal() {
    document.getElementById('registerModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    document.getElementById('registerModal').classList.remove('show');
    document.body.style.overflow = 'auto';
}

function switchToLogin() {
    closeRegisterModal();
    setTimeout(() => {
        openLoginModal();
    }, 300);
}

function switchToRegister() {
    closeLoginModal();
    setTimeout(() => {
        openRegisterModal();
    }, 300);
}

// Close modal when clicking on overlay
document.addEventListener('DOMContentLoaded', function() {
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');

    if (loginModal) {
        const loginOverlay = loginModal.querySelector('.modal-overlay');
        if (loginOverlay) {
            loginOverlay.addEventListener('click', closeLoginModal);
        }
    }

    if (registerModal) {
        const registerOverlay = registerModal.querySelector('.modal-overlay');
        if (registerOverlay) {
            registerOverlay.addEventListener('click', closeRegisterModal);
        }
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLoginModal();
            closeRegisterModal();
        }
    });
});



function initAuctionCountdownTimers() {
    const countdownElements = document.querySelectorAll('[data-end-time]');
    
    countdownElements.forEach(element => {
        const endTime = element.getAttribute('data-end-time');
        if (!endTime) return;

        // Function to update countdown for this specific element
        const updateCountdown = () => {
            const now = new Date().getTime();
            const endDate = new Date(endTime).getTime();
            const distance = endDate - now;

            if (distance <= 0) {
                // Lelang sudah selesai
                if (element.classList.contains('card-countdown')) {
                    element.classList.remove('ending');
                    const textSpan = element.querySelector('.countdown-text');
                    if (textSpan) {
                        textSpan.textContent = 'Lelang Selesai';
                    }
                    element.style.background = '#F8D7DA';
                    element.style.color = '#721C24';
                } else if (element.classList.contains('card-countdown-display')) {
                    const valueSpan = element.querySelector('.countdown-value');
                    if (valueSpan) {
                        valueSpan.textContent = 'Selesai';
                    }
                }
                return;
            }

            // Hitung waktu tersisa
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Format waktu untuk tampilan
            let timeString = '';
            if (days > 0) {
                timeString = `${days}h ${hours}h ${minutes}m ${seconds}s`;
            } else if (hours > 0) {
                timeString = `${hours}h ${minutes}m ${seconds}s`;
            } else {
                timeString = `${minutes}m ${seconds}s`;
            }

            // Update element (berbeda untuk card-countdown vs card-countdown-display)
            if (element.classList.contains('card-countdown')) {
                const textSpan = element.querySelector('.countdown-text');
                if (textSpan) {
                    textSpan.textContent = 'Berakhir dalam: ' + timeString;
                }

                // Ubah styling jika kurang dari 1 jam
                if (distance < 3600000) {
                    element.classList.add('ending');
                } else {
                    element.classList.remove('ending');
                }
            } else if (element.classList.contains('card-countdown-display')) {
                const valueSpan = element.querySelector('.countdown-value');
                if (valueSpan) {
                    if (days > 0) {
                        valueSpan.textContent = `${days}d ${hours}h ${minutes}m`;
                    } else if (hours > 0) {
                        valueSpan.textContent = `${hours}h ${minutes}m ${seconds}s`;
                    } else {
                        valueSpan.textContent = `${minutes}m ${seconds}s`;
                    }
                }

                // Ubah warna jika kurang dari 1 jam
                if (distance < 3600000) {
                    element.style.color = 'var(--error-color)';
                } else {
                    element.style.color = 'var(--text-light)';
                }
            }
        };

        // Update pertama kali
        updateCountdown();

        // Update setiap 1 detik
        setInterval(updateCountdown, 1000);
    });
}

// Inisialisasi countdown timer ketika DOM siap
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAuctionCountdownTimers);
} else {
    initAuctionCountdownTimers();
}

// Copy to clipboard helper
function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(() => {
        const originalText = button.textContent;
        button.textContent = '✓ Disalin!';
        button.style.backgroundColor = 'var(--success-color)';
        setTimeout(() => {
            button.textContent = originalText;
            button.style.backgroundColor = '';
        }, 2000);
    });
}

// Lazy load images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                }
                observer.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => imageObserver.observe(img));
}

// Prevent multiple form submissions
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
            submitBtn.style.cursor = 'not-allowed';
        }
    });
});

// Add keyboard shortcuts
document.addEventListener('keydown', function(event) {
    // Ctrl/Cmd + / to show help
    if ((event.ctrlKey || event.metaKey) && event.key === '/') {
        event.preventDefault();
        console.log('Help menu can be implemented here');
    }

    // Escape key to close modals (if any)
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('[data-modal]');
        modals.forEach(modal => modal.style.display = 'none');
    }
});

// Export for use in other scripts
window.OmeraAuction = {
    copyToClipboard,
    startCountdown
};

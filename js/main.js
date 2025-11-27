/**
 * POP Icon Combo - Landing Page JavaScript
 * Clone từ LadiPage
 */

(function() {
    'use strict';

    // ===== DOM Ready =====
    document.addEventListener('DOMContentLoaded', function() {
        initScrollAnimations();
        initSmoothScroll();
        initVideoModal();
        initSpecsTabs();
        initContactForm();
        initMobileMenu();
        initColorSelector();
    });

    // ===== Scroll Animations =====
    function initScrollAnimations() {
        const fadeElements = document.querySelectorAll('.fade-in');

        if (!fadeElements.length) return;

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        fadeElements.forEach(el => observer.observe(el));
    }

    // ===== Smooth Scroll =====
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href === '#') return;

                e.preventDefault();

                const target = document.querySelector(href);
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    // ===== Video Modal =====
    function initVideoModal() {
        const videoWrapper = document.querySelector('.video-wrapper');
        const modal = document.getElementById('videoModal');
        const iframe = document.getElementById('youtubeVideo');
        const closeBtn = document.querySelector('.modal-close');

        if (!videoWrapper || !modal) return;

        const videoId = videoWrapper.dataset.videoId || 'NMRrPzWRLfI';

        // Open modal
        videoWrapper.addEventListener('click', function() {
            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Close modal
        function closeModal() {
            iframe.src = '';
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        // Close on outside click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    }

    // ===== Specs Tabs =====
    function initSpecsTabs() {
        const tabs = document.querySelectorAll('.spec-tab');
        const panels = document.querySelectorAll('.spec-panel');

        if (!tabs.length) return;

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const targetTab = this.dataset.tab;

                // Remove active class from all tabs and panels
                tabs.forEach(t => t.classList.remove('active'));
                panels.forEach(p => p.classList.remove('active'));

                // Add active class to clicked tab and corresponding panel
                this.classList.add('active');
                const targetPanel = document.getElementById(`${targetTab}-specs`);
                if (targetPanel) {
                    targetPanel.classList.add('active');
                }
            });
        });
    }

    // ===== Contact Form =====
    function initContactForm() {
        const form = document.getElementById('contactForm');

        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const formData = new FormData(form);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            // Validate
            if (!data.name || !data.email || !data.phone) {
                showNotification('Vui lòng điền đầy đủ thông tin bắt buộc!', 'error');
                return;
            }

            if (!isValidEmail(data.email)) {
                showNotification('Email không hợp lệ!', 'error');
                return;
            }

            // Simulate form submission
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Đang gửi...';
            submitBtn.disabled = true;

            setTimeout(() => {
                showNotification('Cảm ơn bạn! Chúng tôi sẽ liên hệ sớm nhất.', 'success');
                form.reset();
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });
    }

    // ===== Helper Functions =====
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    function showNotification(message, type = 'info') {
        // Remove existing notification
        const existing = document.querySelector('.notification');
        if (existing) {
            existing.remove();
        }

        // Create notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        `;

        // Styles
        Object.assign(notification.style, {
            position: 'fixed',
            top: '20px',
            right: '20px',
            padding: '15px 20px',
            borderRadius: '10px',
            backgroundColor: type === 'success' ? '#00a99d' : type === 'error' ? '#ff4444' : '#333',
            color: '#fff',
            boxShadow: '0 5px 20px rgba(0,0,0,0.2)',
            zIndex: '10000',
            display: 'flex',
            alignItems: 'center',
            gap: '15px',
            animation: 'slideIn 0.3s ease'
        });

        // Add animation styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(notification);

        // Close button
        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.remove();
        });

        // Auto remove
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    // ===== Mobile Menu =====
    function initMobileMenu() {
        // Create mobile menu button if not exists
        const header = document.querySelector('.header');
        if (!header) return;

        const nav = document.querySelector('.nav-menu');
        if (!nav) return;

        // Check if mobile menu button exists
        let mobileBtn = document.querySelector('.mobile-menu-btn');

        if (!mobileBtn) {
            mobileBtn = document.createElement('button');
            mobileBtn.className = 'mobile-menu-btn';
            mobileBtn.innerHTML = `
                <span></span>
                <span></span>
                <span></span>
            `;
            mobileBtn.setAttribute('aria-label', 'Menu');

            // Style mobile button
            Object.assign(mobileBtn.style, {
                display: 'none',
                flexDirection: 'column',
                gap: '5px',
                background: 'none',
                border: 'none',
                cursor: 'pointer',
                padding: '5px'
            });

            mobileBtn.querySelectorAll('span').forEach(span => {
                Object.assign(span.style, {
                    width: '25px',
                    height: '3px',
                    background: '#333',
                    borderRadius: '3px',
                    transition: 'all 0.3s ease'
                });
            });

            header.appendChild(mobileBtn);
        }

        // Toggle menu
        mobileBtn.addEventListener('click', function() {
            nav.classList.toggle('active');
            this.classList.toggle('active');
        });

        // Add responsive styles
        const style = document.createElement('style');
        style.textContent = `
            @media (max-width: 768px) {
                .mobile-menu-btn {
                    display: flex !important;
                }
                .nav-menu {
                    position: absolute;
                    top: 100%;
                    left: 0;
                    right: 0;
                    background: #fff;
                    padding: 20px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                    display: none;
                }
                .nav-menu.active {
                    display: block;
                }
                .nav-menu ul {
                    flex-direction: column;
                    gap: 15px;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // ===== Color Selector =====
    function initColorSelector() {
        const colorCards = document.querySelectorAll('.color-card');

        if (!colorCards.length) return;

        colorCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove active class from all
                colorCards.forEach(c => c.classList.remove('active'));

                // Add active class to clicked
                this.classList.add('active');

                // Get color name
                const colorName = this.querySelector('.color-name').textContent;

                // You can add logic here to change product images based on color
                console.log('Selected color:', colorName);
            });
        });

        // Add active styles
        const style = document.createElement('style');
        style.textContent = `
            .color-card.active .color-image img {
                box-shadow: 0 0 0 4px #00a99d, 0 10px 30px rgba(0,0,0,0.2);
            }
        `;
        document.head.appendChild(style);
    }

    // ===== Expose functions globally if needed =====
    window.PopIconCombo = {
        showNotification: showNotification
    };

})();

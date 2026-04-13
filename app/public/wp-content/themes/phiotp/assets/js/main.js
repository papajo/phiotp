(function () {
    'use strict';

    var PHIOTP = {
        init: function () {
            this.headerScroll();
            this.mobileMenu();
            this.themeToggle();
            this.revealAnimations();
            this.faqAccordion();
            this.parallaxEffects();
            this.smoothScroll();
            this.heroZoom();
        },

        headerScroll: function () {
            var header = document.getElementById('siteHeader');
            if (!header) return;

            var lastScroll = 0;
            var scrollThreshold = 5;
            var ticking = false;

            function onScroll() {
                if (!ticking) {
                    window.requestAnimationFrame(function () {
                        var currentScroll = window.pageYOffset;

                        if (currentScroll > 80) {
                            header.classList.add('scrolled');
                        } else {
                            header.classList.remove('scrolled');
                        }

                        if (currentScroll > lastScroll && currentScroll > 300) {
                            header.classList.add('hidden');
                        } else {
                            header.classList.remove('hidden');
                        }

                        lastScroll = currentScroll;
                        ticking = false;
                    });
                    ticking = true;
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
        },

        mobileMenu: function () {
            var toggle = document.getElementById('menuToggle');
            var mobileNav = document.getElementById('mobileNav');
            if (!toggle || !mobileNav) return;

            toggle.addEventListener('click', function () {
                var isOpen = toggle.classList.toggle('active');
                mobileNav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', isOpen);
                mobileNav.setAttribute('aria-hidden', !isOpen);
                document.body.style.overflow = isOpen ? 'hidden' : '';
            });

            var mobileLinks = mobileNav.querySelectorAll('a');
            mobileLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    toggle.classList.remove('active');
                    mobileNav.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    mobileNav.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && toggle.classList.contains('active')) {
                    toggle.classList.remove('active');
                    mobileNav.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    mobileNav.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            });
        },

        themeToggle: function () {
            var toggle = document.getElementById('themeToggle');
            if (!toggle) return;

            var stored = localStorage.getItem('phiotp-theme');
            if (stored === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                updateIcons(true);
            }

            toggle.addEventListener('click', function () {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('phiotp-theme', 'light');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('phiotp-theme', 'dark');
                }
                updateIcons(!isDark);
            });

            function updateIcons(isDark) {
                var lightIcon = toggle.querySelector('.theme-toggle__icon--light');
                var darkIcon = toggle.querySelector('.theme-toggle__icon--dark');
                if (lightIcon && darkIcon) {
                    lightIcon.style.display = isDark ? 'none' : 'block';
                    darkIcon.style.display = isDark ? 'block' : 'none';
                }
            }
        },

        revealAnimations: function () {
            var reveals = document.querySelectorAll('.reveal, .reveal--left, .reveal--right, .reveal--scale');
            if (!reveals.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    rootMargin: '0px 0px -80px 0px',
                    threshold: 0.1
                });

                reveals.forEach(function (el) {
                    observer.observe(el);
                });
            } else {
                reveals.forEach(function (el) {
                    el.classList.add('revealed');
                });
            }
        },

        faqAccordion: function () {
            var faqItems = document.querySelectorAll('.faq-item');
            if (!faqItems.length) return;

            faqItems.forEach(function (item) {
                var question = item.querySelector('.faq-item__question');
                if (!question) return;

                question.addEventListener('click', function () {
                    var isOpen = item.classList.contains('active');

                    faqItems.forEach(function (otherItem) {
                        otherItem.classList.remove('active');
                        var otherBtn = otherItem.querySelector('.faq-item__question');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    });

                    if (!isOpen) {
                        item.classList.add('active');
                        question.setAttribute('aria-expanded', 'true');
                    }
                });
            });
        },

        parallaxEffects: function () {
            var parallaxElements = document.querySelectorAll('[data-parallax]');
            if (!parallaxElements.length) return;

            var ticking = false;

            function updateParallax() {
                var scrollY = window.pageYOffset;
                parallaxElements.forEach(function (el) {
                    var speed = parseFloat(el.getAttribute('data-parallax')) || 0.3;
                    var rect = el.getBoundingClientRect();
                    var offset = rect.top + scrollY;
                    var yPos = -(scrollY - offset) * speed;

                    if (scrollY + window.innerHeight > offset && scrollY < offset + rect.height) {
                        el.style.transform = 'translate3d(0, ' + yPos + 'px, 0)';
                    }
                });
                ticking = false;
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }, { passive: true });
        },

        smoothScroll: function () {
            var anchors = document.querySelectorAll('a[href^="#"]');
            anchors.forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    var href = this.getAttribute('href');
                    if (href === '#') return;

                    var target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        var headerHeight = document.getElementById('siteHeader') ? document.getElementById('siteHeader').offsetHeight : 0;
                        var targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        },

        heroZoom: function () {
            var heroImg = document.querySelector('.hero__bg img');
            if (!heroImg) return;

            function checkZoom() {
                if (window.scrollTo) {
                    heroImg.style.transform = window.pageYOffset === 0 ? 'scale(1.05)' : 'scale(1)';
                }
            }

            window.addEventListener('load', function () {
                heroImg.style.transform = 'scale(1)';
            });
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            PHIOTP.init();
        });
    } else {
        PHIOTP.init();
    }
})();

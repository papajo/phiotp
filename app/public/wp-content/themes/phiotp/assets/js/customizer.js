(function () {
    'use strict';

    if (typeof wp === 'undefined' || typeof wp.customize === 'undefined') {
        return;
    }

    wp.customize('hero_title', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.hero__title');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('hero_subtitle', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.hero__subtitle');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('hero_cta_text', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.hero__cta');
            if (el) el.childNodes[0].textContent = newVal;
        });
    });

    wp.customize('about_label', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.about-content__label');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('about_title', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.about-content__title');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('about_text', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.about-content__text');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('footer_description', function (value) {
        value.bind(function (newVal) {
            var el = document.querySelector('.footer-brand__desc');
            if (el) el.textContent = newVal;
        });
    });

    wp.customize('accent_color', function (value) {
        value.bind(function (newVal) {
            document.documentElement.style.setProperty('--color-accent', newVal);
        });
    });
})();

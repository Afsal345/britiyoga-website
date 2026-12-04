/*
 * Briti Yoga – safe no-op stubs.
 * The theme's main.js calls several plugins that no page on this site uses (Revolution Slider, Isotope,
 * easyPieChart, parallax, countTo, fitVids, appear, smoothScroll, imagesLoaded, Modernizr). Their large
 * library files are no longer loaded; these stubs stop main.js from throwing errors.
 * If you ever start using one of those plugins again, load its real library before this file.
 * Owl Carousel and WOW are stubbed only on pages that do not load them (footer.php decides per page).
 */
(function ($) {
    if (!$) return;
    var noop = function () { return this; };
    ['revolution', 'isotope', 'easyPieChart', 'parallax', 'countTo', 'fitVids', 'appear', 'smoothScroll', 'textEffect', 'countdown', 'stellar', 'onePageNav', 'sticky', 'easyPieChart', 'circliful', 'masonry', 'mixItUp', 'superslides', 'vegas', 'tooltip', 'popover', 'owlCarousel'].forEach(function (name) {
        if (typeof $.fn[name] !== 'function') $.fn[name] = noop;
    });
    if (typeof $.fn.imagesLoaded !== 'function') {
        $.fn.imagesLoaded = function (cb) { if (typeof cb === 'function') { var self = this; setTimeout(function () { cb.call(self); }, 0); } return this; };
    }
    if (typeof $.fn.magnificPopup !== 'function') $.fn.magnificPopup = noop;
    // Owl Carousel and WOW are only loaded on pages that use them (see footer.php); main.js calls both everywhere
    if (typeof window.WOW === 'undefined') {
        window.WOW = function () { return { init: function () {}, sync: function () {} }; };
    }
    if (typeof window.Modernizr === 'undefined') {
        window.Modernizr = { touch: ('ontouchstart' in window) || (navigator.maxTouchPoints > 0) };
    }
})(window.jQuery);

/* Briti Yoga – small site scripts (runs after jQuery + main.js; all scripts are deferred) */
// Speed: home hero slides 2 and 3 are loading="lazy" so they don't compete with the first banner;
// start fetching them as soon as the page has finished loading, well before the slider shows them.
window.addEventListener('load', function () {
    var imgs = document.querySelectorAll('#caption-slide img[loading="lazy"]');
    for (var i = 0; i < imgs.length; i++) imgs[i].loading = 'eager';
});
(function ($) {
    if (!$) return;
    $(function () {
        // Home hero slider (slider/src/slider.js)
        if ($.fn.sliderUi && $('#caption-slide').length) {
            $('#caption-slide').sliderUi({ caption: true });
        }
        // Home page blog slider (Owl Carousel v1, already loaded for the other sliders)
        if ($.fn.owlCarousel && $('#home-blog-slider').length) {
            $('#home-blog-slider').owlCarousel({
                items: 3,
                itemsDesktop: [1199, 3],
                itemsDesktopSmall: [991, 2],
                itemsTablet: [767, 1],
                itemsMobile: [479, 1],
                navigation: true,
                pagination: true,
                navigationText: ["<i class='fa fa-angle-left' aria-hidden='true'></i><span class='sr-only'>Previous</span>", "<i class='fa fa-angle-right' aria-hidden='true'></i><span class='sr-only'>Next</span>"]
            });
        }
        // Blog category filter (blog.php) – works without JS too (links to ?category=)
        $('.blog-filter a[data-cat]').on('click', function (e) {
            var cat = $(this).data('cat');
            e.preventDefault();
            $('.blog-filter a').removeClass('active');
            $(this).addClass('active');
            $('.blog-card-col').each(function () {
                $(this).toggle(cat === 'all' || $(this).data('cat') === cat);
            });
            if (window.history && history.replaceState) {
                history.replaceState(null, '', cat === 'all' ? '?' : '?category=' + encodeURIComponent(cat));
            }
        });
        // Copy-link share button (blog posts)
        $('.share-copy').on('click', function (e) {
            e.preventDefault();
            var link = $(this).data('url'), btn = $(this);
            if (navigator.clipboard) navigator.clipboard.writeText(link).then(function () { btn.find('.share-label').text('Copied!'); });
        });
        // Back-to-top: add a class so it can show on phones (css/responsive.css hid it with !important under the old WhatsApp button)
        var $top = $('.scrollToTop');
        if ($top.length) {
            var syncTop = function () { $top.toggleClass('is-visible', $(window).scrollTop() > 100); };
            $(window).on('scroll.waTop', syncTop);
            syncTop();
        }
    });
    // YouTube click-to-load facade: the heavy player only loads when the visitor clicks play.
    // Built with DOM APIs so titles with quotes cannot break the iframe markup.
    $(document).on('click', '.yt-facade', function () {
        var id = $(this).attr('data-id');
        if (!id) return;
        var title = $(this).attr('data-title') || 'YouTube video';
        var wrap = document.createElement('div');
        wrap.className = 'yt-embed';
        var iframe = document.createElement('iframe');
        iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1';
        iframe.title = title;
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');
        iframe.setAttribute('loading', 'lazy');
        wrap.appendChild(iframe);
        this.replaceWith(wrap);
    });
})(window.jQuery);

/* Home page FAQ accordion – vanilla JS, accessible (button + aria-expanded, arrow/Home/End keys) */
(function () {
    var root = document.querySelector('[data-faq-accordion]');
    if (!root) return;
    var section = root.closest('.home-faq');
    if (section) section.classList.add('js-faq');
    var buttons = Array.prototype.slice.call(root.querySelectorAll('.home-faq-q button'));
    function setOpen(btn, open) {
        var item = btn.closest('.home-faq-item');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        item.classList.toggle('is-open', open);
    }
    buttons.forEach(function (btn, i) {
        btn.addEventListener('click', function () {
            var willOpen = btn.getAttribute('aria-expanded') !== 'true';
            buttons.forEach(function (b) { if (b !== btn) setOpen(b, false); });   // one open at a time
            setOpen(btn, willOpen);
        });
        btn.addEventListener('keydown', function (e) {
            var target = null;
            if (e.key === 'ArrowDown') target = buttons[(i + 1) % buttons.length];
            else if (e.key === 'ArrowUp') target = buttons[(i - 1 + buttons.length) % buttons.length];
            else if (e.key === 'Home') target = buttons[0];
            else if (e.key === 'End') target = buttons[buttons.length - 1];
            if (target) { e.preventDefault(); target.focus(); }
        });
    });
})();

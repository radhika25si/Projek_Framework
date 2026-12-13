(function ($) {
    "use strict";

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();

    // Initiate wowjs only when motion is allowed
    if (!prefersReducedMotion && typeof WOW !== 'undefined') {
        new WOW().init();
    }

    // Fixed Navbar
    $('.fixed-top').css('top', $('.top-bar').height());
    $(window).scroll(function () {
        if ($(this).scrollTop()) {
            $('.fixed-top').addClass('bg-dark').css('top', 0);
        } else {
            $('.fixed-top').removeClass('bg-dark').css('top', $('.top-bar').height());
        }
    });

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({ scrollTop: 0 }, prefersReducedMotion ? 0 : 800, 'easeInOutExpo');
        return false;
    });

    // Header carousel
    $(".header-carousel").owlCarousel({
        autoplay: false,
        smartSpeed: prefersReducedMotion ? 0 : 1200,
        loop: true,
        nav: true,
        dots: false,
        items: 1,
        navText: [
            '<i class="bi bi-chevron-left" aria-hidden="true"></i>',
            '<i class="bi bi-chevron-right" aria-hidden="true"></i>'
        ]
    });

    // Facts counter
    if (!prefersReducedMotion) {
        $('[data-toggle="counter-up"]').counterUp({
            delay: 10,
            time: 1500
        });
    }

    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: false,
        smartSpeed: prefersReducedMotion ? 0 : 900,
        margin: 25,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText: [
            '<i class="bi bi-chevron-left" aria-hidden="true"></i>',
            '<i class="bi bi-chevron-right" aria-hidden="true"></i>'
        ],
        responsive: {
            0: { items: 1 },
            768: { items: 2 },
            992: { items: 3 }
        }
    });

    // Newsletter promo submit feedback
    var newsletterForm = document.getElementById('newsletterPromoForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var emailInput = document.getElementById('newsletterEmail');
            var feedback = document.getElementById('newsletterFeedback');
            var feedbackText = document.getElementById('newsletterFeedbackText');
            if (!emailInput || !feedback || !feedbackText) return;

            var emailVal = emailInput.value.trim();
            if (!emailVal || emailVal.indexOf('@') === -1) {
                feedback.classList.remove('d-none');
                feedbackText.textContent = 'Mohon masukkan alamat email yang valid.';
                emailInput.focus();
                return;
            }
            feedback.classList.remove('d-none');
            feedbackText.textContent = 'Terdaftar untuk ' + emailVal + '! Kode promo BERKAH10 siap digunakan.';
            emailInput.value = '';
        });
    }

    // Artikel search & category filter (in-place AJAX, no page reload / scroll jump)
    var artikelSection = document.getElementById('artikel');
    var artikelForm = document.getElementById('artikelSearchForm');
    var artikelDynamicArea = document.getElementById('artikelDynamicArea');
    var searchArtikelInput = document.getElementById('searchArtikelInput');
    var artikelKategoriInput = document.getElementById('artikelKategoriInput');
    var artikelResetBtn = document.getElementById('artikelResetBtn');

    function fetchArtikel(qVal, katVal) {
        if (!artikelForm || !artikelDynamicArea) return;
        var baseUrl = artikelForm.getAttribute('data-base-url') || '/';
        var params = new URLSearchParams();
        if (qVal) params.set('q_artikel', qVal);
        if (katVal) params.set('kategori', katVal);

        var queryStr = params.toString();
        var displayUrl = baseUrl + (queryStr ? '?' + queryStr : '') + '#artikel';

        params.set('ajax_artikel', '1');
        var fetchUrl = baseUrl + '?' + params.toString();

        artikelDynamicArea.style.opacity = '0.55';
        artikelDynamicArea.style.pointerEvents = 'none';

        fetch(fetchUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.text();
        })
        .then(function (html) {
            artikelDynamicArea.innerHTML = html;
            if (artikelResetBtn) {
                if (qVal || katVal) {
                    artikelResetBtn.classList.remove('d-none');
                } else {
                    artikelResetBtn.classList.add('d-none');
                }
            }
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', displayUrl);
            }
        })
        .catch(function () {
            window.location.href = displayUrl;
        })
        .finally(function () {
            artikelDynamicArea.style.opacity = '';
            artikelDynamicArea.style.pointerEvents = '';
        });
    }

    if (artikelForm && artikelDynamicArea) {
        artikelForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var qVal = searchArtikelInput ? searchArtikelInput.value.trim() : '';
            var katVal = artikelKategoriInput ? artikelKategoriInput.value.trim() : '';
            fetchArtikel(qVal, katVal);
        });

        artikelSection.addEventListener('click', function (e) {
            var filterLink = e.target.closest('.artikel-filter-link');
            if (filterLink) {
                e.preventDefault();
                var katVal = filterLink.getAttribute('data-kategori') || '';
                if (artikelKategoriInput) artikelKategoriInput.value = katVal;
                var qVal = searchArtikelInput ? searchArtikelInput.value.trim() : '';
                fetchArtikel(qVal, katVal);
                return;
            }

            var resetLink = e.target.closest('.artikel-reset-link');
            if (resetLink) {
                e.preventDefault();
                if (searchArtikelInput) searchArtikelInput.value = '';
                if (artikelKategoriInput) artikelKategoriInput.value = '';
                fetchArtikel('', '');
            }
        });
    }

    // Fallback: if page is opened directly with ?q_artikel= or ?kategori=, scroll to #artikel
    if (artikelSection && window.location.search) {
        var initParams = new URLSearchParams(window.location.search);
        if (initParams.has('q_artikel') || initParams.has('kategori')) {
            setTimeout(function () {
                artikelSection.scrollIntoView({ behavior: 'auto' });
            }, 50);
        }
    }

})(jQuery);

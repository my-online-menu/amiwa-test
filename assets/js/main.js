/* AMIWA ITALIA — interactions */
(function () {
    'use strict';

    /* Mobile nav toggle */
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Chiudi menu' : 'Apri menu');
        });
        // close menu when a link is tapped
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* Shadow on header when scrolled */
    var header = document.getElementById('siteHeader');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ----------------------------------------------------------------
       Contact form
       - On a PHP host the form POSTs to submit.php (server-side).
       - On static hosting (GitHub Pages / file://) PHP can't run, so we
         handle it client-side: validate, show success, save to the browser.
    ---------------------------------------------------------------- */
    var form = document.getElementById('contactForm');
    if (form) {
        var ok = document.getElementById('formSuccess');
        var bad = document.getElementById('formError');

        var show = function (el) {
            if (ok) ok.hidden = true;
            if (bad) bad.hidden = true;
            if (el) el.hidden = false;
        };

        // Show status returned by submit.php (?status=success|invalid|error)
        var status = new URLSearchParams(window.location.search).get('status');
        if (status === 'success') show(ok);
        else if (status === 'invalid' || status === 'error') show(bad);

        // Static-host demo: detect GitHub Pages or local file preview
        var isStatic = window.location.protocol === 'file:' ||
                       /github\.io$/i.test(window.location.hostname);

        if (isStatic) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var val = function (n) { var el = form.elements[n]; return el ? el.value : ''; };
                if (val('website')) return; // honeypot
                if (!form.checkValidity()) { form.reportValidity(); show(bad); return; }

                // Save to the browser so it's not lost in the demo
                try {
                    var key = 'amiwa_submissions';
                    var subs = JSON.parse(localStorage.getItem(key) || '[]');
                    subs.push({
                        date: new Date().toISOString(),
                        name: val('name'), email: val('email'),
                        phone: val('phone'), subject: val('subject'),
                        message: val('message')
                    });
                    localStorage.setItem(key, JSON.stringify(subs));
                } catch (err) { /* ignore */ }

                form.reset();
                show(ok);
                ok.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }
    }

    /* Reveal-on-scroll */
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && items.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('in');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }
})();

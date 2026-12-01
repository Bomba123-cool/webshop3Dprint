/* Vormlab – scripts */
(() => {
    'use strict';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Achtergrond + header bij scrollen ---------- */
    const root = document.documentElement;
    const header = $('.site-header');
    let ticking = false;

    function onScroll() {
        const max = Math.max(1, root.scrollHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, window.scrollY / max));
        if (!reducedMotion) root.style.setProperty('--p', progress.toFixed(4));
        header?.classList.toggle('is-scrolled', window.scrollY > 20);
        ticking = false;
    }
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });
    window.addEventListener('resize', onScroll);
    onScroll();

    /* ---------- Mobiel menu ---------- */
    const nav = $('.nav');
    const navToggle = $('.nav__toggle');
    if (nav && navToggle) {
        const setOpen = (open) => {
            nav.classList.toggle('is-open', open);
            navToggle.setAttribute('aria-expanded', String(open));
            navToggle.setAttribute('aria-label', open ? 'Menu sluiten' : 'Menu openen');
        };
        navToggle.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));
        document.addEventListener('click', (e) => { if (!nav.contains(e.target)) setOpen(false); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    }

    /* ---------- Elementen laten verschijnen bij scrollen ---------- */
    const reveals = $$('.reveal');
    if ('IntersectionObserver' in window && !reducedMotion) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                // kleine vertraging per element in dezelfde rij
                const siblings = [...entry.target.parentElement.children].filter((el) => el.classList.contains('reveal'));
                entry.target.style.transitionDelay = `${Math.min(siblings.indexOf(entry.target), 4) * 80}ms`;
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach((el) => io.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('is-visible'));
    }

    /* ---------- Prijzen incl./excl. btw ---------- */
    const vatToggle = $('#vat-toggle');
    vatToggle?.addEventListener('change', () => {
        $$('[data-incl]').forEach((el) => {
            el.textContent = vatToggle.checked ? el.dataset.excl : el.dataset.incl;
        });
    });

    /* ---------- Webshop: zoeken, filteren, sorteren ---------- */
    const shop = $('#shop');
    if (shop) {
        const grid = $('#product-grid');
        const cards = $$('.product-card', grid);
        const search = $('#f-search');
        const min = $('#f-min');
        const max = $('#f-max');
        const sort = $('#f-sort');
        const count = $('#shop-count');
        const empty = $('#shop-empty');
        const filters = $('#filters');
        const backdrop = $('.backdrop', shop);
        const catBoxes = $$('input[name="categorie"]', shop);
        const matBoxes = $$('input[name="materiaal"]', shop);

        // Filters overnemen uit de URL, bijv. shop?categorie=decoratie
        const params = new URLSearchParams(location.search);
        const urlCats = (params.get('categorie') || '').split(',').filter(Boolean);
        catBoxes.forEach((b) => { b.checked = urlCats.includes(b.value); });
        if (params.get('q')) search.value = params.get('q');

        function apply() {
            const q = search.value.trim().toLowerCase();
            const cats = catBoxes.filter((b) => b.checked).map((b) => b.value);
            const mats = matBoxes.filter((b) => b.checked).map((b) => b.value);
            const lo = min.value === '' ? -Infinity : Number(min.value);
            const hi = max.value === '' ? Infinity : Number(max.value);

            let visible = 0;
            cards.forEach((card) => {
                const price = Number(card.dataset.price);
                const show =
                    (!q || card.dataset.name.includes(q)) &&
                    (!cats.length || cats.includes(card.dataset.category)) &&
                    (!mats.length || mats.includes(card.dataset.material)) &&
                    price >= lo && price <= hi;
                card.hidden = !show;
                if (show) { visible++; card.classList.add('is-visible'); }
            });

            const sorters = {
                'popular': (a, b) => a.dataset.popular - b.dataset.popular,
                'price-asc': (a, b) => a.dataset.price - b.dataset.price,
                'price-desc': (a, b) => b.dataset.price - a.dataset.price,
                'name': (a, b) => a.querySelector('.product-card__title').textContent.localeCompare(b.querySelector('.product-card__title').textContent, 'nl'),
            };
            cards.sort(sorters[sort.value]).forEach((card) => grid.appendChild(card));

            count.textContent = visible === 1 ? '1 product' : `${visible} producten`;
            empty.hidden = visible > 0;

            // URL bijwerken zodat de selectie te delen is
            const next = new URLSearchParams();
            if (cats.length) next.set('categorie', cats.join(','));
            if (q) next.set('q', q);
            history.replaceState(null, '', next.toString() ? `?${next}` : location.pathname);
        }

        [search, min, max].forEach((el) => el.addEventListener('input', apply));
        [sort, ...catBoxes, ...matBoxes].forEach((el) => el.addEventListener('change', apply));

        $('#filters-reset').addEventListener('click', () => {
            search.value = ''; min.value = ''; max.value = ''; sort.value = 'popular';
            [...catBoxes, ...matBoxes].forEach((b) => { b.checked = false; });
            apply();
        });

        const setFilters = (open) => {
            filters.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        };
        $('#filters-open').addEventListener('click', () => setFilters(true));
        $$('[data-filters-close]', shop).forEach((el) => el.addEventListener('click', () => setFilters(false)));

        apply();
    }

    /* ---------- Productdetail: kleuren wisselen ---------- */
    const product = $('[data-product]');
    if (product) {
        const variants = $$('[data-variant]', product);
        const thumbs = $$('.gallery__thumb', product);
        const swatches = $$('.swatch', product);
        const colorName = $('[data-color-name]', product);
        const orderLink = $('[data-order-link]', product);

        const select = (color) => {
            // SVG-elementen hebben geen .hidden-property, dus het attribuut zelf wisselen
            variants.forEach((v) => v.toggleAttribute('hidden', v.dataset.variant !== color));
            thumbs.forEach((t) => t.classList.toggle('is-active', t.dataset.color === color));
            swatches.forEach((s) => s.setAttribute('aria-checked', String(s.dataset.color === color)));
            colorName.textContent = color;
            const href = new URL(orderLink.href);
            href.searchParams.set('kleur', color);
            orderLink.href = href.toString();
        };
        [...thumbs, ...swatches].forEach((el) => el.addEventListener('click', () => select(el.dataset.color)));

        // Pijltjestoetsen in de kleurkeuze (radiogroup)
        swatches.forEach((s, i) => s.addEventListener('keydown', (e) => {
            const dir = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
            if (!dir) return;
            e.preventDefault();
            const next = swatches[(i + dir + swatches.length) % swatches.length];
            next.focus();
            select(next.dataset.color);
        }));
    }

    /* ---------- Formulieren: validatie ---------- */
    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function validateField(input) {
        const field = input.closest('.field');
        if (!field) return true;
        const value = input.value.trim();
        let ok = true;

        if (input.type === 'file') {
            const file = input.files[0];
            if (file) {
                const ext = file.name.split('.').pop().toLowerCase();
                const allowed = (input.dataset.ext || '').split(',');
                const maxMb = Number(input.dataset.maxMb || 0);
                ok = allowed.includes(ext) && (!maxMb || file.size <= maxMb * 1024 * 1024);
            }
        } else if (input.required && !value) {
            ok = false;
        } else if (value) {
            if (input.type === 'email') ok = emailRe.test(value);
            else if (input.minLength > 0 && value.length < input.minLength) ok = false;
            else if (input.dataset.pattern && !new RegExp(input.dataset.pattern).test(value)) ok = false;
            else if (input.type === 'number') {
                const n = Number(value);
                ok = Number.isInteger(n) && (input.min === '' || n >= Number(input.min)) && (input.max === '' || n <= Number(input.max));
            }
        }

        field.classList.toggle('has-error', !ok);
        input.setAttribute('aria-invalid', String(!ok));
        const error = field.querySelector('.field__error');
        if (error) {
            if (!ok) input.setAttribute('aria-describedby', error.id);
            else input.removeAttribute('aria-describedby');
        }
        return ok;
    }

    $$('form[data-validate]').forEach((form) => {
        const inputs = $$('.field input, .field textarea, .field select', form);
        const alertBox = $('[data-form-alert]', form);
        const success = form.parentElement.querySelector('[data-form-success]');

        inputs.forEach((input) => {
            input.addEventListener('blur', () => { if (input.value) validateField(input); });
            input.addEventListener('input', () => {
                if (input.closest('.field')?.classList.contains('has-error')) validateField(input);
            });
        });

        // Bestandsupload: naam tonen en slepen ondersteunen
        $$('.file', form).forEach((zone) => {
            const input = $('input[type="file"]', zone);
            const text = $('[data-file-text]', zone);
            const original = text.innerHTML;
            input.addEventListener('change', () => {
                const file = input.files[0];
                if (file) {
                    text.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(1)} MB)`;
                } else {
                    text.innerHTML = original;
                }
                validateField(input);
            });
            ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('is-dragover')));
            ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('is-dragover')));
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const results = inputs.map(validateField);
            const firstInvalid = inputs[results.indexOf(false)];

            if (firstInvalid) {
                alertBox.classList.add('is-visible');
                firstInvalid.focus();
                return;
            }
            alertBox.classList.remove('is-visible');

            // Honeypot: bots vullen dit verborgen veld in
            const honeypot = form.querySelector('input[name="website"]');
            if (honeypot && honeypot.value) return;

            // TODO backend: formulier naar de server sturen (PHP + e-mail).
            form.hidden = true;
            success.classList.add('is-visible');
            success.focus();
        });
    });
})();

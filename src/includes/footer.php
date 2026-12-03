</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer glass">
            <div class="footer__brand">
                <a href="<?= e(url()) ?>" class="logo">
                    <svg viewBox="0 0 64 40" aria-hidden="true"><path d="M4 30c8 0 10-20 22-20 9 0 9 9 16 9 6 0 8-6 12-12 4 9 6 21-6 25-9 3-12-6-20-6S16 38 4 30Z" fill="currentColor"/></svg>
                    <span><?= e($config['site_name']) ?></span>
                </a>
                <p>Unieke 3D-geprinte producten voor particulieren en bedrijven. Van decoratie tot reserveonderdeel, gemaakt in Nederland.</p>
                <ul class="socials" aria-label="Social media">
                    <li><a href="https://www.instagram.com/" aria-label="Instagram" rel="noopener" target="_blank"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a></li>
                    <li><a href="https://www.linkedin.com/" aria-label="LinkedIn" rel="noopener" target="_blank"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg></a></li>
                    <li><a href="https://www.facebook.com/" aria-label="Facebook" rel="noopener" target="_blank"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8Z"/></svg></a></li>
                    <li><a href="https://www.tiktok.com/" aria-label="TikTok" rel="noopener" target="_blank"><svg viewBox="0 0 24 24"><path d="M14 3v11a3.5 3.5 0 1 1-3.5-3.5M14 3c.5 3 2.5 5 5.5 5"/></svg></a></li>
                </ul>
            </div>

            <nav class="footer__col" aria-label="Footer navigatie">
                <h2>Navigatie</h2>
                <ul>
                    <li><a href="<?= e(url()) ?>">Home</a></li>
                    <li><a href="<?= e(url('shop')) ?>">Webshop</a></li>
                    <li><a href="<?= e(url('over-ons')) ?>">Over ons &amp; diensten</a></li>
                    <li><a href="<?= e(url('offerte')) ?>">Offerte aanvragen</a></li>
                    <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
                    <li><a href="<?= e(url('winkelwagen')) ?>">Winkelwagen</a></li>
                    <li><a href="<?= e(url('account')) ?>">Mijn account</a></li>
                </ul>
            </nav>

            <div class="footer__col">
                <h2>Categorieën</h2>
                <ul>
                    <?php foreach (categories() as $slug => $name): ?>
                        <li><a href="<?= e(url('shop?categorie=' . $slug)) ?>"><?= e($name) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <address class="footer__col">
                <h2>Contact</h2>
                <ul>
                    <li>Strijp-S, Torenallee 20<br>5617 BC Eindhoven</li>
                    <li><a href="mailto:info@vormlab.nl">info@vormlab.nl</a></li>
                    <li><a href="tel:+31401234567">040 123 45 67</a></li>
                    <li>Ma t/m vr: 9:00 – 17:30</li>
                </ul>
            </address>

            <div class="footer__bottom">
                <p>&copy; <?= date('Y') ?> <?= e($config['site_name']) ?>. Alle rechten voorbehouden.</p>
                <ul class="footer__legal">
                    <li><a href="<?= e(url('algemene-voorwaarden')) ?>">Algemene voorwaarden</a></li>
                    <li><a href="<?= e(url('privacy')) ?>">Privacy</a></li>
                    <li><a href="<?= e(url('retourneren')) ?>">Retourneren</a></li>
                </ul>
                <p>KvK 12345678 · BTW NL001234567B01</p>
            </div>
        </div>
    </div>
</footer>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>

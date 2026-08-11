</main>
<footer class="footer">
    <div class="container footer-container">
        <div class="footer-col">
            <h3>RR Acres</h3>
            <p>Your trusted destination for premium land and open plots in prime locations.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="<?= URL_ROOT ?>">Home</a>
            <a href="<?= URL_ROOT ?>listings">Properties</a>
            <a href="#">About Us</a>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <p>Email: <?= htmlspecialchars(CONTACT_EMAIL) ?></p>
            <p>Phone: <?= htmlspecialchars(CONTACT_PHONE) ?></p>
        </div>
    </div>
    <div class="footer-bottom">
        <div>
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
            <p class="footer-credit">Designed and developed by <a href="https://ganeshshastri.in" target="_blank" rel="noopener">Ganesh Shastri</a></p>
        </div>
        <a href="https://ganeshshastri.in" target="_blank" rel="noopener" class="btn btn-primary footer-contact-btn">Contact Me</a>
    </div>
</footer>

<script src="<?= URL_ROOT ?>js/main.js"></script>
</body>
</html>

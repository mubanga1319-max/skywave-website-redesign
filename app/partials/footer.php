<?php
/**
 * Shared footer, page scripts and the chat and call widgets. Closes </body></html>.
 *   $js           page scripts, e.g. ['/public/js/about.js']
 *   $clickToCall  false to leave out the "Call us" widget (default true)
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { // opened directly: not a page
    http_response_code(404);
    exit;
}
$js = $js ?? [];
$clickToCall = $clickToCall ?? true;
?>
    <footer>
      <div class="footer-grid">
        <div style="font-weight:700;">SKYWAVE</div>
        <div class="footer-links">
          <a href="/about">About</a>
          <a href="/products">Products</a>
          <a href="/solutions">Solutions</a>
          <a href="/services">Services</a>
          <a href="/blog">Blog</a>
          <a href="/support">Support</a>
          <a href="/malawi-office">Malawi Office</a>
          <a href="/privacy-policy">Privacy Policy</a>
        </div>
        <div class="footer-right">
          <a href="/#contact">Contact Us</a>
          <div>&copy; <?= date('Y') ?> Skywave Technologies</div>
        </div>
      </div>
    </footer>

<?php foreach ($js as $src): ?>
    <script src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
    <script src="/public/js/nav.js"></script>

    <script defer src="https://skywavetechzm.odoo.com/im_livechat/loader/1"></script>
    <script defer src="https://skywavetechzm.odoo.com/im_livechat/assets_embed.js"></script>
<?php if ($clickToCall): ?>
    <script defer src="/public/js/click-to-call.js"></script>
<?php endif; ?>
</body>
</html>

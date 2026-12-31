<?php
if (!empty($is_admin_layout)) {
    include __DIR__ . '/admin_footer.php';
    return;
}
?>
</div><!-- end container -->
<footer class="main-footer">
    <div class="footer-inner footer-columns">
        <div><strong>TPBMS</strong><p>Nepal travel</p></div>
        <div><h2>Quick links</h2><a href="<?php echo $base; ?>/index.php">Home</a><a href="<?php echo $base; ?>/customer/browse_packages.php">Packages</a><a href="<?php echo $base; ?>/reviews.php">Reviews</a><a href="<?php echo $base; ?>/index.php#faq">FAQ</a></div>
        <div><h2>Destinations</h2><a href="<?php echo $base; ?>/destination.php?place=annapurna">Annapurna</a><a href="<?php echo $base; ?>/destination.php?place=langtang">Langtang</a><a href="<?php echo $base; ?>/destination.php?place=everest">Everest region</a><a href="<?php echo $base; ?>/index.php#destinations">All destinations</a></div>
        <div><h2>Contact</h2><a href="<?php echo $base; ?>/index.php#contact">Contact us</a><a href="<?php echo $base; ?>/customer/callback.php">Get a callback</a></div>
        <div><h2>Social</h2><div class="footer-social" aria-label="Social links not configured"><span title="Facebook" aria-label="Facebook">f</span><span title="Instagram" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></span><span title="YouTube" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M21 7c-.3-1.3-1.2-2-2.5-2.2a52 52 0 0 0-13 0C4.2 5 3.3 5.7 3 7a23 23 0 0 0 0 10c.3 1.3 1.2 2 2.5 2.2a52 52 0 0 0 13 0c1.3-.2 2.2-.9 2.5-2.2a23 23 0 0 0 0-10Zm-11 9V8l7 4-7 4Z"/></svg></span></div><small>Social links coming soon</small></div>
    </div>
    <div class="footer-bottom"><span>&copy; <?php echo date("Y"); ?> Travel Package Booking and Management System.</span><a href="<?php echo $base; ?>/assets/image-credits.html">Image credits</a></div>
</footer>
</body>
</html>

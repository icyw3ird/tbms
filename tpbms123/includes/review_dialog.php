<dialog class="review-dialog" id="share-review" aria-labelledby="share-review-title" <?php if ($open_review_dialog) echo 'data-open-on-load'; ?>>
    <div class="review-dialog-inner">
    <button type="button" class="review-close" data-close-review aria-label="Close review form">×</button>
    <h2 id="share-review-title">Share your experience</h2>
    <?php if ($error): ?><p class="alert-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <?php if ($is_customer): ?>
        <form method="post" action="<?php echo $base; ?>/reviews.php">
            <label for="review-package">Package</label>
            <select id="review-package" name="package_id" required>
                <option value="">Choose a package</option>
                <?php while ($package = mysqli_fetch_assoc($packages)): ?>
                    <option value="<?php echo (int)$package['package_id']; ?>"><?php echo htmlspecialchars($package['package_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <label for="review-name">Display name</label>
            <input id="review-name" name="display_name" maxlength="80" required>
            <label for="review-rating">Rating</label>
            <select id="review-rating" name="rating" required>
                <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo $i; ?>"><?php echo $i; ?> stars</option><?php endfor; ?>
            </select>
            <label for="review-text">Your review</label>
            <textarea id="review-text" name="review_text" rows="5" maxlength="600" required></textarea>
            <button type="submit">Post review</button>
        </form>
    <?php else: ?>
        <p><a href="<?php echo $base; ?>/login.php">Log in as a customer</a> to post a review.</p>
    <?php endif; ?>
    </div>
</dialog>
<script>
(function () {
    const dialog = document.getElementById('share-review');
    if (!dialog || typeof dialog.showModal !== 'function') return;
    document.querySelectorAll('[data-open-review]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            dialog.showModal();
        });
    });
    dialog.querySelector('[data-close-review]').addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
    if (dialog.hasAttribute('data-open-on-load')) dialog.showModal();
})();
</script>

<article class="review-card">
    <div class="review-top">
        <span class="review-stars" aria-label="<?php echo (int)$review['rating']; ?> out of 5 stars"><?php echo str_repeat('★', (int)$review['rating']); ?></span>
        <?php if ($review['is_sample']): ?><span class="sample-badge">Sample review</span><?php endif; ?>
    </div>
    <p class="review-quote">“<?php echo htmlspecialchars($review['review_text']); ?>”</p>
    <div class="review-author">
        <strong><?php echo htmlspecialchars($review['display_name']); ?></strong>
        <?php if ($review['package_name']): ?><span><?php echo htmlspecialchars($review['package_name']); ?></span><?php endif; ?>
    </div>
</article>

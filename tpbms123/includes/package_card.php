<?php
require_once __DIR__ . '/package_image.php';
[$image_file, $image_alt] = package_image_info($pkg);
?>
<article class="package-card">
    <div class="card-image">
        <img src="<?php echo $base; ?>/assets/images/<?php echo $image_file; ?>" alt="<?php echo htmlspecialchars($image_alt); ?>" loading="lazy">
        <span class="duration-badge"><?php echo (int)$pkg['duration_days']; ?> days</span>
    </div>
    <div class="card-content">
        <p class="card-location"><span aria-hidden="true">●</span> <?php echo htmlspecialchars($pkg['destination']); ?></p>
        <h3><?php echo htmlspecialchars($pkg['package_name']); ?></h3>
        <p class="card-description"><?php echo htmlspecialchars(substr($pkg['description'], 0, 110)); ?><?php echo strlen($pkg['description']) > 110 ? '…' : ''; ?></p>
        <div class="card-bottom">
            <div class="card-price">
                <?php if ((float)$pkg['price'] > 0): ?>
                    <small>From</small><strong>NPR <?php echo number_format($pkg['price']); ?></strong><small>per person</small>
                <?php else: ?>
                    <strong>Price to be confirmed</strong>
                <?php endif; ?>
            </div>
            <a class="card-link" href="<?php echo $base; ?>/customer/package_details.php?id=<?php echo (int)$pkg['package_id']; ?>">Details <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</article>

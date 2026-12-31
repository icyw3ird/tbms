<?php
session_start();
include __DIR__ . '/includes/db_connect.php';
include __DIR__ . '/includes/header.php';
?>
<section class="home-section about-section" id="about">
    <div class="about-box">
        <div class="about-text">
            <p class="eyebrow"><span></span> About us</p>
            <h2>Travel planning made simple</h2>
            <p>TPBMS brings Nepal travel packages, bookings and payment records together in one easy-to-use place.</p>
            <p>Explore destinations, choose a travel date and keep track of your bookings online.</p>
        </div>
        <div class="about-stats">
            <div class="about-stat"><strong><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT package_id FROM travel_package")); ?></strong><span>Travel packages</span></div>
            <div class="about-stat"><strong><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT category_id FROM category")); ?></strong><span>Categories</span></div>
            <div class="about-stat"><strong>24/7</strong><span>Online access</span></div>
        </div>
    </div>
</section>
<section class="home-section contact-section" id="support-helpline">
    <div class="section-heading">
        <div><p class="eyebrow"><span></span> Get in touch</p><h2>Support helpline</h2></div>
    </div>
    <div class="contact-cards">
        <div class="contact-item">
            <span class="contact-icon" aria-hidden="true">☎</span>
            <div><strong>Phone</strong><br><a href="tel:+9770000000000">+977 0000000000</a></div>
        </div>
        <div class="contact-item">
            <span class="contact-icon" aria-hidden="true">◷</span>
            <div><strong>Support hours</strong><br><span>24/7</span></div>
        </div>
        <div class="contact-item">
            <span class="contact-icon" aria-hidden="true">✉</span>
            <div><strong>WhatsApp</strong><br><a class="btn-primary" href="https://wa.me/9770000000000" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

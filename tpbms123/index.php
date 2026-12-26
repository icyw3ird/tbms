<?php
session_start();
include 'includes/db_connect.php';



// show a few featured packages on the homepage
$featured_sql = "SELECT * FROM travel_package ORDER BY package_id DESC LIMIT 3";
$featured_result = mysqli_query($conn , $featured_sql);

include 'includes/header.php';  
?>

<div class="hero">
    <h1>Plan Your Next Trip With Us</h1>
    <p>Browse handpicked travel packages and book online in a few clicks.</p>
    <a href="customer/browse_packages.php" class="btn-primary">Browse Packages</a>
</div>

<h2 class="section-title">Featured Packages</h2>
<div class="package-grid">
    <?php while ($pkg = mysqli_fetch_assoc($featured_result)): ?>
        <div class="package-card">
            <h3><?php echo htmlspecialchars($pkg['package_name']); ?></h3>
            <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?></p>
            <p><?php echo htmlspecialchars(substr($pkg['description'], 0, 90)); ?>...</p>
            <p class="price">NPR <?php echo number_format($pkg['price']); ?></p>
            <a href="customer/package_details.php?id=<?php echo $pkg['package_id']; ?>" class="btn-secondary">View Details</a>
        </div>
    <?php endwhile; ?>
</div>

<!-- about -->
<h2 class="section-title" id="about">About Us</h2>
<div class="about-box">
    <div class="about-text">
        <h3>Making travel planning simple</h3>
        <p>TPBMS is a Travel Package Booking and Management System made for small travel agencies. It replaces phone calls, paper registers and spreadsheets with one simple website.</p>
        <p>Customers can browse packages, check prices and durations, and book online. The agency keeps every booking and payment in one place, so nothing gets lost and no package is double booked.</p>
        <ul class="about-list">
            <li>Browse and filter packages by destination, price or category</li>
            <li>Book online by choosing a travel date and number of travelers</li>
            <li>Track the status of every booking in one place</li>
        </ul>
    </div>
    <div class="about-stats">
        <div class="about-stat"><strong><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT package_id FROM travel_package")); ?></strong><span>Travel Packages</span></div>
        <div class="about-stat"><strong><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT category_id FROM category")); ?></strong><span>Categories</span></div>
        <div class="about-stat"><strong>24/7</strong><span> Available Online Booking</span></div>
    </div>
</div>

<!-- contact -->
<h2 class="section-title" id="contact">Contact Us</h2>
<div class="contact-cards">
    <div class="contact-item">
        <span class="contact-icon">📍</span>
        <div><strong>Address</strong><br>Kathmandu, Nepal</div>
    </div>
    <div class="contact-item">
        <span class="contact-icon">📞</span>
        <div><strong>Phone</strong><br>+977 9874563210</div>
    </div>
    <div class="contact-item">
        <span class="contact-icon">✉️</span>
        <div><strong>Email</strong><br>info@tpbms.com</div>
    </div>
   
</div>

<?php include 'includes/footer.php'; ?>


<?php
session_start();
include 'includes/db_connect.php';
$featured_result = mysqli_query($conn, "SELECT * FROM travel_package
    ORDER BY CASE WHEN package_name IN ('Annapurna Base Camp Trek', 'Langtang Valley Trek', 'Everest Base Camp Trek') THEN 0 ELSE 1 END, package_id DESC LIMIT 3");
$reviews = mysqli_query($conn, "SELECT r.*, p.package_name FROM traveller_review r
    LEFT JOIN travel_package p ON p.package_id = r.package_id
    ORDER BY r.is_sample ASC, r.created_at DESC, r.review_id DESC LIMIT 3");
include 'includes/header.php';
?>
<section class="home-hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <p class="eyebrow hero-eyebrow"><span></span> Nepal travel collection</p>
            <h1>Explore Nepal,<br>one journey at a time.</h1>
            <p class="hero-intro">From Himalayan trails to jungle safaris, find a journey that stays with you.</p>
            <form class="hero-search" action="<?php echo $base; ?>/customer/browse_packages.php" method="get">
                <label class="visually-hidden" for="hero-destination">Search by destination</label>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                <input id="hero-destination" name="destination" placeholder="Search a destination" type="search">
                <button type="submit">Explore packages <span aria-hidden="true">→</span></button>
            </form>
        </div>
        <span class="hero-caption">Annapurna massif · Manang, Nepal</span>
    </div>
</section>
<section class="home-section featured-section">
    <div class="section-heading">
        <div><p class="eyebrow"><span></span> The collection</p><h2>Featured journeys</h2></div>
        <a class="text-link" href="<?php echo $base; ?>/customer/browse_packages.php">View all packages <span aria-hidden="true">→</span></a>
    </div>
    <div class="package-grid">
        <?php $spotlight = null; while ($pkg = mysqli_fetch_assoc($featured_result)): ?>
            <?php if ($spotlight === null && stripos($pkg['package_name'], 'trek') !== false) $spotlight = $pkg; ?>
            <?php include __DIR__ . '/includes/package_card.php'; ?>
        <?php endwhile; ?>
    </div>
</section>
<?php if ($spotlight): ?>
<section class="home-section trek-spotlight" aria-label="Trek spotlight">
    <?php require_once __DIR__ . '/includes/package_image.php'; [$spot_photo, $spot_alt] = package_image_info($spotlight); ?>
    <img src="<?php echo $base; ?>/assets/images/<?php echo $spot_photo; ?>" alt="<?php echo htmlspecialchars($spot_alt); ?>">
    <div class="spotlight-copy">
        <p class="eyebrow"><span></span> Trek spotlight</p>
        <h2><?php echo htmlspecialchars($spotlight['package_name']); ?></h2>
        <p><?php echo htmlspecialchars($spotlight['destination']); ?> · <?php echo (int)$spotlight['duration_days']; ?> days</p>
        <a class="btn-primary" href="<?php echo $base; ?>/customer/package_details.php?id=<?php echo (int)$spotlight['package_id']; ?>">Explore this journey →</a>
    </div>
</section>
<?php endif; ?>
<section class="home-section" id="destinations">
    <div class="section-heading">
        <div><p class="eyebrow"><span></span> Places to explore</p><h2>Discover destinations</h2></div>
    </div>
    <?php $destinations = [
        ['Annapurna', 'Kaski', 'annapurna-sunrise.jpg', 'Mountain trails'],
        ['Langtang', 'Langtang', 'langtang.jpg', 'Himalayan valleys'],
        ['Kathmandu', 'Kathmandu', 'kathmandu.jpg', 'Heritage courtyards'],
        ['Rara Lake', 'Rara Lake', 'rara.jpg', 'Alpine waters'],
        ['Mustang', 'Mustang', 'mustang.jpg', 'Trans-Himalayan landscapes'],
        ['Chitwan', 'Chitwan', 'chitwan.jpg', 'Wildlife encounters'],
        ['Pokhara', 'Pokhara', 'pokhara.jpg', 'Lakeside escapes'],
        ['Lumbini', 'Lumbini', 'lumbini.jpg', 'Sacred gardens']
    ]; ?>
    <div class="destination-grid">
        <?php foreach ($destinations as [$label, $query, $photo, $subtitle]): ?>
            <a class="destination-tile" href="<?php echo $base; ?>/destination.php?place=<?php echo rawurlencode(strtolower(str_replace(' ', '', str_replace(' Lake', '', $label)))); ?>">
                <img src="<?php echo $base; ?>/assets/images/<?php echo $photo; ?>" alt="" loading="lazy">
                <span class="destination-tile-copy"><small><?php echo htmlspecialchars($subtitle); ?></small><strong><?php echo htmlspecialchars($label); ?></strong></span>
                <span class="tile-arrow" aria-hidden="true">↗</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php
$mood_collection = require __DIR__ . '/includes/mood_collection.php';
$selected_mood = isset($_GET['mood']) && is_string($_GET['mood']) && isset($mood_collection['moods'][$_GET['mood']])
    ? $_GET['mood'] : 'relaxing';
?>
<section class="home-section mood-section" id="mood-collection">
    <div class="section-heading">
        <div><p class="eyebrow"><span></span> Still deciding?</p><h2>Pick a mood, find your trip</h2></div>
    </div>
    <nav class="mood-tabs" aria-label="Explore by travel mood">
        <?php foreach ($mood_collection['moods'] as $key => [$label, $places]): ?>
            <a class="mood-tab" data-mood="<?php echo $key; ?>" <?php if ($selected_mood === $key) echo 'aria-current="true"'; ?>
               href="<?php echo $base; ?>/index.php?mood=<?php echo $key; ?>#mood-collection"><?php echo htmlspecialchars($label); ?></a>
        <?php endforeach; ?>
    </nav>
    <?php foreach ($mood_collection['moods'] as $key => [$label, $places]): ?>
        <div class="mood-grid" data-mood-panel="<?php echo $key; ?>" <?php if ($selected_mood !== $key) echo 'hidden'; ?>>
            <?php foreach ($places as $place): ?>
                <?php [$name, $query, $photo] = $mood_collection['destinations'][$place]; ?>
                <article class="mood-card">
                    <img src="<?php echo $base; ?>/assets/images/<?php echo $photo; ?>" alt="" loading="lazy">
                    <a class="mood-card-arrow" aria-label="Explore packages in <?php echo htmlspecialchars($name); ?>"
                       href="<?php echo $base; ?>/customer/browse_packages.php?destination=<?php echo rawurlencode($query); ?>">↗</a>
                    <div class="mood-card-content">
                        <h3><span aria-hidden="true">⌖</span> <?php echo htmlspecialchars($name); ?></h3>
                        <a class="mood-callback" href="<?php echo $base; ?>/customer/callback.php?destination=<?php echo $place; ?>">
                            <span aria-hidden="true">☎</span> Get a callback
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>
<script src="<?php echo $base; ?>/assets/mood-collection.js" defer></script>
<section class="home-section journey-guide">
    <div class="section-heading"><div><p class="eyebrow"><span></span> Your next trip</p><h2>How it works</h2></div></div>
    <div class="steps-grid">
        <div><span>01</span><h3>Explore</h3><p>Browse destinations and choose a package that suits you.</p></div>
        <div><span>02</span><h3>Plan</h3><p>Select your travel date and the number of travellers.</p></div>
        <div><span>03</span><h3>Book</h3><p>Review your booking and follow its status in My Bookings.</p></div>
    </div>
</section>
<section class="home-section" id="reviews">
    <div class="section-heading">
        <div><p class="eyebrow"><span></span> Traveller voices</p><h2>Journey reviews</h2></div>
        <div class="review-actions">
            <a class="btn-primary" data-open-review href="<?php echo $base; ?>/reviews.php?share=1">Share a review</a>
        </div>
    </div>
    <div class="reviews-grid">
        <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
            <?php include __DIR__ . '/includes/review_card.php'; ?>
        <?php endwhile; ?>
    </div>
</section>
<?php
$is_customer = isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'customer';
$packages = $is_customer ? mysqli_query($conn, 'SELECT package_id, package_name FROM travel_package ORDER BY package_name') : null;
$error = '';
$open_review_dialog = false;
include __DIR__ . '/includes/review_dialog.php';
?>

<section class="home-section gallery-section" id="gallery">
    <div class="section-heading"><div><p class="eyebrow"><span></span> Nepal in pictures</p><h2>Photo gallery</h2></div></div>
    <div class="photo-masonry">
        <?php foreach ([
            ['annapurna-panorama.jpg', 'Annapurna massif'],
            ['kathmandu.jpg', 'Kathmandu'],
            ['rara.jpg', 'Rara Lake'],
            ['everest.jpg', 'Everest region'],
            ['pokhara.jpg', 'Pokhara'],
            ['mustang.jpg', 'Mustang']
        ] as [$photo, $caption]): ?>
            <figure><img src="<?php echo $base; ?>/assets/images/<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($caption); ?>" loading="lazy"><figcaption><?php echo htmlspecialchars($caption); ?></figcaption></figure>
        <?php endforeach; ?>
    </div>
</section>
<section class="home-section faq-section" id="faq">
    <div class="section-heading"><div><p class="eyebrow"><span></span> Trip planning</p><h2>Frequently asked questions</h2></div></div>
    <div class="faq-list">
        <details><summary>How do I find a package?</summary><p>Browse packages and filter by destination, category or maximum price.</p></details>
        <details><summary>How do I book a journey?</summary><p>Open a package, log in as a customer and select Book This Package.</p></details>
        <details><summary>Where can I see my bookings?</summary><p>After logging in, open My Bookings to view your bookings.</p></details>
        <details><summary>Can I request a callback?</summary><p>Use Get a callback in the mood section to submit a request for the team.</p></details>
    </div>
</section>
<section class="home-section contact-section" id="contact">
    <div class="section-heading"><div><p class="eyebrow"><span></span> Get in touch</p><h2>Contact us</h2></div></div>
    <div class="contact-cards">
        <div class="contact-item"><span class="contact-icon" aria-hidden="true">⌖</span><div><strong>Address</strong><br>Kathmandu, Nepal</div></div>
        <div class="contact-item"><span class="contact-icon" aria-hidden="true">☎</span><div><strong>Phone</strong><br>+977 9874563210</div></div>
        <div class="contact-item"><span class="contact-icon" aria-hidden="true">✉</span><div><strong>Email</strong><br>info@tpbms.com</div></div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>

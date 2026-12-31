<?php
session_start();
include 'includes/db_connect.php';
$collection = require __DIR__ . '/includes/mood_collection.php';
$place = isset($_GET['place']) && is_string($_GET['place']) ? $_GET['place'] : '';
if (!isset($collection['destinations'][$place])) {
    header('Location: index.php#destinations');
    exit();
}
[$name, $query, $photo] = $collection['destinations'][$place];
$introductions = [
    'annapurna' => 'Mountain trails in Annapurna.',
    'langtang' => 'Himalayan valleys in Langtang.',
    'kathmandu' => 'Heritage courtyards in Kathmandu.',
    'rara' => 'Alpine waters at Rara Lake.',
    'mustang' => 'Trans-Himalayan landscapes in Mustang.',
    'chitwan' => 'Wildlife encounters in Chitwan.',
    'pokhara' => 'Lakeside escapes in Pokhara.',
    'lumbini' => 'Sacred gardens in Lumbini.'
];
// Use the same destination filter as the package listing.
$term = mysqli_real_escape_string($conn, $query);
$related = mysqli_query($conn, "SELECT * FROM travel_package WHERE destination LIKE '%$term%' ORDER BY package_id DESC");
include 'includes/header.php';
?>
<section class="package-hero destination-hero">
    <img src="<?php echo $base; ?>/assets/images/<?php echo $photo; ?>" alt="">
    <div><p class="eyebrow"><span></span> Nepal destinations</p><h1><?php echo htmlspecialchars($name); ?></h1></div>
</section>
<section class="home-section">
    <div class="section-heading"><div><p class="eyebrow"><span></span> Explore the region</p><h2><?php echo htmlspecialchars($name); ?></h2></div></div>
    <p><?php echo htmlspecialchars($introductions[$place] ?? "Introduction not yet provided."); ?></p>
    <div class="destination-season"><h3>Best time to visit</h3><p class="note">Season information not yet provided.</p></div>
</section>
<section class="home-section">
    <div class="section-heading"><div><p class="eyebrow"><span></span> The collection</p><h2>Related packages</h2></div></div>
    <div class="package-grid">
    <?php if (mysqli_num_rows($related) === 0): ?><p>No packages found for this destination.</p><?php endif; ?>
    <?php while ($pkg = mysqli_fetch_assoc($related)): include __DIR__ . '/includes/package_card.php'; endwhile; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>

<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';
$collection = require __DIR__ . '/../includes/mood_collection.php';
$destinations = $collection['destinations'];
$selected = isset($_GET['destination']) && is_string($_GET['destination']) && isset($destinations[$_GET['destination']])
    ? $_GET['destination'] : '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = isset($_POST['destination']) && is_string($_POST['destination']) ? $_POST['destination'] : '';
    $name = trim(is_string($_POST['contact_name'] ?? null) ? $_POST['contact_name'] : '');
    $phone = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');
    if (!isset($destinations[$selected]) || $name === '' || strlen($name) > 80 ||
        strlen($phone) > 30 || !preg_match('/^\+?[0-9 ()-]{7,29}$/', $phone)) {
        $error = 'Choose a destination and enter a name and valid phone number.';
    } else {
        $destination = $destinations[$selected][0];
        $stmt = mysqli_prepare($conn, 'INSERT INTO callback_request (destination, contact_name, phone) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $destination, $name, $phone);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: callback.php?sent=1');
        exit();
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="form-box callback-form">
    <p class="eyebrow"><span></span> Trip planning</p>
    <h1>Request a callback</h1>
    <?php if (isset($_GET['sent'])): ?>
        <p class="alert-success">Your callback request has been saved for the travel team.</p>
        <a class="btn-primary" href="<?php echo $base; ?>/index.php#mood-collection">Back to destinations</a>
    <?php else: ?>
        <p>Leave your details and the travel team can contact you about your chosen destination.</p>
        <?php if ($error): ?><p class="alert-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
        <form method="post">
            <label for="callback-destination">Destination</label>
            <select id="callback-destination" name="destination" required>
                <option value="">Choose a destination</option>
                <?php foreach ($destinations as $key => [$label, $query, $photo]): ?>
                    <option value="<?php echo $key; ?>" <?php if ($selected === $key) echo 'selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
            <label for="callback-name">Your name</label>
            <input id="callback-name" name="contact_name" maxlength="80" autocomplete="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
            <label for="callback-phone">Phone number</label>
            <input id="callback-phone" type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
            <p class="note">Your name and phone number will be saved for the travel team to respond.</p>
            <button type="submit">Request callback</button>
        </form>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

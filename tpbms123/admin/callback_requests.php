<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/auth_check.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $id = (int)$_POST['request_id'];
    mysqli_query($conn, "UPDATE callback_request SET status = 'contacted' WHERE request_id = $id");
    header('Location: callback_requests.php');
    exit();
}
$requests = mysqli_query($conn, 'SELECT * FROM callback_request ORDER BY created_at DESC, request_id DESC');
include __DIR__ . '/../includes/header.php';
?>
<section class="admin-card">
    <div class="admin-card-heading"><h2>Callback requests</h2></div>
    <div class="admin-filters" data-admin-filters="callback-list" hidden>
        <div><label for="callback-status-filter">Status</label>
            <select id="callback-status-filter" data-filter-status>
                <option value="">All statuses</option>
                <option value="new">New</option>
                <option value="contacted">Contacted</option>
            </select>
        </div>
    </div>
    <div class="admin-table-scroll" tabindex="0" aria-label="Callback requests table">
        <table class="admin-table" id="callback-list">
            <thead><tr><th>Traveller</th><th>Phone</th><th>Destination</th><th>Received</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php if (!mysqli_num_rows($requests)): ?><tr><td colspan="6" class="admin-empty">No callback requests yet.</td></tr><?php endif; ?>
            <?php while ($request = mysqli_fetch_assoc($requests)): ?>
                <tr data-filter-row data-status="<?php echo htmlspecialchars($request['status']); ?>">
                    <td><strong><?php echo htmlspecialchars($request['contact_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($request['phone']); ?></td>
                    <td><?php echo htmlspecialchars($request['destination']); ?></td>
                    <td><?php echo htmlspecialchars($request['created_at']); ?></td>
                    <td><span class="status status-<?php echo htmlspecialchars($request['status']); ?>"><?php echo htmlspecialchars(ucfirst($request['status'])); ?></span></td>
                    <td>
                        <?php if ($request['status'] === 'new'): ?>
                            <form method="post" class="admin-inline-form">
                                <input type="hidden" name="request_id" value="<?php echo (int)$request['request_id']; ?>">
                                <button type="submit" class="admin-action">Mark contacted</button>
                            </form>
                        <?php else: ?><span class="admin-muted">Completed</span><?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <p class="admin-empty" data-filter-empty hidden>No callbacks match this status.</p>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>

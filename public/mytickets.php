<?php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/header.php';
if (!is_logged_in()) redirect("login.php");

$tickets = $conn->prepare("SELECT t.*, e.event_name FROM tickets t JOIN events e ON t.event_id=e.id WHERE t.user_id=:uid");
$tickets->execute(['uid' => $_SESSION['user_id']]);
?>

<h2>My Tickets</h2>
<div class="event-grid">
    <?php foreach ($tickets as $t): ?>
        <div class="event-card">
            <h3><?= e($t['event_name']) ?></h3>
            <p>Quantity: <?= e($t['quantity']) ?></p>
            <p>Total: Rs <?= e($t['total_price']) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
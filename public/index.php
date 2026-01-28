<?php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/header.php';

$events = $conn->query("SELECT * FROM events WHERE status='approved' ORDER BY created_at DESC")->fetchAll();
?>

<div class="event-grid">
    <?php foreach ($events as $e): ?>
        <div class="event-card">
            <h3><?= e($e['event_name']) ?></h3>
            <?php if ($e['image']): ?>
                <img src="../assets/images/<?= e($e['image']) ?>" width="100%">
            <?php endif; ?>
            <p><?= e($e['location']) ?></p>
            <p><?= e($e['event_date']) ?></p>
            <p>Rs <?= e($e['price']) ?></p>
            <?php if (is_logged_in()): ?>
                <a class="btn" href="buy.php?id=<?= $e['id'] ?>">Buy Ticket</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
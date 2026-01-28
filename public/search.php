<?php
include '../config/db.php';
$q = $_GET['q'] ?? '';
$stmt = $conn->prepare("SELECT * FROM events WHERE status='approved' AND event_name LIKE :q");
$stmt->execute(['q' => "%$q%"]);
$events = $stmt->fetchAll();
foreach ($events as $e):
?>
    <div class="event-card">
        <h3><?= e($e['event_name']) ?></h3>
        <p><?= e($e['location']) ?></p>
        <p><?= e($e['event_date']) ?></p>
        <p>Rs <?= e($e['price']) ?></p>
    </div>
<?php endforeach; ?>
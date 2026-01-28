<?php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/header.php';
if (!is_admin()) redirect("../public/login.php");

if (isset($_GET['action'], $_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    if ($action == 'approve') $conn->prepare("UPDATE events SET status='approved' WHERE id=:id")->execute(['id' => $id]);
    if ($action == 'reject')  $conn->prepare("UPDATE events SET status='pending' WHERE id=:id")->execute(['id' => $id]);
    if ($action == 'delete')  $conn->prepare("DELETE FROM events WHERE id=:id")->execute(['id' => $id]);
}

$search = $_GET['q'] ?? '';
$stmt = $conn->prepare("SELECT e.*, u.name as creator FROM events e JOIN users u ON e.user_id=u.id WHERE e.event_name LIKE :q OR e.status LIKE :q");
$stmt->execute(['q' => "%$search%"]);
$events = $stmt->fetchAll();
?>

<h2>Admin Dashboard</h2>
<form method="GET"><input name="q" placeholder="Search" value="<?= e($search) ?>"><button>Search</button></form>

<div class="event-grid">
    <?php foreach ($events as $e): ?>
        <div class="event-card">
            <h3><?= e($e['event_name']) ?></h3>
            <p>By: <?= e($e['creator']) ?></p>
            <p>Status: <?= e($e['status']) ?></p>
            <p>Location: <?= e($e['location']) ?></p>
            <p>Price: Rs <?= e($e['price']) ?></p>
            <a class="btn" href="?action=approve&id=<?= $e['id'] ?>">Approve</a>
            <a class="btn" href="?action=reject&id=<?= $e['id'] ?>">Reject</a>
            <a class="btn btn-danger" href="?action=delete&id=<?= $e['id'] ?>">Delete</a>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
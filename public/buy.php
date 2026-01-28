<?php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/header.php';
if (!is_logged_in()) redirect("login.php");

$id = $_GET['id'];
$event = $conn->query("SELECT * FROM events WHERE id=$id AND status='approved'")->fetch();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if ($_POST['csrf_token'] != $_SESSION['csrf_token']) die("CSRF Error");

    $qty = $_POST['qty'];
    $total = $qty * $event['price'];
    $conn->prepare("INSERT INTO tickets(user_id,event_id,quantity,total_price) VALUES(:uid,:eid,:qty,:total)")
        ->execute(['uid' => $_SESSION['user_id'], 'eid' => $id, 'qty' => $qty, 'total' => $total]);
    redirect("mytickets.php");
}
?>

<h2><?= e($event['event_name']) ?></h2>
<p>Rs <?= e($event['price']) ?></p>
<form method="POST">
    <button type="button" onclick="adjustQty('q',-1)">−</button>
    <input type="number" id="q" name="qty" value="1" min="1">
    <button type="button" onclick="adjustQty('q',1)">+</button><br><br>
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <button class="btn">Buy</button>
</form>

<?php include '../includes/footer.php'; ?>
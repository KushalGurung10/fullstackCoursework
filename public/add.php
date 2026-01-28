<?php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/header.php';

if (!is_logged_in()) redirect("login.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if ($_POST['csrf_token'] != $_SESSION['csrf_token']) die("CSRF Error");

    $stmt = $conn->prepare("INSERT INTO events(user_id,event_name,location,event_date,price,description,image) VALUES(:uid,:name,:loc,:date,:price,:desc,:img)");

    $img = null;
    if (!empty($_FILES['image']['name'])) {
        $imgname = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $imgname);
        $img = $imgname;
    }

    $stmt->execute([
        'uid' => $_SESSION['user_id'],
        'name' => $_POST['name'],
        'loc' => $_POST['location'],
        'date' => $_POST['date'],
        'price' => $_POST['price'],
        'desc' => $_POST['desc'],
        'img' => $img
    ]);
    echo "<p style='color:green'>Event added (Pending approval)</p>";
}
?>

<form method="POST" enctype="multipart/form-data">|
    Event Name
    <input name="name" placeholder="Event Name" required>
    Location
    <input name="location" placeholder="Location" required>
    Date
    <input type="date" name="date" required>
    Price
    <input name="price" placeholder="Price" required>
    write short description about event
    <textarea name="desc" placeholder="Description"></textarea>
    Main title Image to show
    <input type="file" name="image">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <button>Add Event</button>
</form>

<?php include '../includes/footer.php'; ?>
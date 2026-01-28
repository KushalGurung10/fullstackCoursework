<?php
session_start();
include '../config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        'SELECT * FROM users WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name']    = $user['name'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
include '../includes/header.php';
}
?>

<form method="POST">

    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>

    <button type="submit">Log in</button>
    <?php if (!empty($error)): ?>
        <script>
            alert(<?= json_encode($error) ?>);
            window.location.href = "index.php";
        </script>
    <?php endif; ?>

</form>
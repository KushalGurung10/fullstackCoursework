<?php
include '../config/db.php';

$error = "";
$success = "";

// User fills form
//       ↓
// PHP receives form
//       ↓
// Check email in database
//       ↓
// IF found → show error
// ELSE → save user

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    // if empty email address, null 
    if (!$email) {
        $error = "invalid email address";
    } else {
        //check duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email");

        //([':email' => $email])  Replace :email with the actual email from the form
        $check->execute([':email' => $email]);

        if ($check->rowCount() > 0) {
            $error = "email already exists";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (:name, :email,:password)"
            );

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hash
            ]);

            $success = "Registration successfull. Please Login";
        }
    }
}

?>

<form method="POST" class="form-register">
    <h2>Register</h2>
    <input type="text" name="name" placeholder="Enter your name" required>
    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Register</button>
    <p>Already have account?<a href="login.php">Login to TicketMitra </a></p>
    <?php if ($error): ?>
        <p id="errorMsg" style='color: red'>
            <?= htmlspecialchars($error)  ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p id="successMsg" style='color: green'>
            <?= $success ?></p>
    <?php endif; ?>
</form>

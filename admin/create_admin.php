<?php
include '../config/db.php';

$error = "";
$success = "";


$name = 'Kushal Gurung';
$email = 'shikhargurubg@gmail.com';
$password = 'Neymar@11';
$role = 'admin';


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address");
}

$check = $conn->prepare("SELECT id FROM users WHERE email = :email");
$check->execute([':email' => $email]);

if ($check->rowCount() > 0) {
    die("Admin already exists");
}


$hash = password_hash($password, PASSWORD_DEFAULT);


$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role)
     VALUES (:name, :email, :password, :role)"
);

$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':password' => $hash,
    ':role' => $role
]);

echo "✅ Admin created successfully";

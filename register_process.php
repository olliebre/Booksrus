<?php
include "db.php";

$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$email = trim($_POST['email']);
$password = $_POST['password'];

// VALIDATION

if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
    die("Name must only contain letters and spaces. <a href='register.php'>Go back</a>");
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    die("Phone number must be exactly 10 digits. <a href='register.php'>Go back</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address. <a href='register.php'>Go back</a>");
}

// CHECK IF EMAIL EXISTS

$check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    die("This email is already registered. <a href='register.php'>Go back</a>");
}

// HASH PASSWORD

$password_hash = password_hash($password, PASSWORD_DEFAULT);

// INSERT INTO DATABASE

$sql = "INSERT INTO users (name, phone, email, password_hash)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $phone, $email, $password_hash);

if ($stmt->execute()) {
    echo "Registration successful! <a href='login.php'>Login here</a>";
} else {
    echo "Registration failed: " . $conn->error;
}
?>


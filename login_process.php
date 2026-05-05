<?php
session_start();
include "db.php";


$userCaptcha = strtolower(trim($_POST['captcha']));

if (!isset($_SESSION['captcha']) || $userCaptcha !== $_SESSION['captcha']) {
    echo "You typed: " . htmlspecialchars($userCaptcha) . "<br>";
    echo "Correct answer was: " . htmlspecialchars($_SESSION['captcha']) . "<br>";
    die("Incorrect CAPTCHA. <a href='login.php'>Try again</a>");
}


$email = trim($_POST['email']);
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];

        header("Location: home.php");
        exit();
}

}
?>
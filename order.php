<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to order. <a href='login.php'>Login here</a>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = $_SESSION['name'];
    $email = $_SESSION['email'];
    $phone = $_SESSION['phone'];

    $ordered_item = $_POST['title'];
    $price = $_POST['price'];

    $sql = "INSERT INTO orders (customer_name, email, phone, ordered_item, price)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssd",
        $customer_name,
        $email,
        $phone,
        $ordered_item,
        $price
    );

    if ($stmt->execute()) {
        echo "Order placed successfully! <a href='home.php'>Back to shop</a>";
    } else {
        echo "Order failed: " . $conn->error;
    }
}
?>
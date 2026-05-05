<?php
include "admin_check.php";
include "../db.php";

$title = trim($_POST['title']);
$image_url = trim($_POST['image_url']);
$price = $_POST['price'];
$audience = $_POST['audience'];
$genre = $_POST['genre'];

$sql = "INSERT INTO books (title, image_url, price, audience, genre)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdss", $title, $image_url, $price, $audience, $genre);

if ($stmt->execute()) {
    echo "Book added successfully! <a href='admin_dashboard.php'>Back to dashboard</a>";
} else {
    echo "Failed to add book: " . $conn->error;
}
?>
<?php
include "admin_check.php";
include "../db.php";

$order_id = $_POST['order_id'];
$customer_name = trim($_POST['customer_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$ordered_item = trim($_POST['ordered_item']);
$price = $_POST['price'];

$sql = "UPDATE orders
        SET customer_name = ?,
            email = ?,
            phone = ?,
            ordered_item = ?,
            price = ?
        WHERE order_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssdi", $customer_name, $email, $phone, $ordered_item, $price, $order_id);

if ($stmt->execute()) {
    echo "Order updated successfully! <a href='admin_dashboard.php'>Back to dashboard</a>";
} else {
    echo "Failed to update order: " . $conn->error;
}
?>
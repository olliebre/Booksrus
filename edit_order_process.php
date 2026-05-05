<?php
include "admin_check.php";
include "../db.php";

$order_id = $_GET['id'];

$sql = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Order not found. <a href='admin_dashboard.php'>Back</a>");
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order | Admin</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>

<div class="navbar">
    <div class="logo-title">
        <img src="Images/book_logo.jpg" alt="logo">
        <h1>Edit Order</h1>
    </div>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="register-container">
    <div class="register-box">
        <h2>Edit Order #<?php echo $order['order_id']; ?></h2>

        <form action="edit_order_process.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">

            <label>Customer Name</label>
            <input type="text" name="customer_name" value="<?php echo htmlspecialchars($order['customer_name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($order['email']); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($order['phone']); ?>" required>

            <label>Ordered Item</label>
            <input type="text" name="ordered_item" value="<?php echo htmlspecialchars($order['ordered_item']); ?>" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($order['price']); ?>" required>

            <button type="submit">Update Order</button>
        </form>
    </div>
</div>

</body>
</html>
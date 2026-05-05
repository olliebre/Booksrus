<?php
include "admin_check.php";
include "../db.php";

$orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
$books = $conn->query("SELECT * FROM books ORDER BY title ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | BooksRus</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>

<div class="navbar">
    <div class="logo-title">
        <img src="../Images/book_logo.jpg" alt="logo">
        <h1>Admin Dashboard</h1>
    </div>

    <a href="../home.php">Website</a>
    <a href="add_book.php">Add Book</a>
    <a href="admin_logout.php">Logout</a>
</div>

<h2 class="page-title">Orders</h2>

<table class="admin-table">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Item</th>
        <th>Price</th>
        <th>Date</th>
        <th>Edit</th>
    </tr>

    <?php while ($order = $orders->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $order['order_id']; ?></td>
            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($order['email']); ?></td>
            <td><?php echo htmlspecialchars($order['phone']); ?></td>
            <td><?php echo htmlspecialchars($order['ordered_item']); ?></td>
            <td>£<?php echo htmlspecialchars($order['price']); ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><a href="edit_order.php?id=<?php echo $order['order_id']; ?>">Edit</a></td>
        </tr>
    <?php } ?>
</table>

<h2 class="page-title">Books</h2>

<table class="admin-table">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Image</th>
        <th>Price</th>
        <th>Audience</th>
        <th>Genre</th>
    </tr>

    <?php while ($book = $books->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $book['book_id']; ?></td>
            <td><?php echo htmlspecialchars($book['title']); ?></td>
            <td><?php echo htmlspecialchars($book['image_url']); ?></td>
            <td>£<?php echo htmlspecialchars($book['price']); ?></td>
            <td><?php echo htmlspecialchars($book['audience']); ?></td>
            <td><?php echo htmlspecialchars($book['genre']); ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
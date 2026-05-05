<?php
include "admin_check.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book | Admin</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>

<div class="navbar">
    <div class="logo-title">
        <img src="Images/book_logo.jpg" alt="logo">
        <h1>Add Book</h1>
    </div>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="register-container">
    <div class="register-box">
        <h2>Add New Book</h2>

        <form action="add_book_process.php" method="POST">
            <label>Book Title</label>
            <input type="text" name="title" required>

            <label>Image Path</label>
            <input type="text" name="image_url" placeholder="Images/bookname.jpg" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" required>

            <label>Audience</label>
            <select name="audience" required>
                <option value="Adult">Adult</option>
                <option value="Children">Children</option>
            </select>

            <label>Genre</label>
            <select name="genre" required>
                <option value="Classic Novels">Classic Novels</option>
                <option value="Fiction & Comic">Fiction & Comic</option>
                <option value="Crime & Thriller">Crime & Thriller</option>
                <option value="Infants">Infants</option>
                <option value="Junior">Junior</option>
                <option value="Young">Young</option>
            </select>

            <button type="submit">Add Book</button>
        </form>
    </div>
</div>

</body>
</html>
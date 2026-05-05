<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | BooksRus</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
</head>
<body>

<div class="register-container">
    <div class="register-box">
        <h2>Admin Login</h2>

        <form action="admin_process.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p><a href="../home.php">Back to website</a></p>
    </div>
</div>

</body>
</html>
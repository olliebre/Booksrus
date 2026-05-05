<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | BooksRus</title>
    <script src="js/script.js" defer></script>
    <link rel="stylesheet" href="css/stylesheet.css">
</head>

<body>

<div class="navbar">
    <div class="logo-title">
        <img src="Images/book_logo.jpg" alt="logo">
        <h1>Books-R-us</h1>
    </div>

    <a href="home.php">Home</a>
    <a href="register.php">Register</a>

    <input type="text" placeholder="search">
</div>

<div class="register-container">
    <div class="register-box">
        <h2>Login</h2>

        <form action="login_process.php" method="POST">

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <?php
            $captchas = [
                "7plBJ8.jpg" => "7plBJ8",
                "24qU3.jpg" => "24qU3",
                "Aeik2.jpg" => "Aeik2",
                "ecb4F.jpg" => "ecb4F"
            ];

            $randomFile = array_rand($captchas);
            $_SESSION['captcha'] = strtolower($captchas[$randomFile]);
            ?>

            <label>Enter CAPTCHA</label>
            <img src="captcha_images/<?php echo $randomFile; ?>" alt="CAPTCHA">

            <input type="text" name="captcha" placeholder="Enter text above" required>

            <button type="submit">Login</button>
        </form>

        <button type="button" onclick="location.reload()">New CAPTCHA</button>

        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
    <title>Register | BooksRus</title>
    <script src="style.js" defer></script>
    <link rel="stylesheet" href="homepage.css">

    <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
</head>

<body>

<div class="navbar">
    <div class="logo-title">
        <img src="Images/book_logo.jpg" alt="logo">
        <h1>Books-R-us</h1>
    </div>

    <a href="home.php">Home</a>
    <a href="login.php">Login</a>
</div>

<div id="registerRoot"></div>

<script type="text/babel">
function RegisterForm() {
    const [name, setName] = React.useState("");
    const [phone, setPhone] = React.useState("");
    const [email, setEmail] = React.useState("");
    const [password, setPassword] = React.useState("");

    const nameValid = /^[a-zA-Z ]*$/.test(name);
    const phoneValid = /^[0-9]{0,10}$/.test(phone);
    const emailValid = email === "" || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const passwordValid = password === "" || password.length >= 6;

    const formValid =
        name !== "" &&
        phone.length === 10 &&
        emailValid &&
        email !== "" &&
        passwordValid &&
        password !== "";

    return (
        <div className="register-container">
            <div className="register-box">
                <h2>Create Account</h2>

                <form action="register_process.php" method="POST">
                    <label>Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter full name"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required
                    />
                    {!nameValid && <p className="error-text">Name must only contain letters.</p>}

                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        placeholder="10 digit phone number"
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                        required
                    />
                    {!phoneValid && <p className="error-text">Phone must only contain numbers.</p>}
                    {phone.length > 0 && phone.length !== 10 && phoneValid && (
                        <p className="error-text">Phone number must be exactly 10 digits.</p>
                    )}

                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                    />
                    {!emailValid && <p className="error-text">Enter a valid email address.</p>}

                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                    />
                    {!passwordValid && <p className="error-text">Password must be at least 6 characters.</p>}

                    <button type="submit" disabled={!formValid}>Register</button>
                </form>

                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    );
}

ReactDOM.createRoot(document.getElementById("registerRoot")).render(<RegisterForm />);
</script>

</body>
</html><!DOCTYPE html>
<html>
<head>
    <title>Register | BooksRus</title>
    <script src="js/script.js" defer></script>
    <link rel="stylesheet" href="css/stylesheet.css">

    <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
</head>

<body>

<div class="navbar">
    <div class="logo-title">
        <img src="Images/book_logo.jpg" alt="logo">
        <h1>Books-R-us</h1>
    </div>

    <a href="home.php">Home</a>
    <a href="login.php">Login</a>
</div>

<div id="registerRoot"></div>

<script type="text/babel">
function RegisterForm() {
    const [name, setName] = React.useState("");
    const [phone, setPhone] = React.useState("");
    const [email, setEmail] = React.useState("");
    const [password, setPassword] = React.useState("");

    const nameValid = /^[a-zA-Z ]*$/.test(name);
    const phoneValid = /^[0-9]{0,10}$/.test(phone);
    const emailValid = email === "" || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const passwordValid = password === "" || password.length >= 6;

    const formValid =
        name !== "" &&
        phone.length === 10 &&
        emailValid &&
        email !== "" &&
        passwordValid &&
        password !== "";

    return (
        <div className="register-container">
            <div className="register-box">
                <h2>Create Account</h2>

                <form action="register_process.php" method="POST">
                    <label>Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter full name"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required
                    />
                    {!nameValid && <p className="error-text">Name must only contain letters.</p>}

                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        placeholder="10 digit phone number"
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                        required
                    />
                    {!phoneValid && <p className="error-text">Phone must only contain numbers.</p>}
                    {phone.length > 0 && phone.length !== 10 && phoneValid && (
                        <p className="error-text">Phone number must be exactly 10 digits.</p>
                    )}

                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                    />
                    {!emailValid && <p className="error-text">Enter a valid email address.</p>}

                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                    />
                    {!passwordValid && <p className="error-text">Password must be at least 6 characters.</p>}

                    <button type="submit" disabled={!formValid}>Register</button>
                </form>

                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    );
}

ReactDOM.createRoot(document.getElementById("registerRoot")).render(<RegisterForm />);
</script>

</body>
</html>
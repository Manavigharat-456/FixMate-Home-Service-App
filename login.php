<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users 
                         WHERE email='$email' AND password='$password'");

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION['user'] = $user['name'];

        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #ffffff, #FFA500);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glass Card */
.container {
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.15);
    border-radius: 15px;
    padding: 40px;
    width: 320px;
    text-align: center;
    color: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Logo */
.logo {
    width: 70px;
    margin-bottom: 15px;
    border-radius: 50%;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
h2 {
    margin-bottom: 20px;
}

/* Input */
.input-box {
    position: relative;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: none;
    outline: none;
}

/* Show password */
.toggle {
    position: absolute;
    right: 10px;
    top: 18px;
    cursor: pointer;
    font-size: 14px;
    color: #333;
}

/* Button */
button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(to right, #007BFF, #FFA500);
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

/* Error */
.error {
    color: yellow;
}

/* Link */
a {
    color: #fff;
    text-decoration: underline;
}
</style>

</head>

<body>

<div class="container">

<!-- LOGO -->
<img src="logo.png.jpeg" class="logo">
<h2>Home Services</h2>

<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

    <input type="email" name="email" placeholder="Enter Email" required>

    <div class="input-box">
        <input type="password" name="password" id="password" placeholder="Enter Password" required>
        <span class="toggle" onclick="togglePassword()">👁️</span>
    </div>

    <button type="submit" name="login">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register</a></p>

</div>

<script>
function togglePassword() {
    var pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
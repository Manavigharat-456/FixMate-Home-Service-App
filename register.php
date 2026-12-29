<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO users (name,email,password)
                  VALUES ('$name','$email','$password')");
    
    $success = "Registered Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #007BFF, #FFA500);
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

/* Inputs */
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: none;
    outline: none;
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

/* Success */
.success {
    color: lightgreen;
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
<h2>Create Account</h2>

<?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name" required>

    <input type="email" name="email" placeholder="Enter Email" required>

    <input type="password" name="password" placeholder="Create Password" required>

    <button type="submit" name="register">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</div>

</body>
</html>
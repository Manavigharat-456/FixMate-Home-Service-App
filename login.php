
<?php
session_start();
require_once 'db.php';

$error = '';

if (isset($_POST['login'])) {

    // Get and clean form values
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $error = "Please enter your email and password.";

    } else {

        // Find registered user
        $stmt = $conn->prepare(
            "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            $error = "Database query failed. Please try again.";

        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user) {

                // Verify entered password against stored hash
                if (password_verify($password, $user['password'])) {

                    // Regenerate session ID
                    session_regenerate_id(true);

                    // Store actual registered user details
                    $_SESSION['user'] = $user['name'];
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_name'] = $user['name'];

                    // Redirect after successful login
                    header("Location: home.php");
                    exit();

                } else {
                    $error = "Password does not match!";
                }

            } else {
                $error = "Email not found in database!";
            }

            $stmt->close();
        }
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
    background: linear-gradient(135deg, #bdb9d6, rgb(47, 14, 233));
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glass Card */
.container {
    backdrop-filter: blur(12px);
    background: rgba(117, 129, 84, 0.56);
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
    box-sizing: border-box;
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
    background: linear-gradient(to right, #000000, #000000);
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

    <?php if ($error !== ''): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="email"
            name="email"
            placeholder="Enter Email"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            required
        >

        <div class="input-box">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Enter Password"
                required
            >

            <span class="toggle" onclick="togglePassword()">👁️</span>

        </div>

        <button type="submit" name="login">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</div>

<script>
function togglePassword() {

    var pass = document.getElementById("password");

    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>

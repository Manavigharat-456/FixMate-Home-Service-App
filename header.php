
<?php
// header.php - Common header for all pages

// Start session only if it is not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether user is logged in
$isLoggedIn = isset($_SESSION['user']) && !empty($_SESSION['user']);

$currentUser = $isLoggedIn ? $_SESSION['user'] : null;

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FixMate - <?php echo ucfirst($currentPage); ?> | Complete Home Services</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-dark: #0A3F6C;
            --primary: #0E5A9C;
            --accent: #FFBA0D;
            --accent-hover: #e6a70c;
            --light-bg: #FAFFFF;
            --gray-bg: #F4F6F8;
            --text-dark: #1E2A3A;
            --text-light: #5a6e7c;
            --white: #ffffff;
            --shadow-sm: 0 10px 30px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
            --border-radius: 1rem;
            --success: #28a745;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text-dark);
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            background: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .logo-img {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo span {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 500;
            color: var(--text-dark);
            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary);
        }

        .user-greeting {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-greeting span {
            font-weight: 500;
            color: var(--primary);
        }

        .logout-btn {
            background: none;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: var(--primary);
            color: white;
        }

        /* Section Title */
        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 70px;
            height: 4px;
            background: var(--accent);
            margin: 0.5rem auto 0;
            border-radius: 4px;
        }

        .title-container {
            text-align: center;
        }

        /* Footer */
        footer {
            background: var(--primary-dark);
            color: #eef2f5;
            padding: 3rem 5% 1.5rem;
            margin-top: 3rem;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-col h4 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }

        .footer-col p,
        .footer-col a {
            color: #d1e0eb;
            text-decoration: none;
            margin-bottom: 0.5rem;
            display: block;
        }

        .social-links a {
            display: inline-block;
            margin-right: 1rem;
            font-size: 1.4rem;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 2rem;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            max-width: 550px;
            width: 90%;
            border-radius: 1.5rem;
            padding: 2rem;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        .close-modal {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 1.6rem;
            cursor: pointer;
        }

        .toast-msg {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-dark);
            color: white;
            padding: 12px 24px;
            border-radius: 40px;
            z-index: 2000;
            display: none;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
        }

    </style>
</head>

<body>

<div id="toast" class="toast-msg"></div>

<!-- Navbar -->
<nav class="navbar">

    <div class="logo">
        <div class="logo-img">
            <i class="fas fa-tools"></i>
        </div>

        <h1>Fix<span>Mate</span></h1>
    </div>

    <ul class="nav-links">

        <li>
            <a href="index.php"
               class="<?php echo $currentPage == 'index' ? 'active' : ''; ?>">
                Home
            </a>
        </li>

        <li>
            <a href="services.php"
               class="<?php echo $currentPage == 'services' ? 'active' : ''; ?>">
                Services
            </a>
        </li>

        <li>
            <a href="about.php"
               class="<?php echo $currentPage == 'about' ? 'active' : ''; ?>">
                About
            </a>
        </li>

        <li>
            <a href="contact.php"
               class="<?php echo $currentPage == 'contact' ? 'active' : ''; ?>">
                Contact
            </a>
        </li>

        <?php if ($isLoggedIn): ?>

            <li>
                <a href="dashboard.php"
                   class="<?php echo $currentPage == 'dashboard' ? 'active' : ''; ?>">
                    Dashboard
                </a>
            </li>

            <li class="user-greeting">

                <span>
                    <i class="fas fa-user-circle"></i>
                    <?php echo htmlspecialchars($currentUser, ENT_QUOTES, 'UTF-8'); ?>
                </span>

                <button class="logout-btn" id="logoutBtn">
                    Logout
                </button>

            </li>

        <?php else: ?>

            <li>
                <a href="login.php">Login</a>
            </li>

            <li>
                <a href="register.php">Register</a>
            </li>

        <?php endif; ?>

    </ul>

</nav>

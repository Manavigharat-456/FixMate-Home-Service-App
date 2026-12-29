<?php
// FixMate - Complete Website with MySQL Database Login/Register
session_start();

// Database Configuration
$host = 'localhost';
$dbname = 'fixmate_db';
$username = 'root';
$password = '';

// Create connection
try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    // Create users table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) UNIQUE NOT NULL,
        `phone` VARCHAR(15) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create bookings table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS `bookings` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `service_type` VARCHAR(100) NOT NULL,
        `booking_date` DATE NOT NULL,
        `time_slot` VARCHAR(50) NOT NULL,
        `address` TEXT NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `status` VARCHAR(50) DEFAULT 'Pending',
        `payment_id` VARCHAR(50),
        `booking_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    )");
    
    $db_connected = true;
} catch(PDOException $e) {
    $db_connected = false;
    $db_error = $e->getMessage();
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    // REGISTER
    if ($input && isset($input['action']) && $input['action'] === 'register') {
        if (!$db_connected) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . ($db_error ?? 'Unknown error')]);
            exit;
        }
        
        $full_name = trim($input['full_name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $password = $input['password'] ?? '';
        $confirm_password = $input['confirm_password'] ?? '';
        
        if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        
        if ($password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            exit;
        }
        
        if (strlen($password) < 4) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 4 characters']);
            exit;
        }
        
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $phone, $hashed_password]);
            
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_phone'] = $phone;
            
            echo json_encode(['success' => true, 'message' => 'Registration successful!']);
            exit;
        } catch(PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                echo json_encode(['success' => false, 'message' => 'Email already registered']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
            }
            exit;
        }
    }
    
    // LOGIN
    if ($input && isset($input['action']) && $input['action'] === 'login') {
        if (!$db_connected) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_phone'] = $user['phone'];
                echo json_encode(['success' => true, 'message' => 'Login successful!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
            }
            exit;
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Login failed: ' . $e->getMessage()]);
            exit;
        }
    }
    
// BOOK SERVICE
if ($input && isset($input['action']) && $input['action'] === 'book_service') {

    if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
        echo json_encode([
            'success' => false,
            'message' => 'Please login first',
            'redirect' => '?page=login'
        ]);
        exit;
    }

    $booking = [
        'user_id' => $_SESSION['user_id'],
        'service_type' => $input['service_type'] ?? '',
        'booking_date' => $input['booking_date'] ?? '',
        'time_slot' => $input['time_slot'] ?? '',
        'address' => $input['address'] ?? '',
        'price' => $input['price'] ?? 0,
        'status' => 'Pending Payment'
    ]; 
    if ($db_connected) {

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO bookings (
                    user_id,
                    service_type,
                    booking_date,
                    time_slot,
                    address,
                    price,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $booking['user_id'],
                $booking['service_type'],
                $booking['booking_date'],
                $booking['time_slot'],
                $booking['address'],
                $booking['price'],
                $booking['status']
            ]);

            $booking['id'] = $pdo->lastInsertId();

            $_SESSION['temp_booking'] = $booking;

            echo json_encode([
                'success' => true,
                'redirect' => '?page=payment'
            ]);
            exit;

        } catch (PDOException $e) {

            echo json_encode([
                'success' => false,
                'message' => 'Booking failed: ' . $e->getMessage()
            ]);
            exit;
        }

    } else {

        $_SESSION['temp_booking'] = $booking;

        echo json_encode([
            'success' => true,
            'redirect' => '?page=payment'
        ]);
        exit;
    }
}
    // PROCESS PAYMENT
    if ($input && isset($input['action']) && $input['action'] === 'process_payment') {
        if (isset($_SESSION['temp_booking'])) {
            $booking = $_SESSION['temp_booking'];
            $booking['status'] = 'Confirmed';
            $booking['payment_id'] = 'PAY' . rand(100000, 999999);
            $booking['payment_date'] = date('Y-m-d H:i:s');
            
            if ($db_connected && isset($booking['id'])) {
                try {
                    $stmt = $pdo->prepare("UPDATE bookings SET status = 'Confirmed', payment_id = ? WHERE id = ?");
                    $stmt->execute([$booking['payment_id'], $booking['id']]);
                } catch(PDOException $e) {}
            } else {
                if (!isset($_SESSION['bookings'])) $_SESSION['bookings'] = [];
                $_SESSION['bookings'][] = $booking;
            }
            unset($_SESSION['temp_booking']);
            echo json_encode(['success' => true, 'message' => 'Payment successful! Booking confirmed.', 'payment_id' => $booking['payment_id']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No booking found']);
        }
        exit;
    }
    
    // CONTACT MESSAGE
    if ($input && isset($input['action']) && $input['action'] === 'contact_message') {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully! We will get back to you soon.']);
        exit;
    }
    
    // LOGOUT
    if ($input && isset($input['action']) && $input['action'] === 'logout') {
        session_destroy();
        echo json_encode(['success' => true]);
        exit;
    }
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$currentUser = $isLoggedIn ? $_SESSION['user_name'] : null;

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Redirect to login if not logged in and trying to access protected pages
$protected_pages = ['home', 'services', 'about', 'contact', 'dashboard', 'payment'];
if (!$isLoggedIn && in_array($page, $protected_pages)) {
    $page = 'login';
}

// If logged in and trying to access login/register, redirect to home
if ($isLoggedIn && ($page == 'login' || $page == 'register')) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixMate - <?php echo ucfirst($page); ?> | Complete Home Services</title>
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
            --primary-dark: #0b7fdd;
            --primary: #1163ac;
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
            --danger: #dc3545;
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
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 500;
            color: var(--text-dark);
            transition: 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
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

        /* Login & Register Page */
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem 5%;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        }
        .auth-container {
            max-width: 450px;
            width: 100%;
            background: var(--white);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: var(--shadow-md);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-header h2 {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }
        .auth-header p {
            color: var(--text-light);
        }
        .auth-form input {
            width: 100%;
            padding: 0.9rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
            font-size: 1rem;
        }
        .auth-form button {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 0.9rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .auth-form button:hover {
            background: var(--primary-dark);
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
        }
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
        }
        .error-msg {
            color: var(--danger);
            font-size: 0.8rem;
            margin-bottom: 1rem;
            display: none;
            text-align: center;
        }
        .success-msg {
            color: var(--success);
            font-size: 0.8rem;
            margin-bottom: 1rem;
            display: none;
            text-align: center;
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

        /* Hero Section */
        .hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding: 3rem 5%;
            gap: 2rem;
            background: linear-gradient(120deg, var(--light-bg) 0%, #ffffff 100%);
        }
        .hero-content { flex: 1; min-width: 280px; }
        .hero-content h2 { font-size: 3rem; font-weight: 700; line-height: 1.2; color: var(--primary-dark); }
        .hero-content p { font-size: 1.1rem; color: var(--text-light); margin: 1rem 0 2rem; }
        .btn-primary {
            background: var(--accent); color: var(--primary-dark); border: none;
            padding: 0.9rem 2rem; font-weight: 600; border-radius: 50px;
            cursor: pointer; transition: all 0.3s ease;
        }
        .btn-primary:hover { background: var(--accent-hover); transform: translateY(-3px); }
        .hero-image { flex: 1; text-align: center; }
        .hero-image img { max-width: 100%; border-radius: 2rem; box-shadow: var(--shadow-md); }

        /* Services Grid */
        .services-section { padding: 4rem 5%; background: var(--gray-bg); text-align: center; }
        .services-grid {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        .service-card {
            background: var(--white); padding: 2rem; border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm); transition: all 0.3s; text-align: center;
        }
        .service-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-md); }
        .service-card i { font-size: 2.8rem; color: var(--primary); margin-bottom: 1rem; }
        .service-card h3 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        .service-card p { color: var(--text-light); margin-bottom: 0.5rem; }
        .price { font-weight: 600; color: var(--primary); margin-bottom: 1rem; font-size: 1.1rem; }
        .book-now-btn {
            background: transparent; border: 2px solid var(--primary); color: var(--primary);
            padding: 0.5rem 1.2rem; border-radius: 40px; font-weight: 600;
            cursor: pointer; transition: 0.3s;
        }
        .book-now-btn:hover { background: var(--primary); color: white; }

        /* Payment Page */
        .payment-page { padding: 4rem 5%; background: var(--gray-bg); min-height: 80vh; }
        .payment-container {
            max-width: 1200px; margin: 0 auto;
            display: flex; flex-wrap: wrap; gap: 2rem;
        }
        .payment-summary {
            flex: 1; background: var(--white); padding: 2rem;
            border-radius: 1rem; box-shadow: var(--shadow-sm);
        }
        .payment-summary h3 { font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 1.5rem; border-bottom: 2px solid var(--accent); padding-bottom: 0.5rem; }
        .summary-details { margin: 1.5rem 0; }
        .summary-item {
            display: flex; justify-content: space-between;
            padding: 0.8rem 0; border-bottom: 1px solid #eee;
        }
        .summary-total {
            display: flex; justify-content: space-between;
            padding: 1rem 0; font-size: 1.2rem; font-weight: 700;
            border-top: 2px solid var(--primary); margin-top: 0.5rem;
        }
        .payment-form {
            flex: 1.5; background: var(--white); padding: 2rem;
            border-radius: 1rem; box-shadow: var(--shadow-sm);
        }
        .payment-form h3 { font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 1.5rem; }
        .payment-methods {
            display: flex; gap: 1rem; margin-bottom: 1.5rem;
            border-bottom: 1px solid #eee; padding-bottom: 1rem;
        }
        .method-btn {
            flex: 1; padding: 0.8rem; border: 2px solid #ddd;
            background: white; border-radius: 0.5rem; cursor: pointer;
            transition: 0.3s; font-weight: 500;
        }
        .method-btn.active {
            border-color: var(--primary); background: var(--primary); color: white;
        }
        .payment-input { margin-bottom: 1rem; }
        .payment-input label { display: block; margin-bottom: 0.3rem; font-weight: 500; }
        .payment-input input, .payment-input select {
            width: 100%; padding: 0.8rem; border: 1px solid #ddd;
            border-radius: 0.5rem; font-size: 1rem;
        }
        .card-row { display: flex; gap: 1rem; }
        .card-row .payment-input { flex: 1; }
        .pay-btn {
            width: 100%; background: var(--success); color: white;
            padding: 1rem; border: none; border-radius: 0.5rem;
            font-size: 1.1rem; font-weight: 600; cursor: pointer;
            transition: 0.3s; margin-top: 1rem;
        }
        .pay-btn:hover { opacity: 0.9; transform: translateY(-2px); }

        /* About Page */
        .about-page { padding: 4rem 5%; background: var(--white); }
        .about-container {
            max-width: 1200px; margin: 0 auto;
            display: flex; flex-wrap: wrap; gap: 3rem; align-items: center;
        }
        .about-content { flex: 1; }
        .about-content h3 { font-size: 1.8rem; color: var(--primary-dark); margin-bottom: 1rem; }
        .about-content p { color: var(--text-light); margin-bottom: 1rem; line-height: 1.6; }
        .about-image { flex: 1; text-align: center; }
        .about-image img { max-width: 100%; border-radius: 1rem; box-shadow: var(--shadow-md); }
        .stats-container {
            max-width: 1200px; margin: 3rem auto 0;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem; text-align: center;
        }
        .stat-box { background: var(--gray-bg); padding: 2rem; border-radius: 1rem; }
        .stat-box h2 { font-size: 2.5rem; color: var(--primary); }

        /* Contact Page */
        .contact-page { padding: 4rem 5%; background: var(--gray-bg); }
        .contact-container {
            max-width: 1200px; margin: 0 auto;
            display: flex; flex-wrap: wrap; gap: 3rem;
        }
        .contact-info { flex: 1; }
        .contact-info h3 { font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 1.5rem; }
        .info-item {
            display: flex; align-items: center; gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .info-item i {
            width: 45px; height: 45px; background: var(--primary); color: white;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 1.2rem;
        }
        .contact-form {
            flex: 1; background: var(--white); padding: 2rem;
            border-radius: 1rem; box-shadow: var(--shadow-sm);
        }
        .contact-form h3 { font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 1.5rem; }
        .contact-form input, .contact-form textarea {
            width: 100%; padding: 0.8rem; margin-bottom: 1rem;
            border: 1px solid #dddddd; border-radius: 0.5rem;
        }
        .contact-form button {
            background: var(--primary); color: white; border: none;
            padding: 0.8rem 2rem; border-radius: 0.5rem;
            cursor: pointer; transition: 0.3s;
        }
        .contact-form button:hover { background: var(--primary-dark); }

        /* Dashboard Page */
        .dashboard-page { padding: 2rem 5%; }
        .dashboard-hero {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white; padding: 2rem; border-radius: 1rem; margin-bottom: 2rem;
        }
        .dashboard-hero h2 { font-size: 2rem; margin-bottom: 0.5rem; }
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem; margin-bottom: 2rem;
        }
        .stat-card {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            padding: 1.5rem; border-radius: 1rem; text-align: center; color: white;
        }
        .stat-card i { font-size: 2rem; margin-bottom: 0.5rem; }
        .stat-card h3 { font-size: 1.8rem; }
        .profile-card {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; color: white;
        }
        .bookings-table {
            width: 100%; background: white; border-radius: 1rem;
            overflow-x: auto; color: var(--text-dark);
        }
        .bookings-table h3 {
            padding: 1rem; background: var(--primary); color: white; margin: 0;
            border-radius: 1rem 1rem 0 0;
        }
        .bookings-table table { width: 100%; border-collapse: collapse; }
        .bookings-table th, .bookings-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        .bookings-table th { background: var(--primary); color: white; }
        .status-badge {
            background: #4CAF50; color: white; padding: 0.2rem 0.8rem;
            border-radius: 20px; font-size: 0.8rem; display: inline-block;
        }
        .status-pending { background: var(--accent); color: var(--primary-dark); }

        /* Reviews */
        .reviews { background: var(--gray-bg); padding: 4rem 5%; }
        .review-grid { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; max-width: 1200px; margin: 0 auto; }
        .review-card { background: white; padding: 1.5rem; border-radius: 1rem; max-width: 320px; box-shadow: var(--shadow-sm); }
        .stars { color: var(--accent); margin: 0.5rem 0; }

        /* Footer */
        footer {
            background: var(--primary-dark);
            color: #e6f0f8;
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
        .footer-col p, .footer-col a {
            color: #f6f9fc;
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
                justify-content: center;
            }
            .hero-content h2 {
                font-size: 2rem;
            }
            .card-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div id="toast" class="toast-msg"></div>

<!-- Navbar (only show if logged in) -->
<?php if ($isLoggedIn && $page != 'login' && $page != 'register'): ?>
<nav class="navbar">
    <div class="logo">
        <div class="logo-img"><i class="fas fa-tools"></i></div>
        <h1>Fix<span>Mate</span></h1>
    </div>
    <ul class="nav-links">
        <li><a href="?page=home" class="<?php echo $page == 'home' ? 'active' : ''; ?>">Home</a></li>
        <li><a href="?page=services" class="<?php echo $page == 'services' ? 'active' : ''; ?>">Services</a></li>
        <li><a href="?page=about" class="<?php echo $page == 'about' ? 'active' : ''; ?>">About</a></li>
        <li><a href="?page=contact" class="<?php echo $page == 'contact' ? 'active' : ''; ?>">Contact</a></li>
        <li><a href="?page=dashboard" class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>">Dashboard</a></li>
        <li><a href="?page=payment" class="<?php echo $page == 'payment' ? 'active' : ''; ?>">Payment</a></li>
        <li class="user-greeting">
            <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($currentUser); ?></span>
            <button class="logout-btn" id="logoutBtn">Logout</button>
        </li>
    </ul>
</nav>
<?php endif; ?>

<!-- ==================== LOGIN PAGE ==================== -->
<?php if ($page == 'login'): ?>
<section class="auth-page">
    <div class="auth-container">
        <div class="auth-header">
            <div class="logo" style="justify-content: center; margin-bottom: 1rem;">
                <div class="logo-img"><i class="fas fa-tools"></i></div>
                <h1>Fix<span>Mate</span></h1>
            </div>
            <h2>Welcome Back!</h2>
            <p>Login to your account to continue</p>
        </div>
        <form class="auth-form" id="loginForm">
            <input type="email" id="loginEmail" placeholder="Email Address" required>
            <input type="password" id="loginPassword" placeholder="Password" required>
            <div id="loginError" class="error-msg"></div>
            <button type="submit">Login</button>
        </form>
        <div class="auth-footer">
            <p>Don't have an account? <a href="?page=register">Register here</a></p>
        </div>
    </div>
</section>

<!-- ==================== REGISTER PAGE ==================== -->
<?php elseif ($page == 'register'): ?>
<section class="auth-page">
    <div class="auth-container">
        <div class="auth-header">
            <div class="logo" style="justify-content: center; margin-bottom: 1rem;">
                <div class="logo-img"><i class="fas fa-tools"></i></div>
                <h1>Fix<span>Mate</span></h1>
            </div>
            <h2>Create Account</h2>
            <p>Join FixMate for reliable home services</p>
        </div>
        <form class="auth-form" id="registerForm">
            <input type="text" id="regFullName" placeholder="Full Name" required>
            <input type="email" id="regEmail" placeholder="Email Address" required>
            <input type="tel" id="regPhone" placeholder="Phone Number" required>
            <input type="password" id="regPassword" placeholder="Password (min 4 characters)" required>
            <input type="password" id="regConfirmPassword" placeholder="Confirm Password" required>
            <div id="regError" class="error-msg"></div>
            <div id="regSuccess" class="success-msg"></div>
            <button type="submit">Register</button>
        </form>
        <div class="auth-footer">
            <p>Already have an account? <a href="?page=login">Login here</a></p>
        </div>
    </div>
</section>

<!-- ==================== HOME PAGE ==================== -->
<?php elseif ($page == 'home'): ?>
<section class="hero">
    <div class="hero-content">
        <h2>Reliable Home Services, <span style="color:#FFBA0D;">On-Demand</span></h2>
        <p>Book trusted home service professionals at your doorstep, anytime.</p>
        <button class="btn-primary" id="bookHeroBtn">Book a Service</button>
    </div>
    <div class="hero-image">
        <img src="https://placehold.co/600x450/0E5A9C/FFFFFF?text=FixMate+Home+Services" alt="FixMate">
    </div>
</section>

<section class="services-section">
    <div class="title-container"><h2 class="section-title">Why Choose Us</h2></div>
    <div class="services-grid">
        <div class="service-card"><i class="fas fa-wrench"></i><h3>Plumbing Service</h3><p>Some timeless essentials</p><p class="price">₹99</p><button class="book-now-btn service-book" data-service="Plumbing" data-price="99">Book Now</button></div>
        <div class="service-card"><i class="fas fa-bolt"></i><h3>Electrician Service</h3><p>Always reliable solutions</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="Electrician" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-broom"></i><h3>Cleaning Service</h3><p>Simple and effective cleaning</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="Cleaning" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-snowflake"></i><h3>AC Repair Service</h3><p>Affordable maintenance</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="AC Repair" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-paint-roller"></i><h3>Painting Service</h3><p>Easy-to-follow instructions</p><p class="price">₹200</p><button class="book-now-btn service-book" data-service="Painting" data-price="200">Book Now</button></div>
        <div class="service-card"><i class="fas fa-hammer"></i><h3>Carpenter Service</h3><p>Professional advice</p><p class="price">₹300</p><button class="book-now-btn service-book" data-service="Carpenter" data-price="300">Book Now</button></div>
    </div>
</section>

<section class="reviews">
    <div class="title-container"><h2 class="section-title">Customer Reviews</h2></div>
    <div class="review-grid">
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Excellent plumbing service! Very professional."</p><div class="stars">★★★★★</div><h4>- Rajesh Kumar</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Quick and affordable electrician service."</p><div class="stars">★★★★★</div><h4>- Priya Sharma</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Best cleaning service in town. Highly recommended!"</p><div class="stars">★★★★☆</div><h4>- Amit Singh</h4></div>
    </div>
</section>

<!-- ==================== SERVICES PAGE ==================== -->
<?php elseif ($page == 'services'): ?>
<section class="services-section">
    <div class="title-container"><h2 class="section-title">All Our Services</h2></div>
    <div class="services-grid">
        <div class="service-card"><i class="fas fa-wrench"></i><h3>Plumbing Service</h3><p>Some timeless essentials</p><p class="price">₹99</p><button class="book-now-btn service-book" data-service="Plumbing" data-price="99">Book Now</button></div>
        <div class="service-card"><i class="fas fa-bolt"></i><h3>Electrician Service</h3><p>Always reliable solutions</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="Electrician" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-broom"></i><h3>Cleaning Service</h3><p>Simple and effective cleaning</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="Cleaning" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-snowflake"></i><h3>AC Repair Service</h3><p>Affordable maintenance</p><p class="price">₹100</p><button class="book-now-btn service-book" data-service="AC Repair" data-price="100">Book Now</button></div>
        <div class="service-card"><i class="fas fa-paint-roller"></i><h3>Painting Service</h3><p>Easy-to-follow instructions</p><p class="price">₹200</p><button class="book-now-btn service-book" data-service="Painting" data-price="200">Book Now</button></div>
        <div class="service-card"><i class="fas fa-hammer"></i><h3>Carpenter Service</h3><p>Professional advice</p><p class="price">₹300</p><button class="book-now-btn service-book" data-service="Carpenter" data-price="300">Book Now</button></div>
        <div class="service-card"><i class="fas fa-tools"></i><h3>Appliance Repair</h3><p>All home appliance repairs</p><p class="price">₹150</p><button class="book-now-btn service-book" data-service="Appliance Repair" data-price="150">Book Now</button></div>
        <div class="service-card"><i class="fas fa-water"></i><h3>Waterproofing</h3><p>Leakage & waterproofing solutions</p><p class="price">₹500</p><button class="book-now-btn service-book" data-service="Waterproofing" data-price="500">Book Now</button></div>
    </div>
</section>

<!-- ==================== PAYMENT PAGE ==================== -->
<?php elseif ($page == 'payment'): ?>
<section class="payment-page">
    <div class="title-container"><h2 class="section-title">Secure Payment</h2></div>
    <div class="payment-container">
        <div class="payment-summary">
            <h3><i class="fas fa-receipt"></i> Order Summary</h3>
            <div class="summary-details">
                <div class="summary-item"><span>Service</span><span id="summaryService"><?php echo isset($_SESSION['temp_booking']['service_type']) ? $_SESSION['temp_booking']['service_type'] : 'Select a service'; ?></span></div>
                <div class="summary-item"><span>Booking Date</span><span id="summaryDate"><?php echo isset($_SESSION['temp_booking']['booking_date']) ? $_SESSION['temp_booking']['booking_date'] : '-'; ?></span></div>
                <div class="summary-item"><span>Time Slot</span><span id="summaryTime"><?php echo isset($_SESSION['temp_booking']['time_slot']) ? $_SESSION['temp_booking']['time_slot'] : '-'; ?></span></div>
                <div class="summary-item"><span>Subtotal</span><span id="summarySubtotal">₹<?php echo isset($_SESSION['temp_booking']['price']) ? $_SESSION['temp_booking']['price'] : '0'; ?></span></div>
                <div class="summary-item"><span>GST (18%)</span><span id="summaryGST">₹<?php echo isset($_SESSION['temp_booking']['price']) ? round($_SESSION['temp_booking']['price'] * 0.18, 2) : '0'; ?></span></div>
                <div class="summary-total"><span>Total Amount</span><span id="summaryTotal">₹<?php echo isset($_SESSION['temp_booking']['price']) ? round($_SESSION['temp_booking']['price'] * 1.18, 2) : '0'; ?></span></div>
            </div>
            <div style="margin-top: 1rem; padding: 1rem; background: var(--gray-bg); border-radius: 0.5rem;">
                <p><i class="fas fa-shield-alt"></i> 100% Secure Payment</p>
                <p style="font-size: 0.8rem;">Your transaction is encrypted and secure</p>
            </div>
        </div>
        
        <div class="payment-form">
            <h3><i class="fas fa-credit-card"></i> Payment Details</h3>
            <div class="payment-methods">
                <button type="button" class="method-btn active" data-method="card"><i class="fas fa-credit-card"></i> Card</button>
                <button type="button" class="method-btn" data-method="upi"><i class="fas fa-mobile-alt"></i> UPI</button>
                <button type="button" class="method-btn" data-method="netbanking"><i class="fas fa-university"></i> Net Banking</button>
            </div>
            
            <form id="paymentForm">
                <div id="cardSection">
                    <div class="payment-input"><label>Card Number</label><input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19"></div>
                    <div class="card-row">
                        <div class="payment-input"><label>Expiry Date</label><input type="text" id="expiryDate" placeholder="MM/YY"></div>
                        <div class="payment-input"><label>CVV</label><input type="password" id="cvv" placeholder="123" maxlength="3"></div>
                    </div>
                    <div class="payment-input"><label>Cardholder Name</label><input type="text" id="cardName" placeholder="John Doe"></div>
                </div>
                <div id="upiSection" style="display: none;">
                    <div class="payment-input"><label>UPI ID</label><input type="text" id="upiId" placeholder="username@okhdfcbank"></div>
                    <div class="payment-input"><label>UPI App</label><select id="upiApp"><option>Google Pay</option><option>PhonePe</option><option>Paytm</option><option>Amazon Pay</option></select></div>
                </div>
                <div id="netbankingSection" style="display: none;">
                    <div class="payment-input"><label>Select Bank</label><select id="bankName"><option>State Bank of India</option><option>HDFC Bank</option><option>ICICI Bank</option><option>Axis Bank</option><option>Kotak Mahindra Bank</option></select></div>
                </div>
                <button type="submit" class="pay-btn"><i class="fas fa-lock"></i> Pay Now</button>
            </form>
        </div>
    </div>
</section>

<!-- ==================== ABOUT PAGE ==================== -->
<?php elseif ($page == 'about'): ?>
<section class="about-page">
    <div class="title-container"><h2 class="section-title">About FixMate</h2></div>
    <div class="about-container">
        <div class="about-content">
            <h3>Your Trusted Home Service Partner</h3>
            <p>FixMate is India's leading home service provider, connecting customers with trusted professionals for all their home service needs. Founded in 2020, we've served over 100,000 happy customers across the country.</p>
            <p>Our mission is to make home services reliable, affordable, and accessible to everyone. We carefully vet all our service professionals and provide 100% satisfaction guarantee on all services.</p>
            <p>From plumbing and electrical work to cleaning and repairs, FixMate is your one-stop solution for all home service needs.</p>
            <h3 style="margin-top: 1.5rem;">Our Vision</h3>
            <p>To become the most trusted home service platform in India, empowering local service professionals and delighting customers with quality service.</p>
        </div>
        <div class="about-image">
            <img src="https://placehold.co/500x400/0E5A9C/FFFFFF?text=About+FixMate" alt="About FixMate">
        </div>
    </div>
    <div class="stats-container">
        <div class="stat-box"><h2>100K+</h2><p>Happy Customers</p></div>
        <div class="stat-box"><h2>500+</h2><p>Trusted Professionals</p></div>
        <div class="stat-box"><h2>50+</h2><p>Cities Covered</p></div>
        <div class="stat-box"><h2>98%</h2><p>Satisfaction Rate</p></div>
    </div>
</section>

<!-- ==================== CONTACT PAGE ==================== -->
<?php elseif ($page == 'contact'): ?>
<section class="contact-page">
    <div class="title-container"><h2 class="section-title">Contact Us</h2></div>
    <div class="contact-container">
        <div class="contact-info">
            <h3>Get In Touch</h3>
            <div class="info-item"><i class="fas fa-map-marker-alt"></i><div><strong>Address</strong><br>123 Service Road, Andheri East,<br>Mumbai - 400069, Maharashtra</div></div>
            <div class="info-item"><i class="fas fa-phone"></i><div><strong>Phone</strong><br>+91 12345 67890<br>+91 98765 43210</div></div>
            <div class="info-item"><i class="fas fa-envelope"></i><div><strong>Email</strong><br>hello@fixmate.com<br>support@fixmate.com</div></div>
            <div class="info-item"><i class="fas fa-clock"></i><div><strong>Working Hours</strong><br>24/7 Customer Support<br>Service available 365 days</div></div>
        </div>
        <div class="contact-form">
            <h3>Send Us a Message</h3>
            <form id="contactForm">
                <input type="text" id="contactName" placeholder="Your Name" required>
                <input type="email" id="contactEmail" placeholder="Your Email" required>
                <input type="text" id="contactSubject" placeholder="Subject">
                <textarea id="contactMessage" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>

<!-- ==================== DASHBOARD PAGE ==================== -->
<?php elseif ($page == 'dashboard'): ?>
<section class="dashboard-page">
    <div class="dashboard-hero">
        <h2><i class="fas fa-tachometer-alt"></i> Welcome, <?php echo htmlspecialchars($currentUser); ?>!</h2>
        <p>At your Plumber Home, we are here to help you with all your plumbing needs.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card"><i class="fas fa-wrench"></i><h3>Plumbed</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-broom"></i><h3>Cleaned</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-calendar-check"></i><h3>Scheduled</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-check-circle"></i><h3>Completed</h3><p>Status</p></div>
    </div>
    
    <div class="profile-card">
        <h3><i class="fas fa-user"></i> Profile</h3>
        <p><strong><?php echo htmlspecialchars($currentUser); ?></strong></p>
        <p><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        <p><?php echo htmlspecialchars($_SESSION['user_phone']); ?></p>
    </div>
    
    <div class="bookings-table">
        <h3><i class="fas fa-calendar-alt"></i> My Bookings</h3>
        <table>
            <thead>
                <tr><th>Service</th><th>Date</th><th>Time</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php
                // Fetch bookings from database
                if ($db_connected && $isLoggedIn) {
                    try {
                        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date DESC");
                        $stmt->execute([$_SESSION['user_id']]);
                        $db_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($db_bookings as $booking) {
                            $statusClass = $booking['status'] == 'Confirmed' ? '' : 'status-pending';
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($booking['service_type']) . "</td>";
                            echo "<td>" . htmlspecialchars($booking['booking_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($booking['time_slot']) . "</td>";
                            echo "<td>₹" . htmlspecialchars($booking['price']) . "</td>";
                            echo "<td><span class='status-badge {$statusClass}'>{$booking['status']}</span></td>";
                            echo "</tr>";
                        }
                    } catch(PDOException $e) {}
                }
                
                // Fallback sample bookings
                if (!isset($db_bookings) || count($db_bookings) == 0) {
                    $defaultBookings = [
                        ['service' => 'Plumbing', 'date' => '25 May, 2024', 'time' => '10:00 AM', 'amount' => '₹99', 'status' => 'Completed'],
                        ['service' => 'Cleaning', 'date' => '27 May, 2024', 'time' => '12:00 PM', 'amount' => '₹100', 'status' => 'Completed']
                    ];
                    foreach ($defaultBookings as $booking) {
                        echo "<tr>";
                        echo "<td>{$booking['service']}</td>";
                        echo "<td>{$booking['date']}</td>";
                        echo "<td>{$booking['time']}</td>";
                        echo "<td>{$booking['amount']}</td>";
                        echo "<td><span class='status-badge'>{$booking['status']}</span></td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<!-- Footer (only show if logged in) -->
<?php if ($isLoggedIn && $page != 'login' && $page != 'register'): ?>
<footer>
    <div class="footer-content">
        <div class="footer-col">
            <h4>FixMate</h4>
            <p>Complete home services<br>On-demand professionals</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="?page=home">Home</a>
            <a href="?page=services">Services</a>
            <a href="?page=about">About</a>
            <a href="?page=contact">Contact</a>
            <a href="?page=dashboard">Dashboard</a>
            <a href="?page=payment">Payment</a>
        </div>
        <div class="footer-col">
            <h4>Our Services</h4>
            <p>Plumbing</p>
            <p>Electrician</p>
            <p>Cleaning</p>
            <p>AC Repair</p>
            <p>Painting</p>
            <p>Carpenter</p>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <p><i class="fas fa-phone"></i> +91 12345 67890</p>
            <p><i class="fas fa-envelope"></i> hello@fixmate.com</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
    <div class="copyright">
        &copy; 2025 FixMate — All rights reserved.
    </div>
</footer>
<?php endif; ?>

<!-- Booking Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h2><i class="fas fa-calendar-check"></i> Book a Service</h2>
        <form id="bookingForm">
            <label>Full Name *</label>
            <input type="text" id="fullName" placeholder="Enter your full name" required>
            
            <label>Phone Number *</label>
            <input type="tel" id="phone" placeholder="01234567890" required>
            
            <label>Email *</label>
            <input type="email" id="email" placeholder="you@example.com" required>
            
            <label>Service Type *</label>
            <select id="serviceType" required>
                <option>Plumbing</option>
                <option>Electrician</option>
                <option>Cleaning</option>
                <option>AC Repair</option>
                <option>Painting</option>
                <option>Carpenter</option>
                <option>Appliance Repair</option>
                <option>Waterproofing</option>
            </select>
            
            <label>Preferred Date *</label>
            <input type="date" id="bookingDate" required>
            
            <label>Time Slot *</label>
            <select id="timeSlot" required>
                <option>09:00 AM - 10:00 AM</option>
                <option>10:00 AM - 11:00 AM</option>
                <option>11:00 AM - 12:00 PM</option>
                <option>02:00 PM - 03:00 PM</option>
                <option>03:00 PM - 04:00 PM</option>
                <option>04:00 PM - 05:00 PM</option>
            </select>
            
            <label>Service Address *</label>
            <input type="text" id="address" placeholder="Your complete address" required>
            
            <input type="hidden" id="servicePrice" value="0">
            
            <button type="submit" style="background: var(--primary); color: white; width:100%; padding: 0.8rem; border: none; border-radius: 50px; font-weight: bold; margin-top: 1rem; cursor: pointer;">
                <i class="fas fa-arrow-right"></i> Proceed to Payment
            </button>
        </form>
    </div>
</div>

<script>
    const toast = document.getElementById('toast');
    
    function showToast(message) {
        toast.textContent = message;
        toast.style.display = 'block';
        setTimeout(() => toast.style.display = 'none', 3000);
    }
    
    async function postJSON(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(data)
        });
        return response.json();
    }
    
    // Service prices mapping
    const servicePrices = {
        'Plumbing': 99,
        'Electrician': 100,
        'Cleaning': 100,
        'AC Repair': 100,
        'Painting': 200,
        'Carpenter': 300,
        'Appliance Repair': 150,
        'Waterproofing': 500
    };
    
    // LOGIN FORM
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const errorDiv = document.getElementById('loginError');
            
            const result = await postJSON('', { action: 'login', email, password });
            if (result.success) {
                showToast(result.message);
                setTimeout(() => { window.location.href = '?page=home'; }, 1000);
            } else {
                errorDiv.textContent = result.message;
                errorDiv.style.display = 'block';
            }
        });
    }
    
    // REGISTER FORM
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const full_name = document.getElementById('regFullName').value;
            const email = document.getElementById('regEmail').value;
            const phone = document.getElementById('regPhone').value;
            const password = document.getElementById('regPassword').value;
            const confirm_password = document.getElementById('regConfirmPassword').value;
            const errorDiv = document.getElementById('regError');
            const successDiv = document.getElementById('regSuccess');
            
            errorDiv.style.display = 'none';
            successDiv.style.display = 'none';
            
            const result = await postJSON('', { action: 'register', full_name, email, phone, password, confirm_password });
            if (result.success) {
                successDiv.textContent = result.message;
                successDiv.style.display = 'block';
                setTimeout(() => { window.location.href = '?page=home'; }, 1500);
            } else {
                errorDiv.textContent = result.message;
                errorDiv.style.display = 'block';
            }
        });
    }
    
    // Booking Modal
    const bookingModal = document.getElementById('bookingModal');
    const bookingForm = document.getElementById('bookingForm');
    
    function openBookingModal(service = null, price = null) {
        if (service) {
            const serviceSelect = document.getElementById('serviceType');
            if (serviceSelect) serviceSelect.value = service;
            if (price) document.getElementById('servicePrice').value = price;
        }
        bookingModal.style.display = 'flex';
    }
    
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', () => bookingModal.style.display = 'none');
    });
    
    window.addEventListener('click', (e) => {
        if (e.target === bookingModal) bookingModal.style.display = 'none';
    });
    
    // Book Now buttons
    document.querySelectorAll('.service-book').forEach(btn => {
        btn.addEventListener('click', () => {
            const service = btn.dataset.service;
            const price = btn.dataset.price;
            openBookingModal(service, price);
        });
    });
    
    const bookHeroBtn = document.getElementById('bookHeroBtn');
    if (bookHeroBtn) {
        bookHeroBtn.addEventListener('click', () => openBookingModal());
    }
    
    // Update price when service type changes
    const serviceTypeSelect = document.getElementById('serviceType');
    const servicePriceInput = document.getElementById('servicePrice');
    if (serviceTypeSelect) {
        serviceTypeSelect.addEventListener('change', () => {
            const price = servicePrices[serviceTypeSelect.value] || 0;
            servicePriceInput.value = price;
        });
    }
    
    // Booking form submission
    if (bookingForm) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const price = servicePriceInput ? servicePriceInput.value : servicePrices[document.getElementById('serviceType').value];
            const bookingData = {
                action: 'book_service',
                full_name: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                service_type: document.getElementById('serviceType').value,
                booking_date: document.getElementById('bookingDate').value,
                time_slot: document.getElementById('timeSlot').value,
                address: document.getElementById('address').value,
                price: price
            };
            
            if (!bookingData.full_name || !bookingData.phone || !bookingData.email || !bookingData.booking_date || !bookingData.address) {
                alert('Please fill all required fields');
                return;
            }
            
            const result = await postJSON('', bookingData);
            if (result.success && result.redirect) {
                window.location.href = result.redirect;
            } else if (result.redirect) {
                window.location.href = result.redirect;
            }
        });
    }
    
    // Payment page logic
    if (document.querySelector('.payment-page')) {
        <?php if (isset($_SESSION['temp_booking'])): ?>
        document.getElementById('summaryService').innerText = '<?php echo addslashes($_SESSION['temp_booking']['service_type']); ?>';
        document.getElementById('summaryDate').innerText = '<?php echo $_SESSION['temp_booking']['booking_date']; ?>';
        document.getElementById('summaryTime').innerText = '<?php echo $_SESSION['temp_booking']['time_slot']; ?>';
        const price = <?php echo $_SESSION['temp_booking']['price']; ?>;
        document.getElementById('summarySubtotal').innerText = '₹' + price;
        document.getElementById('summaryGST').innerText = '₹' + (price * 0.18).toFixed(2);
        document.getElementById('summaryTotal').innerText = '₹' + (price * 1.18).toFixed(2);
        <?php endif; ?>
        
        // Payment method switching
        const methodBtns = document.querySelectorAll('.method-btn');
        const cardSection = document.getElementById('cardSection');
        const upiSection = document.getElementById('upiSection');
        const netbankingSection = document.getElementById('netbankingSection');
        
        methodBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                methodBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const method = btn.dataset.method;
                cardSection.style.display = 'none';
                upiSection.style.display = 'none';
                netbankingSection.style.display = 'none';
                if (method === 'card') cardSection.style.display = 'block';
                else if (method === 'upi') upiSection.style.display = 'block';
                else if (method === 'netbanking') netbankingSection.style.display = 'block';
            });
        });
        
        // Format card number
        const cardNumber = document.getElementById('cardNumber');
        if (cardNumber) {
            cardNumber.addEventListener('input', (e) => {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
                e.target.value = value.slice(0, 19);
            });
        }
        
        // Payment form submission
        const paymentForm = document.getElementById('paymentForm');
        if (paymentForm) {
            paymentForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const result = await postJSON('', { action: 'process_payment' });
                if (result.success) {
                    showToast(result.message);
                    setTimeout(() => {
                        window.location.href = '?page=dashboard';
                    }, 2000);
                } else {
                    alert('Payment failed. Please try again.');
                }
            });
        }
    }
    
    // Contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const result = await postJSON('', {
                action: 'contact_message',
                name: document.getElementById('contactName').value,
                email: document.getElementById('contactEmail').value,
                subject: document.getElementById('contactSubject').value,
                message: document.getElementById('contactMessage').value
            });
            if (result.success) {
                showToast(result.message);
                contactForm.reset();
            }
        });
    }
    
    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
            const result = await postJSON('', { action: 'logout' });
            if (result.success) window.location.href = '?page=login';
        });
    }
    
    // Set min date
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('bookingDate');
    if (dateInput) dateInput.min = today;
</script>
</body>
</html>
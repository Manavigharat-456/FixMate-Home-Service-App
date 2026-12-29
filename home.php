<?php
// FixMate - Homepage (index.php)
// Session start for potential user login simulation
session_start();

// FORCE USER TO BE LOGGED IN BY DEFAULT (as requested - Login nahi chahiye, directly Logout de do)
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    // Auto login with default user
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = 'John Doe';
    $_SESSION['user_email'] = 'john@example.com';
    $_SESSION['user_phone'] = '+1 234 567 890';
}

$isLoggedIn = true; // Always logged in
$currentUser = $_SESSION['user_name'] ?? 'John Doe';

// Handle AJAX booking request (for demo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['action']) && $input['action'] === 'book_service') {
        // Simulate saving booking to database
        $booking = [
            'full_name' => $input['full_name'] ?? '',
            'phone' => $input['phone'] ?? '',
            'email' => $input['email'] ?? '',
            'service_type' => $input['service_type'] ?? '',
            'booking_date' => $input['booking_date'] ?? '',
            'time_slot' => $input['time_slot'] ?? '',
            'address' => $input['address'] ?? '',
            'special_requests' => $input['special_requests'] ?? '',
            'booking_time' => date('Y-m-d H:i:s'),
            'status' => 'pending'
        ];
        
        // In a real application, you would save to database here
        if (!isset($_SESSION['bookings'])) {
            $_SESSION['bookings'] = [];
        }
        $_SESSION['bookings'][] = $booking;
        
        echo json_encode(['success' => true, 'message' => 'Booking confirmed! We will contact you shortly.', 'booking' => $booking]);
        exit;
    }
    
    // Handle logout
    if ($input && isset($input['action']) && $input['action'] === 'logout') {
        session_destroy();
        session_start();
        // Auto login again after logout (as requested)
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = 'John Doe';
        $_SESSION['user_email'] = 'john@example.com';
        $_SESSION['user_phone'] = '+1 234 567 890';
        echo json_encode(['success' => true, 'message' => 'Logged out and reset to default']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixMate | Complete Home Services & Repairs</title>
    <!-- Font Awesome 6 (free CDN for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts: Poppins for modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Color variables */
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
            --warning: #ffc107;
            --danger: #dc3545;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text-dark);
            scroll-behavior: smooth;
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
            box-shadow: var(--shadow-sm);
        }

        .logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: var(--accent);
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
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
            font-size: 1rem;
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
            font-weight: 500;
        }

        .logout-btn:hover {
            background: var(--primary);
            color: white;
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

        .hero-content {
            flex: 1;
            min-width: 280px;
        }

        .hero-content h2 {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--primary-dark);
        }

        .hero-content p {
            font-size: 1.1rem;
            color: var(--text-light);
            margin: 1rem 0 2rem;
            max-width: 500px;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--primary-dark);
            border: none;
            padding: 0.9rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            display: inline-block;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 20px rgba(255,186,13,0.3);
        }

        .hero-image {
            flex: 1;
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 2rem;
            box-shadow: var(--shadow-md);
            transition: transform 0.3s ease;
        }

        .hero-image img:hover {
            transform: scale(1.02);
        }

        /* Services Section */
        .services-section {
            padding: 4rem 5%;
            background: var(--gray-bg);
            text-align: center;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 2rem;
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

        /* Two row grid layout - exactly 4 cards per row */
        .services-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .services-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .service-card {
            background: var(--white);
            padding: 2rem 1rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s;
            text-align: center;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .service-card i {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .service-card p {
            color: var(--text-light);
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
        }

        .book-now-btn {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .book-now-btn:hover {
            background: var(--primary);
            color: white;
        }

        /* Responsive for tablets and mobile */
        @media (max-width: 1024px) {
            .services-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .services-row {
                grid-template-columns: 1fr;
            }
        }

        /* Why Choose Us */
        .why-choose {
            padding: 3rem 5%;
            background: var(--white);
            text-align: center;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature-item {
            max-width: 220px;
            background: var(--light-bg);
            padding: 1.5rem;
            border-radius: 1rem;
            transition: transform 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-5px);
        }

        .feature-item i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* Customer Reviews */
        .reviews {
            background: var(--gray-bg);
            padding: 4rem 5%;
        }

        .review-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
        }

        .review-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            max-width: 320px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.3s;
        }

        .review-card:hover {
            transform: translateY(-5px);
        }

        .review-card i.fa-quote-left {
            color: var(--accent);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            opacity: 0.7;
        }

        .stars {
            color: var(--accent);
            margin: 0.5rem 0;
        }

        /* Dashboard Section */
        .dashboard {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 2rem 5%;
            margin-top: 2rem;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .profile-card {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 1rem;
            backdrop-filter: blur(10px);
            margin-bottom: 2rem;
        }

        .bookings-table {
            width: 100%;
            background: white;
            border-radius: 1rem;
            overflow-x: auto;
            color: var(--text-dark);
        }

        .bookings-table table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .bookings-table th, .bookings-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .bookings-table th {
            background: var(--primary);
            color: white;
        }

        .status-badge {
            background: #4CAF50;
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
        }

        .status-pending {
            background: var(--warning);
            color: #333;
        }

        /* Footer */
        footer {
            background: var(--primary-dark);
            color: #eef2f5;
            padding: 3rem 5% 1.5rem;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 2rem;
        }

        .footer-col h4 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }

        .footer-col p, .footer-col a {
            color: #d1e0eb;
            text-decoration: none;
            line-height: 1.6;
        }

        .social-links a {
            margin-right: 1rem;
            font-size: 1.4rem;
            color: white;
            transition: 0.2s;
        }

        .social-links a:hover {
            color: var(--accent);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 2rem;
            font-size: 0.8rem;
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
            animation: fadeInUp 0.3s;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .modal-content input, .modal-content select, .modal-content textarea {
            width: 100%;
            padding: 0.7rem;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-top: 0.3rem;
            margin-bottom: 1rem;
        }

        .modal-content label {
            font-weight: 500;
            display: block;
            margin-top: 0.5rem;
        }

        .close-modal {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 1.6rem;
            cursor: pointer;
            color: #999;
        }

        .close-modal:hover {
            color: #333;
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
            font-weight: 500;
            z-index: 2000;
            display: none;
            white-space: nowrap;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
            .hero-content h2 {
                font-size: 2rem;
            }
            .toast-msg {
                white-space: normal;
                text-align: center;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div id="toast" class="toast-msg"></div>

<!-- Navbar with Logo - Only Logout button, no Login -->
<nav class="navbar">
    <div class="logo">
        <div class="logo-img">
            <i class="fas fa-tools"></i>
        </div>
        <h1>Fix<span>Mate</span></h1>
    </div>
    <ul class="nav-links">
        <li><a href="#" class="active">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
        <li class="user-greeting">
            <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($currentUser); ?></span>
            <button class="logout-btn" id="logoutBtn">Logout</button>
        </li>
    </ul>
</nav>

<!-- Hero Section with Image -->
<section class="hero">
    <div class="hero-content">
        <h2>Complete Home <span style="color:#FFBA0D;">Services & Repairs</span></h2>
        <p>Book trusted home service professionals at your doorstep, anytime. From repairs to nursing care, we've got you covered.</p>
        <button class="btn-primary" id="bookHeroBtn">Book a Service</button>
    </div>
    <div class="hero-image">
        <img src="https://placehold.co/600x450/0E5A9C/FFFFFF?text=FixMate+%7C+Your+Home+Service+Partner&font=poppins" alt="FixMate Hero Image - Professional Home Services">
    </div>
</section>

<!-- Services Section - 4 cards in upper row, 4 cards in lower row -->
<section class="services-section" id="services">
    <h2 class="section-title">Our Services</h2>
    <div class="services-grid">
        <!-- Upper Row - 4 Cards -->
        <div class="services-row">
            <!-- General Repair -->
            <div class="service-card">
                <i class="fas fa-wrench"></i>
                <h3>General Repair</h3>
                <p>Home appliance & fixture repairs</p>
                <button class="book-now-btn service-book" data-service="General Repair">Book Now</button>
            </div>
            
            <!-- Electrical Repair -->
            <div class="service-card">
                <i class="fas fa-bolt"></i>
                <h3>Electrical Repair</h3>
                <p>Wiring, fixtures & electrical fixes</p>
                <button class="book-now-btn service-book" data-service="Electrical Repair">Book Now</button>
            </div>
            
            <!-- Cleaning Service -->
            <div class="service-card">
                <i class="fas fa-broom"></i>
                <h3>Cleaning Service</h3>
                <p>Deep cleaning & sanitization</p>
                <button class="book-now-btn service-book" data-service="Cleaning">Book Now</button>
            </div>
            
            <!-- Application Repair -->
            <div class="service-card">
                <i class="fas fa-laptop-code"></i>
                <h3>Application Repair</h3>
                <p>Appliance, gadget & device repairs</p>
                <button class="book-now-btn service-book" data-service="Application Repair">Book Now</button>
            </div>
        </div>
        
        <!-- Lower Row - 4 Cards -->
        <div class="services-row">
            <!-- Carpenter -->
            <div class="service-card">
                <i class="fas fa-hammer"></i>
                <h3>Carpenter</h3>
                <p>Furniture repair, installation & woodwork</p>
                <button class="book-now-btn service-book" data-service="Carpenter">Book Now</button>
            </div>
            
            <!-- Moving & Logistics -->
            <div class="service-card">
                <i class="fas fa-truck-moving"></i>
                <h3>Moving & Logistics</h3>
                <p>Safe packing, moving & relocation</p>
                <button class="book-now-btn service-book" data-service="Moving & Logistics">Book Now</button>
            </div>
            
            <!-- Home Nursing -->
            <div class="service-card">
                <i class="fas fa-hospital-user"></i>
                <h3>Home Nursing</h3>
                <p>Professional nursing care at home</p>
                <button class="book-now-btn service-book" data-service="Home Nursing">Book Now</button>
            </div>
            
            <!-- Cook/Chef -->
            <div class="service-card">
                <i class="fas fa-utensils"></i>
                <h3>Cook/Chef</h3>
                <p>Professional chefs for events & daily meals</p>
                <button class="book-now-btn service-book" data-service="Cook/Chef">Book Now</button>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose FixMate -->
<section class="why-choose" id="about">
    <h2 class="section-title">Why Choose FixMate?</h2>
    <div class="features">
        <div class="feature-item"><i class="fas fa-clock"></i><h3>24/7 Support</h3><p>Always available for emergencies</p></div>
        <div class="feature-item"><i class="fas fa-shield-alt"></i><h3>Trusted Pros</h3><p>Background verified experts</p></div>
        <div class="feature-item"><i class="fas fa-tags"></i><h3>Fair Pricing</h3><p>Transparent & affordable rates</p></div>
        <div class="feature-item"><i class="fas fa-calendar-check"></i><h3>Easy Booking</h3><p>Schedule at your convenience</p></div>
        <div class="feature-item"><i class="fas fa-star"></i><h3>Satisfaction Guarantee</h3><p>Quality work, money-back promise</p></div>
    </div>
</section>

<!-- Dashboard Section (Always visible since user is always logged in) -->
<section class="dashboard">
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2><i class="fas fa-tachometer-alt"></i> Welcome, <?php echo htmlspecialchars($currentUser); ?>!</h2>
            <p>At your fingertips today - Your easy appointment management</p>
        </div>
        
        <div class="profile-card">
            <h3><i class="fas fa-user"></i> Profile Information</h3>
            <p><strong><?php echo htmlspecialchars($currentUser); ?></strong></p>
            <p><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'john@example.com'); ?></p>
            <p><?php echo htmlspecialchars($_SESSION['user_phone'] ?? '+1 234 567 890'); ?></p>
        </div>
        
        <div class="bookings-table">
            <h3 style="padding: 1rem; background: var(--primary); color: white; margin: 0;"><i class="fas fa-calendar-alt"></i> My Recent Bookings</h3>
            <table>
                <thead>
                    <tr><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php
                    // Sample bookings for demo
                    $sampleBookings = [
                        ['service' => 'Electrical Repair', 'date' => '25 May, 2024', 'time' => '10:00 AM', 'status' => 'Completed'],
                        ['service' => 'Cleaning Service', 'date' => '27 May, 2024', 'time' => '12:00 PM', 'status' => 'Completed'],
                        ['service' => 'Application Repair', 'date' => '05 June, 2024', 'time' => '02:00 PM', 'status' => 'Upcoming'],
                        ['service' => 'Moving & Logistics', 'date' => '10 June, 2024', 'time' => '09:00 AM', 'status' => 'Upcoming'],
                        ['service' => 'Home Nursing', 'date' => '15 June, 2024', 'time' => '11:00 AM', 'status' => 'Upcoming'],
                        ['service' => 'Cook/Chef', 'date' => '18 June, 2024', 'time' => '06:00 PM', 'status' => 'Upcoming']
                    ];
                    if (isset($_SESSION['bookings']) && count($_SESSION['bookings']) > 0) {
                        foreach (array_reverse($_SESSION['bookings']) as $booking) {
                            $statusClass = $booking['status'] == 'pending' ? 'status-pending' : '';
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($booking['service_type']) . "</td>";
                            echo "<td>" . htmlspecialchars($booking['booking_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($booking['time_slot']) . "</td>";
                            echo "<td><span class='status-badge {$statusClass}'>Pending</span></td>";
                            echo "</tr>";
                        }
                    }
                    foreach ($sampleBookings as $booking) {
                        $statusClass = $booking['status'] == 'Pending' ? 'status-pending' : '';
                        echo "<tr>";
                        echo "<td>{$booking['service']}</td>";
                        echo "<td>{$booking['date']}</td>";
                        echo "<td>{$booking['time']}</td>";
                        echo "<td><span class='status-badge {$statusClass}'>{$booking['status']}</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Customer Reviews -->
<section class="reviews">
    <h2 class="section-title">What Our Customers Say</h2>
    <div class="review-grid">
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"The carpenter fixed my broken wardrobe perfectly! Very professional and punctual."</p><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><h4>- Michael Chen</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Hired a chef for my birthday party. Amazing food and presentation. Will book again!"</p><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><h4>- Priya Sharma</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Moving team was efficient and careful with all my belongings. Stress-free relocation."</p><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div><h4>- David Wilson</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"The home nursing service was compassionate and professional. Highly recommend!"</p><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><h4>- Emily Watson</h4></div>
    </div>
</section>

<!-- Footer -->
<footer id="contact">
    <div class="footer-content">
        <div class="footer-col"><h4>FixMate</h4><p>Complete home services<br>On-demand professionals</p><p><i class="fas fa-map-marker-alt"></i> 123 Service Street, City</p></div>
        <div class="footer-col"><h4>Quick Links</h4><p><a href="#">Home</a></p><p><a href="#services">Services</a></p><p><a href="#about">About</a></p><p><a href="#contact">Contact</a></p></div>
        <div class="footer-col"><h4>Our Services</h4><p>Repairs & Maintenance</p><p>Application Repair</p><p>Home Nursing</p><p>Moving & Logistics</p><p>Personal Chef</p></div>
        <div class="footer-col"><h4>Contact Us</h4><p><i class="fas fa-phone-alt"></i> +1 234 567 890</p><p><i class="fas fa-envelope"></i> hello@fixmate.com</p><p><i class="fas fa-clock"></i> 24/7 Customer Support</p></div>
        <div class="footer-col"><h4>Follow Us</h4><div class="social-links"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin-in"></i></a></div></div>
    </div>
    <div class="copyright">&copy; 2025 FixMate — Your complete home service partner. All rights reserved.</div>
</footer>

<!-- Booking Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h2><i class="fas fa-calendar-check"></i> Book a Service</h2>
        <form id="bookingForm">
            <label>Full Name *</label>
            <input type="text" id="fullName" placeholder="Enter your full name" required>
            
            <label>Phone Number *</label>
            <input type="tel" id="phone" placeholder="+1 234 567 890" required>
            
            <label>Email *</label>
            <input type="email" id="email" placeholder="you@example.com" required>
            
            <label>Service Type *</label>
            <select id="serviceType" required>
                <option value="">Select a service</option>
                <option>General Repair</option>
                <option>Electrical Repair</option>
                <option>Cleaning Service</option>
                <option>Application Repair</option>
                <option>Carpenter</option>
                <option>Moving & Logistics</option>
                <option>Home Nursing</option>
                <option>Cook/Chef</option>
            </select>
            
            <label>Preferred Date *</label>
            <input type="date" id="bookingDate" required>
            
            <label>Preferred Time Slot *</label>
            <select id="timeSlot" required>
                <option>09:00 AM - 10:00 AM</option>
                <option>10:00 AM - 11:00 AM</option>
                <option>11:00 AM - 12:00 PM</option>
                <option>02:00 PM - 03:00 PM</option>
                <option>03:00 PM - 04:00 PM</option>
                <option>04:00 PM - 05:00 PM</option>
                <option>06:00 PM - 07:00 PM</option>
            </select>
            
            <label>Service Address *</label>
            <input type="text" id="address" placeholder="Your complete address" required>
            
            <label>Special Requests (Optional)</label>
            <textarea id="specialRequests" rows="3" placeholder="Any specific instructions or requirements..."></textarea>
            
            <button type="submit" style="background: var(--primary); color: white; width:100%; padding: 0.8rem; border: none; border-radius: 50px; font-weight: bold; margin-top: 1rem; cursor: pointer; font-size: 1rem;">
                <i class="fas fa-check-circle"></i> Confirm Booking
            </button>
        </form>
        <p style="font-size:0.7rem; margin-top:1rem; text-align:center; color:#888;">We'll contact you within 30 minutes to confirm your booking</p>
    </div>
</div>

<script>
    // Helper to show toast
    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.style.display = 'block';
        setTimeout(() => toast.style.display = 'none', 3000);
    }
    
    // AJAX helper
    async function postJSON(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(data)
        });
        return response.json();
    }
    
    // Booking modal logic
    const bookingModal = document.getElementById('bookingModal');
    const bookingForm = document.getElementById('bookingForm');
    
    function openBookingModal(service = null) {
        if (service) {
            const serviceSelect = document.getElementById('serviceType');
            if (serviceSelect) serviceSelect.value = service;
        }
        bookingModal.style.display = 'flex';
    }
    
    // Close modal functionality
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', () => {
            bookingModal.style.display = 'none';
        });
    });
    
    window.addEventListener('click', (e) => {
        if (e.target === bookingModal) bookingModal.style.display = 'none';
    });
    
    // Open booking modal from various buttons
    document.getElementById('bookHeroBtn').addEventListener('click', () => openBookingModal());
    document.querySelectorAll('.service-book').forEach(btn => {
        btn.addEventListener('click', () => openBookingModal(btn.dataset.service));
    });
    
    // Handle booking form submission
    bookingForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const bookingData = {
            action: 'book_service',
            full_name: document.getElementById('fullName').value,
            phone: document.getElementById('phone').value,
            email: document.getElementById('email').value,
            service_type: document.getElementById('serviceType').value,
            booking_date: document.getElementById('bookingDate').value,
            time_slot: document.getElementById('timeSlot').value,
            address: document.getElementById('address').value,
            special_requests: document.getElementById('specialRequests').value
        };
        
        if (!bookingData.full_name || !bookingData.phone || !bookingData.email || !bookingData.booking_date || !bookingData.address || !bookingData.service_type) {
            alert('Please fill all required fields');
            return;
        }
        
        const result = await postJSON('', bookingData);
        if (result.success) {
            showToast(result.message);
            bookingModal.style.display = 'none';
            bookingForm.reset();
            document.getElementById('bookingDate').value = '';
            setTimeout(() => location.reload(), 1500);
        } else {
            alert('Booking failed. Please try again.');
        }
    });
    
    // Logout functionality - just reset and reload
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
            const result = await postJSON('', { action: 'logout' });
            if (result.success) {
                showToast('Logged out, refreshing...');
                setTimeout(() => location.reload(), 1000);
            }
        });
    }
    
    // Set minimum date for booking to today
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('bookingDate');
    if (dateInput) dateInput.min = today;
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== "#" && href !== "") {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
</script>
</body>
</html>
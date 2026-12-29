<?php
// services.php - Services Page
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = 'John Doe';
    $_SESSION['user_email'] = 'peter.john@email.com';
    $_SESSION['user_phone'] = '01234567890';
}

// Handle AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['action']) && $input['action'] === 'book_service') {
        $booking = [
            'full_name' => $input['full_name'] ?? '',
            'phone' => $input['phone'] ?? '',
            'email' => $input['email'] ?? '',
            'service_type' => $input['service_type'] ?? '',
            'booking_date' => $input['booking_date'] ?? '',
            'time_slot' => $input['time_slot'] ?? '',
            'address' => $input['address'] ?? '',
            'status' => 'Scheduled'
        ];
        if (!isset($_SESSION['bookings'])) $_SESSION['bookings'] = [];
        $_SESSION['bookings'][] = $booking;
        echo json_encode(['success' => true, 'message' => 'Booking confirmed!']);
        exit;
    }
    
    if ($input && isset($input['action']) && $input['action'] === 'logout') {
        session_destroy();
        session_start();
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = 'John Doe';
        echo json_encode(['success' => true]);
        exit;
    }
}

include 'header.php';
?>

<style>
    .services-page { padding: 4rem 5%; background: var(--gray-bg); }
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
</style>

<section class="services-page">
    <div class="title-container"><h2 class="section-title">All Our Services</h2></div>
    <div class="services-grid">
        <div class="service-card"><i class="fas fa-wrench"></i><h3>Plumbing Service</h3><p>Some timeless essentials</p><p class="price">Starting at ₹99</p><button class="book-now-btn service-book" data-service="Plumbing">Book Now</button></div>
        <div class="service-card"><i class="fas fa-bolt"></i><h3>Electrician Service</h3><p>Always reliable solutions</p><p class="price">Starting at ₹100</p><button class="book-now-btn service-book" data-service="Electrician">Book Now</button></div>
        <div class="service-card"><i class="fas fa-broom"></i><h3>Cleaning Service</h3><p>Simple and effective cleaning</p><p class="price">Starting at ₹100</p><button class="book-now-btn service-book" data-service="Cleaning">Book Now</button></div>
        <div class="service-card"><i class="fas fa-snowflake"></i><h3>AC Repair Service</h3><p>Affordable maintenance</p><p class="price">Starting at ₹100</p><button class="book-now-btn service-book" data-service="AC Repair">Book Now</button></div>
        <div class="service-card"><i class="fas fa-paint-roller"></i><h3>Painting Service</h3><p>Easy-to-follow instructions</p><p class="price">Starting at ₹200</p><button class="book-now-btn service-book" data-service="Painting">Book Now</button></div>
        <div class="service-card"><i class="fas fa-hammer"></i><h3>Carpenter Service</h3><p>Professional advice</p><p class="price">Starting at ₹300</p><button class="book-now-btn service-book" data-service="Carpenter">Book Now</button></div>
        <div class="service-card"><i class="fas fa-tools"></i><h3>Appliance Repair</h3><p>All home appliance repairs</p><p class="price">Starting at ₹150</p><button class="book-now-btn service-book" data-service="Appliance Repair">Book Now</button></div>
        <div class="service-card"><i class="fas fa-water"></i><h3>Waterproofing</h3><p>Leakage & waterproofing solutions</p><p class="price">Starting at ₹500</p><button class="book-now-btn service-book" data-service="Waterproofing">Book Now</button></div>
    </div>
</section>

<script>
    document.querySelectorAll('.service-book').forEach(btn => {
        btn.addEventListener('click', () => openBookingModal(btn.dataset.service));
    });
</script>

<?php include 'footer.php'; ?>
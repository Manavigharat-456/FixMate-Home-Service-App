<?php
// about.php - About Page
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = 'John Doe';
}

// Handle AJAX logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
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
    
    .reviews-section { background: var(--gray-bg); padding: 4rem 5%; }
    .review-grid { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; max-width: 1200px; margin: 0 auto; }
    .review-card { background: white; padding: 1.5rem; border-radius: 1rem; max-width: 320px; box-shadow: var(--shadow-sm); }
    .stars { color: var(--accent); margin: 0.5rem 0; }
</style>

<section class="about-page">
    <div class="title-container"><h2 class="section-title">About FixMate</h2></div>
    <div class="about-container">
        <div class="about-content">
            <h3>Your Trusted Home Service Partner</h3>
            <p>FixMate is India's leading home service provider, connecting customers with trusted professionals for all their home service needs. Founded in 2020, we've served over 100,000 happy customers across the country.</p>
            <p>Our mission is to make home services reliable, affordable, and accessible to everyone. We carefully vet all our service professionals and provide 100% satisfaction guarantee on all services.</p>
            <p>From plumbing and electrical work to cleaning and repairs, FixMate is your one-stop solution for all home service needs. Book with confidence and experience the FixMate difference.</p>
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

<section class="reviews-section">
    <div class="title-container"><h2 class="section-title">What Our Customers Say</h2></div>
    <div class="review-grid">
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"FixMate has been a lifesaver! Quick service and fair pricing."</p><div class="stars">★★★★★</div><h4>- Neha Gupta</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Very professional team. Highly recommend for home repairs."</p><div class="stars">★★★★★</div><h4>- Vikram Malhotra</h4></div>
        <div class="review-card"><i class="fas fa-quote-left"></i><p>"Great platform for finding trusted service professionals."</p><div class="stars">★★★★☆</div><h4>- Sneha Reddy</h4></div>
    </div>
</section>

<?php include 'footer.php'; ?>
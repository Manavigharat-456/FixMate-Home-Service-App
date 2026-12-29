<?php
// contact.php - Contact Page
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = 'John Doe';
}

// Handle AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['action']) && $input['action'] === 'contact_message') {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully! We will get back to you soon.']);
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
        border: 1px solid #ddd; border-radius: 0.5rem;
    }
    .contact-form button {
        background: var(--primary); color: white; border: none;
        padding: 0.8rem 2rem; border-radius: 0.5rem;
        cursor: pointer; transition: 0.3s;
    }
    .contact-form button:hover { background: var(--primary-dark); }
    .map-container { margin-top: 3rem; border-radius: 1rem; overflow: hidden; }
</style>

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
    <div class="map-container">
        <img src="https://placehold.co/1200x300/0E5A9C/FFFFFF?text=Map+Location+-+123+Service+Road,+Mumbai" style="width:100%; border-radius:1rem;" alt="Map Location">
    </div>
</section>

<script>
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const result = await postJSON('', {
                action: 'contact_message',
                name: document.getElementById('contactName').value,
                email: document.getElementById('contactEmail').value,
                message: document.getElementById('contactMessage').value
            });
            if (result.success) {
                showToast(result.message);
                contactForm.reset();
            }
        });
    }
</script>

<?php include 'footer.php'; ?>
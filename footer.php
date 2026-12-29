<?php
// footer.php - Common footer for all pages
?>
<footer>
    <div class="footer-content">
        <div class="footer-col">
            <h4>FixMate</h4>
            <p>Complete home services<br>On-demand professionals</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="dashboard.php">Dashboard</a>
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
            
            <button type="submit" style="background: var(--primary); color: white; width:100%; padding: 0.8rem; border: none; border-radius: 50px; font-weight: bold; margin-top: 1rem; cursor: pointer;">
                <i class="fas fa-check-circle"></i> Confirm Booking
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
    
    // Booking Modal
    const bookingModal = document.getElementById('bookingModal');
    const bookingForm = document.getElementById('bookingForm');
    
    function openBookingModal(service = null) {
        if (service) {
            const serviceSelect = document.getElementById('serviceType');
            if (serviceSelect) serviceSelect.value = service;
        }
        bookingModal.style.display = 'flex';
    }
    
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', () => bookingModal.style.display = 'none');
    });
    
    window.addEventListener('click', (e) => {
        if (e.target === bookingModal) bookingModal.style.display = 'none';
    });
    
    document.querySelectorAll('.book-now-btn').forEach(btn => {
        btn.addEventListener('click', () => openBookingModal(btn.dataset.service));
    });
    
    if (bookingForm) {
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
                address: document.getElementById('address').value
            };
            
            if (!bookingData.full_name || !bookingData.phone || !bookingData.email || !bookingData.booking_date || !bookingData.address) {
                alert('Please fill all required fields');
                return;
            }
            
            const result = await postJSON('', bookingData);
            if (result.success) {
                showToast(result.message);
                bookingModal.style.display = 'none';
                bookingForm.reset();
                document.getElementById('bookingDate').value = '';
            }
        });
    }
    
    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
            const result = await postJSON('', { action: 'logout' });
            if (result.success) location.reload();
        });
    }
    
    // Set min date
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('bookingDate');
    if (dateInput) dateInput.min = today;
</script>
</body>
</html>
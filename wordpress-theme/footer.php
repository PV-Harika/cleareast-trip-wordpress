</main><!-- #main -->

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-content">
            <!-- Company Info -->
            <div class="footer-section">
                <h3 class="footer-title">ClearEast Trip</h3>
                <p class="footer-description">
                    Discover the hidden gems of Eastern India and beyond. We specialize in creating authentic, 
                    personalized travel experiences that connect you with local culture and breathtaking landscapes.
                </p>
                <div class="social-links">
                    <a href="https://www.facebook.com/cleareasttrip" target="_blank" rel="noopener" aria-label="Facebook">
                        <span class="social-icon">📘</span>
                    </a>
                    <a href="https://www.instagram.com/cleareasttrip" target="_blank" rel="noopener" aria-label="Instagram">
                        <span class="social-icon">📷</span>
                    </a>
                    <a href="https://www.youtube.com/cleareasttrip" target="_blank" rel="noopener" aria-label="YouTube">
                        <span class="social-icon">📺</span>
                    </a>
                    <a href="https://wa.me/919876543210" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <span class="social-icon">💬</span>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/')); ?>">Destinations</a></li>
                    <li><a href="<?php echo esc_url(home_url('/trip-tiers/')); ?>">Trip Tiers</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Travel Blog</a></li>
                    <li><a href="<?php echo esc_url(home_url('/testimonials/')); ?>">Testimonials</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
                </ul>
            </div>
            
            <!-- Popular Destinations -->
            <div class="footer-section">
                <h3 class="footer-title">Popular Destinations</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url(home_url('/destinations/bhutan/')); ?>">Bhutan</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/darjeeling/')); ?>">Darjeeling</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/sikkim/')); ?>">Sikkim</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/dooars/')); ?>">Dooars</a></li>
                    <li><a href="<?php echo esc_url(home_url('/destinations/northeast-india/')); ?>">Northeast India</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="footer-section">
                <h3 class="footer-title">Contact Us</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <div class="contact-details">
                            <span class="contact-label">Phone</span>
                            <span class="contact-value">+91 98765 43210</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📧</span>
                        <div class="contact-details">
                            <span class="contact-label">Email</span>
                            <span class="contact-value">hello@cleareasttrip.com</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div class="contact-details">
                            <span class="contact-label">Address</span>
                            <span class="contact-value">Kolkata, West Bengal, India</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> ClearEast Trip. All rights reserved.</p>
                </div>
                <div class="footer-legal">
                    <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>">Terms of Service</a>
                    <a href="<?php echo esc_url(home_url('/refund-policy/')); ?>">Refund Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
    <span class="back-to-top-icon">↑</span>
</button>

<!-- Newsletter Signup Modal -->
<div class="newsletter-modal" id="newsletterModal">
    <div class="modal-content">
        <button class="modal-close" id="modalClose">&times;</button>
        <div class="modal-body">
            <h3>Get Travel Inspiration</h3>
            <p>Subscribe to our newsletter for exclusive travel tips, destination guides, and special offers.</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
            <p class="form-note">We respect your privacy. Unsubscribe at any time.</p>
        </div>
    </div>
</div>

<?php wp_footer(); ?>

<!-- Performance Monitoring -->
<script>
// Performance monitoring
window.addEventListener('load', function() {
    // Hide loading screen
    const loadingScreen = document.getElementById('loadingScreen');
    if (loadingScreen) {
        loadingScreen.classList.add('fade-out');
        setTimeout(() => {
            loadingScreen.style.display = 'none';
        }, 500);
    }
    
    // Track page load time
    if ('performance' in window) {
        const perfData = performance.getEntriesByType('navigation')[0];
        const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
        console.log('Page load time:', loadTime + 'ms');
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', function() {
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    animateElements.forEach(el => observer.observe(el));
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.getElementById('siteHeader');
    if (window.scrollY > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Back to top button
const backToTopBtn = document.getElementById('backToTop');
window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
        backToTopBtn.classList.add('visible');
    } else {
        backToTopBtn.classList.remove('visible');
    }
});

backToTopBtn.addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Mobile menu toggle
const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const mobileMenu = document.getElementById('mobileMenu');

mobileMenuToggle.addEventListener('click', function() {
    mobileMenu.classList.toggle('active');
    mobileMenuToggle.classList.toggle('active');
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
    if (!mobileMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
        mobileMenu.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
    }
});

// Newsletter modal
const newsletterModal = document.getElementById('newsletterModal');
const modalClose = document.getElementById('modalClose');

// Show modal after 30 seconds
setTimeout(() => {
    if (!localStorage.getItem('newsletterShown')) {
        newsletterModal.classList.add('active');
        localStorage.setItem('newsletterShown', 'true');
    }
}, 30000);

modalClose.addEventListener('click', function() {
    newsletterModal.classList.remove('active');
});

// Newsletter form submission
const newsletterForm = document.getElementById('newsletterForm');
newsletterForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    
    // Here you would typically send this to your email service
    console.log('Newsletter signup:', email);
    
    // Show success message
    this.innerHTML = '<p class="success-message">Thank you for subscribing!</p>';
    
    // Close modal after 2 seconds
    setTimeout(() => {
        newsletterModal.classList.remove('active');
    }, 2000);
});
</script>

</body>
</html>

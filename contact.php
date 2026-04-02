<?php 
session_start();
include 'config.php';
include 'products.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Glory_5</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="contact.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header (Same as index.php) -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <h2><i class="fas fa-crown"></i> Glory_5</h2>
            </div>
            <nav class="nav">
                <a href="index.php">Home</a>
                <a href="index.php#products">Products</a>
                <a href="#contact">Contact</a>
                <a href="#about">About</a>
            </nav>
            <div class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count">0</span>
            </div>
            <div class="hamburger"><span></span><span></span><span></span></div>
        </div>
    </header>

    <!-- Hero Contact Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="hero-content">
                <h1><i class="fas fa-headset"></i> Get In Touch</h1>
                <p>We're here to help with your cosmic style journey</p>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="contact-info">
                    <h2>Connect With Us</h2>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4>Visit Us</h4>
                            <p>123 Cosmic Street<br>Future City, FC 12345</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4>Call Us</h4>
                            <p>+1 (555) 123-4567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4>Email Us</h4>
                            <p>hello@glory5.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4>Hours</h4>
                            <p>Mon-Sat: 9AM-9PM<br>Sunday: 11AM-6PM</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-container">
                    <form class="contact-form" id="contactForm">
                        <h2>Send Message</h2>
                        <div class="form-group">
                            <input type="text" id="name" placeholder="Your Name" required>
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" placeholder="Your Email" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="form-group">
                            <input type="tel" id="phone" placeholder="Phone (Optional)">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="form-group full">
                            <textarea id="message" placeholder="Your Message" rows="6" required ></textarea>
                            <i class="fas fa-comment"></i>
                        </div>
                        <button type="submit" class="cool-btn submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2 class="section-title">Find Our Store</h2>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.566974628704!2d-73.98731968458946!3d40.74844097932815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a4b48d5e93%3A0x2d2d7b4e92f1e0d4!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sus!4v1630000000000" 
                    width="100%" 
                    height="400" 
                    style="border:0; border-radius: 20px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

   <!-- 🔥 COOL FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Brand Section -->
            <div class="footer-brand">
                <h3><i class="fas fa-crown"></i> Glory_5</h3>
                <p>Premium streetwear for the future. Engineered with cutting-edge design and cosmic vibes.</p>
                <div class="social-links">
                    <a href="#" class="social-btn" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn" title="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="social-btn" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn" title="Discord"><i class="fab fa-discord"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-links">
                <h4>Categories</h4>
                <ul>
                    <li><a href="#">Hoodies</a></li>
                    <li><a href="#">T-Shirts</a></li>
                    <li><a href="#">Pants</a></li>
                    <li><a href="#">Jackets</a></li>
                    <li><a href="#">Shoes</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-newsletter">
                <h4>Stay Cosmic</h4>
                <p>Get latest drops & exclusive offers</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email" class="newsletter-input">
                    <button class="cool-btn newsletter-btn">Subscribe</button>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; 2024 Glory_5. All rights cosmic. Made with <i class="fas fa-heart" style="color: #ff6b9d;"></i> in the future.</p>
                <div class="footer-payments">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-amex"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

    <script>
        // Contact Form Handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                message: document.getElementById('message').value
            };
            
            // Simulate form submission
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                // Reset form
                document.getElementById('contactForm').reset();
                
                // Success message
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Sent!';
                submitBtn.style.background = 'linear-gradient(135deg, #00d4ff, #0099cc)';
                
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    submitBtn.style.background = '';
                }, 2000);
            }, 1500);
        });
    </script>
</body>
</html>
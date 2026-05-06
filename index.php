<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getCurrentUserRole();
    if ($role === 'admin') redirect('/admin/dashboard.php');
    elseif ($role === 'engineer') redirect('/engineer/dashboard.php');
    else redirect('/client/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Land Surveying Services Portal - Professional Surveying Solutions</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/landing.css">
    <link rel="stylesheet" href="assets/css/chatbot.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <div class="brand-icon"><i class="fas fa-map-marked-alt"></i></div>
            <div class="brand-text">
                <span class="brand-name">GeoSurvey</span>
                <span class="brand-tagline">Portal</span>
            </div>
        </div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#engineers">Engineers</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="nav-actions">
            <a href="auth/login.php" class="btn-outline">Sign In</a>
            <a href="auth/register.php" class="btn-primary">Get Started</a>
        </div>
        <button class="nav-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-particles" id="particles"></div>
    </div>
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-certificate"></i>
            <span>PRC Licensed Geodetic Engineers</span>
        </div>
        <h1 class="hero-title">
            Precision Land Surveying
            <span class="gradient-text">Made Simple</span>
        </h1>
        <p class="hero-subtitle">
            Connect with certified geodetic engineers, book appointments seamlessly, 
            and track your survey projects in real-time — all in one professional platform.
        </p>
        <div class="hero-actions">
            <a href="auth/register.php" class="btn-hero-primary">
                <i class="fas fa-rocket"></i>
                Start Your Project
            </a>
            <a href="#services" class="btn-hero-secondary">
                <i class="fas fa-play-circle"></i>
                Explore Services
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number" data-target="500">0</span><span>+</span>
                <span class="stat-label">Projects Done</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number" data-target="50">0</span><span>+</span>
                <span class="stat-label">Engineers</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number" data-target="98">0</span><span>%</span>
                <span class="stat-label">Satisfaction</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number" data-target="10">0</span><span>+</span>
                <span class="stat-label">Years Experience</span>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <a href="#services"><i class="fas fa-chevron-down"></i></a>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Our Services</span>
            <h2>Comprehensive Surveying Solutions</h2>
            <p>From boundary determination to geodetic surveys, we cover all your land surveying needs with precision and expertise.</p>
        </div>
        <div class="services-grid">
            <div class="service-card" data-aos="fade-up">
                <div class="service-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <i class="fas fa-border-all"></i>
                </div>
                <h3>Boundary Survey</h3>
                <p>Precise determination of property boundaries and corners for legal documentation and title transfer.</p>
                <div class="service-price">Starting at <strong>₱5,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                <div class="service-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <i class="fas fa-mountain"></i>
                </div>
                <h3>Topographic Survey</h3>
                <p>Detailed mapping of terrain features, elevations, and contours for development planning.</p>
                <div class="service-price">Starting at <strong>₱8,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <div class="service-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Construction Layout</h3>
                <p>Accurate staking of building positions, grades, and alignments for construction projects.</p>
                <div class="service-price">Starting at <strong>₱6,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                <div class="service-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                    <i class="fas fa-th-large"></i>
                </div>
                <h3>Subdivision Survey</h3>
                <p>Professional division of land into smaller parcels for residential and commercial development.</p>
                <div class="service-price">Starting at <strong>₱15,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                <div class="service-icon" style="background: linear-gradient(135deg, #fa709a, #fee140);">
                    <i class="fas fa-globe"></i>
                </div>
                <h3>Geodetic Survey</h3>
                <p>Large-scale precise measurements using GPS and advanced geodetic instruments.</p>
                <div class="service-price">Starting at <strong>₱25,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="500">
                <div class="service-icon" style="background: linear-gradient(135deg, #a18cd1, #fbc2eb);">
                    <i class="fas fa-water"></i>
                </div>
                <h3>Hydrographic Survey</h3>
                <p>Specialized mapping of underwater terrain and water bodies for marine projects.</p>
                <div class="service-price">Starting at <strong>₱20,000</strong></div>
                <a href="auth/register.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="how-it-works">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Process</span>
            <h2>How It Works</h2>
            <p>Get your survey done in 4 simple steps</p>
        </div>
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-number">01</div>
                <div class="step-icon"><i class="fas fa-user-plus"></i></div>
                <h3>Create Account</h3>
                <p>Register as a client and complete your profile to get started.</p>
            </div>
            <div class="step-connector"><i class="fas fa-arrow-right"></i></div>
            <div class="step-item">
                <div class="step-number">02</div>
                <div class="step-icon"><i class="fas fa-calendar-check"></i></div>
                <h3>Book Appointment</h3>
                <p>Choose your service, select an engineer, and pick an available date.</p>
            </div>
            <div class="step-connector"><i class="fas fa-arrow-right"></i></div>
            <div class="step-item">
                <div class="step-number">03</div>
                <div class="step-icon"><i class="fas fa-hard-hat"></i></div>
                <h3>Survey Conducted</h3>
                <p>Our licensed engineer visits your site and conducts the survey.</p>
            </div>
            <div class="step-connector"><i class="fas fa-arrow-right"></i></div>
            <div class="step-item">
                <div class="step-number">04</div>
                <div class="step-icon"><i class="fas fa-file-certificate"></i></div>
                <h3>Get Results</h3>
                <p>Receive your official survey documents and digital reports.</p>
            </div>
        </div>
    </div>
</section>

<!-- Engineers Section -->
<section class="engineers-section" id="engineers">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Our Team</span>
            <h2>Meet Our Expert Engineers</h2>
            <p>Licensed geodetic engineers with years of field experience</p>
        </div>
        <div class="engineers-grid">
            <div class="engineer-card">
                <div class="engineer-photo">
                    <img src="assets/images/engineer1.jpg" alt="Engr. Maria Santos" onerror="this.src='assets/images/default_avatar.png'">
                    <div class="availability-badge available">Available</div>
                </div>
                <div class="engineer-info">
                    <h3>Engr. Maria Santos</h3>
                    <p class="specialization">Boundary & Topographic Survey</p>
                    <div class="rating">
                        <div class="stars">★★★★★</div>
                        <span>4.8 (45 reviews)</span>
                    </div>
                    <div class="engineer-meta">
                        <span><i class="fas fa-briefcase"></i> 10 years exp.</span>
                        <span><i class="fas fa-building"></i> GeoTech Inc.</span>
                    </div>
                </div>
                <a href="auth/register.php" class="btn-book">Book Now</a>
            </div>
            <div class="engineer-card">
                <div class="engineer-photo">
                    <img src="assets/images/engineer2.jpg" alt="Engr. Roberto Cruz" onerror="this.src='assets/images/default_avatar.png'">
                    <div class="availability-badge available">Available</div>
                </div>
                <div class="engineer-info">
                    <h3>Engr. Roberto Cruz</h3>
                    <p class="specialization">Geodetic & Route Survey</p>
                    <div class="rating">
                        <div class="stars">★★★★★</div>
                        <span>4.9 (62 reviews)</span>
                    </div>
                    <div class="engineer-meta">
                        <span><i class="fas fa-briefcase"></i> 12 years exp.</span>
                        <span><i class="fas fa-building"></i> PrecisionMap</span>
                    </div>
                </div>
                <a href="auth/register.php" class="btn-book">Book Now</a>
            </div>
            <div class="engineer-card">
                <div class="engineer-photo">
                    <img src="assets/images/engineer4.jpg" alt="Engr. Mark Villanueva" onerror="this.src='assets/images/default_avatar.png'">
                    <div class="availability-badge available">Available</div>
                </div>
                <div class="engineer-info">
                    <h3>Engr. Mark Villanueva</h3>
                    <p class="specialization">Drone & Topographic Survey</p>
                    <div class="rating">
                        <div class="stars">★★★★★</div>
                        <span>4.85 (29 reviews)</span>
                    </div>
                    <div class="engineer-meta">
                        <span><i class="fas fa-briefcase"></i> 6 years exp.</span>
                        <span><i class="fas fa-building"></i> LandMark Co.</span>
                    </div>
                </div>
                <a href="auth/register.php" class="btn-book">Book Now</a>
            </div>
        </div>
        <div class="section-cta">
            <a href="auth/register.php" class="btn-primary-lg">View All Engineers <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Testimonials</span>
            <h2>What Our Clients Say</h2>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <p>"Excellent work! Very professional and accurate. The boundary survey was completed on time and the documentation was perfect for our title transfer."</p>
                <div class="testimonial-author">
                    <img src="assets/images/client1.jpg" alt="Juan dela Cruz" onerror="this.src='assets/images/default_avatar.png'">
                    <div>
                        <strong>Juan dela Cruz</strong>
                        <span>Property Owner, Manila</span>
                    </div>
                    <div class="stars">★★★★★</div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <p>"The topographic survey for our resort development was incredibly detailed. The drone technology they used saved us weeks of work. Highly recommended!"</p>
                <div class="testimonial-author">
                    <img src="assets/images/client2.jpg" alt="Ana Reyes" onerror="this.src='assets/images/default_avatar.png'">
                    <div>
                        <strong>Ana Reyes</strong>
                        <span>Developer, Cebu</span>
                    </div>
                    <div class="stars">★★★★★</div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <p>"The online booking system made everything so easy. I could track the progress in real-time and the engineer kept me updated throughout the project."</p>
                <div class="testimonial-author">
                    <img src="assets/images/client3.jpg" alt="Carlos Mendoza" onerror="this.src='assets/images/default_avatar.png'">
                    <div>
                        <strong>Carlos Mendoza</strong>
                        <span>Contractor, Davao</span>
                    </div>
                    <div class="stars">★★★★★</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Start Your Survey Project?</h2>
            <p>Join hundreds of satisfied clients who trust our platform for their land surveying needs.</p>
            <div class="cta-actions">
                <a href="auth/register.php" class="btn-cta-primary">
                    <i class="fas fa-user-plus"></i> Create Free Account
                </a>
                <a href="auth/login.php" class="btn-cta-secondary">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="nav-brand">
                    <div class="brand-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="brand-text">
                        <span class="brand-name">GeoSurvey</span>
                        <span class="brand-tagline">Portal</span>
                    </div>
                </div>
                <p>Professional land surveying services connecting clients with licensed geodetic engineers across the Philippines.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">Boundary Survey</a></li>
                    <li><a href="#">Topographic Survey</a></li>
                    <li><a href="#">Construction Layout</a></li>
                    <li><a href="#">Subdivision Survey</a></li>
                    <li><a href="#">Geodetic Survey</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Our Engineers</a></li>
                    <li><a href="#">Partner Companies</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>123 Survey St., Makati City, Metro Manila</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+63 2 8123 4567</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@geosurveyportal.ph</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Mon-Sat: 8:00 AM - 5:00 PM</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> Land Surveying Services Portal. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- AI Chatbot -->
<div class="chatbot-container" id="chatbotContainer">
    <div class="chatbot-header" id="chatbotHeader">
        <div class="chatbot-avatar">
            <i class="fas fa-robot"></i>
            <div class="online-dot"></div>
        </div>
        <div class="chatbot-info">
            <span class="chatbot-name">GeoBot AI</span>
            <span class="chatbot-status">Always Online</span>
        </div>
        <button class="chatbot-close" id="chatbotClose"><i class="fas fa-times"></i></button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="chat-message bot-message">
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-bubble">
                <p>Hello! 👋 I'm GeoBot, your AI assistant. How can I help you with your land surveying needs today?</p>
                <span class="message-time">Just now</span>
            </div>
        </div>
        <div class="chat-suggestions">
            <button class="suggestion-btn" onclick="sendSuggestion('What services do you offer?')">Services</button>
            <button class="suggestion-btn" onclick="sendSuggestion('How do I book an appointment?')">Book Appointment</button>
            <button class="suggestion-btn" onclick="sendSuggestion('What are your prices?')">Pricing</button>
        </div>
    </div>
    <div class="chatbot-input">
        <input type="text" id="chatInput" placeholder="Type your message..." autocomplete="off">
        <button id="chatSend"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>
<button class="chatbot-toggle" id="chatbotToggle">
    <i class="fas fa-comments"></i>
    <span class="chat-badge" id="chatBadge" style="display:none;">1</span>
</button>

<script src="assets/js/landing.js"></script>
<script src="assets/js/chatbot.js"></script>
</body>
</html>

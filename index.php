<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieHub - Delicious Food Delivered</title>
    <meta name="description" content="Order delicious food online with FoodieHub. Fast delivery, great taste, amazing prices.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/modern.css">
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="navbar-brand">
                <i class="fas fa-utensils"></i>
                FoodieHub
            </div>
            <div class="navbar-links">
                <a href="#home">Home</a>
                <a href="#menu">Menu</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
                <?php if (isLoggedIn()): ?>
                    <a href="user/dashboard.php">Dashboard</a>
                    <a href="user/profile.php">Profile</a>
                    <a href="cart.php" class="cart-badge">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count" class="cart-count">0</span>
                    </a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
                <button id="theme-toggle" class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
            <button id="mobile-menu-toggle" class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Delicious Food<br>Delivered Fast</h1>
            <p>Experience culinary excellence with our carefully crafted dishes. From traditional favorites to modern twists, we bring restaurant-quality food right to your doorstep.</p>
            <div class="hero-buttons">
                <a href="#menu" class="btn btn-lg">Order Now</a>
                <a href="#about" class="btn btn-lg btn-secondary">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="section">
        <div class="container">
            <div class="search-container">
                <input type="text" id="search-input" class="search-input" placeholder="Search for your favorite dishes...">
                <i class="fas fa-search search-icon"></i>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Categories</h2>
                <p class="section-subtitle">Explore our diverse menu categories</p>
            </div>
            <div id="categories" class="categories">
                <!-- Categories will be loaded here -->
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Menu</h2>
                <p class="section-subtitle">Fresh, delicious, and made with love</p>
            </div>
            <div id="menu" class="food-grid">
                <!-- Menu items will be loaded here -->
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Choose FoodieHub?</h2>
                <p class="section-subtitle">We're committed to delivering exceptional food experiences</p>
            </div>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="dashboard-title">Fast Delivery</h3>
                    <p>Hot and fresh food delivered to your doorstep within 30 minutes</p>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="dashboard-title">Quality Ingredients</h3>
                    <p>We use only the finest, freshest ingredients in all our dishes</p>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="dashboard-title">Best Reviews</h3>
                    <p>Join thousands of satisfied customers who love our food</p>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="dashboard-title">24/7 Support</h3>
                    <p>Our customer service team is always here to help you</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Get In Touch</h2>
                <p class="section-subtitle">Have questions? We'd love to hear from you</p>
            </div>
            <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
                <form class="ajax-form" action="api/contact.php" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" class="form-input form-textarea" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-lg">
                        <span class="loading" style="display: none;"></span>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>FoodieHub</h3>
                    <p>Delivering happiness one meal at a time. Experience the best food delivery service with fresh ingredients and lightning-fast delivery.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="#home">Home</a>
                    <a href="#menu">Menu</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                    <a href="user/dashboard.php">Dashboard</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@foodiehub.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Food Street, Flavor City</p>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div style="display: flex; gap: 1rem;">
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="font-size: 1.5rem;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 FoodieHub. All rights reserved. | Made with <i class="fas fa-heart" style="color: var(--primary-color);"></i> for food lovers</p>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
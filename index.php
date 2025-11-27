<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt - Find Your New Best Friend</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <a href="index.php" class="logo">PetAdopt</a>
            <button class="nav-toggle" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
            </button>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pets.php">Adopt a Pet</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li class="auth-links">
                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <a href="admin_dashboard.php" class="btn btn-primary">Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php">Logout</a>
                        <?php else: ?>
                            <a href="login.php">Login</a>
                            <a href="register.php" class="btn btn-primary">Register</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="slideshow-container">
                <img src="images/hero1.jpg" alt="Pet adoption hero image 1">
                <img src="images/hero2.jpg" alt="Pet adoption hero image 2">
                <img src="images/hero3.jpg" alt="Pet adoption hero image 3">
            </div>
            <div class="slideshow-overlay"></div>
            <div class="container hero-content">
                <h1>Find Your Perfect Companion Today</h1>
                <p>Connecting loving homes with pets in need of a family.</p>
                <a href="pets.php" class="btn btn-hero">Browse Adoptable Pets</a>
            </div>
        </section>

        <section class="how-it-works">
            <div class="container">
                <h2>How PetAdopt Works</h2>
                <div class="steps-grid">
                    <div class="step-card">
                        <i class="fas fa-search"></i>
                        <h3>1. Search for Pets</h3>
                        <p>Use our filters to find pets that match your preferences.</p>
                    </div>
                    <div class="step-card">
                        <i class="fas fa-heart"></i>
                        <h3>2. Fall in Love</h3>
                        <p>Browse detailed profiles and photos of our wonderful animals.</p>
                    </div>
                    <div class="step-card">
                        <i class="fas fa-paw"></i>
                        <h3>3. Apply to Adopt</h3>
                        <p>Submit an application and connect with shelters or owners.</p>
                    </div>
                    <div class="step-card">
                        <i class="fas fa-home"></i>
                        <h3>4. Welcome Home!</h3>
                        <p>Bring your new family member home and start your journey together.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="featured-pets">
            <div class="container">
                <h2>Featured Adoptable Pets</h2>
                <div class="pet-grid" id="featuredPetGrid">
                    <p>Loading featured pets...</p>
                </div>
                <div class="text-center">
                    <a href="pets.php" class="btn btn-secondary">View All Pets</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container footer-content">
            <div class="footer-section">
                <h3>About PetAdopt</h3>
                <p>Simplifying pet adoption and ensuring every pet finds a loving home.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="pets.php">Adopt</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Connect With Us</h3>
                <div class="social-icons">
                    <a href="https://www.facebook.com/WAGRwanda/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://x.com/WAGRwanda" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/wagrwanda/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2025 PetAdopt. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="main.js"></script>
    <script src="validation.js"></script> </body>
</html>
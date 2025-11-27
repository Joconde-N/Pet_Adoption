<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt - About Us</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Internal CSS for About Us page specific styling */
        .about-page .content-section h2 {
            text-align: center; /* Center the section titles */
            margin-bottom: 30px; /* Space below titles */
        }

        .about-page .content-section p {
            margin-bottom: 20px; /* Space below paragraphs */
        }

        .about-page .content-section ul {
            margin-bottom: 30px; /* Space below lists */
        }

        .team-member img {
            display: block; /* Make image a block element to apply margin auto */
            margin: 0 auto 20px; /* Center image and add space below */
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-color);
            width: 120px;
            height: 120px;
        }

        .team-member h3 {
            text-align: center; /* Center team member names */
            margin-bottom: 5px; /* Space below name */
        }

        .team-member p {
            text-align: center; /* Center team member roles/bios */
            margin-bottom: 10px; /* Space below paragraphs in team member card */
        }

        .team-member .bio {
            margin-bottom: 0; /* No extra margin for the last paragraph in the card */
        }

        /* Adjustments for team grid spacing */
        .team-grid {
            margin-top: 40px; /* More space above the team grid */
            margin-bottom: 40px; /* More space below the team grid */
        }
    </style>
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

    <main class="container about-page">
        <section class="page-hero">
            <div class="container">
                <h1>About PetAdopt</h1>
                <p>Our mission is to connect loving families with pets in need.</p>
            </div>
        </section>

        <section class="content-section">
            <h2>Our Story</h2>
            <p>
                PetAdopt was founded with a simple, yet profound mission: to make pet adoption easier, more transparent, and more accessible for everyone. We believe that every animal deserves a loving, forever home, and every person looking for a companion should be able to find their perfect match without hassle.
            </p>
            <p>
                We started as a small initiative, driven by a passion for animal welfare. Over the years, we've grown into a comprehensive online platform, partnering with numerous shelters, rescue organizations, and individual pet owners to showcase thousands of adoptable pets. Our platform simplifies the search process, allowing potential adopters to filter by various criteria and connect directly with those providing care.
            </p>

            <h2>Our Values</h2>
            <ul>
                <li><strong>Compassion:</strong> We are dedicated to the well-being of all animals.</li>
                <li><strong>Transparency:</strong> We strive to provide clear and honest information about every pet.</li>
                <li><strong>Community:</strong> We foster a supportive community of pet lovers, adopters, and caregivers.</li>
                <li><strong>Innovation:</strong> We continuously improve our platform to enhance the adoption experience.</li>
            </ul>

            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="images/jane.jpg" alt="Jane Doe">
                    <h3>Jane Doe</h3>
                    <p>Founder & CEO</p>
                    <p class="bio">Jane's lifelong love for animals inspired her to create PetAdopt, turning her vision of a world with no homeless pets into a reality.</p>
                </div>
                <div class="team-member">
                    <img src="images/john.jpg" alt="John Smith">
                    <h3>John Smith</h3>
                    <p>Head of Operations</p>
                    <p class="bio">With years of experience in animal rescue, John ensures our operations run smoothly and efficiently, connecting pets with their new families.</p>
                </div>
                <div class="team-member">
                    <img src="images/emily.jpeg" alt="Emily Brown">
                    <h3>Emily Brown</h3>
                    <p>Community Outreach</p>
                    <p class="bio">Emily is passionate about building strong relationships with shelters and engaging our community to raise awareness about pet adoption.</p>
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
</body>
</html>
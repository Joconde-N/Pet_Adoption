<?php
session_start();
require_once 'db_connect.php';

// Fetch pets from the database
try {
    $stmt = $pdo->query("SELECT id, name, type, age, breed, size, description, photo_url FROM pets WHERE status = 'available' ORDER BY created_at DESC");
    $pets = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching pets: " . $e->getMessage());
    $pets = []; // Initialize as empty array on error
    $error_message = "Could not load pets. Please try again later.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt - Adoptable Pets</title>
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
        <section class="page-hero">
            <div class="container">
                <h1>Our Adoptable Friends</h1>
                <p>Browse through pets currently available for adoption and find your new family member.</p>
            </div>
        </section>

        <section class="pet-listings-full container">
            <?php if (isset($error_message)): ?>
                <p class="error-message-display"><?php echo $error_message; ?></p>
            <?php elseif (empty($pets)): ?>
                <p>No pets found at the moment. Please check back later!</p>
            <?php else: ?>
                <div class="pet-grid">
                    <?php foreach ($pets as $pet): ?>
                        <div class="pet-card">
                            <img src="<?php echo htmlspecialchars($pet['photo_url']); ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>">
                            <div class="pet-info">
                                <h3><?php echo htmlspecialchars($pet['name']); ?></h3>
                                <p><strong>Type:</strong> <?php echo htmlspecialchars($pet['type']); ?></p>
                                <p><strong>Age:</strong> <?php echo htmlspecialchars($pet['age']); ?></p>
                                <p><strong>Breed:</strong> <?php echo htmlspecialchars($pet['breed']); ?></p>
                                <p class="description"><?php echo htmlspecialchars(substr($pet['description'], 0, 100)); ?>...</p>
                                <a href="pet_detail.php?id=<?php echo $pet['id']; ?>" class="btn btn-secondary">View Profile</a>
                                 <?php if (isset($_SESSION['loggedin'])): ?>
                                    <a href="adopt_request.php?pet_id=<?php echo htmlspecialchars($pet['id']); ?>" class="btn btn-primary">Adopt Me!</a>
                                <?php else: ?>
                                    <?php
                                    // Construct the URL to redirect back to the pet's detail page after login
                                    $redirect_url = 'pet_detail.php?id=' . htmlspecialchars($pet['id']);
                                    ?>
                                    <a href="login.php?redirect=<?php echo urlencode($redirect_url); ?>" class="btn btn-primary">Adopt Me!</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
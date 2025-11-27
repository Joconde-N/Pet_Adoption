<?php
session_start();
require_once 'db_connect.php';

$pet = null;
$error_message = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $pet_id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ? AND status = 'available'");
        $stmt->execute([$pet_id]);
        $pet = $stmt->fetch();

        if (!$pet) {
            $error_message = "Pet not found or not available for adoption.";
        }
    } catch (PDOException $e) {
        error_log("Error fetching pet detail: " . $e->getMessage());
        $error_message = "Could not load pet details. Please try again later.";
    }
} else {
    $error_message = "Invalid pet ID.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt - <?php echo $pet ? htmlspecialchars($pet['name']) : 'Pet Detail'; ?></title>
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

    <main class="container pet-detail-page">
        <?php if ($error_message): ?>
            <p class="error-message-display"><?php echo $error_message; ?></p>
            <p class="text-center"><a href="pets.php" class="btn btn-secondary">Back to Adoptable Pets</a></p>
        <?php elseif ($pet): ?>
            <div class="pet-detail-card">
                <div class="pet-detail-image">
                    <img src="<?php echo htmlspecialchars($pet['photo_url']); ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>">
                </div>
                <div class="pet-detail-info">
                    <h1><?php echo htmlspecialchars($pet['name']); ?></h1>
                    <p><strong>Type:</strong> <?php echo htmlspecialchars($pet['type']); ?></p>
                    <p><strong>Age:</strong> <?php echo htmlspecialchars($pet['age']); ?></p>
                    <p><strong>Breed:</strong> <?php echo htmlspecialchars($pet['breed']); ?></p>
                    <p><strong>Size:</strong> <?php echo htmlspecialchars($pet['size']); ?></p>
                    <h3>About <?php echo htmlspecialchars($pet['name']); ?>:</h3>
                    <p><?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
                    <div class="pet-detail-actions">
                        <?php
                        // Check if the user is logged in using the 'loggedin' session variable
                        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                         <a href="adopt_request.php?pet_id=<?php echo htmlspecialchars($pet['id']); ?>" class="btn btn-primary btn-lg">Adopt Me!</a>
                        <?php else: ?>
                         <?php
                        // Construct the URL to redirect back to this pet's page after login
                        $redirect_url = 'pet_detail.php?id=' . htmlspecialchars($pet['id']);
                                ?>
                        <a href="login.php?redirect=<?php echo urlencode($redirect_url); ?>" class="btn btn-primary btn-lg">Adopt Me!</a>
                        <?php endif; ?>
                        <a href="pets.php" class="btn btn-secondary btn-lg">Back to All Pets</a>

                    </div>
                </div>
            </div>
        <?php endif; ?>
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
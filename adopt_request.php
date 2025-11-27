<?php
session_start();
require_once 'db_connect.php';

// Variables for displaying messages
$message = '';
$message_type = '';
$pet = null;
$pet_id = null;

// Handle form submission and validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_id = htmlspecialchars(trim($_POST['pet_id']));
    $applicant_name = htmlspecialchars(trim($_POST['applicant_name']));
    $applicant_email = htmlspecialchars(trim($_POST['applicant_email']));
    $applicant_phone = htmlspecialchars(trim($_POST['applicant_phone']));
    $user_message = htmlspecialchars(trim($_POST['message']));

    $errors = [];

    // Check if the pet is still available
    try {
        $stmt_pet = $pdo->prepare("SELECT id, name, type FROM pets WHERE id = ? AND status = 'available'");
        $stmt_pet->execute([$pet_id]);
        $pet_data = $stmt_pet->fetch();
        if (!$pet_data) {
            $errors[] = "The selected pet is not available for adoption.";
        }
    } catch (PDOException $e) {
        $errors[] = "An error occurred while validating the pet.";
    }

    // Validate form inputs
    if (empty($applicant_name)) { $errors[] = "Your full name is required."; }
    if (empty($applicant_email) || !filter_var($applicant_email, FILTER_VALIDATE_EMAIL)) { $errors[] = "A valid email is required."; }
    if (empty($applicant_phone)) { $errors[] = "Your phone number is required."; }
    if (empty($user_message)) { $errors[] = "Please tell us why you want to adopt this pet."; }

    if (empty($errors)) {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

        try {
            // Updated INSERT statement to include 'status' and 'request_date'
            $stmt = $pdo->prepare("INSERT INTO adoption_requests (pet_id, user_id, applicant_name, applicant_email, applicant_phone, message, status, request_date) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
            
            if ($stmt->execute([$pet_id, $user_id, $applicant_name, $applicant_email, $applicant_phone, $user_message])) {
                $_SESSION['success_message'] = "Thank you for your adoption request for " . htmlspecialchars($pet_data['name']) . "! We will review your application and get back to you soon.";
            } else {
                $_SESSION['error_message'] = "Failed to submit your request. Please try again.";
            }
        } catch (PDOException $e) {
            error_log("Adoption request error: " . $e->getMessage());
            $_SESSION['error_message'] = "A server error occurred. Please try again.";
        }
    } else {
        $_SESSION['error_message'] = implode('<br>', $errors);
    }
    
    // Redirect back to this page (Post/Redirect/Get pattern)
    header("Location: adopt_request.php?pet_id=" . $pet_id);
    exit();
}

// Check if a pet_id is provided in the URL (for initial page load)
if (isset($_GET['pet_id']) && is_numeric($_GET['pet_id'])) {
    $pet_id = $_GET['pet_id'];
    try {
        $stmt = $pdo->prepare("SELECT id, name, type FROM pets WHERE id = ? AND status = 'available'");
        $stmt->execute([$pet_id]);
        $pet = $stmt->fetch();

        if (!$pet) {
            $_SESSION['error_message'] = "Pet not found or not available for adoption.";
            header("Location: pets.php");
            exit();
        }
    } catch (PDOException $e) {
        error_log("Error fetching pet for adoption request: " . $e->getMessage());
        $_SESSION['error_message'] = "An error occurred. Please try again.";
        header("Location: pets.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "No pet selected for adoption.";
    header("Location: pets.php");
    exit();
}

// Check for and display messages from the session
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $message_type = 'success';
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $message = $_SESSION['error_message'];
    $message_type = 'error';
    unset($_SESSION['error_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt - Adopt <?php echo htmlspecialchars($pet['name']); ?></title>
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
                            <a href="logout.php" class="btn btn-primary">Logout</a>
                        <?php else: ?>
                            <a href="login.php">Login</a>
                            <a href="register.php" class="btn btn-primary">Register</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="form-section">
            <h2>Adopt <?php echo htmlspecialchars($pet['name']); ?></h2>
            <p style="text-align: center; margin-bottom: 20px;">
                Please fill out the form below to submit your adoption request for <?php echo htmlspecialchars($pet['name']); ?>.
            </p>
            <?php if ($message): ?>
                <p class="<?php echo $message_type; ?>-message-display">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>
            <form id="adoptionRequestForm" action="adopt_request.php?pet_id=<?php echo $pet_id; ?>" method="POST">
                <input type="hidden" name="pet_id" value="<?php echo htmlspecialchars($pet_id); ?>">

                <div class="form-group">
                    <label for="applicant_name">Your Full Name:</label>
                    <input type="text" id="applicant_name" name="applicant_name" value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>
                    <small class="error-message" id="nameError"></small>
                </div>
                <div class="form-group">
                    <label for="applicant_email">Your Email:</label>
                    <input type="email" id="applicant_email" name="applicant_email" required>
                    <small class="error-message" id="emailError"></small>
                </div>
                <div class="form-group">
                    <label for="applicant_phone">Your Phone Number:</label>
                    <input type="tel" id="applicant_phone" name="applicant_phone" required>
                    <small class="error-message" id="phoneError"></small>
                </div>
                <div class="form-group">
                    <label for="message">Why do you want to adopt <?php echo htmlspecialchars($pet['name']); ?>? (Tell us about your home and experience with pets)</label>
                    <textarea id="message" name="message" rows="8" required></textarea>
                    <small class="error-message" id="messageError"></small>
                </div>
                <button type="submit" class="btn btn-primary">Submit Adoption Request</button>
            </form>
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
    <script src="validation.js"></script>
    <script src="main.js"></script>
</body>
</html>
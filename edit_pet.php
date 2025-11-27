<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$pet = null;
$message = '';
$message_type = '';

// Fetch the pet to be edited
if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $pet = $stmt->fetch();
        if (!$pet) {
            $message = "Pet not found.";
            $message_type = 'error';
        }
    } catch (PDOException $e) {
        error_log("Error fetching pet for edit: " . $e->getMessage());
        $message = "A database error occurred.";
        $message_type = 'error';
    }
} else {
    header("Location: pets_management.php");
    exit();
}

// Handle form submission for editing the pet
if ($_SERVER["REQUEST_METHOD"] == "POST" && $pet) {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $age = trim($_POST['age']);
    $breed = trim($_POST['breed']);
    $size = trim($_POST['size']);
    $description = trim($_POST['description']);
    $photo_url = trim($_POST['photo_url']);
    $status = trim($_POST['status']);

    if (empty($name) || empty($type) || empty($age) || empty($breed) || empty($size) || empty($description) || empty($photo_url) || empty($status)) {
        $message = "All fields are required.";
        $message_type = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE pets SET name = ?, type = ?, age = ?, breed = ?, size = ?, description = ?, photo_url = ?, status = ? WHERE id = ?");
            if ($stmt->execute([$name, $type, $age, $breed, $size, $description, $photo_url, $status, $pet['id']])) {
                $message = "Pet updated successfully!";
                $message_type = 'success';
                // Refresh the pet data after update
                $stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ?");
                $stmt->execute([$pet['id']]);
                $pet = $stmt->fetch();
            } else {
                $message = "Failed to update pet. Please try again.";
                $message_type = 'error';
            }
        } catch (PDOException $e) {
            error_log("Error updating pet: " . $e->getMessage());
            $message = "A database error occurred.";
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Shared admin styles */
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background-color: #2c3e50; color: #ecf0f1; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .admin-sidebar h2 { text-align: center; color: #ecf0f1; }
        .admin-sidebar nav ul { list-style-type: none; padding: 0; }
        .admin-sidebar nav ul li { margin-bottom: 10px; }
        .admin-sidebar nav ul li a { display: block; padding: 15px; text-decoration: none; color: #ecf0f1; background-color: #34495e; border-radius: 5px; transition: background-color 0.3s ease; }
        .admin-sidebar nav ul li a:hover, .admin-sidebar nav ul li a.active { background-color: #e74c3c; }
        .admin-main-content { flex-grow: 1; padding: 40px; }
        
        .edit-pet-form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .edit-pet-form h1 { margin-top: 0; }
        .edit-pet-form .form-group { margin-bottom: 15px; }
        .edit-pet-form label { display: block; margin-bottom: 5px; font-weight: bold; }
        .edit-pet-form input[type="text"], .edit-pet-form input[type="number"], .edit-pet-form textarea, .edit-pet-form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .edit-pet-form button {
            background-color: #3f51b5;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .edit-pet-form button:hover { background-color: #303f9f; }
        .success-message-display { color: #3c763d; background-color: #dff0d8; border: 1px solid #d6e9c6; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .error-message-display { color: #a94442; background-color: #f2dede; border: 1px solid #ebccd1; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="pets_management.php" class="active">Pets Management</a></li>
                    <li><a href="view_applications.php">Applications</a></li>
                    <li><a href="pets.php">View Pets</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        <div class="admin-main-content">
            <div class="edit-pet-form">
                <h1>Edit Pet: <?php echo htmlspecialchars($pet['name'] ?? 'Pet Not Found'); ?></h1>
                <?php if ($message): ?>
                    <p class="<?php echo $message_type; ?>-message-message-display">
                        <?php echo $message; ?>
                    </p>
                <?php endif; ?>
                <?php if ($pet): ?>
                    <form action="edit_pet.php?id=<?php echo htmlspecialchars($pet['id']); ?>" method="POST">
                        <div class="form-group">
                            <label for="name">Name:</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($pet['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="type">Type:</label>
                            <input type="text" id="type" name="type" value="<?php echo htmlspecialchars($pet['type']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age:</label>
                            <select id="age" name="age" required>
                                <option value="Puppy" <?php echo ($pet['age'] === 'Puppy') ? 'selected' : ''; ?>>Puppy</option>
                                <option value="Young" <?php echo ($pet['age'] === 'Young') ? 'selected' : ''; ?>>Young</option>
                                <option value="Adult" <?php echo ($pet['age'] === 'Adult') ? 'selected' : ''; ?>>Adult</option>
                                <option value="Senior" <?php echo ($pet['age'] === 'Senior') ? 'selected' : ''; ?>>Senior</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="breed">Breed:</label>
                            <input type="text" id="breed" name="breed" value="<?php echo htmlspecialchars($pet['breed']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="size">Size:</label>
                            <input type="text" id="size" name="size" value="<?php echo htmlspecialchars($pet['size']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($pet['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="photo_url">Photo URL:</label>
                            <input type="text" id="photo_url" name="photo_url" value="<?php echo htmlspecialchars($pet['photo_url']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status" required>
                                <option value="available" <?php echo ($pet['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                                <option value="adopted" <?php echo ($pet['status'] === 'adopted') ? 'selected' : ''; ?>>Adopted</option>
                            </select>
                        </div>
                        <button type="submit">Update Pet</button>
                    </form>
                <?php else: ?>
                    <p>Could not load pet data for editing.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
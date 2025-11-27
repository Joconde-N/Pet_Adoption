<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

// Handle add new pet form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_pet'])) {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $age = trim($_POST['age']);
    $breed = trim($_POST['breed']);
    $size = trim($_POST['size']);
    $description = trim($_POST['description']);
    $photo_url = trim($_POST['photo_url']);

    if (empty($name) || empty($type) || empty($age) || empty($breed) || empty($size) || empty($description) || empty($photo_url)) {
        $message = "All fields are required to add a new pet.";
        $message_type = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO pets (name, type, age, breed, size, description, photo_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'available')");
            if ($stmt->execute([$name, $type, $age, $breed, $size, $description, $photo_url])) {
                $message = "New pet added successfully!";
                $message_type = 'success';
            } else {
                $message = "Failed to add pet. Please try again.";
                $message_type = 'error';
            }
        } catch (PDOException $e) {
            error_log("Error adding new pet: " . $e->getMessage());
            $message = "A database error occurred.";
            $message_type = 'error';
        }
    }
}

// Handle delete pet request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
        if ($stmt->execute([$delete_id])) {
            $message = "Pet deleted successfully!";
            $message_type = 'success';
        } else {
            $message = "Failed to delete pet. Please try again.";
            $message_type = 'error';
        }
    } catch (PDOException $e) {
        error_log("Error deleting pet: " . $e->getMessage());
        $message = "A database error occurred while deleting the pet.";
        $message_type = 'error';
    }
}

// Fetch all pets to display in the table
try {
    $stmt = $pdo->query("SELECT * FROM pets ORDER BY created_at DESC");
    $pets = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching pets for management: " . $e->getMessage());
    $pets = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets Management</title>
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

        .pet-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .pet-table th, .pet-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .pet-table th {
            background-color: #3f51b5;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        .pet-table tr:nth-child(even) { background-color: #f9f9f9; }
        .pet-table tr:hover { background-color: #f1f1f1; transition: background-color 0.3s ease; }
        .pet-actions a, .pet-actions button {
            text-decoration: none;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
        }
        .pet-actions .edit { background-color: #2ecc71; }
        .pet-actions .delete { background-color: #e74c3c; }

        /* Add Pet Form Styles */
        .add-pet-form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .add-pet-form h2 { margin-top: 0; }
        .add-pet-form .form-group { margin-bottom: 15px; }
        .add-pet-form label { display: block; margin-bottom: 5px; font-weight: bold; }
        .add-pet-form input[type="text"], .add-pet-form textarea, .add-pet-form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .add-pet-form button {
            background-color: #3f51b5;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .add-pet-form button:hover { background-color: #303f9f; }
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
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        <div class="admin-main-content">
            <h1>Pets Management</h1>
            <p>Here you can add, edit, and delete pet listings.</p>

            <?php if ($message): ?>
                <p class="<?php echo $message_type; ?>-message-display">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <div class="add-pet-form">
                <h2>Add a New Pet</h2>
                <form action="pets_management.php" method="POST">
                    <input type="hidden" name="add_pet" value="1">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="type">Type:</label>
                        <input type="text" id="type" name="type" required>
                    </div>
                    <div class="form-group">
                        <label for="age">Age:</label>
                        <select id="age" name="age" required>
                            <option value="" disabled selected>Select age category</option>
                            <option value="Puppy">Puppy</option>
                            <option value="Young">Young</option>
                            <option value="Adult">Adult</option>
                            <option value="Senior">Senior</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="breed">Breed:</label>
                        <input type="text" id="breed" name="breed" required>
                    </div>
                    <div class="form-group">
                        <label for="size">Size:</label>
                        <input type="text" id="size" name="size" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="photo_url">Photo URL:</label>
                        <input type="text" id="photo_url" name="photo_url" required>
                    </div>
                    <button type="submit">Add Pet</button>
                </form>
            </div>

            <table class="pet-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Age</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pets as $pet): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pet['id']); ?></td>
                            <td><?php echo htmlspecialchars($pet['name']); ?></td>
                            <td><?php echo htmlspecialchars($pet['type']); ?></td>
                            <td><?php echo htmlspecialchars($pet['age']); ?></td>
                            <td><?php echo htmlspecialchars($pet['status']); ?></td>
                            <td class="pet-actions">
                                <a href="edit_pet.php?id=<?php echo htmlspecialchars($pet['id']); ?>" class="edit">Edit</a>
                                <a href="pets_management.php?delete_id=<?php echo htmlspecialchars($pet['id']); ?>" class="delete" onclick="return confirm('Are you sure you want to delete this pet?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
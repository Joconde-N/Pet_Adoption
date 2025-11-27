<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch dynamic counts from the database
try {
    // Count available pets
    $stmt_pets = $pdo->query("SELECT COUNT(*) FROM pets WHERE status = 'available'");
    $available_pets_count = $stmt_pets->fetchColumn();

    // Count pending adoption requests
    $stmt_requests = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status = 'pending'");
    $pending_requests_count = $stmt_requests->fetchColumn();

    // Count total contact messages
    $stmt_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages");
    $contact_messages_count = $stmt_messages->fetchColumn();

} catch (PDOException $e) {
    error_log("Error fetching dashboard stats: " . $e->getMessage());
    // Fallback to default values in case of a database error
    $available_pets_count = "N/A";
    $pending_requests_count = "N/A";
    $contact_messages_count = "N/A";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .admin-sidebar h2 {
            text-align: center;
            color: #ecf0f1;
        }
        .admin-sidebar nav ul {
            list-style-type: none;
            padding: 0;
        }
        .admin-sidebar nav ul li {
            margin-bottom: 10px;
        }
        .admin-sidebar nav ul li a {
            display: block;
            padding: 15px;
            text-decoration: none;
            color: #ecf0f1;
            background-color: #34495e;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .admin-sidebar nav ul li a:hover, .admin-sidebar nav ul li a.active {
            background-color: #e74c3c;
        }
        .admin-main-content {
            flex-grow: 1;
            padding: 40px;
        }
        .welcome-section {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
        .stat-card p {
            font-size: 2rem;
            font-weight: bold;
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="pets_management.php">Pets Management</a></li>
                    <li><a href="view_applications.php">Applications</a></li>
                    <li><a href="pets.php">View Pets</a></li>
                    <li><a href="logout.php">Logout</a></li>  
                </ul>
            </nav>
        </div>
        <div class="admin-main-content">
            <div class="welcome-section">
                <h1>Welcome to the Dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p>This is your central hub for managing the PetAdopt website.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Pending Adoption Requests</h3>
                    <p><?php echo htmlspecialchars($pending_requests_count); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Contact Messages</h3>
                    <p><?php echo htmlspecialchars($contact_messages_count); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Available Pets</h3>
                    <p><?php echo htmlspecialchars($available_pets_count); ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
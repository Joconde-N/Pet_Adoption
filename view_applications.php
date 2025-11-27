<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch Adoption Requests
try {
    $stmt_adoption = $pdo->query("SELECT ar.*, u.username, p.name AS pet_name FROM adoption_requests ar
                                  LEFT JOIN users u ON ar.user_id = u.id
                                  JOIN pets p ON ar.pet_id = p.id
                                  ORDER BY ar.request_date DESC");
    $adoption_requests = $stmt_adoption->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching adoption requests: " . $e->getMessage());
    $adoption_requests = [];
}

// Fetch Contact Messages
try {
    $stmt_contact = $pdo->query("SELECT * FROM contact_messages ORDER BY received_at DESC");
    $contact_messages = $stmt_contact->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching contact messages: " . $e->getMessage());
    $contact_messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Applications</title>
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

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .admin-table th, .admin-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .admin-table th {
            background-color: #3f51b5;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        .admin-table tr:nth-child(even) { background-color: #f9f9f9; }
        .admin-table tr:hover { background-color: #f1f1f1; transition: background-color 0.3s ease; }
        .message-content {
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="pets_management.php">Pets Management</a></li>
                    <li><a href="view_applications.php" class="active">Applications</a></li>
                    <li><a href="pets.php">View Pets</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        <div class="admin-main-content">
            <h1>Applications</h1>
            
            <h2>Adoption Requests</h2>
            <?php if (empty($adoption_requests)): ?>
                <p>No adoption requests found.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Pet Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Request Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adoption_requests as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['username'] ?? $request['applicant_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['pet_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['applicant_email']); ?></td>
                                <td><?php echo htmlspecialchars($request['applicant_phone']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($request['message'])); ?></td>
                                <td><?php echo htmlspecialchars($request['status']); ?></td>
                                <td><?php echo htmlspecialchars($request['request_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <h2 style="margin-top: 50px;">Contact Messages</h2>
            <?php if (empty($contact_messages)): ?>
                <p>No contact messages found.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Received On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contact_messages as $message): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($message['sender_name']); ?></td>
                                <td><?php echo htmlspecialchars($message['sender_email']); ?></td>
                                <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                <td class="message-content"><?php echo htmlspecialchars($message['message']); ?></td>
                                <td><?php echo htmlspecialchars($message['received_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require_once 'db_connect.php'; // Include your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_name = htmlspecialchars(trim($_POST['name']));
    $sender_email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message_content = htmlspecialchars(trim($_POST['message']));

    $errors = [];

    // Server-side validation
    if (empty($sender_name)) {
        $errors[] = "Your name is required.";
    }
    if (empty($sender_email) || !filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if (empty($subject)) {
        $errors[] = "Subject is required.";
    }
    if (empty($message_content)) {
        $errors[] = "Message is required.";
    }

    if (empty($errors)) {
        try {
            //Save message to database
            $stmt = $pdo->prepare("INSERT INTO contact_messages (sender_name, sender_email, subject, message) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$sender_name, $sender_email, $subject, $message_content])) {
                $_SESSION['success_message'] = "Your message has been sent successfully! We will get back to you soon.";

                //Attempt to send email to admin
                $admin_email = "jocpinky04@gmail.com"; 
                $email_subject = "New Contact Message from PetAdopt: " . $subject;
                $email_body = "
                    <h2>New Contact Form Submission</h2>
                    <p><strong>From:</strong> " . $sender_name . " &lt;" . $sender_email . "&gt;</p>
                    <p><strong>Subject:</strong> " . $subject . "</p>
                    <p><strong>Message:</strong><br>" . nl2br($message_content) . "</p>
                    <hr>
                    <small>This message was sent via the PetAdopt contact form.</small>
                ";
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: PetAdopt Contact <no-reply@petadopt.com>" . "\r\n"; 
                $headers .= "Reply-To: " . $sender_email . "\r\n"; 

                if (!mail($admin_email, $email_subject, $email_body, $headers)) {
                    error_log("Failed to send admin email for contact form from: " . $sender_email);
                    
                }

            } else {
                $_SESSION['errors'][] = "Failed to save your message. Please try again.";
            }
        } catch (PDOException $e) {
            error_log("Contact form database error: " . $e->getMessage());
            $_SESSION['errors'][] = "A server error occurred. Please try again.";
        }
    }

    header("Location:contact.php");
    exit();
} else {
    header("Location:contact.php");
    exit();
}
?>
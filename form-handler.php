<?php
// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: contact.html");
    exit;
}

// Validate and sanitize input
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$visitor_email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
if (empty($name) || empty($visitor_email) || empty($subject) || empty($message)) {
    header("Location: contact.html?error=missing_fields");
    exit;
}

// Validate email format
if (!filter_var($visitor_email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.html?error=invalid_email");
    exit;
}

// Sanitize inputs to prevent XSS
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Prevent email header injection
$name = str_replace(array("\r", "\n", "%0a", "%0d"), '', $name);
$subject = str_replace(array("\r", "\n", "%0a", "%0d"), '', $subject);

// Email configuration
$email_from = 'noreply@hramolo.edu.ph'; // Update with your actual domain
$to = 'leviandretubaon@gmail.com';
$email_subject = 'New Form Submission: ' . $subject;

// Email body
$email_body = "User Name: $name\n";
$email_body .= "User Email: $visitor_email\n";
$email_body .= "Subject: $subject\n\n";
$email_body .= "User Message:\n$message\n";

// Email headers
$headers = "From: $email_from\r\n";
$headers .= "Reply-To: $visitor_email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send email
$mail_sent = mail($to, $email_subject, $email_body, $headers);

if ($mail_sent) {
    header("Location: contact.html?success=1");
} else {
    header("Location: contact.html?error=send_failed");
}
exit;
?>
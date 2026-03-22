<?php
// feedbackFormProcess.php

// Read submitted fields
$salute = $_POST['salute'] ?? '';
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$name = trim($salute . ' ' . $firstName . ' ' . $lastName);
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';
$reply = isset($_POST['reply']) ? 'Yes' : 'No';

// Validation
$errors = [];
if (empty($firstName) || empty($lastName)) {
    $errors[] = 'First Name and Last Name are required.';
}
if (empty($email)) {
    $errors[] = 'Email is required.';
} elseif (strpos($email, '@') === false) {
    $errors[] = 'Invalid email format.';
}
if (empty($message)) {
    $errors[] = 'Message is required.';
}

if (!empty($errors)) {
    echo '<h1>Validation Errors</h1><ul>';
    foreach ($errors as $error) {
        echo '<li>' . htmlspecialchars($error) . '</li>';
    }
    echo '</ul><a href="Feedback.html">Go back</a>';
    exit;
}

// Confirmation page
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Submitted</title>
</head>
<body>
    <h1>Thank you for your feedback!</h1>
    <p>Here is a summary of your submission:</p>
    <ul>
        <li><strong>Name:</strong> ' . htmlspecialchars($name) . '</li>
        <li><strong>Email:</strong> ' . htmlspecialchars($email) . '</li>
        <li><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</li>
        <li><strong>Subject:</strong> ' . htmlspecialchars($subject) . '</li>
        <li><strong>Message:</strong> ' . htmlspecialchars($message) . '</li>
        <li><strong>Receive Reply:</strong> ' . htmlspecialchars($reply) . '</li>
    </ul>
    <p>We have sent a confirmation email to you.</p>
    <a href="Feedback.html">Submit another feedback</a>
</body>
</html>';

// Send emails
$owner_email = 'shinghinlam@ln.hk';
$subject_owner = 'New Feedback Submission';
$message_owner = "Dear Lam Shing Hin:\n" .
    "The following message was received from the personal website:\n\n" .
    "From: $name\n" .
    "E-mail address: $email\n" .
    "Phone number: $phone\n" .
    "Subject: $subject\n" .
    "$message\n" .
    "--------------------------\n" .
    "Thank you for the feedback.\n" .
    "BAI4010 Class Team\n" .
    "--------------------------\n" .
    "P.S. We will contact you shortly with more information.";

$mail_sent_owner = @mail($owner_email, $subject_owner, $message_owner);

$subject_user = 'Feedback Confirmation';
$message_user = "Thank you for your feedback!\n\n" .
    "Here is a copy of your submission:\n\n" .
    "Name: $name\n" .
    "Email: $email\n" .
    "Phone: $phone\n" .
    "Subject: $subject\n" .
    "Message: $message\n" .
    "Receive Reply: $reply\n\n" .
    "We will get back to you if you requested a reply.";

$mail_sent_user = @mail($email, $subject_user, $message_user);

// Log to file
$data_dir = 'data';
if (!is_dir($data_dir)) {
    mkdir($data_dir);
}
$log_file = $data_dir . '/feedback.txt';
date_default_timezone_set("Asia/Hong_Kong");
$date_received = date('jS \of F, Y \a\t H:i:s');
$from_name = $name ?: 'Anonymous';
$log_entry = 
    "-------------------------\n" .
    "Date received: $date_received\n" .
    "From: $from_name\n" .
    "E-mail address: $email\n" .
    "Phone number: $phone\n" .
    "Subject: $subject\n" .
    "Message: $message\n" .
    "-------------------------\n";
file_put_contents($log_file, $log_entry, FILE_APPEND);
?>

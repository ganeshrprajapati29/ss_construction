<?php
// Set recipient email
$to = 'ssconstructions929@gmail.com';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form type
    $form_type = isset($_POST['form_type']) ? $_POST['form_type'] : '';

    // Sanitize inputs
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($form_type == 'contact') {
        // Contact form processing
        $first_name = sanitize_input($_POST['first_name']);
        $last_name = sanitize_input($_POST['last_name']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $service_type = sanitize_input($_POST['service_type']);
        $message = sanitize_input($_POST['message']);

        $subject = 'New Contact Form Submission - SS Construction';

        $email_body = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
        </head>
        <body>
            <h2>New Contact Form Submission</h2>
            <p><strong>First Name:</strong> $first_name</p>
            <p><strong>Last Name:</strong> $last_name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Service Type:</strong> $service_type</p>
            <p><strong>Message:</strong></p>
            <p>$message</p>
        </body>
        </html>
        ";

    } elseif ($form_type == 'enquiry') {
        // Home page enquiry form processing
        $name = sanitize_input($_POST['name']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $message = sanitize_input($_POST['message']);

        $subject = 'New Enquiry from Home Page - SS Construction';

        $email_body = "
        <html>
        <head>
            <title>New Enquiry from Home Page</title>
        </head>
        <body>
            <h2>New Enquiry from Home Page</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Message:</strong></p>
            <p>$message</p>
        </body>
        </html>
        ";

    } elseif ($form_type == 'quote') {
        // Quote modal form processing
        $name = sanitize_input($_POST['name']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $project_details = sanitize_input($_POST['project_details']);

        $subject = 'New Quote Request - SS Construction';

        $email_body = "
        <html>
        <head>
            <title>New Quote Request</title>
        </head>
        <body>
            <h2>New Quote Request</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Project Details:</strong></p>
            <p>$project_details</p>
        </body>
        </html>
        ";

    } else {
        // Invalid form type
        header("Location: index.php?error=invalid_form");
        exit();
    }

    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: ' . $email . "\r\n";
    $headers .= 'Reply-To: ' . $email . "\r\n";

    // Send email
    if (mail($to, $subject, $email_body, $headers)) {
        // Success - redirect back with success message
        if ($form_type == 'contact') {
            header("Location: contact.php?success=1");
        } elseif ($form_type == 'enquiry') {
            header("Location: index.php?success=1#enquiry-form");
        } elseif ($form_type == 'quote') {
            header("Location: index.php?success=1");
        }
        exit();
    } else {
        // Error - redirect back with error message
        if ($form_type == 'contact') {
            header("Location: contact.php?error=1");
        } elseif ($form_type == 'enquiry') {
            header("Location: index.php?error=1#enquiry-form");
        } elseif ($form_type == 'quote') {
            header("Location: index.php?error=1");
        }
        exit();
    }
} else {
    // If not POST request, redirect to home
    header("Location: index.php");
    exit();
}
?>

<?php
// Prevent direct access
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit;
}

// Get form data
$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$phone = htmlspecialchars(trim($_POST['phone']));
$message = htmlspecialchars(trim($_POST['message']));

// ============================================
// CONFIGURE YOUR SMTP SETTINGS HERE
// ============================================
$smtp_host = "sh117.webhostingservices.com";  // Your SMTP host (get from webmail)
$smtp_port = 465;                            // Usually 587 or 465
$smtp_username = "info@dheerajdevelopers.com"; // Your email
$smtp_password = "dheerajdevelopers";   // Your email password
$smtp_secure = "tls";                        // "tls" or "ssl"
// ============================================

// Email configuration
$to = "info@dheerajdevelopers.com";
$subject = "New Contact Form Submission - Dheeraj Developers";

// Email body
$email_body = "
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #172a3a; color: #c9a961; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #172a3a; }
        .value { color: #555; margin-top: 5px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>New Contact Form Submission</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <div class='label'>Name:</div>
                <div class='value'>$name</div>
            </div>
            <div class='field'>
                <div class='label'>Email:</div>
                <div class='value'>$email</div>
            </div>
            <div class='field'>
                <div class='label'>Phone:</div>
                <div class='value'>$phone</div>
            </div>
            <div class='field'>
                <div class='label'>Message:</div>
                <div class='value'>$message</div>
            </div>
        </div>
    </div>
</body>
</html>
";

// Create email headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Dheeraj Developers <$smtp_username>" . "\r\n";
$headers .= "Reply-To: $email" . "\r\n";

// Additional parameters for SMTP
ini_set("SMTP", $smtp_host);
ini_set("smtp_port", $smtp_port);

// Send email
if (mail($to, $subject, $email_body, $headers)) {
    header("Location: thank-you.html");
} else {
    header("Location: index.html?error=1");
}
exit;
?>

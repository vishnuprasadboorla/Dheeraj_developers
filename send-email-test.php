<?php
// TEST VERSION - Shows email content instead of sending
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit;
}

$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$phone = htmlspecialchars(trim($_POST['phone']));
$message = htmlspecialchars(trim($_POST['message']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Preview - Test Mode</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .test-banner {
            background: #ff9800;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: #172a3a;
            color: #c9a961;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .field {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .label {
            font-weight: bold;
            color: #172a3a;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
        }
        .value {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }
        .success-msg {
            background: #4caf50;
            color: white;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #172a3a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #2c4a62;
        }
        .info {
            background: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #2196f3;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="test-banner">
        🧪 TEST MODE - Email Preview (Not Actually Sent)
    </div>
    
    <div class="success-msg">
        ✅ Form Submitted Successfully! This is what the email would look like:
    </div>

    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
            <p style="margin-top: 10px; font-size: 14px;">Dheeraj Developers</p>
        </div>
        <div class="content">
            <div class="field">
                <div class="label">📧 To:</div>
                <div class="value">info@dheerajdevelopers.com</div>
            </div>
            <div class="field">
                <div class="label">👤 Name:</div>
                <div class="value"><?php echo $name; ?></div>
            </div>
            <div class="field">
                <div class="label">✉️ Email:</div>
                <div class="value"><?php echo $email; ?></div>
            </div>
            <div class="field">
                <div class="label">📞 Phone:</div>
                <div class="value"><?php echo $phone; ?></div>
            </div>
            <div class="field">
                <div class="label">💬 Message:</div>
                <div class="value"><?php echo nl2br($message); ?></div>
            </div>
            
            <div class="info">
                <strong>ℹ️ Note:</strong> This is a test preview. On your live server, this email will be sent to info@dheerajdevelopers.com
            </div>
            
            <center>
                <a href="index.html" class="btn">← Back to Website</a>
            </center>
        </div>
    </div>
</body>
</html>

<?php
date_default_timezone_set('Asia/Karachi');
include 'db.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';

if (isset($_POST['forgot'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $token = md5(rand());
    $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

    // Check if email exists
    $check_sql = "SELECT * FROM users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_sql);
    if (!$check_result) {
        echo "Query failed: " . mysqli_error($conn);
        exit;
    }
    if (mysqli_num_rows($check_result) == 0) {
        echo "Error: Email '$email' not found in database.";
        exit;
    }

    $sql = "UPDATE users SET reset_token='$token', reset_expiry='$expiry' WHERE email='$email'";
    if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
        $link = "http://localhost/PHP-WORK/sir_project/php-project/reset.php?token=$token&email=$email";
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = '';
            $mail->Password = '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('', 'Inventory System');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset';
            $mail->Body = "Reset your password: <a href='$link'>Click here</a>";

            $mail->send();
            $message = 'Reset link sent to email.';
        } catch (Exception $e) {
            echo "Email failed: {$mail->ErrorInfo}<br>Reset link for testing: <a href='$link'>$link</a>";
        }
    } else {
        echo "Error: Failed to generate reset token: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forget Password - Inventory System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }
        body {
            display: flex;
            min-height: 100vh;
            background: #f5f6f7;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            text-align: center;
            color: #202124;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 500;
        }
        .form-container .subtitle {
            text-align: center;
            color: #5f6368;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            border-radius: 4px;
            display: none;
        }
        .message.success {
            color: #155724;
            background: #d4edda;
            display: block;
        }
        .form-group {
            position: relative;
            margin-bottom: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 12px 12px 12px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 16px;
            background: #fff;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-group input:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.2);
        }
        .form-group label {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #5f6368;
            font-size: 16px;
            pointer-events: none;
            transition: all 0.3s ease;
            background: #fff;
            padding: 0 4px;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 12px;
            color: #202124;
        }
        .form-group input:placeholder-shown + label {
            color: #5f6368;
        }
        input:-webkit-autofill {
            box-shadow: 0 0 0 50px #fff inset !important;
            -webkit-text-fill-color: #202124 !important;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            background: #6a11cb;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        button:hover {
            background: #5a0fb3;
            transform: translateY(-1px);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #5f6368;
        }
        .login-link a {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .form-container {
                padding: 20px;
            }
            .form-container h2 {
                font-size: 20px;
            }
            .form-container .subtitle {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <?php if ($message): ?>
            <p class="message success"><?php echo $message; ?></p>
        <?php endif; ?>
        <h2>Forget Password</h2>
        <p class="subtitle">Enter your email to reset your password</p>
        <form method="POST" action="">
            <div class="form-group">
                <input type="email" name="email" id="email" placeholder=" " required autocomplete="off">
                <label for="email">Email</label>
            </div>
            <button type="submit" name="forgot">Send Reset Link</button>
        </form>
        <div class="login-link">
            Remember your password? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
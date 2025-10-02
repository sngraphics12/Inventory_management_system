<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Asia/Karachi');

include 'db.php';
$message = '';

if (isset($_POST['reset'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_pass = md5($_POST['new_password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND reset_token='$token' AND reset_expiry > NOW()";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "Query failed: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($result) == 1) {
        $update = "UPDATE users SET password='$new_pass', reset_token=NULL, reset_expiry=NULL WHERE email='$email'";
        if (mysqli_query($conn, $update)) {
            $message = 'Password reset successful.';
        } else {
            echo "Update failed: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid or expired token.<br>";
        echo "Debug: Email = $email, Token = $token<br>";
        $check = mysqli_query($conn, "SELECT reset_token, reset_expiry FROM users WHERE email='$email'");
        if ($row = mysqli_fetch_assoc($check)) {
            echo "Stored token: " . $row['reset_token'] . "<br>";
            echo "Stored expiry: " . $row['reset_expiry'] . "<br>";
            echo "Current time: " . date("Y-m-d H:i:s") . "<br>";
            echo "MySQL NOW(): " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT NOW() as now"))['now'];
        } else {
            echo "No user found with email: $email";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Inventory System</title>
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
        <h2>Reset Password</h2>
        <p class="subtitle">Enter your new password</p>
        <?php 
        if (isset($_GET['token']) && isset($_GET['email'])) { 
            $email = mysqli_real_escape_string($conn, $_GET['email']);
            $token = mysqli_real_escape_string($conn, $_GET['token']);
            $sql = "SELECT * FROM users WHERE email='$email' AND reset_token='$token' AND reset_expiry > NOW()";
            $result = mysqli_query($conn, $sql);
            if ($result && mysqli_num_rows($result) == 1) {
        ?>
        <form method="POST" action="">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">
            <div class="form-group">
                <input type="password" name="new_password" id="new_password" placeholder=" " required>
                <label for="new_password">New Password</label>
            </div>
            <button type="submit" name="reset">Reset</button>
        </form>
        <?php 
            } else {
                echo "Invalid or expired token.<br>";
                echo "Debug: Email = $email, Token = $token<br>";
                $check = mysqli_query($conn, "SELECT reset_token, reset_expiry FROM users WHERE email='$email'");
                if ($row = mysqli_fetch_assoc($check)) {
                    echo "Stored token: " . $row['reset_token'] . "<br>";
                    echo "Stored expiry: " . $row['reset_expiry'] . "<br>";
                    echo "Current time: " . date("Y-m-d H:i:s") . "<br>";
                    echo "MySQL NOW(): " . mysqli_fetch_assoc(mysqli_query($conn, "SELECT NOW() as now"))['now'];
                } else {
                    echo "No user found with email: $email";
                }
            }
        } else {
            echo "Missing token or email in URL.";
        } 
        ?>
        <div class="login-link">
            Remember your password? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
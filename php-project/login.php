<?php
session_start();
include 'db.php';
$message = '';

if (isset($_POST['login'])) {
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = md5(trim($_POST['password']));

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        $message = 'Query failed: ' . mysqli_error($conn);
    } elseif (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['can_add'] = $row['can_add'];
        $_SESSION['can_update'] = $row['can_update'];
        $_SESSION['can_delete'] = $row['can_delete'];
        if ($row['role'] == 'admin') {
            header("Location: admin_panel.php");
        } else {
            header("Location: user_panel.php");
        }
        exit; 
    } else {
        $message = 'Invalid credentials. Check email/password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventory System</title>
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
        .wrapper {
            display: flex;
            width: 100%;
            max-width: 1000px;
            margin: auto;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .left-section {
            width: 50%;
            background: url('./images/bg4.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
        }
        .left-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.6), rgba(37, 117, 252, 0.6));
        }
        .right-section {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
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
        .message.error {
            color: #721c24;
            background: #f8d7da;
            display: block;
        }
        .form-group {
            position: relative;
            margin-bottom: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 40px 12px 12px;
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
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #5f6368;
        }
        .toggle-password:hover {
            color: #202124;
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
        .login-links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #5f6368;
        }
        .login-links a {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
        .login-links a:hover {
            text-decoration: underline;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #5f6368;
        }
        .register-link a {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
                max-width: 100%;
                margin: 20px;
            }
            .left-section {
                display: none;
            }
            .right-section {
                width: 100%;
                padding: 20px;
            }
        }
        @media (max-width: 480px) {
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
    <div class="wrapper">
        <div class="left-section"></div>
        <div class="right-section">
            <div class="form-container">
                <h2>Login</h2>
                <p class="subtitle">Sign in to your account</p>
                <?php if ($message): ?>
                    <p class="message error"><?php echo $message; ?></p>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="email" name="email" id="email" placeholder=" " required autocomplete="off">
                        <label for="email">Email</label>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" id="password" placeholder=" " required>
                        <label for="password">Password</label>
                        <i class="fas fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
                    </div>
                    <button type="submit" name="login">Login</button>
                </form>
                <div class="login-links">
                    <a href="forgot.php">Forget Password?</a>
                </div>
                <div class="register-link">
                    Don’t have an account? <a href="register.php">Register here</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            let pass = document.getElementById('password');
            let toggleIcon = document.getElementById('toggleIcon');
            if (pass.type === 'password') {
                pass.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                pass.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
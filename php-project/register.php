<?php
include 'db.php';
require 'phpMailer/PHPMailer.php';
require 'phpMailer/SMTP.php';
require 'phpMailer/Exception.php';

date_default_timezone_set('Asia/Karachi');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$message = '';
$username_error = '';
$email_error = '';
$password_error = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = trim($_POST['password']);

    // Server-side validation
    if (!preg_match("/^[a-zA-Z0-9_]{3,20}$/", $username)) {
        $username_error = 'Username must be 3-20 characters long and contain only letters, numbers, or underscores.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_error = 'Invalid email format.';
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $password_error = 'Password must be at least 8 characters long, with at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).';
    } else {
        // Check if email already exists
        $check_email = "SELECT email FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_email);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $email_error = 'This email is already registered.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $passwordHash);
            if (mysqli_stmt_execute($stmt)) {
                // Send email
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
                    $mail->addAddress($email, $username);

                    $mail->isHTML(true);
                    $mail->Subject = 'Welcome to the System';
                    $mail->Body = "Hello $username, your account is created. Login now.";

                    $mail->send();
                    $message = 'Registration successful! Check your email.';
                } catch (Exception $e) {
                    $message = 'Registration successful, but email failed to send.';
                }
            } else {
                $message = 'Error: ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Inventory System</title>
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
      background: url('images/bg3.jpg') no-repeat center center;
      background-size: cover;
      background-color: #6a11cb; /* Fallback color */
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
      font-weight: 500;
      border: 1px solid transparent;
    }
    .message.success {
      color: #155724;
      background: #d4edda;
      border-color: #c3e6cb;
      display: block;
    }
    .message.error {
      color: #721c24;
      background: #f8d7da;
      border-color: #f5c6cb;
      display: block;
    }
    .form-group {
      position: relative;
      margin-bottom: 30px;
    }
    .form-group .input-wrapper {
      position: relative;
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
    .form-group.has-error input {
      border-color: #dc3545;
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
      z-index: 1;
    }
    .toggle-password:hover {
      color: #202124;
    }
    .field-error {
      color: #721c24;
      font-size: 12px;
      margin-top: 5px;
      height: 18px; 
      line-height: 18px; 
      overflow: hidden; 
      display: block; 
      opacity: 0; 
      transition: opacity 0.3s ease; 
    }
    .form-group.has-error .field-error {
      opacity: 1; 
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
        <h2>Create Account</h2>
        <p class="subtitle">Join the Inventory System today</p>
        <?php if (!empty($message)): ?>
          <p class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
          </p>
        <?php endif; ?>
        <form method="POST" action="" id="registerForm">
          <div class="form-group <?php echo !empty($username_error) ? 'has-error' : ''; ?>">
            <div class="input-wrapper">
              <input 
                type="text" 
                name="username" 
                id="username" 
                value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" 
                pattern="^[a-zA-Z0-9_]{3,20}$" 
                title="Username must be 3-20 characters long and contain only letters, numbers, or underscores."
                required
              >
              <label for="username">Username</label>
            </div>
            <p class="field-error" id="username-error"><?php echo htmlspecialchars($username_error); ?></p>
          </div>
          <div class="form-group <?php echo !empty($email_error) ? 'has-error' : ''; ?>">
            <div class="input-wrapper">
              <input 
                type="email" 
                name="email" 
                id="email" 
                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" 
                title="Please enter a valid email address (e.g., user@domain.com)."
                required 
                autocomplete="off"
              >
              <label for="email">Email</label>
            </div>
            <p class="field-error" id="email-error"><?php echo htmlspecialchars($email_error); ?></p>
          </div>
          <div class="form-group <?php echo !empty($password_error) ? 'has-error' : ''; ?>">
            <div class="input-wrapper">
              <input 
                type="password" 
                name="password" 
                id="password" 
                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" 
                title="Password must be at least 8 characters long, with at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&)."
                required 
                autocomplete="new-password"
              >
              <label for="password">Password</label>
              <i class="fas fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
            </div>
            <p class="field-error" id="password-error"><?php echo htmlspecialchars($password_error); ?></p>
          </div>
          <button type="submit" name="register">Register</button>
        </form>
        <div class="login-link">
          Already have an account? <a href="login.php">Login here</a>
        </div>
      </div>
    </div>
  </div>
  <script>
    // Toggle password visibility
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

    // Client-side validation
    const form = document.getElementById('registerForm');
    const usernameInput = document.getElementById('username');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const usernameError = document.getElementById('username-error');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');

    function validateUsername() {
      const value = usernameInput.value;
      if (!value) {
        usernameInput.parentElement.parentElement.classList.add('has-error');
        usernameError.textContent = 'Username is required.';
        usernameError.style.opacity = '1';
      } else if (!/^[a-zA-Z0-9_]{3,20}$/.test(value)) {
        usernameInput.parentElement.parentElement.classList.add('has-error');
        usernameError.textContent = 'Username must be 3-20 characters long and contain only letters, numbers, or underscores.';
        usernameError.style.opacity = '1';
      } else {
        usernameInput.parentElement.parentElement.classList.remove('has-error');
        usernameError.textContent = '';
        usernameError.style.opacity = '0';
      }
    }

    function validateEmail() {
      const value = emailInput.value;
      if (!value) {
        emailInput.parentElement.parentElement.classList.add('has-error');
        emailError.textContent = 'Email is required.';
        emailError.style.opacity = '1';
      } else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value)) {
        emailInput.parentElement.parentElement.classList.add('has-error');
        emailError.textContent = 'Invalid email format.';
        emailError.style.opacity = '1';
      } else {
        emailInput.parentElement.parentElement.classList.remove('has-error');
        emailError.textContent = '';
        emailError.style.opacity = '0';
      }
    }

    function validatePassword() {
      const value = passwordInput.value;
      if (!value) {
        passwordInput.parentElement.parentElement.classList.add('has-error');
        passwordError.textContent = 'Password is required.';
        passwordError.style.opacity = '1';
      } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value)) {
        passwordInput.parentElement.parentElement.classList.add('has-error');
        passwordError.textContent = 'Password must be at least 8 characters long, with at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).';
        passwordError.style.opacity = '1';
      } else {
        passwordInput.parentElement.parentElement.classList.remove('has-error');
        passwordError.textContent = '';
        passwordError.style.opacity = '0';
      }
    }

    // Validate on blur
    usernameInput.addEventListener('blur', validateUsername);
    emailInput.addEventListener('blur', validateEmail);
    passwordInput.addEventListener('blur', validatePassword);

    // Validate on input to clear errors
    usernameInput.addEventListener('input', validateUsername);
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);

    // Reset form after successful registration
    <?php if (!empty($message) && strpos($message, 'successful') !== false): ?>
      document.getElementById('registerForm').reset();
    <?php endif; ?>
  </script>
</body>
</html>
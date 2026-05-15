<?php
/**
 * Uduvi Shop Management System
 * Login Page
 */

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

$error = "";
$loginAttempt = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require 'config/database.php';
    
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];
    
    // Prevent brute force
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
    }
    
    if ($_SESSION['login_attempts'] >= 5) {
        $error = "Too many login attempts. Please try again later.";
    } else {
        // Get user from database
        $result = $conn->query("SELECT * FROM users WHERE username = '$username' LIMIT 1");
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Update last login
                $conn->query("UPDATE users SET last_login = NOW() WHERE id = " . $user['id']);
                
                // Log the action
                $clientIp = $_SERVER['REMOTE_ADDR'];
                $userAgent = $_SERVER['HTTP_USER_AGENT'];
                $conn->query("INSERT INTO logs (user_id, action, description, client_ip, user_agent) 
                             VALUES (" . $user['id'] . ", 'LOGIN', 'User logged in', '$clientIp', '$userAgent')");
                
                // Reset login attempts
                $_SESSION['login_attempts'] = 0;
                
                header('Location: index.php');
                exit();
            } else {
                $error = "Invalid password. Please try again.";
                $_SESSION['login_attempts']++;
            }
        } else {
            $error = "Username not found. Please try again.";
            $_SESSION['login_attempts']++;
        }
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uduvi Shop - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a2847 0%, #2d3e5f 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }

        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            padding: 50px;
            animation: slideIn 0.3s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            font-size: 50px;
            color: #1a2847;
            margin-bottom: 15px;
        }

        .logo-text {
            font-size: 28px;
            font-weight: bold;
            color: #1a2847;
            margin-bottom: 5px;
        }

        .logo-subtitle {
            font-size: 14px;
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #1a2847;
            font-weight: 600;
            font-size: 14px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #1a2847;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            cursor: pointer;
            color: #1a2847;
            background: none;
            border: none;
            font-size: 16px;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #721c24;
            display: flex;
            align-items: center;
        }

        .error-message i {
            margin-right: 10px;
            font-size: 18px;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #155724;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1a2847 0%, #2d3e5f 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 40, 71, 0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .help-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        .security-info {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #1a2847;
        }

        .security-info h4 {
            color: #1a2847;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .security-info ul {
            list-style: none;
            font-size: 12px;
            color: #666;
        }

        .security-info ul li {
            padding: 3px 0;
        }

        .security-info ul li:before {
            content: "✓ ";
            color: #1a2847;
            font-weight: bold;
            margin-right: 5px;
        }

        @media (max-width: 600px) {
            .login-container {
                padding: 30px;
                margin: 20px;
            }

            .logo-text {
                font-size: 22px;
            }

            .logo-icon {
                font-size: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="logo-text">Uduvi Shop</div>
            <div class="logo-subtitle">Management System</div>
        </div>

        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <div class="input-group">
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <!-- Help Text -->
        <div class="help-text">
            <p><strong>Demo Credentials:</strong></p>
            <p>Username: <code>manager</code></p>
            <p>Password: <code>123456</code></p>
            <p style="margin-top: 10px; color: #999;">Change password after first login</p>
        </div>

        <!-- Security Info -->
        <div class="security-info">
            <h4><i class="fas fa-shield-alt"></i> Security Features</h4>
            <ul>
                <li>Encrypted password storage</li>
                <li>Session-based authentication</li>
                <li>Login attempt limiting</li>
                <li>Audit trail logging</li>
            </ul>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = event.target.closest('.password-toggle');
            const icon = toggleBtn.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Focus on username by default
        document.getElementById('username').focus();
    </script>
</body>
</html>

<?php
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Get username from cookie if exists
$remembered_username = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';

// Get error message from session if exists
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['error_message']); // Clear the error message after displaying
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Secure Authentication System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 480px;
            width: 100%;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .login-icon i {
            color: white;
            font-size: 36px;
        }
        
        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: #718096;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
            display: block;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 10;
            transition: color 0.3s ease;
        }
        
        .form-control {
            padding: 14px 16px 14px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
            outline: none;
        }
        
        .form-control:focus + .input-icon {
            color: #667eea;
        }
        
        .form-control.is-invalid {
            border-color: #f56565;
            background: #fff5f5;
        }
        
        .form-control.is-valid {
            border-color: #48bb78;
            background: #f0fff4;
        }
        
        .invalid-feedback,
        .valid-feedback {
            font-size: 13px;
            margin-top: 6px;
            display: block;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0aec0;
            font-size: 18px;
            z-index: 10;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: #667eea;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .form-check-input {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e0;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        
        .form-check-label {
            color: #4a5568;
            font-size: 14px;
            cursor: pointer;
            user-select: none;
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            border: none;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-danger {
            background: #fff5f5;
            color: #c53030;
            border-left: 4px solid #f56565;
        }
        
        .demo-credentials {
            background: #edf2f7;
            border-radius: 12px;
            padding: 16px;
            margin-top: 24px;
            border-left: 4px solid #4299e1;
        }
        
        .demo-credentials h6 {
            color: #2d3748;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }
        
        .demo-credentials h6 i {
            margin-right: 8px;
            color: #4299e1;
        }
        
        .demo-credentials p {
            color: #4a5568;
            font-size: 13px;
            margin: 4px 0;
            font-family: 'Courier New', monospace;
        }
        
        .demo-credentials p strong {
            color: #2d3748;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Welcome Back</h1>
                <p>Sign in to access your account</p>
            </div>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <form id="loginForm" action="auth.php" method="POST" novalidate>
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            value="<?php echo htmlspecialchars($remembered_username); ?>"
                            placeholder="Enter your username"
                            required
                        >
                        <i class="input-icon fas fa-user"></i>
                        <div class="invalid-feedback"></div>
                        <div class="valid-feedback"></div>
                    </div>
                </div>
                
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your email"
                            required
                        >
                        <i class="input-icon fas fa-envelope"></i>
                        <div class="invalid-feedback"></div>
                        <div class="valid-feedback"></div>
                    </div>
                </div>
                
                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            required
                        >
                        <i class="input-icon fas fa-lock"></i>
                        <i class="password-toggle fas fa-eye" id="togglePassword"></i>
                        <div class="invalid-feedback"></div>
                        <div class="valid-feedback"></div>
                    </div>
                </div>
                
                <!-- Remember Me Checkbox -->
                <div class="remember-me">
                    <input 
                        type="checkbox" 
                        class="form-check-input" 
                        id="remember_me" 
                        name="remember_me"
                        <?php echo !empty($remembered_username) ? 'checked' : ''; ?>
                    >
                    <label class="form-check-label" for="remember_me">
                        Remember me for 7 days
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Sign In
                </button>
            </form>
            
            <!-- Demo Credentials -->
            <div class="demo-credentials">
                <h6><i class="fas fa-info-circle"></i>Demo Credentials</h6>
                <p><strong>Username:</strong> admin</p>
                <p><strong>Email:</strong> admin@example.com</p>
                <p><strong>Password:</strong> Admin@123</p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password Toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
        
        // Real-time Validation
        const form = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        
        // Username Validation
        function validateUsername(username) {
            if (!username) {
                return { valid: false, message: 'Username is required' };
            }
            if (username.length < 3 || username.length > 20) {
                return { valid: false, message: 'Username must be between 3 and 20 characters' };
            }
            if (!/^[a-zA-Z]/.test(username)) {
                return { valid: false, message: 'Username must start with a letter' };
            }
            if (!/^[a-zA-Z][a-zA-Z0-9_]*$/.test(username)) {
                return { valid: false, message: 'Username can only contain letters, numbers, and underscores' };
            }
            return { valid: true, message: 'Valid username' };
        }
        
        // Email Validation
        function validateEmail(email) {
            if (!email) {
                return { valid: false, message: 'Email is required' };
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                return { valid: false, message: 'Invalid email format' };
            }
            return { valid: true, message: 'Valid email' };
        }
        
        // Password Validation
        function validatePasswordField(password) {
            if (!password) {
                return { valid: false, message: 'Password is required' };
            }
            if (password.length < 8) {
                return { valid: false, message: 'Password must be at least 8 characters long' };
            }
            if (!/[A-Z]/.test(password)) {
                return { valid: false, message: 'Password must contain at least one uppercase letter' };
            }
            if (!/[a-z]/.test(password)) {
                return { valid: false, message: 'Password must contain at least one lowercase letter' };
            }
            if (!/[0-9]/.test(password)) {
                return { valid: false, message: 'Password must contain at least one number' };
            }
            if (!/[@$!%*?&]/.test(password)) {
                return { valid: false, message: 'Password must contain at least one special character (@$!%*?&)' };
            }
            return { valid: true, message: 'Valid password' };
        }
        
        // Apply validation feedback
        function applyValidation(input, result) {
            const invalidFeedback = input.parentElement.querySelector('.invalid-feedback');
            const validFeedback = input.parentElement.querySelector('.valid-feedback');
            
            if (result.valid) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
                invalidFeedback.textContent = '';
                validFeedback.textContent = result.message;
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                validFeedback.textContent = '';
                invalidFeedback.textContent = result.message;
            }
        }
        
        // Real-time validation on input
        usernameInput.addEventListener('input', function() {
            const result = validateUsername(this.value);
            applyValidation(this, result);
        });
        
        emailInput.addEventListener('input', function() {
            const result = validateEmail(this.value);
            applyValidation(this, result);
        });
        
        passwordInput.addEventListener('input', function() {
            const result = validatePasswordField(this.value);
            applyValidation(this, result);
        });
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            const usernameResult = validateUsername(usernameInput.value);
            const emailResult = validateEmail(emailInput.value);
            const passwordResult = validatePasswordField(passwordInput.value);
            
            applyValidation(usernameInput, usernameResult);
            applyValidation(emailInput, emailResult);
            applyValidation(passwordInput, passwordResult);
            
            if (!usernameResult.valid || !emailResult.valid || !passwordResult.valid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

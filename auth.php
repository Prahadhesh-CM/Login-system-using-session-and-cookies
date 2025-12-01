"?<?php
session_start();

// Include validation functions
require_once 'includes/validation.php';

// Initialize response
$errors = [];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get form data
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $remember_me = isset($_POST['remember_me']);
    
    // Validate username
    $usernameValidation = validateUsername($username);
    if (!$usernameValidation['valid']) {
        $errors[] = $usernameValidation['message'];
    }
    
    // Validate email
    $emailValidation = validateEmail($email);
    if (!$emailValidation['valid']) {
        $errors[] = $emailValidation['message'];
    }
    
    // Validate password
    $passwordValidation = validatePassword($password);
    if (!$passwordValidation['valid']) {
        $errors[] = $passwordValidation['message'];
    }
    
    // If validation passes, check credentials
    if (empty($errors)) {
        // Static/dummy credentials
        $valid_username = 'admin';
        $valid_email = 'admin@example.com';
        $valid_password = 'Admin@123';
        
        // Check if credentials match
        if ($username === $valid_username && $email === $valid_email && $password === $valid_password) {
            
            // Authentication successful
            // Create session variables
            $_SESSION['user_id'] = 1; // Static user ID
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['login_time'] = date('Y-m-d H:i:s');
            
            // Handle "Remember Me" cookie
            if ($remember_me) {
                // Set cookie for 7 days (using 60 seconds for testing as per requirements)
                // For production: use 86400 * 7 (7 days)
                // For testing: use 60 (60 seconds)
                $cookie_expiry = time() + 60; // 60 seconds for testing
                // $cookie_expiry = time() + (86400 * 7); // Uncomment for 7 days
                
                setcookie('remember_username', $username, $cookie_expiry, '/');
            } else {
                // Clear cookie if "Remember Me" is not checked
                if (isset($_COOKIE['remember_username'])) {
                    setcookie('remember_username', '', time() - 3600, '/');
                }
            }
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();
            
        } else {
            // Authentication failed
            $errors[] = 'Invalid credentials. Please check your username, email, and password.';
        }
    }
    
    // If there are errors, store them in session and redirect back to login
    if (!empty($errors)) {
        $_SESSION['error_message'] = implode(' ', $errors);
        header('Location: login.php');
        exit();
    }
    
} else {
    // If not a POST request, redirect to login page
    header('Location: login.php');
    exit();
}
?>

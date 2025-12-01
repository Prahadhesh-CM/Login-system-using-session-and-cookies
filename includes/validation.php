<?php
/**
 * Validation Functions
 * Contains reusable validation functions for username, email, and password
 */

/**
 * Validate Username
 * Rules:
 * - Must be 3-20 characters long
 * - Only alphanumeric characters and underscores allowed
 * - Must start with a letter
 * 
 * @param string $username
 * @return array ['valid' => bool, 'message' => string]
 */
function validateUsername($username) {
    $response = ['valid' => false, 'message' => ''];
    
    // Check if empty
    if (empty($username)) {
        $response['message'] = 'Username is required';
        return $response;
    }
    
    // Check length
    if (strlen($username) < 3 || strlen($username) > 20) {
        $response['message'] = 'Username must be between 3 and 20 characters';
        return $response;
    }
    
    // Check if starts with a letter
    if (!preg_match('/^[a-zA-Z]/', $username)) {
        $response['message'] = 'Username must start with a letter';
        return $response;
    }
    
    // Check for valid characters (alphanumeric and underscore only)
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $username)) {
        $response['message'] = 'Username can only contain letters, numbers, and underscores';
        return $response;
    }
    
    $response['valid'] = true;
    $response['message'] = 'Valid username';
    return $response;
}

/**
 * Validate Email
 * Rules:
 * - Must be a valid email format
 * - Must contain @ and domain
 * 
 * @param string $email
 * @return array ['valid' => bool, 'message' => string]
 */
function validateEmail($email) {
    $response = ['valid' => false, 'message' => ''];
    
    // Check if empty
    if (empty($email)) {
        $response['message'] = 'Email is required';
        return $response;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format';
        return $response;
    }
    
    // Additional check for @ symbol
    if (strpos($email, '@') === false) {
        $response['message'] = 'Email must contain @ symbol';
        return $response;
    }
    
    $response['valid'] = true;
    $response['message'] = 'Valid email';
    return $response;
}

/**
 * Validate Password
 * Rules:
 * - Minimum 8 characters
 * - Must contain at least one uppercase letter
 * - Must contain at least one lowercase letter
 * - Must contain at least one number
 * - Must contain at least one special character (@$!%*?&)
 * 
 * @param string $password
 * @return array ['valid' => bool, 'message' => string]
 */
function validatePassword($password) {
    $response = ['valid' => false, 'message' => ''];
    
    // Check if empty
    if (empty($password)) {
        $response['message'] = 'Password is required';
        return $response;
    }
    
    // Check minimum length
    if (strlen($password) < 8) {
        $response['message'] = 'Password must be at least 8 characters long';
        return $response;
    }
    
    // Check for uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        $response['message'] = 'Password must contain at least one uppercase letter';
        return $response;
    }
    
    // Check for lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        $response['message'] = 'Password must contain at least one lowercase letter';
        return $response;
    }
    
    // Check for number
    if (!preg_match('/[0-9]/', $password)) {
        $response['message'] = 'Password must contain at least one number';
        return $response;
    }
    
    // Check for special character
    if (!preg_match('/[@$!%*?&]/', $password)) {
        $response['message'] = 'Password must contain at least one special character (@$!%*?&)';
        return $response;
    }
    
    $response['valid'] = true;
    $response['message'] = 'Valid password';
    return $response;
}
?>

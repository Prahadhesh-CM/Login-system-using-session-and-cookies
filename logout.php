<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Note: We do NOT delete cookies as per requirements
// Cookies are only cleared when "Remember Me" is unchecked during login

// Redirect to login page
header('Location: login.php');
exit();
?>

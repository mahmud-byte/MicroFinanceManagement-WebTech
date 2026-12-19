
<?php

session_start();

// Remove all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to Loan Officer Login Page
header("Location: LoginPage.html");
exit;

?>

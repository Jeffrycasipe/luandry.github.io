<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to shop owner login page
header("Location: owner_login.php");
exit;
?>

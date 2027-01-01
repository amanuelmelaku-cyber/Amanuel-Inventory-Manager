<?php
// Clear the session and return to the login page
session_start();
$_SESSION = array();
session_destroy();
header("Location: login.php");
?>

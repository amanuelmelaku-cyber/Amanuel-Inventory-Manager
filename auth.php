<?php
// Included at the top of every protected page
session_set_cookie_params(array("httponly" => true, "samesite" => "Lax"));
session_start();
require "conn.php";

// Send visitors who are not logged in to the login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$is_manager = $_SESSION['role'] === "manager";

// Call this on pages that only the manager may use
function require_manager() {
    global $is_manager;
    if (!$is_manager) {
        header("Location: index.php?error=" . urlencode("Only the manager can do that."));
        exit();
    }
}
?>

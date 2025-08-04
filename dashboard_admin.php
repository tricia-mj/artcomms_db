<?php
session_start();
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] != 'admin') {
    header("Location: login.php");
    exit;
}
echo "Welcome, " . $_SESSION['Username'] . "! This is the Admin Dashboard.";
?>
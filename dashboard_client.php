<?php
session_start();
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] != 'client') {
    header("Location: login.php");
    exit;
}
echo "Welcome, " . $_SESSION['Username'] . "! This is the Client Dashboard.";
?>
<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['User_name'] ?? '';
    $password = $_POST['Password'] ?? '';

    if (empty($username) || empty($password)) {
        echo "Please enter both username and password.";
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM registration WHERE User_Name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['Password']) {
            $_SESSION['user_id'] = $user['User_ID'];
            $_SESSION['username'] = $user['User_Name'];
            $_SESSION['role'] = $user['Role'];

            if ($user['Role'] === 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_client.php");
            }
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found.";
    }

    $stmt->close();
    $conn->close();
} else {
    // Redirect to login form if accessed without POST data
    header("Location: login.html");
    exit();
}
?>
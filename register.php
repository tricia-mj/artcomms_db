<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['User_name'] ?? '';
    $email    = $_POST['Email'] ?? '';
    $password = $_POST['Password'] ?? '';
    $role     = 'client'; // Default role for all new registrations

    $stmt = $conn->prepare("INSERT INTO registration (User_Name, Email, Password, Role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: dashboard_client.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    // Redirect to registration form if accessed without POST data
    header("Location: register.html");
    exit();
}
?>

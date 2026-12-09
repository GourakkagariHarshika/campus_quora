<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $resetUserid = $_POST['resetUserid'];
    $newPassword = $_POST['newPassword'] ?? null;
    $confirmPassword = $_POST['confirmPassword'] ?? null;

    // Check if email exists
    $stmt = $conn->query("SELECT * FROM Users WHERE userid='$resetUserid'");

    if ($stmt->num_rows == 1) {
        if ($newPassword && $confirmPassword) {
            if ($newPassword === $confirmPassword) {
                $hashedNew = password_hash($newPassword, PASSWORD_BCRYPT);
                $update = $conn->query("UPDATE Users SET password='$hashedNew' WHERE userid='$resetUserid' ");
                if ($update) {
                    echo "<script>alert('Password updated successfully!'); window.location.href='mini_login.html';</script>";
                } else {
                    echo "<script>alert('Error updating password!'); window.location.href='mini_login.html';</script>";
                }
            } else {
                echo "<script>alert('Passwords do not match!'); window.location.href='mini_login.html';</script>";
            }
        } else {
            echo "<script>alert('Please fill out all fields.'); window.location.href='mini_login.html';</script>";
        }
    } else {
        echo "<script>alert('userid not found!'); window.location.href='mini_forgot.html';</script>";
    }
}
?>

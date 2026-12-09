<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "db.php";
echo "database connected";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = $_POST['userid'];
    $password = $_POST['password'];

    $stmt = $conn->query("SELECT * FROM Users WHERE userid='$userid'");

    if ($stmt->num_rows == 1) {
        $row = $stmt->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            session_start();
            $_SESSION['userid'] = $row['userid'];
            echo "<script>alert('Login Successful!'); window.location.href='home.php';</script>";
        } else {
            echo "<script>alert('Invalid Password!'); window.location.href='mini_login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location.href='mini_login.html';</script>";
    }
}
?>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = $_POST['userid'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); 
    $check = $conn->query("SELECT * FROM Users WHERE email='$email' OR userid='$userid'");
	echo $userid;
	echo $email;
	echo $password;
    if ($check->num_rows > 0) {
        echo "<script>alert('User already exists! Try another email/username'); window.location.href='mini_signup.html';</script>";
    } else {
        $stmt = $conn->query("INSERT INTO Users (userid, email, password) VALUES ('$userid','$email','$password')");
        if ($stmt) {
            echo "<script>alert('Successfully Registered! You can now login'); window.location.href='mini_login.html';</script>";
        } else {
            echo "Error ";
        }
    }
}
?>

<?php
session_start();
include 'db.php'; // optional if you want to fetch more info

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$loggedInUserId = $_SESSION['userid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Quora - Profile</title>
<style>
body {font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI','Roboto',sans-serif; background:#f0f2f5; margin:0; padding:0;}
.container {max-width:600px;margin:100px auto;padding:24px;background:white;border-radius:16px;box-shadow:0 8px 32px rgba(0,0,0,0.1);}
h1 {margin-bottom:16px;color:#333;}
p {font-size:18px;color:#555;}
a {display:inline-block;margin-top:16px;text-decoration:none;color:#667eea;}
</style>
</head>
<body>
<div class="container">
    <h1>👤 Profile</h1>
    <p><strong>User ID:</strong> <?php echo htmlspecialchars($loggedInUserId); ?></p>
    
    <!-- You can fetch more info from DB if needed -->
    
    <a href="home.php">← Back to Home</a>
</div>
</body>
</html>


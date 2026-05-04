<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Show success message then redirect after 3 seconds
$user_name = $_SESSION['user_name'];
session_destroy(); // Optional: auto logout after showing message
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Success</title>
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="3;url=index.php">
</head>
<body>
    <div class="background"></div>
    <div class="background-overlay"></div>
    
    <div class="login-card" style="text-align: center;">
        <div class="logo">
            <img src="img/ceulogo.png" alt="CEU Logo" class="ceu-logo">
            <h1 style="color: #3f447f;">✅ Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p style="color: #666;">Login successful!</p>
            <p style="color: #999; font-size: 13px; margin-top: 20px;">Redirecting to login page in 3 seconds...</p>
        </div>
    </div>
</body>
</html>
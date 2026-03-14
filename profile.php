<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="profile-container">

    <div class="profile-card">

        <div class="profile-avatar">
            <?php echo strtoupper(substr($_SESSION['user'],0,1)); ?>
        </div>

        <h2><?php echo $_SESSION['user']; ?></h2>
        <p>Welcome to your profile page</p>

        <div class="profile-actions">
            <a href="index.php" class="profile-btn">Home</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

    </div>

</div>

</body>
</html>

<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css"> <!--icon-->
    <link rel="stylesheet" href=https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css />
</head>
<body>
    <header>
        <a href="../index.php" class="logo">
            <img src="../images/logo.png" alt="" class="logo">
        </a>
        <div class="toggle">
            <i style="margin-left: 4px;" class="fas fa-moon toggle-icon"></i>
            <i style="margin-right: 4px;"class="fas fa-sun toggle-icon"></i>
            <div class="toggle-ball"></div>
        </div>
    </header>

    <br><br><br><br><br>
    <h1>Your Profile</h1>

    <div class="profile-info">
        <p><strong>Name:</strong> <?= htmlspecialchars($user["name"]) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user["email"]) ?></p>
    </div>

    <div class="profile-actions">
        <a href="edit_profile.php" class="button">Edit Profile</a>
        <a href="logout.php" class="button">Logout</a>
    </div>
    <script src="../toggle.js"></script>
    
</body>
</html>

<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";

// Initialize error variables
$name_error = $email_error = $password_error = $general_error = "";

// Initialize $user variable
$user = [
    'name' => '',
    'email' => '',
    'password_hash' => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate input data
    if (empty($_POST["name"])) {
        $name_error = "Name is required";
    }

    if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_error = "Valid email is required";
    }

    if(empty($_POST["password"])) {
        $password_error = "Password is required";
    }

    if (!empty($_POST["password"])) {
        if (strlen($_POST["password"]) < 8) {
            $password_error = "Password must be at least 8 characters";
        }

        if ($_POST["password"] !== $_POST["password_confirmation"]) {
            $password_error = "Passwords must match";
        }

        // Hash the password
        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    } else {
        // If the password field is empty, keep the old password
        $password_hash = $user['password_hash']; 
    }

    // If there are no errors, update the user data in the database
    if (empty($name_error) && empty($email_error) && empty($password_error)) {
        $sql = "UPDATE user SET name = ?, email = ?, password_hash = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssi", $_POST["name"], $_POST["email"], $password_hash, $_SESSION["user_id"]);
        
        if ($stmt->execute()) {
            $_SESSION["user_name"] = $_POST["name"];
            header("Location: profile.php");
            exit;
        } else {
            $general_error = "Error updating profile: " . $mysqli->error;
        }
    }
}

// Fetch the user data
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) {
    $general_error = "User not found";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css"> <!--icon-->
    <link rel="stylesheet" href=https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css />
    <style>
        /* Style for error messages */
        .error {
            color: red;/
            margin-top: 3px; 
            font-size: 14px; 
            padding-bottom: 10px; 
        }
    </style>
</head>
<body>
    <header>
        <a href="../index.php" class="logo">
            <img src="../images/logo.png" alt="" class="logo">
        </a>
        <ul style="margin-right: 500px" class="nav">
            <li><a href="profile.php" class="home-active">Profile</a></li>
        </ul>
        <div class="toggle">
                <i style="margin-left: 4px;" class="fas fa-moon toggle-icon"></i>
                <i style="margin-right: 4px;"class="fas fa-sun toggle-icon"></i>
                <div class="toggle-ball"></div>
            </div>
        <a href="logout.php" class="button">Logout</a>
    </header>

    <br><br><br><br><br>
    <h1 style="text-align:center">Edit Profile</h1>

    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user["name"]) ?>">
        <?php if (!empty($name_error)): ?>
            <p class="error"><?= htmlspecialchars($name_error) ?></p>
        <?php endif; ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>">
        <?php if (!empty($email_error)): ?>
            <p class="error"><?= htmlspecialchars($email_error) ?></p>
        <?php endif; ?>

        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <?php if (!empty($password_error)): ?>
            <p class="error"><?= htmlspecialchars($password_error) ?></p>
        <?php endif; ?>

        <label for="password_confirmation">Repeat password</label>
        <input type="password" id="password_confirmation" name="password_confirmation">

        <?php if (!empty($general_error)): ?>
            <p class="error"><?= htmlspecialchars($general_error) ?></p>
        <?php endif; ?>

        <button type="submit">Save Changes</button>
    </form>
    <script src="../toggle.js"></script>
</body>
</html>

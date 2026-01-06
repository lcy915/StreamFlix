<?php
$name_error = $email_error = $password_error = $general_error = ""; // Initialize these variables

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include 'process-signup.php'; // Include your signup processing script
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    <link rel="stylesheet" href="../style/userStyle.css">
    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js" defer></script>
    <script src="validation.js" defer></script>
</head>
<body>
    <form action="signup.php" method="post" id="signup" novalidate>
    <h1>Signup</h1>
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($_POST["name"] ?? "") ?>">
            <?php if (!empty($name_error)): ?>
                <p class="error"><?= htmlspecialchars($name_error) ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
            <?php if (!empty($email_error)): ?>
                <p class="error"><?= htmlspecialchars($email_error) ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password">
            <?php if (!empty($password_error)): ?>
                <p class="error"><?= htmlspecialchars($password_error) ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <label for="password_confirmation">Repeat password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <?php if (!empty($general_error)): ?>
            <p class="error"><?= htmlspecialchars($general_error) ?></p>
        <?php endif; ?>
        
        <button>Sign up</button>
        <div><p>Already Registered? <a style="color:#4040FF"; href="login.php">Login Here</a></p></div>
    </form>
    
</body>
</html>

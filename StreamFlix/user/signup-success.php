<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    <title>Signup Success</title>
    <link rel="stylesheet" href="../style/signUpSuccess.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <!-- redirect after 5 seconds -->
    <meta http-equiv="refresh" content="5;url=login.php">

    <script>
        // set the initial countdown value 
        var countdown = 4;
        // update the countdown every second
        function updateCountdown() {
            if (countdown > 0) {
                document.getElementById("countdown").innerText = countdown;
                countdown--;
            }
        }
        // start the countdown  and update it every second
        setInterval(updateCountdown, 1000);
    </script>
</head>
<body>
    <div class="success-container">
        <i class='bx bx-check'></i>
        <h1>SUCCESS</h1>
        <p>You have SIGN UP an account successfully.<br>
        You can click the button below if you are not redirected
     </p>
        <a href="login.php" class="btn">SIGN IN</a>
        <p>You will be redirected in <span id="countdown" class="countdown">4</span> seconds.</p>
    </div>
</body>
</html>

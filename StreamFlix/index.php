<?php
session_start();
$is_logged_in = isset($_SESSION["user_id"]);

if (isset($_SESSION['logout_message'])) {
    echo "<script>alert('" . $_SESSION['logout_message'] . "');</script>";

    // Unset the message after displaying it
    unset($_SESSION['logout_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StreamFlix | Home</title>
    <link rel="stylesheet" href="style/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css"> <!--icon-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> <!--swiper-->
    <link rel="stylesheet" href=https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css /> <!--toggle-->
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script> <!--profile icon-->
</head>
<body>
    <header>
        <a href="#" class="logo">
            <img src="images/logo.png" alt="" class="logo">
        </a>
        <ul class="nav">
            <li> <a href="#" class="home-active">Home</a></li>
            <li> <a href="#recommendationSection">Recommendation</a></li>
            <li> <a href="#faqSection">FAQs</a></li>
            <li> <a href="contactUs/">Contact Us</a></li>
        </ul>
            <div style="left:150px"; class="toggle">
                <i style="margin-left: 4px;" class="fas fa-moon toggle-icon"></i>
                <i style="margin-right: 4px;"class="fas fa-sun toggle-icon"></i>
                <div class="toggle-ball"></div>
            </div>
            
            <?php if ($is_logged_in): ?>
            <div class="profile-menu">
                <a href="#" class="profile-toggle">
                    <i class='fas fa-user-alt'></i>
                    <?php 
                    if (isset($_SESSION['user_name']) && $_SESSION['user_name']) {
                        echo htmlspecialchars($_SESSION['user_name']);
                    } else {
                        echo "Profile";
                    }
                    ?>
                    <div class="arrow"><i class="fa-solid fa-caret-down"></i></div>
                </a>
                <div class="dropdown-menu">
                    <a href="user/profile.php">
                        <i style="margin-right: 8px;" class="fas fa-address-card"></i> View Profile
                    </a>
                    <a href="user/edit_profile.php">
                        <i style="margin-right: 8px;" class="fas fa-user-edit"></i> Edit Profile
                    </a>
                    <a href="cart/view_cart.php">
                        <i style="margin-right: 8px" class="fa-solid fa-cart-shopping"></i> View Cart
                    </a>
                    <a href="user/logout.php">
                        <i style="margin-right: 8px;" class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            <?php else: ?>
                <a href="user/login.php" class="button">Sign In</a>
            <?php endif; ?>
    </header>

    <!--swipe section-->
    <?php include("swiper/swipeSection.php");?> 

    <!--Recommandation section-->
    <?php include("recommendation/recommendation.php");?>

    <!--FAQ section-->
    <?php include("faq/faqSection.php");?>

    <!--Footer section-->
    <?php include("footer/footer.php");?>

    <!-- Swiper JS --> 
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="swiper/swiper.js"></script>

    <!-- FAQ JS -->
     <script src="faq/faq.js"></script>

    <!--Toggle-->
    <script src="toggle.js"></script>

    <!--Dropdown-->
    <script src="dropdown.js"></script>
</body>
</html>

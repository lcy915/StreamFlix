<?php
session_start();
$is_logged_in = isset($_SESSION["user_id"]);

// Check if the user has purchased the movie
$has_purchased = false;
$movie_name = "Jurassic Park"; // Adjust this according to the current movie

if ($is_logged_in) {
    require_once '../user/database.php';
    $user_id = $_SESSION['user_id'];
    
    // Check if the user has purchased the movie by querying the cart
    $query = "SELECT COUNT(*) AS count FROM cart WHERE user_id = ? AND product_name = ? AND purchased = 1";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("is", $user_id, $movie_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        $has_purchased = true;
    }
    
    $stmt->close();
    $mysqli->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StreamFlix | Jurrasic Park</title>
    <link rel="stylesheet" href="../style/styleDetail.css">
    <link rel="stylesheet" href="../style/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css"> <!--icon-->
    <link rel="stylesheet" href=https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href=https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css /> <!--toggle-->
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script> <!--profile icon-->

</head>
<body>
<header>
    <a href="/StreamFlix" class="logo">
        <img src="../images/logo.png" alt="" class="logo">
    </a>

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
                <a href="../user/profile.php">
                    <i style="margin-right: 8px;" class="fas fa-address-card"></i> View Profile
                </a>
                <a href="../user/edit_profile.php">
                    <i style="margin-right: 8px;" class="fas fa-user-edit"></i> Edit Profile
                </a>
                <a href="../cart/view_cart.php">
                    <i style="margin-right: 8px" class="fa-solid fa-cart-shopping"></i> View Cart
                </a>
                <a href="../user/logout.php">
                    <i style="margin-right: 8px;" class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <?php else: ?>
            <a href="../user/login.php" class="button">Sign In</a>
        <?php endif; ?>
</header>

     <!--Movie Detail Section-->

     <div id="Jurrasic-Park" class="movie-detail">
    <div class="backdrop-image" style="background-image: url('../images/jurassicPark.jpg')">
    </div>

    <figure class="poster-box-movie-poster">
        <img src="../images/jurassicPark.jpg" alt="Jurassic Park" class="img-cover">
    </figure>

    <div class="detail-box">
        <div class="detail-content">
            <h1 class="heading">Jurassic Park</h1>

            <div class="meta-list">
                <div class="meta-item">
                    <img src="../images/star.png" width="20" height="20" alt="rating">
                    <span class="span">8.2</span>
                </div>
                
                <div class="seperator"></div>
                
                <div class="meta-item">2h 7m</div>

                <div class="seperator"> </div>

                <div class="meta-item">1993</div>

                <div class="seperator"> </div>

                <div class="meta-item card-badge">PG-13</div>
            </div>

            <!-- Add a line break between meta-list and genre -->
            <br>
            
            <p class="genre">Action, Adventure</p>

            <!-- Add a line break between genre and overview -->
            <br>
            
            <p class="overview">
            Jurassic Park (1993), directed by Steven Spielberg, is a 
            groundbreaking science fiction adventure film based on Michael 
            Crichton's novel. The story is set on Isla Nublar, where a wealthy 
            entrepreneur, John Hammond, has created a theme park featuring 
            genetically engineered dinosaurs. When a group of scientists and 
            Hammond's grandchildren visit the island for a preview, things 
            spiral out of control as the park's security systems fail, allowing 
            the dinosaurs to roam freely. A fight for survival ensues as the 
            visitors must escape the deadly creatures, including the terrifying 
            Tyrannosaurus rex and clever Velociraptors.

            <p>
            The film is known for its pioneering use of CGI and animatronics, 
            creating realistic dinosaurs, and became a major cultural milestone, 
            influencing visual effects and the blockbuster film industry. Jurassic 
            Park is also celebrated for its iconic score by John Williams and its 
            thrilling exploration of the ethical dangers of tampering with nature.
            </p>
            </p>

            <!-- Add a line break between overview and detail-list -->
            <br>
            
            <ul class="detail-list">
                <div class="list-item">
                    <p class="list-name">Staring</p>
                    <p>
                        Sam Neill, Laura Dern, Jeff Goldblum, Richard Attenborough,
                        Richard Attenborough, Ariana Richards, Bob Peck,
                        Martin Ferrero, Martin Ferrero, Samuel L. Jackson
                    </p>
                </div>

                <!-- Add a line break between overview and detail-list -->
                <br>

                <div class="list-item">
                    <p class="list-name">Directed By</p>
                    <p>
                        Steven Spielberg
                    </p>
                </div>
            </ul>

           <!-- Add to Cart Button -->
            <div class="add-to-cart">
                <form method="POST" action="../cart/add_to_cart.php">
                    <input type="hidden" name="product_name" value="Jurassic Park">
                    <input type="hidden" name="product_img_name" value="jurassicPark.jpg">
                    <input type="hidden" name="price" value="12.00">
                    <button type="submit" class="add-to-cart-button">
                        <i style="margin-right: 10px" class="fa-solid fa-cart-shopping"></i> Add to Cart
                    </button>
                </form>
            </div>

        </div>

        <!-- Trailers and Clips -->
    <div class="title-wrapper">
        <h3 class="title-large">Trailers and Clips</h3>
    </div>

    <div class="slider-list">
        <div class="slider-inner">
            <div class="video-card">
                <?php if ($has_purchased): ?>
                    <!-- Display video after purchase -->
                    <iframe src="https://www.youtube.com/embed/QWBKEmWWL38?si=rzU9NmdOxZ-Yx3Bn" width="820" height="461"></iframe>
                <?php else: ?>
                    <!-- Restrict access and display message if not purchased -->
                    <div class="blurred-video-wrapper">
                        <iframe src="https://www.youtube.com/embed/QWBKEmWWL38?si=rzU9NmdOxZ-Yx3Bn" width="820" height="461" class="blurred-video"></iframe>
                        <div class="blur-overlay">
                            <p>You need to purchase the movie to view the video.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
    </div>

    <!--Footer section-->
    <?php include("../footer/footer.php");?>
    
    <!--Dropdown-->
    <script src="dropdown.js"></script>
</body>
</html>
<?php
session_start();
$is_logged_in = isset($_SESSION["user_id"]);

// Check if the user has purchased the movie
$has_purchased = false;
$movie_name = "Spiderman: No Way Home"; // Adjust this according to the current movie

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
    <title>StreamFlix | Spiderman: No Way Home</title>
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

     <div id="Spiderman" class="movie-detail">
    <div class="backdrop-image" style="background-image: url('../images/spiderman.jpg')">
    </div>

    <figure class="poster-box-movie-poster">
        <img src="../images/spiderman.jpg" alt="Spiderman" class="img-cover">
    </figure>

    <div class="detail-box">
        <div class="detail-content">
            <h1 class="heading">Spiderman: No Way Home</h1>

            <div class="meta-list">
                <div class="meta-item">
                    <img src="../images/star.png" width="20" height="20" alt="rating">
                    <span class="span">8.2</span>
                </div>
                
                <div class="seperator"></div>
                
                <div class="meta-item">2h 28m</div>

                <div class="seperator"> </div>

                <div class="meta-item">2021</div>

                <div class="seperator"> </div>

                <div class="meta-item card-badge">PG-13</div>
            </div>

            <!-- Add a line break between meta-list and genre -->
            <br>
            
            <p class="genre">Superhero, Action, Adventure</p>

            <!-- Add a line break between genre and overview -->
            <br>
            
            <p class="overview">
            Spider-Man: No Way Home (2021), directed by Jon Watts, is a superhero 
            film that continues the story of Peter Parker, played by Tom Holland. 
            Following the revelation of his secret identity in the previous film, 
            Peter seeks the help of Doctor Strange, played by Benedict Cumberbatch, 
            to make the world forget that he is Spider-Man. However, their spell 
            goes awry, opening the multiverse and allowing villains from other 
            Spider-Man universes to enter Peter’s world. The film features appearances 
            from past Spider-Man villains, including Green Goblin, Doctor Octopus, 
            and Electro, as well as former Spider-Men Tobey Maguire and Andrew Garfield. It explores themes of identity, responsibility, and the consequences of seeking to alter reality.
            </p>

            <!-- Add a line break between overview and detail-list -->
            <br>
            
            <ul class="detail-list">
                <div class="list-item">
                    <p class="list-name">Staring</p>
                    <p>
                        Tom Holland, Zendaya, Benedict Cumberbatch, Jacob Batalon,
                        Jon Favreau, Jamie Foxx, Willem Dafoe, Alfred Molina,
                        Benedict Wong, Andrew Garfield, Tobey Maguire
                    </p>
                </div>

                <!-- Add a line break between overview and detail-list -->
                <br>

                <div class="list-item">
                    <p class="list-name">Directed By</p>
                    <p>
                        Jon Watts
                    </p>
                </div>
            </ul>

           <!-- Add to Cart Button -->
            <div class="add-to-cart">
                <form method="POST" action="../cart/add_to_cart.php">
                    <input type="hidden" name="product_name" value="Spiderman: No Way Home">
                    <input type="hidden" name="product_img_name" value="spiderman.jpg">
                    <input type="hidden" name="price" value="13.00">
                    <button type="submit" class="add-to-cart-button">
                        <i style="margin-right: 10px" class="fa-solid fa-cart-shopping"></i> Add to Cart
                    </button>
                </form>
            </div>

        </div>

        <!-- Trailers and Clips -->
    <div class="title-wrapper">
        <h3 class="title-large">Trailer and Clips</h3>
    </div>

    <div class="slider-list">
        <div class="slider-inner">
            <div class="video-card">
                <?php if ($has_purchased): ?>
                    <!-- Display video after purchase -->
                    <iframe src="https://www.youtube.com/embed/Vh1YQH_vEvc?si=PsMUsOe0goKujG7A" width="820" height="461"></iframe>
                <?php else: ?>
                    <!-- Restrict access and display message if not purchased -->
                    <div class="blurred-video-wrapper">
                        <iframe src="https://www.youtube.com/embed/Vh1YQH_vEvc?si=PsMUsOe0goKujG7A" width="820" height="461" class="blurred-video"></iframe>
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
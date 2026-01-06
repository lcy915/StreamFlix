<?php
session_start();
$is_logged_in = isset($_SESSION["user_id"]);

// Check if the user has purchased the movie
$has_purchased = false;
$movie_name = "Batman: The Dark Knight Rises"; // Adjust this according to the current movie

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
    <title>StreamFlix | Batman: The Dark Knight Rises</title>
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

     <div id="batman" class="movie-detail">
    <div class="backdrop-image" style="background-image: url('../images/batman.jpg')">
    </div>

    <figure class="poster-box-movie-poster">
        <img src="../images/batman.jpg" alt="batman" class="img-cover">
    </figure>

    <div class="detail-box">
        <div class="detail-content">
            <h1 class="heading">Batman: The Dark Knight Rises</h1>

            <div class="meta-list">
                <div class="meta-item">
                    <img src="../images/star.png" width="20" height="20" alt="rating">
                    <span class="span">7.8</span>
                </div>
                
                <div class="seperator"></div>
                
                <div class="meta-item">2h 56m</div>

                <div class="seperator"> </div>

                <div class="meta-item">2022</div>

                <div class="seperator"> </div>

                <div class="meta-item card-badge">PG-13</div>
            </div>

            <!-- Add a line break between meta-list and genre -->
            <br>
            
            <p class="genre">Superhero, Action, Mystery</p>

            <!-- Add a line break between genre and overview -->
            <br>
            
            <p class="overview">
            The Dark Knight Rises (2012) is the final installment in Christopher 
            Nolan's Batman trilogy. Eight years after the events of The Dark Knight, 
            Bruce Wayne (Batman) has retired, but Gotham faces a new threat from the 
            masked terrorist Bane. With the city on the brink of destruction, Bruce 
            is forced to don the Batman mantle once again. As Bane unleashes chaos, 
            Bruce finds an unexpected ally in Selina Kyle (Catwoman) and confronts 
            his own limitations. The film explores themes of redemption, fear, and 
            legacy, culminating in an epic conclusion.
            </p>

            <!-- Add a line break between overview and detail-list -->
            <br>
            
            <ul class="detail-list">
                <div class="list-item">
                    <p class="list-name">Staring</p>
                    <p>
                        Robert Pattinson, Zoë Kravitz, Jeffrey Wright, Colin Farrell,
                        Paul Dano, John Turturro, Andy Serkis, Peter Sarsgaard,
                        Barry Keoghan, Jayme Lawson
                    </p>
                </div>

                <!-- Add a line break between overview and detail-list -->
                <br>

                <div class="list-item">
                    <p class="list-name">Directed By</p>
                    <p>
                        Matt Reeves
                    </p>
                </div>
            </ul>

           <!-- Add to Cart Button -->
            <div class="add-to-cart">
                <form method="POST" action="../cart/add_to_cart.php">
                    <input type="hidden" name="product_name" value="Batman: The Dark Knight Rises">
                    <input type="hidden" name="product_img_name" value="batman.jpg">
                    <input type="hidden" name="price" value="16.00">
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
                    <iframe src="https://www.youtube.com/embed/GGZdoD7gYnE?si=Vr5d-ZSb_HV-oYpw" width="820" height="461"></iframe>
                <?php else: ?>
                    <!-- Restrict access and display message if not purchased -->
                    <div class="blurred-video-wrapper">
                        <iframe src="https://www.youtube.com/embed/GGZdoD7gYnE?si=Vr5d-ZSb_HV-oYpw" width="820" height="461" class="blurred-video"></iframe>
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
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

require_once '../user/database.php'; // Adjust the path to your database connection file

$user_id = $_SESSION['user_id'];

// Get only the cart items that haven't been purchased yet (purchased = 0)
$query = "SELECT * FROM cart WHERE user_id = ? AND purchased = 0";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../style/cartStyle.css">
</head>
<body>

<div class="cart-container">
    <div class="cart-header">
        My Cart
    </div>
    <br>
    <a href="/StreamFlix" title="Return to Home">
        <i class="fa fa-chevron-circle-left" style="font-size:30px; color:red;"></i>
    </a>
    <?php
    while ($row = $result->fetch_assoc()) {
        echo "<div class='cart-item'>";
        echo "<img src='../images/{$row['product_img_name']}' alt='{$row['product_name']}'>";
        echo "<div class='product-name'>{$row['product_name']}</div>";
        echo "<div class='product-price'>\${$row['price']}</div>";
        
        // Add a form with a hidden input for product ID and a remove button
        echo "<form method='POST' action='remove_from_cart.php' style='display:inline-block;'>";
        echo "<input type='hidden' name='product_id' value='{$row['id']}'>";
        echo "<button type='submit' class='remove-btn'><i class='bx bx-trash'></i></button>"; // Trash icon
        echo "</form>";

        echo "</div>";
        $total_price += $row['price'];
    }
    ?>

    <p class="total-price">Total: $<?php echo number_format($total_price, 2); ?></p>

    <form method="POST" action="process_checkout.php">
        <button style="margin-left: 185px;" type="submit" class="checkout-btn">Checkout</button>
    </form>
</div>

<?php
$stmt->close();
$mysqli->close();
?>

</body>
</html>
    
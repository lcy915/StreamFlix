<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

require_once '../user/database.php'; // Ensure this file initializes $mysqli

$user_id = $_SESSION['user_id'];
$product_name = $_POST['product_name'];
$product_img_name = $_POST['product_img_name'];
$price = $_POST['price'];

// Check if the item already exists in the cart
$query = "SELECT COUNT(*) FROM cart WHERE user_id = ? AND product_name = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("is", $user_id, $product_name);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count > 0) {
    // Item already in the cart
    $message = "This movie is already in your cart!";
} else {
    // Insert the product into the cart table
    $query = "INSERT INTO cart (user_id, product_name, product_img_name, price) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("isss", $user_id, $product_name, $product_img_name, $price);

    // Check if the query was successful
    if ($stmt->execute()) {
        $message = "Movie added to cart successfully!";
    } else {
        $message = "Failed to add movie to cart!";
    }

    $stmt->close();
}

$mysqli->close();

// Use JavaScript alert to show the message and redirect
echo "<script type='text/javascript'>
    alert('$message');
    window.location.href = '../index.php';
</script>";
?>
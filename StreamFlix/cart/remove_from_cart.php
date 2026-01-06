<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

require_once '../user/database.php'; // Adjust the path to your database connection file

// Check if product_id is set
if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'];

    // Delete the item from the cart table
    $query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $product_id, $user_id);
    $stmt->execute();
    
    // Redirect back to the cart page after deletion
    header("Location: view_cart.php");
    exit();
} else {
    // Redirect if no product ID is provided
    header("Location: view_cart.php");
    exit();
}

$stmt->close();
$mysqli->close();
?>

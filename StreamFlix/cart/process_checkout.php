<?php
session_start();
$is_logged_in = isset($_SESSION["user_id"]);

if ($is_logged_in) {
    require_once '../user/database.php';
    $user_id = $_SESSION['user_id'];

    // Check if there are any items in the cart to be purchased
    $check_query = "SELECT COUNT(*) FROM cart WHERE user_id = ? AND purchased = 0";
    $check_stmt = $mysqli->prepare($check_query);
    $check_stmt->bind_param("i", $user_id);
    $check_stmt->execute();
    $check_stmt->bind_result($cart_count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($cart_count > 0) {
        // Mark movies as purchased
        $query = "UPDATE cart SET purchased = 1 WHERE user_id = ? AND purchased = 0";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            $message = "Checkout successful! You can now view your movie.";
        } else {
            $message = "Checkout failed. Please try again.";
        }

        $stmt->close();
    } else {
        $message = "No movies in the cart to checkout.";
    }

    $mysqli->close();
} else {
    header("Location: ../user/login.php");
    exit();
}

// Use JavaScript alert to show the message and redirect
echo "<script type='text/javascript'>
    alert('$message');
    window.location.href = '../index.php';
</script>";
?>

<?php

$mysqli = require __DIR__ . "/database.php";

$name_error = $email_error = $password_error = $general_error = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $name_error = "Name is required";
    } else {
        // Check if the name already exists
        $name = $_POST["name"];
        $sql = "SELECT id FROM user WHERE name = ?";
        $stmt = $mysqli->stmt_init();

        if (!$stmt->prepare($sql)) {
            $general_error = "SQL error: " . $mysqli->error;
        } else {
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $name_error = "Name is already taken";
            }
        }
    }

    if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_error = "Valid email is required";
    } else {
        // Check if the email already exists
        $email = $_POST["email"];
        $sql = "SELECT id FROM user WHERE email = ?";
        $stmt = $mysqli->stmt_init();

        if (!$stmt->prepare($sql)) {
            $general_error = "SQL error: " . $mysqli->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $email_error = "Email is already taken";
            }
        }
    }

    if (strlen($_POST["password"]) < 8) {
        $password_error = "Password must be at least 8 characters";
    } elseif (!preg_match("/[a-z]/i", $_POST["password"])) {
        $password_error = "Password must contain at least one letter";
    } elseif (!preg_match("/[0-9]/", $_POST["password"])) {
        $password_error = "Password must contain at least one number";
    } elseif ($_POST["password"] !== $_POST["password_confirmation"]) {
        $password_error = "Passwords must match";
    }

    if (empty($name_error) && empty($email_error) && empty($password_error) && empty($general_error)) {
        // Proceed with the password hashing and user insertion
        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $sql = "INSERT INTO user (name, email, password_hash)
                VALUES (?, ?, ?)";

        $stmt = $mysqli->stmt_init();

        if (!$stmt->prepare($sql)) {
            $general_error = "SQL error: " . $mysqli->error;
        } else {
            $stmt->bind_param("sss", $name, $email, $password_hash);

            if ($stmt->execute()) {
                header("Location: signup-success.php");
                exit;
            } else {
                $general_error = "SQL error: " . $mysqli->error;
            }
        }
    }
}
?>

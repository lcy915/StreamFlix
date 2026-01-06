<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Contact Us</title>

    <meta charset="UTF-8">
    <link rel="stylesheet" href="../style/contactUsStyle.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css"> <!--icon-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> <!--swiper-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    
</head>
<body>

<?php
// Start the session
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to the login page
    header("Location: ../user/login.php");
    exit();
}

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "StreamFlix";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in user's ID from the session
$user_id = $_SESSION['user_id'];

// Retrieve user details
$sql = "SELECT name, email FROM user WHERE id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $username = $user['name'];
    $email = $user['email'];
} else {
    // Handle the case where user details are not found
    $username = '';
    $email = '';
}


// Initialize a variable to track if the ticket was created
$ticket_created = false;

// Initialize error variables and field values
$phonenumber = $category = $occurDate = $subject = $description = '';
$phonenumber_error = $category_error = $subject_error = $description_error = '';
$errors = false;

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate the form fields
    if (empty($_POST['phonenumber'])) {
        $phonenumber_error = 'Contact number is required.';
        $errors = true;
    } else {
        $phonenumber = $_POST['phonenumber'];
    }

    if (empty($_POST['category'])) {
        $category_error = 'Category is required.';
        $errors = true;
    } else {
        $category = $_POST['category'];
    }

    if (empty($_POST['subject'])) {
        $subject_error = 'Subject is required.';
        $errors = true;
    } else {
        $subject = $_POST['subject'];
    }

    if (empty($_POST['description'])) {
        $description_error = 'Description is required.';
        $errors = true;
    } else {
        $description = $_POST['description'];
    }

    // If no errors, proceed with inserting the ticket
    if (!$errors) {
        $occurDate = $_POST['occurDate'] ?: NULL;  // Allow occurDate to be optional
        $posted = date('Y-m-d H:i:s');  // Set the posted attribute to the current date and time

        // Insert the ticket, linking it with the user
        $sql = "INSERT INTO ticket (user_id, username, email, phonenumber, category, occurDate, subject, description, posted) 
                VALUES ('$user_id', '$username', '$email', '$phonenumber', '$category', '$occurDate', '$subject', '$description', '$posted')";

        if ($conn->query($sql) === TRUE) {
            $ticket_created = true;

            // Clear the form fields after successful submission
            $phonenumber = $category = $occurDate = $subject = $description = '';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Close the database connection
$conn->close();
?>

<!-- Navigation -->
<header>
    <a href="/StreamFlix" class="logo">
        <img src="../images/logo.png" alt="" class="logo">
    </a>
    <div style="left:10px;" class="toggle">
        <i style="margin-left: 4px;" class="fas fa-moon toggle-icon"></i>
        <i style="margin-right: 4px;" class="fas fa-sun toggle-icon"></i>
        <div class="toggle-ball"></div>
    </div>
</header>

<!-- HTML form for creating ticket -->
<form method="post">
  <h1>Submit a ticket</h1>
  <br>

  <label for="username">Contact Name:</label>
  <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly><br><br>

  <label for="email">Email:</label>
  <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly><br><br>

  <label for="phonenumber">Contact number:</label>
  <input type="tel" id="phonenumber" name="phonenumber" value="<?php echo htmlspecialchars($phonenumber); ?>">
  <span class="error"><?php echo $phonenumber_error; ?></span>
  <br><br>

  <label for="category">Category:</label>
  <select id="category" name="category">
      <option value="">Select a category</option>
      <option value="GE" <?php echo ($category == 'GE') ? 'selected' : ''; ?>>General Enquiries</option>
      <option value="MR" <?php echo ($category == 'MR') ? 'selected' : ''; ?>>Movies related</option>
      <option value="CO" <?php echo ($category == 'CO') ? 'selected' : ''; ?>>Compliment</option>
  </select>
  <span class="error"><?php echo $category_error; ?></span>
  <br><br>

  <label for="occurDate">Occur Date:</label>
  <input type="date" id="occurDate" name="occurDate" value="<?php echo htmlspecialchars($occurDate); ?>"><br><br>

  <label for="subject">Subject:</label>
  <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>">
  <span class="error"><?php echo $subject_error; ?></span>
  <br><br>

  <label for="description">Description:</label>
  <textarea id="description" name="description"><?php echo htmlspecialchars($description); ?></textarea>
  <span class="error"><?php echo $description_error; ?></span>
  <br><br>

  <input type="submit" name="submit" value="Submit">
</form>

<!-- Display alert if the ticket was created successfully -->
<script>
  <?php if ($ticket_created): ?>
    alert('New ticket created successfully');
  <?php endif; ?>
</script>

<!-- Style for error messages -->
<style>
  .error {
    color: red;
    font-size: 14px;
    margin-left: 10px;
  }
</style>

<!-- Footer section -->
<?php include("../footer/footer.php");?>

<!-- Toggle -->
<script src="../toggle.js"></script>

</body>
</html>
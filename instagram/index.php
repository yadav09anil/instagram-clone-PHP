<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="mainbody">

        <div class="logo"> <img src="image/logo.png" alt=""></div>
        <form action="#" method="post">
        <div class="username">
            <input type="text" placeholder=" Username" name="username" required>
        </div>
        <div class="password">
            <input type="password" placeholder="Password" name="password" required>
        </div>
        <div class="button">
        <button type="submit" name="button1">Login</button>
</form>
        <div class="or">
            <p>OR</p>
        </div>

        <div class="forgot">
                <a href="forgot.php">Forgot Password ?</a>
        </div>
        </div>

        <div class="bottom">
            <p>Don't have an account? <a href="signup.php">Sign up</a>
            </p>
        </div>
        
    </div>
    
</body>
</html>


<?php
// Check if form is submitted
if (isset($_POST['button1'])) {
    // Retrieve and sanitize input data
    $username = $_POST['username'];
    $password = $_POST['password'];

    session_start();    
    $_SESSION['username'] = $username;

    // Validate input data (you might want to add more validation here)
    if (empty($username) || empty($password)) {
        echo "<script>alert('Please fill all the fields');</script>";
        exit();
    }

    // Database connection
    $con = new mysqli("localhost", "root", "", "instagram");

    // Check connection
    if ($con->connect_errno) {
        echo "Connection failed: " . $con->connect_error;
        exit();
    }

    // Prepare SQL query to fetch password based on username or phone number
    $query = "SELECT * FROM signup1 WHERE username = ? OR phone = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ss", $username, $username); // Use "s" for string parameter

    // Execute query
    $stmt->execute();

    // Get result
    $result = $stmt->get_result();

    // Check if user exists
    
    if ($result->num_rows == 1) {
        // User exists, fetch the password
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];

        // Verify password

        if ($password === $stored_password) {
            // Password matches, redirect to home.html
            header("Location: home.php");
            exit();
            
        }
        
        else {
            // Password does not match
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        // User does not exist
        echo "<script>alert('User does not exist');</script>";
    }

    // Close statement and database connection
    // $stmt->close();
    // $con->close();

   
    // echo $username;
    
    
}

?>

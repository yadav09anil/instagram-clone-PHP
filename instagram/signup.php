<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body >
<body style=" background-image: url(image/bg.jpeg); background-size: cover;" >

    <div class="mainbody">

        <div class="logo"> <img src="image/logo.png" alt=""></div>

        <div class="text">
            <p>Sign up to see photos and videos from your friends.</p>
        </div>
        <form action="#" method="post">
            
        <div class="phone">
            <input type="number" placeholder="Phone Number" name="phone" required>
        </div>
        <div class="fullname">
            <input type="text" placeholder="Full Name" name="fullname" required>
        </div>
        <div class="username">
            <input type="text" placeholder="Username" name="username" required>
        </div>
        <div class="password1">
            <input type="password" placeholder="Password" name="password" required>
        </div>

        <div class="password2">
            <input type="password" placeholder="Re-Enter Password" name="password2" required>
        </div>

        
        <div class="button">
       
        <button type="submit" name="button1">Signup</button>
        </div>  
    </form>
        <div class="terms1"> <p>People who use our service may have uploaded your contact information to Instagram.</p>
        <a href="">Learn More</a>
        </div>

        <div class="terms2"> <p>By signing up, you agree to our Terms , Privacy Policy and Cookies Policy .</p>
        
        </div>


        <div class="bottom">
            <p>Have an account? <a href="index.php">Log in</a>
            </p>
        </div>
        
    </div>
    
</body>
</html>



<?php

if (isset($_POST['button1'])) {
    // Retrieve and sanitize input data
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];
    
    // Check if any field is empty
  
    if (empty($username) || empty($fullname) || empty($phone) || empty($password) || empty($password2)) {
        
        echo "<script>alert('Please fill all the fields');</script> ";
        exit();
    }
    
    // Check if passwords match
   
     if ($password !== $password2) {
        echo "<script>alert('Passwords do not match. Please try again');</script>";
      exit();
     }
    
     

    // Establish database connection
    $con = new mysqli("localhost", "root", "", "instagram");
    
    // Check connection
    if ($con->connect_errno) {
        echo "Connection failed: " . $con->connect_error;
        exit();
    }

    // Escape variables for security
    $username = $con->real_escape_string($username);
    $fullname = $con->real_escape_string($fullname);
    $phone = $con->real_escape_string($phone);
    $password = $con->real_escape_string($password);
    
   
    
    // Check if username already exists
    $check_query = "SELECT * FROM signup1 WHERE username = '$username'";
    $result = $con->query($check_query);
    
    if ($result->num_rows > 0) {
        $message = "Username '$username' already exists. Please choose a different username";
        echo "<script>alert('" . addslashes($message) . "');</script>";
    }
    
    
    else {
        // Insert new record
        $insert_query = "INSERT INTO signup1 (username, fullname, phone, password) VALUES ('$username', '$fullname', '$phone', '$password')";

        
        if ($con->query($insert_query)) {
            // Output success message
            echo "
                <script>alert('Registration successful!');</script> ";
        } else {
            echo "Query problem: " . $con->error;
        }
    }

    // Close connection
    $con->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot</title>
    <link rel="stylesheet" href="forgot.css">
</head>
<body>

    <div class="mainbody">

        <div class="logo"><img src="image/logo.png" alt=""></div>

        <div class="text">
            <p>Change your Password</p>
        </div> 
        <form action="#" method="post">
        <div class="phone">
            <input type="number" placeholder="Phone Number" name="phone" required >
        </div>
        <div class="username">
            <input type="text" placeholder="Username" name="username" required>
        </div>
        <div class="password1">
            <input type="password" placeholder="New Password"name="password" required>
        </div>

        <div class="password2">
            <input type="password" placeholder="Re-Enter Password"name="password2" required>
        </div>

        <div class="button">
        <button type="submit" name="button1">Set New Password</button>

        </div>
</form>

        <div class="bottom">
            <p>Create New Account : <a href="signup.php">Yes</a>
            </p>
    
                <h4>OR</h4>

                <p>Have an account? <a href="index.php">Log in</a>
                </p>
        </div>
    </div>
</body>
</html>


<?php
if (isset($_POST['button1'])) {
    // Retrieve and sanitize input data
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

   // Check if any field is empty
  
   if (empty($username) || empty($phone) || empty($password) || empty($password2)) {
        
    echo "<script>alert('Please fill all the fields');</script>";
    exit();
}


    // Validate input data (e.g., check if passwords match, etc.)
    if ($password !== $password2) {
        echo "<script>alert('Passwords do not match');</script>";
        exit();
    }

    // // Hash the password
    // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Database connection
    $con = new mysqli("localhost", "root", "", "instagram");
    
    // Check connection
    if ($con->connect_errno) {
        echo "Connection failed: " . $con->connect_error;
        exit();
    }
    
    // Prepared statement to prevent SQL injection
    $query = "SELECT * FROM signup1 WHERE phone = ? AND username = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ss", $phone, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Phone number and username exist, proceed to update password
        
        // Update password query with hashed password
        $updateQuery = "UPDATE signup1 SET password = ? WHERE phone = ? AND username = ?";
        $stmt = $con->prepare($updateQuery);
        $stmt->bind_param("sss", $password, $phone, $username);
        
        
        if ($stmt->execute()) {
            echo "<script>alert('Password updated successfully');</script>";
        } else {
            echo "Error updating password: " . $con->error;
        }
    } else {
        echo "<script>alert('Phone number or username does not exist');</script>";
    }
    
    // Close statement and database connection
    $stmt->close();
    $con->close();
}

?>
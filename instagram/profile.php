<?php
session_start();

// Database connection details (replace with your actual credentials)
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "instagram";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to display profile information
function displayProfileInfo($conn, $username) {
    // Prepare SQL query to fetch user details
    $sql = "SELECT `fullname` FROM `signup1` WHERE `username` = '$username'";
    // Execute SQL query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            $fullname = $row["fullname"];
            echo "<h3>$fullname</h3>";
            echo "<h4>@$username</h4>";
        }
    }
}

// Handle profile image update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded without errors
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        // Validate file type
        $allowed_types = array("image/jpeg", "image/png", "image/gif");
        $file_type = $_FILES["image"]["type"];

        if (!in_array($file_type, $allowed_types)) {
            die("Error: Only JPG, PNG, and GIF files are allowed.");
        }

        // Generate unique filename
        $filename = uniqid() . '_' . $_FILES["image"]["name"];

        // Upload directory
        $upload_dir = "uploads/";

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $upload_dir . $filename)) {
            // File successfully uploaded

            // Retrieve username from session
            $username = $_SESSION['username'];

            // Update profile image in database
            $stmt = $conn->prepare("UPDATE signup1 SET profile_image = ? WHERE username = ?");
            $stmt->bind_param("ss", $filename, $username);

            if ($stmt->execute()) {
                

                // Update session variable
                $_SESSION['profile_image'] = $filename;
            } 

            $stmt->close();
        } 
    } 
}

// Retrieve profile image for display
$username = $_SESSION['username'];
$profile_image = 'uploads/profile1.png'; // Default profile image path
if (isset($_SESSION['profile_image'])) {
    $profile_image = 'uploads/' . $_SESSION['profile_image'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram</title>
    <link rel="stylesheet" href="profile2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Add your custom CSS styles here */
    </style>
</head>
<body>
    
    <div class="body">
        <div class="leftbox">
            <!-- Left sidebar navigation -->
            <div class="leftbox">

<div class="logo">
    <img src="image/logo.png" alt="logo">
</div>

<div class="container"> <a href="home.php"> Home</a></div>
    <div class="container"> <a href="search.php"> Search</a></div>
    <div class="container"> <a href="explore.html"> Explore</a></div>
    <div class="container"> <a href="message.html"> Messages</a></div>
    <div class="container"> <a href="create.php"> Create Post</a></div>
    <div class="container"> <a href="profile.php"> Profile</a></div>
    
    

</div>
        </div>

        <div class="middlebox">
            <div class="profile">
                <div class="profiletop">
                    <div class="profileimage">
                        <img src="<?php echo $profile_image; ?>" alt="Profile Picture">
                    </div>
                    <div class="profiledetail">
                        <div class="info">
                            <h2>0 Posts</h2>
                            <h2>0 Followers</h2>
                            <h2>0 Following</h2>
                        </div>
                        <div class="name">
                            <div class="username">
                                <?php displayProfileInfo($conn, $username); ?>
                            </div>
                        </div>
                    </div>
                    <div class="updateform">
                        <form action="#" method="post" enctype="multipart/form-data">
                            <label for="image">Update Profile Picture:</label>
                            <input type="file" id="image" name="image" accept="image/*" required >
                            <input type="submit" value="Upload">
                        </form>
                        <div class="messageprint">
                            <!-- Form processing messages -->

                            <p><?php


// Database connection details (replace with your actual credentials)
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "instagram";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded without errors
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        // Validate file type
        $allowed_types = array("image/jpeg", "image/png", "image/gif");
        $file_type = $_FILES["image"]["type"];

        // if (!in_array($file_type, $allowed_types)) {
        //     die("Error: Only JPG, PNG, and GIF files are allowed.");
        // }


        // Generate unique filename
        $filename = uniqid() . '_' . $_FILES["image"]["name"];

        // Upload directory
        $upload_dir = "uploads/";

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $upload_dir . $filename)) {
            // File successfully uploaded

            // Retrieve username from session (you may modify this part according to your session structure)
            $username = $_SESSION['username'];

            // Prepare and bind SQL statement to insert image filename into database
            $stmt = $conn->prepare("UPDATE signup1 SET profile_image = ? WHERE username = ?");
            $stmt->bind_param("ss", $filename, $username);

            // Execute the statement
            if ($stmt->execute()) {
                echo "Profile Updated Successfully";

                // Display the uploaded image
                echo "<h2>Uploaded Image:</h2>";
                // echo "<img src='$upload_dir$filename' alt='Uploaded Image'>";
              
            
            } 

            $stmt->close();
        } else {
            echo "Profile Updated .";
        }
    } 
}

// Close database connection
$conn->close();
?>
</p>
                        </div>
                    </div>
                </div>
                
                <div class="postsection">
                    <!-- Display instaposts section -->

                    <div class="head">
            <h4>Post</h4>
             </div>

             <div class="postbody">

             <?php
    

    // Accessing session variables
    $username = $_SESSION['username'];
    $p1 = isset($_SESSION['Image']) ? $_SESSION['Image'] : null;

    // Set default image if session image is empty
    if ($p1 === null || empty($p1)) {
        $p1 = 'profile1.png';
    }
    $image = 'uploads/'.$p1;

    // Database connection details (replace with your actual credentials)
    $servername = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "instagram";

    // Create connection
    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL query to fetch user details
    $sql = "SELECT `fullname`, `phone`, `password` FROM `signup1` WHERE `username` = '$username'";

    // Execute SQL query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            $fullname = $row["fullname"];
        }
    } else {
        echo "No data found for this username.";
    }

    // Close database connection
    $conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instaposts</title>
    <style>
        .instapost-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .post {
            height: 300px;
            width: 303px; 
            margin-bottom: 20px;
            background-color: black;
            border-radius: 20px;
            margin-left: 10px;
            margin-top: 10px;
            /* opacity: .6; */
            /* overflow: hidden;  */
        }

        .post img {
            height: 300px   ;
            width: 303px;
            /* object-fit: cover;  */
            border-radius: 20px;
        
           
        }

        

        
    </style>
</head>
<body>

<!-- PHP Code to display instaposts -->
<?php
    // Initialize arrays to store instaposts and captions
    $instaposts = isset($_SESSION['instaposts']) ? $_SESSION['instaposts'] : array();
   

    // Reverse the arrays to display latest posts first
    $instaposts = array_reverse($instaposts);
    

    if (!empty($instaposts)) {
        echo "<div class='instapost-container'>"; // Container for all posts

        foreach ($instaposts as $index => $instapost) {
          

            // Output the post
            echo "<div class='post'>";
            echo "<img src='$instapost' ' height: 300px;  width: 303px; border-radius: 20px;' >";
            
            echo "</div>";
        }

        echo "</div>"; // Close container div
    } 
?>

</body>
</html>

                
   
               
             </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

<?php
// Close database connection

?>

<?php
session_start();

// Initialize arrays to store instaposts and captions
$instaposts = isset($_SESSION['instaposts']) ? $_SESSION['instaposts'] : array();
$captions = isset($_SESSION['captions']) ? $_SESSION['captions'] : array();

// If new image and message are submitted, process them
if (isset($_POST['submit'])) {
    // File upload handling
    if(isset($_FILES['new_instapost'])) {
        $file_name = $_FILES['new_instapost']['name'];
        $file_temp = $_FILES['new_instapost']['tmp_name'];
        $file_size = $_FILES['new_instapost']['size'];
        $file_type = $_FILES['new_instapost']['type'];

        // Check if the file is an image
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
        if(in_array($file_type, $allowed_types)) {
            // Move the uploaded file to a directory of your choice
            $upload_directory = 'posts/'; // Specify the directory where you want to store uploaded images
            $target_path = $upload_directory . $file_name;

            if(move_uploaded_file($file_temp, $target_path)) {
                // Add new instapost and caption to arrays
                $instaposts[] = $target_path; // Store the path to the uploaded image
                $new_caption = $_POST['new_caption'];
                $captions[] = $new_caption;
                
                // Update session variables
                $_SESSION['instaposts'] = $instaposts;
                $_SESSION['captions'] = $captions;
            } else {
                echo "Failed to move uploaded file.";
            }
        } else {
            echo "Invalid file type. Allowed types: jpg, jpeg, png, gif";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram</title>
    <link rel="stylesheet" href="create.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    
<div class="body">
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

    <div class="middlebox">
        <div class="postbody">
            <div class="head">
                <h4>Make a Post</h4>
            </div>

            <div class="postform">
                <form method="POST" enctype="multipart/form-data">
                    <label for="new_image">Select Image :</label>
                    <input type="file" id="new_image" name="new_instapost" accept="image/*" required>
                    <br>
                    <label for="new_message">Caption :</label>
                    <input type="text" id="new_message" name="new_caption" required>
                    <br>
                    <input type="submit" name="submit" value="Post">
                </form>
            </div>
        </div>
    </div>
      
</div>

</body>
</html>

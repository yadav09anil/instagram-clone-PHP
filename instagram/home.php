<?php
    // Starting or resuming a session
    session_start();

   // Accessing session variables
   $username = $_SESSION['username'];
  
   $profile_image = 'uploads/profile1.png'; // Default profile image path
   if (isset($_SESSION['profile_image'])) {
       $profile_image = 'uploads/' . $_SESSION['profile_image'];
   }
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
        while($row = $result->fetch_assoc()) {
            $fullname = $row["fullname"];
            
           
        }
    } 
    else {
        echo "No data found for this username.";
    }

    // Close database connection
    $conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram</title>
    <link rel="stylesheet" href="home1.css">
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


    <div class="rightbox">
      <div class="requestbox">
        <p>Suggested for you</p>

        <div class="suggestion">
            <div class="suggestionprofile">
                <img src="image/profile1.png" alt="">
            </div>
            <div class="suggestionname">
                <p>Anil yadav</p>
            </div>
           <div class="follow">
            <a href="">follow</a>
           </div>   
        </div>

        <div class="suggestion">
            <div class="suggestionprofile"> <img src="image/profile1.png" alt="">
            </div>
            <div class="suggestionname">
                <p>Sarabpreet</p>
            </div>
           <div class="follow">
            <a href="">follow</a>
           </div>   
        </div>

        <div class="suggestion">
            <div class="suggestionprofile"> <img src="image/profile1.png" alt="">
            </div>
            <div class="suggestionname">
                <p>Preet Singh</p>
            </div>
           <div class="follow">
            <a href="">follow</a>
           </div>   
        </div>

        <div class="suggestion">
            <div class="suggestionprofile"> <img src="image/profile1.png" alt="">
            </div>
            <div class="suggestionname">
                <p>Diljot</p>
            </div>
           <div class="follow">
            <a href="">follow</a>
           </div>   
        </div>

        <div class="suggestion">
            <div class="suggestionprofile"> <img src="image/profile1.png" alt="">
            </div>
            <div class="suggestionname">
                <p>Vaibhav</p>
            </div>
           <div class="follow">
            <a href="">follow</a>
           </div>   
        </div>

 


      </div>
    </div>

    <div class="middlebox">
     
        <div class="story">

            <div class="profile"><?php  echo "<img src='$profile_image' "; ?> <img src="image/profile1.jpg" alt=""><p><?php echo $fullname;?></p> </div>
            <div class="profile"> <img src="image\story (1).jpg" alt=""><p>Shivam</p> </div>
            <div class="profile"> <img src="image\story (1).heic" alt=""><p>Anish</p> </div>
            <div class="profile"> <img src="image\story (2).jpg" alt=""><p>Mohit</p> </div>
            <div class="profile"> <img src="image\story (3).jpg" alt=""><p>Rohit</p> </div>
           
            <div class="profile"> <img src="image\story (4).jpg" alt=""><p>Prashant</p> </div>
            <div class="profile"> <img src="image\profile8.jpg" alt=""><p>Shivam</p> </div>
            <div class="profile"> <img src="image\profile7.jpg" alt=""><p>Ashok</p> </div>
            
        </div>

</body>
</html>
       

        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instaposts</title>
    <style>
        
.post{
    height: 440px;
    width: 500px;
   margin-left: 145px;
   margin-top: 50px;
   border: 2px solid rgba(0, 0, 0, 1);
}

.posttop{
    margin-top: 5px;
     height: 50px;
     width: 500px;
     display: flex; 
}
.posttop p{
    
    padding-top: 13px;
    padding-left: 4px;
    font-weight: bold;
    font-size: 15   px;
}

.postprofile{

    height: 40px;
    width: 40px;
    border-radius: 20px;
    margin-left: 10px;  
}

.postcenter{
    height: 300px;
    width:400px ;
    margin-left: 50px;
    
}
.postcenter img{
    height: 300px;
    width:400px ;
}
.postbottom{
    height: 100px;
    width:500px ;
   
    
}
.likesharecomment{
    height: 30px;
    width: 130px;
    margin-left: 30px;
    margin-top: 10px;
    display: flex;

}

.like ,.share ,.comment{
    height: 40px;
    width: 150px;
    font-size: 25px;
}

i:hover{
    color: rgb(255, 0, 0);
}


.caption{
height: 40px;
width: 470px;
margin-left: 30PX;
display: flex;

}

.caption h4{
    margin-top: 5px;
    font-size: 15px;
}
.caption p{
    margin-top: 5px;
    margin-left: 5px;
    font-size: 15px;
}

    </style>
</head>
<body>
   

    <!-- PHP Code to display instaposts -->
    <?php
// Initialize arrays to store instaposts and captions
$instaposts = isset($_SESSION['instaposts']) ? $_SESSION['instaposts'] : array();
$captions = isset($_SESSION['captions']) ? $_SESSION['captions'] : array();

// Reverse the arrays to display latest posts first
$instaposts = array_reverse($instaposts);
$captions = array_reverse($captions);

if (!empty($instaposts)) {
    echo "<div class='instapost-row'>";

    

    foreach ($instaposts as $index => $instapost) {
        $caption = isset($captions[$index]) ? $captions[$index] : 'Default Caption';

        echo "



        <div class='post'>
        <div class='posttop'> <img class='postprofile' src='$profile_image' >
        <p>$fullname</p>
        </div>
        <div class='postcenter'>
                <img src='$instapost' >
            
        </div>
        <div class='postbottom'>

            <div class='likesharecomment'>
                <div class='like'>
                    <i class='fa-regular fa-heart'></i>
                </div>

                <div class='comment'>
                    <i class='fa-regular fa-comment'></i>
                </div>

                <div class='share'>
                    <i class='fa-regular fa-share-from-square'></i>
                </div>
              
            </div>
               <div class='caption'>
                <h4>$fullname</h4>
                <p>$caption </p>
                
               </div> 
        </div>   
    </div>
";

    }
} 
?>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile2.jpg  " alt="">
            <p>Manan</p>
            </div>
            <div class="postcenter">
                    <img src="image/post0.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> Manan</h4>
                    <p> Taj Mahal</p>
                    
                   </div> 
            </div>   
        </div>

        <div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile3.jpg  " alt="">
            <p>anuragmishra.05</p>
            </div>
            <div class="postcenter">
                    <img src="image/post1.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> anuragmishra.05</h4>
                    <p> Nature</p>
                    
                   </div> 
            </div>
            
        </div>
       
        <div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile4.jpg  " alt="">
            <p>yadav_sumit01</p>
            </div>
            <div class="postcenter">
                    <img src="image/post2.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> yadav_sumit01</h4>
                    <p> Super Car</p>
                    
                   </div> 
            </div>
            
        </div>

        <div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile5.jpg  " alt="">
            <p>abhinavldhwala</p>
            </div>
            <div class="postcenter">
                    <img src="image/post3.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> abhinavldhwala</h4>
                    <p> Paris</p>
                    
                   </div> 
            </div>
            
        </div>

        <div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile6.jpg  " alt="">
            <p>abhishek_offical01</p>
            </div>
            <div class="postcenter">
                    <img src="image/post4.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> abhishek_offical01</h4>
                    <p> Night View</p>
                    
                   </div> 
            </div>
            
        </div>  


        <div class="post">
            <div class="posttop"> <img class="postprofile" src="image/profile8.jpg  " alt="">
            <p>shiv4m__</p>
            </div>
            <div class="postcenter">
                    <img src="image/post.jpg" alt="">
                
            </div>
            <div class="postbottom">

                <div class="likesharecomment">
                    <div class="like">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <div class="comment">
                        <i class="fa-regular fa-comment"></i>
                    </div>

                    <div class="share">
                        <i class="fa-regular fa-share-from-square"></i>
                    </div>
                  
                </div>
                   <div class="caption">
                    <h4> shiv4m__</h4>
                    <p> My Friend !!! </p>
                    
                   </div> 
            </div>
            
        </div>  





    </div>


    
</div>
  
</body>
</html>

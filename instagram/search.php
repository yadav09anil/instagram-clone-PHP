<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="search.css">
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

            <div class="searchbox">
                <div class="searchtop">
                    <h1>Search</h1>
                </div>

                <div class="searchmid">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <input type="text" name="fullname" placeholder="Find New Friedns">
                        <button type="submit">Search</button>
                    </form>
                </div>

                <div class="searchbottom">
                    <?php 
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

                        $fullname = $_POST['fullname'];

                        // Use prepared statement to prevent SQL injection
                        $sql = "SELECT username FROM signup1 WHERE fullname = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $fullname); // "s" indicates $fullname is a string
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            // Output data of each row
                            while ($row = $result->fetch_assoc()) {
                                // Store or use the fetched data
                                $username = $row["username"];
                                echo "<div class='searchresult'>
                                    <div class='profile'> <img src='image/profile1.png'></div>
                                    <div class='username'><h3>$fullname</h3><h4>@$username</h4></div>
                                </div>";
                            }
                        } else {
                            echo "<p>No data found for this name.</p>";
                        }

                        // Close statement and connection
                        $stmt->close();
                        $conn->close();
                    }
                    ?>
                </div>
            </div>

        </div>

    </div>

</body>
</html>

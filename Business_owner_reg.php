<?php 
	require 'dbconfig/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FL Near Me</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar">
    <div class="logo">FL Near Me</div> 
        
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.html">Home</a></li>
            <li><a href="#">About</a></li>
            <li class="dropdown">
                <a href="#">Seller ▾</a>
                <ul class="dropdown-menu">     
                    <li><a href="seller_profile.php">Seller Profile</a></li>
                    <li><a href="Business_owner_reg.php">Seller Register</a></li>
                    <li><a href="seller_login.php">Seller Login</a></li>
                    </ul>
            </li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>

    <!-- Navbar End -->

    <!-- Body start -->
    <div class="contact-box">
        <h2>Join as Business Owner</h2>
        <form method="post" action="" enctype="multipart/form-data">
            <h5>Full Name</h5>
            <input name="fullname" type="text" placeholder="Your Name" required>
            <h5>Email Address</h5>
            <input name="email" type="email" placeholder="your.email@example.com" required>
            <h5>Password</h5>
            <input name="password" type="password" placeholder="your password" required>
            <h5>WhatsApp Number</h5>
            <input name="whatsapp" type="text" placeholder="+27 XX XXX XXXX" required>
            <h5>City /Suburb</h5>
            <input name="location" type="text" placeholder="Enter your city or suburb" required>
            <h5>Upload profile picture</h5>
            <input type="file" name="profile_pic" accept="image/*">
            <h5>Short Bio</h5>
            <textarea name="bio" placeholder="Tell us about yourself..." rows="5" required></textarea>


            <button name="submit_btn" type="submit">Register</button>

            <a href="seller_login.php">I already have an account</a>
        </form>

<?php
if (isset($_POST['submit_btn'])) {

    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $whatsapp = trim($_POST['whatsapp']);
    $location = trim($_POST['location']);
    $bio      = trim($_POST['bio']);
    $status   = "Pending";

    $query= "select * from userinformation WHERE email='$email' or whatsapp='$whatsapp' ";
	$query_run = mysqli_query($con,$query);
					
	if(mysqli_num_rows($query_run)>0)
	{
		// there is already a user with the same username
		echo '<script type="text/javascript"> alert("User already exists.. try another email/whatsapp number") </script>';
	}
    else 
        {


            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Default profile picture
            $profilePic = 'default-profile.jpg';

            // Handle profile picture upload
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

                $filename = time() . '_' . basename($_FILES['profile_pic']['name']);
                $targetFile = $uploadDir . $filename;

                $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif'];

                if (in_array($fileType, $allowed)) {
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
                        $profilePic = $filename;
                    } else {
                        echo "<script>alert('Error uploading profile picture');</script>";
                    }
                } else {
                    echo "<script>alert('Only JPG, PNG & GIF files are allowed');</script>";
                }
            }

            // Begin transaction
            mysqli_begin_transaction($con);

            try {
                // 1️⃣ Insert into users
                $stmt1 = mysqli_prepare($con, "INSERT INTO users (email, password) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt1, "ss", $email, $hashedPassword);
                mysqli_stmt_execute($stmt1);

                $userId = mysqli_insert_id($con);

                // 2️⃣ Insert into userinformation with profile picture
                $stmt2 = mysqli_prepare(
                    $con,
                    "INSERT INTO userinformation (userid, fullname, email, whatsapp, location, bio, profile_pic)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($stmt2, "issssss", $userId, $fullname, $email, $whatsapp, $location, $bio, $profilePic);
                mysqli_stmt_execute($stmt2);

                // 3️⃣ Insert into status
                $stmt3 = mysqli_prepare(
                    $con,
                    "INSERT INTO status (userid, verification_status) VALUES (?, ?)"
                );
                mysqli_stmt_bind_param($stmt3, "is", $userId, $status);
                mysqli_stmt_execute($stmt3);

                mysqli_commit($con);

                echo '<script>alert("User registration details saved successfully. Please wait for administrator approval.");</script>';

            } catch (Exception $e) {
                mysqli_rollback($con);
                echo "Error: Something went wrong. " . $e->getMessage();
            }

        }

}
?>

    </div>

    <!-- JavaScript -->
    <script>
        // const menuToggle = document.querySelector('.menu-toggle'); 
        // const navLinks = document.querySelector('.nav-links');
        // menuToggle.addEventListener('click', () => { navLinks.classList.toggle('show'); });
        function toggleMenu() 
        { document.getElementById("navLinks").classList.toggle("show"); }

        
    </script>

</body>


<footer class="site-footer">
  <div class="footer-container">
    <!-- Company info -->
    <div class="footer-company">
      <h3>FL Near Me</h3>
      <p>Connecting you with verified Forever Living business owners near you.</p>
    </div>

    <!-- Social media -->
    <div class="footer-social">
      <h4>Follow Us</h4>
      <div class="social-links">
        <a href="https://www.facebook.com" target="_blank">Facebook</a>
        <a href="https://www.instagram.com" target="_blank">Instagram</a>
        <a href="https://www.twitter.com" target="_blank">Twitter</a>
        <a href="https://www.whatsapp.com" target="_blank">WhatsApp</a>
      </div>
    </div>
  </div>

  <!-- Bottom copyright -->
  <div class="footer-bottom">
    <p>© 2026 FL Near Me. All rights reserved.</p>
  </div>
</footer>

</html>

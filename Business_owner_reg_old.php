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
<form method="post" action="">
    <h5>Full Name</h5>
    <input name="fullname" type="text" placeholder="Your Name" required>
    <h5>Email Address</h5>
    <input name="email" type="email" placeholder="your.email@example.com" required>
    <h5>Password</h5>
    <input name="password" type="text" placeholder="your password" required>
    <h5>WhatsApp Number</h5>
    <input name="whatsapp" type="text" placeholder="+27 XX XXX XXXX" required>
    <h5>City /Suburb</h5>
    <input name="location" type="text" placeholder="Enter your city or suburb" required>
    <h5>Short Bio</h5>
    <textarea name="bio" placeholder="Tell us about yourself..." rows="5" required></textarea>
    <button name="submit_btn" type="submit">Register</button>
</form>

<?php
// if(isset($_POST['submit_btn'])){
//     $fullname = $_POST['fullname'];
//     $email = $_POST['email'];
//     $whatsapp = $_POST['whatsapp'];
//     $location = $_POST['location'];
//     $bio = $_POST['bio'];

//     $query = "INSERT INTO userinformation (fullname, email, whatsapp, location, bio) 
//               VALUES ('$fullname', '$email', '$whatsapp', '$location', '$bio')";
//     $query_run = mysqli_query($con, $query);

//     if($query_run){
//         echo '<script>alert("User Registered.. Go to login page to login")</script>';
//     } else {
//         echo "Error: " . mysqli_error($con);
//     }
// }


if (isset($_POST['submit_btn'])) {

    // 1. Clean inputs
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $whatsapp = trim($_POST['whatsapp']);
    $location = trim($_POST['location']);
    $bio      = trim($_POST['bio']);

    // 2. Hash password (VERY IMPORTANT)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 3. Start transaction
    mysqli_begin_transaction($con);

    try {
        // Insert into userinformation
        $stmt1 = mysqli_prepare(
            $con,
            "INSERT INTO userinformation (fullname, email, whatsapp, location, bio)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt1, "sssss",
            $fullname, $email, $whatsapp, $location, $bio
        );
        mysqli_stmt_execute($stmt1);

        // Insert into users
        $stmt2 = mysqli_prepare(
            $con,
            "INSERT INTO users (email, password)
             VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($stmt2, "ss", $email, $hashedPassword);
        mysqli_stmt_execute($stmt2);

        // 4. Commit if both succeed
        mysqli_commit($con);

        echo '<script>alert("User registered successfully. Please login.");</script>';

    } catch (Exception $e) {
        // Rollback if ANYTHING fails
        mysqli_rollback($con);
        echo "Error: Something went wrong.";
    }
}
?>



	
</div>
        
    <!-- Body end -->

         <footer class="site-footer">

</footer>

    <!-- JavaScript: Place at the end, after all HTML -->
    <script>
        const menuToggle = document.querySelector('.menu-toggle'); 
        const navLinks = document.querySelector('.nav-links');
        menuToggle.addEventListener('click', () => { navLinks.classList.toggle('show'); 
            
        });

        function toggleMenu() {
        document.getElementById("navLinks").classList.toggle("show");
        }
    </script>

</body>
</html>

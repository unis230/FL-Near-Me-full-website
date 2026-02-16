<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 🔗 DB CONNECTION (adjust path if needed)
	require 'dbconfig/config.php';

$error = "";

if (isset($_POST['login'])) {

    $email    = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields.";
    } else {

        $stmt = mysqli_prepare($con, "SELECT a.* FROM users as a    
        INNER JOIN status AS b ON a.userid = b.userid
        WHERE email = ? and trim(b.verification_status) ='approved'");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user['password'])) {

                // ✅ LOGIN SUCCESS
                $_SESSION['user_id'] = $user['userId'];
                $_SESSION['email']   = $user['email'];

                header("Location: registered_user_profile.php");
                exit;

            } else {
                $error = "Invalid email or password.";
            }

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FL Near Me - Seller Login</title>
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
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>

<div class="login-box">
    <h2>Business Owner Login</h2>

    <?php if (!empty($error)) : ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <h5>Email Address</h5>
        <input name="username" type="email" placeholder="your.email@example.com" required>

        <h5>Password</h5>
        <input name="password" type="password" placeholder="Enter your password" required>

        <button name="login" type="submit">Login</button>
    </form>
</div>

<footer class="site-footer"></footer>

<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("show");
}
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

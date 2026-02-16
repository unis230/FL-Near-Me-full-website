<?php
session_start();
require 'dbconfig/config.php';


/* Get search value safely */
$search = $_GET['search'] ?? '';
$searchLike = "%" . strtolower(trim($search)) . "%";

/* Prepare query */
$query = "
    SELECT 
        a.userid,
        a.fullname,
        a.whatsapp,
        a.location,
        a.bio,
        b.verification_status,
        a.profile_pic
    FROM userinformation AS a
    INNER JOIN status AS b ON a.userid = b.userid
    WHERE TRIM(b.verification_status) = 'approved'
    AND LOWER(a.location) LIKE ?
";

$stmt = mysqli_prepare($con, $query);

if (!$stmt) {
    die("Query prepare failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $searchLike);
mysqli_stmt_execute($stmt);

/* Store & bind results */
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result(
    $stmt,
    $userid,
    $fullname,
    $whatsapp,
    $location,
    $bio,
    $verification_status,
    $profile_pic
);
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
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>

<div class="profile_container">
    <h2>
        Business Owners Near You

    </h2>

    <?php if (mysqli_stmt_num_rows($stmt) > 0): ?>

        <?php while (mysqli_stmt_fetch($stmt)): ?>

            <div class="profile-card">
                <img src="uploads/<?= htmlspecialchars($profile_pic); ?>" alt="Profile">

                <div class="profile-info">
                    <h3>
                        <?= htmlspecialchars($fullname); ?>
                        <span class="verified">✔ Verified</span>
                    </h3>

                    <p>Area: <?= htmlspecialchars($location); ?></p>

                    <div class="buttons">
                        <!-- <a href="#" class="btn view">View Profile</a> -->
                        <a href="view_profile.php?id=<?= $row['userid']; ?>" class="btn view">View Profile</a>
                        <a href="https://wa.me/+27<?= htmlspecialchars($whatsapp); ?>?text=Hi%20I%20found%20you%20on%20FL%20Near%20Me%20and%20I%E2%80%99m%20interested%20in%20getting%20a%20Forever%20product.%20Could%20you%20please%20assist%20me%20with%20more%20information%3F%20Thank%20you!"
                        target="_blank"
                        class="btn whatsapp">
                        WhatsApp
                        </a>

                    </div>
                </div>
            </div>

        <?php endwhile; ?>

    <?php else: ?>
        <p>No sellers found.</p>
    <?php endif; ?>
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

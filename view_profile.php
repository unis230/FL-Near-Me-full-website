<?php
session_start();
require 'dbconfig/config.php';

/* ===== VALIDATE ID ===== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: seller_profile.php");
    exit;
}

$userid = intval($_GET['id']);

/* ===== FETCH PROFILE ===== */
$query = "SELECT a.fullname, a.whatsapp, a.location, a.bio, a.profile_pic,
                 b.verification_status
          FROM userinformation a
          INNER JOIN status b ON a.userid = b.userid
          WHERE a.userid = ? AND TRIM(b.verification_status) = 'approved'";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);

if (!$profile) {
    header("Location: seller_profile.php");
    exit;
}

/* ===== IMAGE FALLBACK ===== */
$profileImage = !empty($profile['profile_pic']) 
    ? "uploads/" . htmlspecialchars($profile['profile_pic'])
    : "img/default-user.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($profile['fullname']); ?> | FL Near Me</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f4f6f8, #e9edf3);
    background: #eef1f7 url('img/prod_1.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 20px;
}

/* Back button */
.back-btn {
    display: inline-block;
    margin-bottom: 25px;
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: 0.3s;
}

.back-btn:hover {
    color: #ddae2b;
}

/* Card */
.profile-card {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 40px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    text-align: center;
}

/* Profile image */
.profile-card img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #ddae2b;
    margin-bottom: 20px;
}

/* Name */
.profile-card h2 {
    margin-bottom: 10px;
    font-size: 26px;
}

/* Verified badge */
.verified {
    display: inline-block;
    background: #1da1f2;
    color: #fff;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
    margin-bottom: 15px;
}

/* Info text */
.profile-card p {
    color: #555;
    font-size: 15px;
    margin: 8px 0;
}

/* WhatsApp button */
.whatsapp-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 25px;
    background: #25D366;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.whatsapp-btn:hover {
    background: #1ebe5b;
    transform: translateY(-2px);
}

/* Mobile */
@media (max-width: 600px) {
    .profile-card {
        padding: 30px 20px;
    }

    .profile-card img {
        width: 130px;
        height: 130px;
    }

    .profile-card h2 {
        font-size: 22px;
    }
}
</style>
</head>
<body>

<a href="seller_profile.php" class="back-btn">← Back to Sellers</a>

<div class="profile-card">

    <img src="<?= $profileImage; ?>" alt="Profile Image">

    <h2><?= htmlspecialchars($profile['fullname']); ?></h2>

    <?php if (trim($profile['verification_status']) === 'approved'): ?>
        <div class="verified">Verified Seller</div>
    <?php endif; ?>

    <p><strong>Location:</strong> <?= htmlspecialchars($profile['location']); ?></p>
    <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($profile['bio'])); ?></p>

    <a href="https://wa.me/<?= htmlspecialchars($profile['whatsapp']); ?> ?text=Hi%20I%20found%20you%20on%20FL%20Near%20Me%20and%20I%E2%80%99m%20interested%20in%20getting%20a%20Forever%20product.%20Could%20you%20please%20assist%20me%20with%20more%20information%3F%20Thank%20you!"
       target="_blank"
       class="whatsapp-btn">
       Chat on WhatsApp
    </a>

</div>

</body>


</html>

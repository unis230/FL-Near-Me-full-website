<?php
session_start();
require '../dbconfig/config.php';

// 1️⃣ Handle Accept/Decline action
if (isset($_POST['action']) && isset($_POST['userid'])) {
    $userid = (int)$_POST['userid']; // sanitize user ID
    $newStatus = $_POST['action'];   // approved or declined

    $stmt = mysqli_prepare($con, "UPDATE status SET verification_status = ? WHERE userid = ?");
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $userid);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('User status updated to $newStatus'); window.location='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    } else {
        echo "Error updating status: " . mysqli_error($con);
    }
}

// 2️⃣ Fetch pending sellers
$query = "SELECT a.userid, a.fullname, a.whatsapp, a.location, a.bio, b.verification_status, a.profile_pic
          FROM userinformation AS a
          INNER JOIN status AS b ON a.userid = b.userid
          WHERE TRIM(b.verification_status) = 'Pending'";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FL Near Me - Pending Sellers</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">FL Near Me</div> 
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <ul class="nav-links" id="navLinks">
        <li><a href="users_request.php">Users request</a></li>
        <li><a href="management.php">Manage user</a></li>
        <li><a href="admin_login.php">Logout</a></li>

    </ul>
</nav>

<div class="profile_container">
    <h2>Pending Business Owners</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="profile-card">
                <img src="uploads/<?= !empty($row['profile_pic']) ? htmlspecialchars($row['profile_pic']) : 'default-profile.jpg'; ?>" alt="Profile">

                <div class="profile-info">
                    <h3><?= htmlspecialchars($row['fullname']); ?></h3>
                    <p>Area: <?= htmlspecialchars($row['location']); ?></p>
                    <p><?= htmlspecialchars($row['bio']); ?></p>
                    <p>WhatsApp: <a href="https://wa.me/<?= htmlspecialchars($row['whatsapp']); ?>" target="_blank"><?= htmlspecialchars($row['whatsapp']); ?></a></p>

                    <div class="buttons">
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="userid" value="<?= $row['userid']; ?>">
                            <button type="submit" name="action" value="approved" class="btn view">Accept</button>
                            <button type="submit" name="action" value="declined" class="btn whatsapp">Decline</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No pending sellers found.</p>
    <?php endif; ?>
</div>

<footer class="site-footer"></footer>

<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("show");
}
</script>

</body>
</html>

<?php
session_start();
require 'dbconfig/config.php';

/* ===== CHECK LOGIN ===== */
$isLoggedIn = isset($_SESSION['user_id']);
if (!$isLoggedIn) { 
    header("Location: login.html"); 
    exit; 
}

$userid = $_SESSION['user_id'];

/* ===== FETCH LOGGED-IN USER PROFILE ===== */
$query = "SELECT 
            a.userid, a.fullname, a.whatsapp, a.location, a.bio, a.profile_pic, b.verification_status
          FROM userinformation a
          INNER JOIN status b ON a.userid = b.userid
          WHERE a.userid = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);

/* ===== HANDLE PROFILE UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname'];
    $bio = $_POST['bio'];
    $location = $_POST['location'];
    $whatsapp = $_POST['whatsapp'];
    $profile_pic = $profile['profile_pic'];

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $newFileName = "user_{$userid}.".$ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/".$newFileName);
        $profile_pic = $newFileName;
    }

    $update_query = "UPDATE userinformation SET fullname=?, bio=?, location=?, whatsapp=?, profile_pic=? WHERE userid=?";
    $stmt_update = mysqli_prepare($con, $update_query);
    mysqli_stmt_bind_param($stmt_update, "sssssi", $fullname, $bio, $location, $whatsapp, $profile_pic, $userid);
    mysqli_stmt_execute($stmt_update);

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<style>
/* ===== RESET ===== */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',sans-serif;background:#eef1f7;padding:20px; background: #eef1f7 url('img/prod_1.jpg') no-repeat center center fixed;
    background-size: cover; /* make it cover whole screen */}

/* ===== NAVBAR ===== */
.navbar{max-width:1200px;margin:0 auto 50px;display:flex;justify-content:space-between;align-items:center;padding:15px 30px;}
.logo{font-size:28px;font-weight:700;color:#222;}

/* ===== PROFILE CARD ===== */
.profile_container{max-width:1200px;margin:auto;}
.profile-card{
    display:flex;gap:50px;padding:40px;border-radius:32px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(20px);
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
    align-items:flex-start;transition:all 0.3s ease;
}
.profile-card:hover{transform:translateY(-5px);box-shadow:0 25px 50px rgba(0,0,0,0.2);}
.profile-card img{
    width:450px;height:500px;object-fit:cover;border-radius:28px;
    border:4px solid transparent;
    background:linear-gradient(135deg,#ddae2b,#f0bc2f);
    padding:4px;
}

/* ===== PROFILE INFO ===== */
.profile-info{flex:1;margin-left:20px;}
.profile-info h2{
    font-size:36px;margin-bottom:12px;display:flex;align-items:center;gap:14px;color:#222;
}
.verified{
    background:linear-gradient(135deg,#1da1f2,#0d8ce0);
    color:#fff;padding:6px 14px;border-radius:999px;font-weight:700;
    font-size:13px;animation:pulse 2s infinite;
}
@keyframes pulse{
    0%,100%{transform:scale(1);}
    50%{transform:scale(1.1);}
}
.profile-info p{font-size:16px;color:#333;margin-bottom:16px;line-height:1.6;}

/* ===== FORM ===== */
.profile-form input,.profile-form textarea{
    width:100%;padding:12px 14px;margin-bottom:16px;border-radius:12px;border:1px solid #ccc;font-size:15px;transition:0.3s;
}
.profile-form input:focus,.profile-form textarea:focus{border-color:#007bff;outline:none;box-shadow:0 0 12px rgba(0,123,255,0.25);}
.profile-form button{
    padding:14px 28px;font-size:16px;font-weight:700;border:none;border-radius:16px;
    background:linear-gradient(135deg,#007bff,#0056d2);color:#fff;cursor:pointer;transition:0.3s;
}
.profile-form button:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(0,0,0,0.2);}

/* ===== BUTTONS ===== */
.buttons{display:flex;gap:16px;margin-top:20px;}
.btn{padding:14px 28px;border-radius:16px;font-size:15px;font-weight:700;text-decoration:none;color:white;transition:0.3s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(0,0,0,0.2);}
.edit{background:linear-gradient(135deg,#007bff,#0056d2);}
.whatsapp{background:linear-gradient(135deg,#25D366,#1ebe5d);}

/* ===== MOBILE ===== */
@media(max-width:900px){
    .profile-card{flex-direction:column;text-align:center;}
    .profile-card img{width:180px;height:180px;margin:0 auto 20px;}
    .profile-info{margin-left:0;width:100%;}
    .view-mode{margin-bottom:15px;}
    .edit-mode{display:block;width:100%;margin-top:10px;}
    .buttons{flex-direction:column;gap:10px;align-items:center;}
    .profile-form input,.profile-form textarea{font-size:14px;padding:10px;}
    .profile-form button{width:100%;padding:12px;}
}
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo">FL Near Me</div>
</nav>

<div class="profile_container">
<?php if($profile): ?>
<div class="profile-card">

    <!-- PROFILE IMAGE ON TOP FOR MOBILE -->
    <img id="profilePic" src="<?= !empty($profile['profile_pic']) ? 'uploads/'.$profile['profile_pic'] : 'img/default-user.png' ?>">

    <div class="profile-info">
        <h2>
            <?= htmlspecialchars($profile['fullname']) ?>
            <?php if(trim($profile['verification_status'])==='approved'): ?>
                <span class="verified">Verified</span>
            <?php endif; ?>
        </h2>

        <!-- VIEW MODE -->
        <div class="view-mode">
            <p><strong>Bio:</strong> <?= htmlspecialchars($profile['bio']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($profile['location']) ?></p>
            <p><strong>WhatsApp:</strong> <?= htmlspecialchars($profile['whatsapp']) ?></p>

            <div class="buttons">
                <a href="#" class="btn edit" onclick="toggleEdit()">Edit Profile</a>
                <a href="seller_login.php" target="_blank" class="btn whatsapp">Logout</a>
            </div>
        </div>

        <!-- EDIT MODE -->
        <div class="edit-mode" style="display:none;">
            <form method="POST" enctype="multipart/form-data" class="profile-form">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($profile['fullname']) ?>" required>

                <label>Bio</label>
                <textarea name="bio" rows="3"><?= htmlspecialchars($profile['bio']) ?></textarea>

                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($profile['location']) ?>" required>

                <label>WhatsApp</label>
                <input type="text" name="whatsapp" value="<?= htmlspecialchars($profile['whatsapp']) ?>" required>

                <label>Profile Picture</label>
                <input type="file" name="profile_pic" accept="image/*" onchange="previewImage(event)">

                <button type="submit" name="update_profile" class="save-btn">Save Changes</button>
                <button type="button" onclick="toggleEdit()" class="cancel-btn" style="background:#888;margin-top:10px;">Cancel</button>
            </form>
        </div>
    </div>
</div>
<?php else: ?>
<p>Profile not found.</p>
<?php endif; ?>
</div>

<script>
function toggleEdit(){
    const view = document.querySelector('.view-mode');
    const edit = document.querySelector('.edit-mode');
    view.style.display = (view.style.display==='none')?'block':'none';
    edit.style.display = (edit.style.display==='none')?'block':'none';
}

// Image preview when selecting a new file
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('profilePic');
        output.src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>

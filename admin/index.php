<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: users_request.php");
} else {
    header("Location: admin_login.php");
}
exit;

<?php
session_start();
$role = $_SESSION["role"] ?? "";

session_unset();
session_destroy();

if ($role === "admin") {
    header("Location: login/admin_login.php");
} else {
    header("Location: login/superadmin_login.php");
}
exit();

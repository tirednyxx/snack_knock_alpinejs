<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["role"])) {
    header("Location: ../login/superadmin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $stmt = $conn->prepare("UPDATE transactions SET status = 'Completed' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: view_transactions.php");
exit();

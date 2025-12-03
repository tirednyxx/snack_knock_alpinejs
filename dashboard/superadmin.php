<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "superadmin") {
    header("Location: ../login/superadmin_login.php");
    exit();
}
$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>SuperAdmin Dashboard - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        🍴 Snack Knock 🍴<br>
        <small>Bili na kayo, ‘pag hindi, e ‘di ‘wag. Tapon ko ‘to.</small>
    </header>

    <div style="text-align:center; margin-top:20px;">
        <strong><?php echo htmlspecialchars($username); ?></strong> |
        <a href="../logout.php">Logout</a>
    </div>

    <nav>
        <a href="../transactions/view_transactions.php">View Transactions</a>
        <a href="../menu/view_menu.php">Menu</a>
        <a href="../admins/manage_admins.php">Registered Admins</a>
    </nav>

    <div style="text-align:center; margin-top:40px;">
        <h2>Welcome, SuperAdmin!</h2>
        <p>Select a tab above to manage the system.</p>
    </div>
</body>
</html>

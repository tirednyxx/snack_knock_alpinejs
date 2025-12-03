<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login/admin_login.php");
    exit();
}
$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Snack Knock</title>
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
    </nav>

    <div style="text-align:center; margin-top:40px;">
        <h2>Welcome, Admin!</h2>
        <p>Select a tab above to manage transactions or menu items.</p>
    </div>
</body>
</html>

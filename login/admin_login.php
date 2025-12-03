<?php
session_start();
include("../includes/db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if ($admin["status"] === "Suspended") {
            $error = "Error: Your account is suspended.";
        } else {
            $_SESSION["role"] = "admin";
            $_SESSION["username"] = $username;
            header("Location: ../dashboard/admin.php");
            exit();
        }
    } else {
        $error = "Invalid Admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        🍴 Snack Knock 🍴<br>
        <small>Bili na kayo, ‘pag hindi, e ‘di ‘wag. Tapon ko ‘to.</small>
    </header>

    <div style="text-align:center; margin-top:50px;">
        <form method="POST" style="display:inline-block; text-align:left;">
            <label>Enter Cashier/Admin Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Enter Password</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button><br><br>
            <span style="color:red;"><?php echo $error; ?></span>
        </form>
    </div>
</body>
</html>

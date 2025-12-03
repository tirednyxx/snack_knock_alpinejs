<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === "superadminxx" && $password === "superadminpwzz") {
        $_SESSION["role"] = "superadmin";
        $_SESSION["username"] = $username;
        header("Location: ../dashboard/superadmin.php");
        exit();
    } else {
        $error = "Invalid SuperAdmin credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SuperAdmin Login - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        🍴 Snack Knock 🍴<br>
        <small>Bili na kayo, ‘pag hindi, e ‘di ‘wag. Tapon ko ‘to.</small>
    </header>

    <div style="text-align:center; margin-top:50px;">
        <form method="POST" style="display:inline-block; text-align:left;">
            <label>Enter SuperAdmin Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Enter Password</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button><br><br>
            <span style="color:red;"><?php echo $error; ?></span>
        </form>
    </div>
</body>
</html>

<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "superadmin") {
    header("Location: ../login/superadmin_login.php");
    exit();
}

$username = $_SESSION["username"];
$error = $success = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["new_username"], $_POST["new_password"])) {
    $new_username = trim($_POST["new_username"]);
    $new_password = trim($_POST["new_password"]);

    if (!$new_username || !$new_password) {
        $error = "Both username and password are required.";
    } else {
        $check = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $check->bind_param("s", $new_username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $new_username, $new_password);
            $stmt->execute();
            $success = "New admin added successfully!";
        }
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["toggle_id"])) {
    $id = intval($_POST["toggle_id"]);
    $action = $_POST["action"];
    $new_status = $action === "Suspend" ? "Suspended" : "Active";

    $stmt = $conn->prepare("UPDATE admins SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);
    $stmt->execute();
}


$admins = $conn->query("SELECT * FROM admins ORDER BY username ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Admins - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <div x-data="{
  status: 'Active',
  async toggleStatus(id) {
    const formData = new FormData();
    formData.append('toggle_id', id);
    formData.append('action', this.status === 'Active' ? 'Suspend' : 'Remove Suspension');
    await fetch('manage_admins.php', { method: 'POST', body: formData });
    this.status = this.status === 'Active' ? 'Suspended' : 'Active';
  }
}">
  <button @click="toggleStatus(adminId)">
    <span x-text="status === 'Active' ? 'Suspend' : 'Remove Suspension'"></span>
  </button>
</div>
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
        <a href="manage_admins.php">Registered Admins</a>
    </nav>

    <div style="display:flex; justify-content:space-around; margin-top:30px;">
        <div style="width:60%;">
            <h3>Admin Accounts</h3>
            <table border="1" style="width:100%; text-align:center;">
                <tr>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $admins->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="toggle_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="<?php echo $row['status'] === 'Active' ? 'Suspend' : 'Remove Suspension'; ?>">
                                <button type="submit"><?php echo $row['status'] === 'Active' ? 'Suspend' : 'Remove Suspension'; ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div style="width:30%;">
            <h3>Add New Admin</h3>
            <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
            <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
            <form method="POST">
                <label>Username</label><br>
                <input type="text" name="new_username" required><br><br>

                <label>Password</label><br>
                <input type="password" name="new_password" required><br><br>

                <button type="submit">Add new admin</button>
            </form>
        </div>
    </div>
</body>
</html>

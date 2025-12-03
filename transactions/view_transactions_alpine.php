<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["role"])) {
    header("Location: ../login/" . ($_SESSION["role"] === "admin" ? "admin_login.php" : "superadmin_login.php"));
    exit();
}

$username = $_SESSION["username"];
$role = $_SESSION["role"];
$from = $_GET["from"] ?? "";
$to = $_GET["to"] ?? "";
$filter_sql = "";

if ($from && $to) {
    $filter_sql = "WHERE date_created BETWEEN '$from' AND '$to'";
}

$sql = "SELECT * FROM transactions $filter_sql ORDER BY date_created DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Transactions - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <div x-data="{
  from: '', to: '', transactions: [],
  async fetchTransactions() {
    const res = await fetch(`view_transactions.php?from=${this.from}&to=${this.to}`);
    this.transactions = await res.json();
  }
}">
  <input type="date" x-model="from">
  <input type="date" x-model="to">
  <button @click="fetchTransactions">Apply</button>
  <table>
    <template x-for="txn in transactions">
      <tr>
        <td x-text="txn.order_id"></td>
        <td x-text="txn.total + ' PHP'"></td>
        <td x-text="txn.status"></td>
      </tr>
    </template>
  </table>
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
        <a href="view_transactions.php">View Transactions</a>
        <a href="../menu/view_menu.php">Menu</a>
        <?php if ($role === "superadmin") echo '<a href="../admins/manage_admins.php">Registered Admins</a>'; ?>
    </nav>

    <div style="text-align:center; margin-top:30px;">
        <form method="GET">
            <label>Filter</label><br>
            From: <input type="date" name="from" value="<?php echo $from; ?>">
            To: <input type="date" name="to" value="<?php echo $to; ?>">
            <button type="submit">Apply</button>
        </form>
        <br>
        <form method="POST" action="print_transactions.php" target="_blank">
            <input type="hidden" name="from" value="<?php echo $from; ?>">
            <input type="hidden" name="to" value="<?php echo $to; ?>">
            <button type="submit">Print Transactions</button>
        </form>
    </div>

    <table border="1" style="margin: 20px auto; width: 90%; text-align:center;">
        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Change</th>
            <th>Status</th>
            <th>Timestamp</th>
            <?php if ($role === "admin" || $role === "superadmin") echo "<th>Action</th>"; ?>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            $found = false;
            while ($row = $result->fetch_assoc()) {
                $found = true;
                echo "<tr>
                    <td>{$row['order_id']}</td>
                    <td>{$row['total']} PHP</td>
                    <td>{$row['payment']} PHP</td>
                    <td>{$row['change_due']} PHP</td>
                    <td>{$row['status']}</td>
                    <td>{$row['date_created']}</td>";

                if (($role === "admin" || $role === "superadmin") && $row['status'] === "Pending") {
                    echo "<td>
                        <form method='POST' action='mark_completed.php'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <button type='submit'>Mark Completed</button>
                        </form>
                    </td>";
                } else if ($role === "admin" || $role === "superadmin") {
                    echo "<td>—</td>";
                }

                echo "</tr>";
            }

            if (!$found) {
                echo "<tr><td colspan='7'>There's no transactions made on these dates.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='7'>There's no transactions made on these dates.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

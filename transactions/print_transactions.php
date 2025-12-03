<?php
include("../includes/db.php");

$from = $_POST["from"] ?? "";
$to = $_POST["to"] ?? "";
$filter_sql = "";

if ($from && $to) {
    $filter_sql = "WHERE status = 'Completed' AND date_created BETWEEN '$from' AND '$to'";
} else {
    $filter_sql = "WHERE status = 'Completed'";
}

$sql = "SELECT * FROM transactions $filter_sql ORDER BY date_created DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Transactions - Snack Knock</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <h2>Snack Knock - Completed Transactions</h2>
    <p>Filtered by: <?php echo $from && $to ? "$from to $to" : "Most Recent"; ?></p>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Change</th>
            <th>Status</th>
            <th>Timestamp</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['order_id']}</td>
                    <td>{$row['total']} PHP</td>
                    <td>{$row['payment']} PHP</td>
                    <td>{$row['change_due']} PHP</td>
                    <td>{$row['status']}</td>
                    <td>{$row['date_created']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>There's no completed transactions to print.</td></tr>";
        }
        ?>
    </table>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

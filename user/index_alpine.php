<?php
include("../includes/db.php");

$items = $conn->query("SELECT * FROM menu_items ORDER BY date_added DESC");

$orderMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order = json_decode($_POST["order"], true);
    $payment = floatval($_POST["payment"]);
    $total = 0;

    foreach ($order as $item) {
        $total += $item["price"] * $item["qty"];
    }

    if ($payment < $total) {
        $orderMessage = "<p style='color:red;'>Error: Insufficient payment entered.</p>";
    } else {
        $change = $payment - $total;
        $order_id = "SK" . str_pad(rand(1, 9999), 2, "0", STR_PAD_LEFT);
        $encoded_items = json_encode($order);

        $stmt = $conn->prepare("INSERT INTO transactions (order_id, items, total, payment, change_due) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssddd", $order_id, $encoded_items, $total, $payment, $change);
        $stmt->execute();

        $orderMessage = "<p style='color:green;'>Order sent successfully. Order ID is $order_id. Your change is: " . number_format($change, 2) . " PHP</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Snack Knock - Order Page</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <body x-data="orderApp">
  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('orderApp', () => ({
        items: [],
        order: {},
        payment: 0,
        total: 0,
        orderMessage: '',

        async init() {
          const res = await fetch('fetch_menu_items.php');
          this.items = await res.json();
        },

        addItem(item) {
          if (!this.order[item.id]) {
            this.order[item.id] = { name: item.name, price: item.price, qty: 1 };
          } else {
            this.order[item.id].qty++;
          }
          this.calculateTotal();
        },

        calculateTotal() {
          this.total = Object.values(this.order).reduce((sum, item) => sum + item.price * item.qty, 0);
        },

        async submitOrder() {
          if (this.payment < this.total) {
            this.orderMessage = "<p style='color:red;'>Error: Insufficient payment entered.</p>";
            return;
          }

          const formData = new FormData();
          formData.append('order', JSON.stringify(this.order));
          formData.append('payment', this.payment);

          const res = await fetch('index.php', {
            method: 'POST',
            body: formData
          });

          const text = await res.text();
          this.orderMessage = text;
        }
      }))
    });
  </script>
</body>
</head>
<body>
    <header>
        🍴 Snack Knock 🍴<br>
        <small>Bili na kayo, ‘pag hindi, e ‘di ‘wag. Tapon ko ‘to.</small>
    </header>

    <div style="display:flex; justify-content:space-around; margin-top:30px;">
        <div style="width:60%;">
            <h3>Available Snacks</h3>
            <div style="display:flex; flex-wrap:wrap; gap:20px;">
                <?php while ($row = $items->fetch_assoc()): ?>
                    <div style="border:1px solid #ccc; padding:10px; width:30%; background:#fff;">
                        <img src="../assets/images/<?php echo $row['image_path']; ?>" alt="Item Image" style="width:100%; height:150px; object-fit:cover;">
                        <p><strong><?php echo htmlspecialchars($row['name']); ?></strong></p>
                        <p><?php echo number_format($row['price'], 2); ?> PHP</p>
                        <button onclick="addItem('<?php echo $row['id']; ?>', '<?php echo addslashes($row['name']); ?>', '<?php echo $row['price']; ?>')">Add</button>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div style="width:35%;">
            <h3>Order Summary</h3>
            <form method="POST" id="order-form">
                <table border="1" style="width:100%; text-align:center;">
                    <thead>
                        <tr>
                            <th>Items</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody id="order-body"></tbody>
                </table>
                <p><strong>Total:</strong> <span id="total">0.00 PHP</span></p>
                <label>Enter Payment Amount</label><br>
                <input type="number" step="0.01" name="payment" id="payment" required><br><br>
                <input type="hidden" name="order" id="order-json">
                <button type="button" onclick="submitOrder()">Send Order</button>
            </form>
            <br>
            <?php echo $orderMessage; ?>
        </div>
    </div>
</body>
</html>

<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["role"])) {
    header("Location: ../login/superadmin_login.php");
    exit();
}

$username = $_SESSION["username"];
$role = $_SESSION["role"];
$error = $success = "";

// Handle item submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["item_name"] ?? '';
    $price = $_POST["item_price"] ?? '';
    $image = $_FILES["item_image"] ?? null;

    if (!$name || !$price || !$image || $image["error"] !== 0) {
        $error = "All fields (image, name, price) are required.";
    } else {
        $target_dir = "../assets/images/";
        $filename = time() . "_" . basename($image["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($image["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO menu_items (name, price, image_path, added_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdss", $name, $price, $filename, $username);
            $stmt->execute();
            $success = "Item added successfully!";
        } else {
            $error = "Failed to upload image.";
        }
    }
}

// Fetch all items
$items = $conn->query("SELECT * FROM menu_items ORDER BY date_added DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu - Snack Knock</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <div x-data="{
  item_name: '', item_price: '', item_image: null, message: '',
  async submitForm() {
    const formData = new FormData();
    formData.append('item_name', this.item_name);
    formData.append('item_price', this.item_price);
    formData.append('item_image', this.item_image);
    const res = await fetch('view_menu.php', { method: 'POST', body: formData });
    this.message = await res.text();
  }
}">
  <input type="text" x-model="item_name">
  <input type="number" x-model="item_price">
  <input type="file" @change="item_image = $event.target.files[0]">
  <button @click.prevent="submitForm">Add new item</button>
  <div x-html="message"></div>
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
        <a href="view_menu.php">Menu</a>
        <?php if ($role === "superadmin") echo '<a href="../admins/manage_admins.php">Registered Admins</a>'; ?>
    </nav>

    <div style="display:flex; justify-content:space-around; margin-top:30px;">
        <div style="width:60%;">
            <h3>Menu Items</h3>
            <div style="display:flex; flex-wrap:wrap; gap:20px;">
                <?php while ($row = $items->fetch_assoc()): ?>
                    <div style="border:1px solid #ccc; padding:10px; width:30%; background:#fff;">
                        <img src="../assets/images/<?php echo $row['image_path']; ?>" alt="Item Image" style="width:100%; height:150px; object-fit:cover;">
                        <p><strong><?php echo htmlspecialchars($row['name']); ?></strong></p>
                        <p><?php echo number_format($row['price'], 2); ?> PHP</p>
                        <p><small><?php echo $row['date_added']; ?> by <?php echo $row['added_by']; ?></small></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div style="width:30%;">
            <h3>Add New Item</h3>
            <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
            <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <label>Item Name</label><br>
                <input type="text" name="item_name" required><br><br>

                <label>Item Price</label><br>
                <input type="number" name="item_price" step="0.01" required><br><br>

                <label>Upload Image</label><br>
                <input type="file" name="item_image" accept="image/*" required><br><br>

                <button type="submit">Add new item</button>
            </form>
        </div>
    </div>
</body>
</html>

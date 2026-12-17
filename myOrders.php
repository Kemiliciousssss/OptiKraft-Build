<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = (int)$_SESSION['user_id'];
$sql = "SELECT orders.order_id, orders.order_date, orders.payment_method, orders.total_amount, orders.order_status,
               products.name, order_items.quantity
        FROM orders
        INNER JOIN order_items ON orders.order_id = order_items.order_id
        INNER JOIN products ON order_items.product_id = products.product_id
        WHERE orders.user_id = $user_id
        ORDER BY orders.order_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders — OptiKraft</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div id="top-header">
            <div class="container top-header-flex">
                <ul class="header-links">
                    <li>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></li>
                </ul>
                <ul class="header-links">
                    <li><a href="products.php">Catalog</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main class="container section">
        <div class="section-title">
            <h1 class="page-title">My Registered Orders &amp; Bookings</h1>
            <a href="products.php" class="primary-btn btn-sm">+ Browse More Items</a>
        </div>

        <?php if (isset($_GET['success'])) { ?>
            <p class="form-msg msg-success" style="margin-bottom:15px;">Order placed successfully!</p>
        <?php } ?>

        <div class="table-wrap">
            <table class="electro-table">
                <tr>
                    <th>Order ID</th>
                    <th>Product / Service</th>
                    <th>Quantity</th>
                    <th>Payment</th>
                    <th>Total (RM)</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>#" . $row['order_id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['quantity'] . "</td>";
                        echo "<td>" . $row['payment_method'] . "</td>";
                        echo "<td><strong>RM " . number_format($row['total_amount'], 2) . "</strong></td>";
                        echo "<td>" . $row['order_status'] . "</td>";
                        echo "<td>" . $row['order_date'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>You have no orders yet.</td></tr>";
                }
                ?>
            </table>
        </div>
    </main>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($conn);
?>  
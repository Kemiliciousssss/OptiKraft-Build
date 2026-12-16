<?php
include("admin_check.php");
include("db_connect.php");

$statusFilter = "all";
if (isset($_GET['status'])) {
    $statusFilter = test_input($_GET['status']);
}

if ($statusFilter != "all") {
    $stSafe = mysqli_real_escape_string($conn, $statusFilter);
    $sql = "SELECT orders.order_id, orders.order_date, orders.total_amount, orders.order_status,
                   users.firstname, users.lastname, products.name AS product_name, order_items.quantity
            FROM orders
            INNER JOIN users ON orders.user_id = users.user_id
            INNER JOIN order_items ON orders.order_id = order_items.order_id
            INNER JOIN products ON order_items.product_id = products.product_id
            WHERE orders.order_status = '$stSafe'
            ORDER BY orders.order_date DESC";
} else {
    $sql = "SELECT orders.order_id, orders.order_date, orders.total_amount, orders.order_status,
                   users.firstname, users.lastname, products.name AS product_name, order_items.quantity
            FROM orders
            INNER JOIN users ON orders.user_id = users.user_id
            INNER JOIN order_items ON orders.order_id = order_items.order_id
            INNER JOIN products ON order_items.product_id = products.product_id
            ORDER BY orders.order_date DESC";
}

$result = mysqli_query($conn, $sql);

$totalOrders = 0;
$totalRevenue = 0;
$rows = array();
while ($r = mysqli_fetch_array($result)) {
    $rows[] = $r;
    $totalOrders++;
    if ($r['order_status'] != 'Cancelled') {
        $totalRevenue = $totalRevenue + $r['total_amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration &amp; Sales Report — OptiKraft Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {

            header,
            nav,
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <?php include("admin_nav.php"); ?>

    <main class="container section">
        <div class="section-title">
            <h1 class="page-title">OptiKraft Registration &amp; Sales Report</h1>
            <button type="button" class="primary-btn btn-sm no-print" onclick="window.print()">Print / Save PDF</button>
        </div>

        <form method="GET" action="admin_reports.php" class="card-box no-print" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label><strong>Filter by Status:</strong></label>
            <select name="status" class="form-control" style="max-width:200px;">
                <option value="all" <?php if ($statusFilter == 'all') echo 'selected'; ?>>All Orders</option>
                <option value="Pending" <?php if ($statusFilter == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="Processing" <?php if ($statusFilter == 'Processing') echo 'selected'; ?>>Processing</option>
                <option value="Completed" <?php if ($statusFilter == 'Completed') echo 'selected'; ?>>Completed</option>
                <option value="Cancelled" <?php if ($statusFilter == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
            <input type="submit" value="Generate Report" class="primary-btn btn-sm">
        </form>

        <div class="two-col-grid" style="margin-bottom:25px;">
            <div class="card-box">
                <span class="eyebrow">Total Records</span>
                <h2 class="page-h1"><?php echo $totalOrders; ?> Orders</h2>
            </div>
            <div class="card-box">
                <span class="eyebrow">Total Revenue (Excl. Cancelled)</span>
                <h2 class="page-h1">RM <?php echo number_format($totalRevenue, 2); ?></h2>
            </div>
        </div>

        <div class="table-wrap">
            <table class="electro-table">
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Total (RM)</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                    <tr>
                        <td>#<?php echo $row['order_id']; ?></td>
                        <td><?php echo $row['order_date']; ?></td>
                        <td><?php echo $row['firstname'] . " " . $row['lastname']; ?></td>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['order_status']; ?></td>
                        <td><strong>RM <?php echo number_format($row['total_amount'], 2); ?></strong></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
<?php
mysqli_free_result($result);
mysqli_close($conn);
?>
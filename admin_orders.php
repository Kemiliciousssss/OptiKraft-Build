<?php
include("admin_check.php");
include("db_connect.php");

$msg = "";

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status   = mysqli_real_escape_string($conn, test_input($_POST['order_status']));
    mysqli_query($conn, "UPDATE orders SET order_status = '$status' WHERE order_id = $order_id");
    $msg = "Order #$order_id status updated.";
}

// Create new admin account (internal admin signup)
if (isset($_POST['add_admin'])) {
    $firstname = mysqli_real_escape_string($conn, test_input($_POST['firstname']));
    $lastname = mysqli_real_escape_string($conn, test_input($_POST['lastname']));
    $email = mysqli_real_escape_string($conn, strtolower(test_input($_POST['email'])));
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sqlAdmin = "INSERT INTO users (firstname, lastname, email, password, country, role)
                 VALUES ('$firstname', '$lastname', '$email', '$password', 'Malaysia', 'admin')";
    if (mysqli_query($conn, $sqlAdmin)) {
        $msg = "New admin account created for $email.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

$sqlOrders = "SELECT orders.order_id, orders.order_date, orders.total_amount, orders.payment_method, orders.order_status,
                     users.firstname, users.lastname, users.email,
                     products.name AS product_name, order_items.quantity
              FROM orders
              INNER JOIN users ON orders.user_id = users.user_id
              INNER JOIN order_items ON orders.order_id = order_items.order_id
              INNER JOIN products ON order_items.product_id = products.product_id
              ORDER BY orders.order_date DESC";
$resOrders = mysqli_query($conn, $sqlOrders);

$resUsers = mysqli_query($conn, "SELECT user_id, firstname, lastname, email, role, reg_date FROM users ORDER BY user_id ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer Orders &amp; Users — OptiKraft Admin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("admin_nav.php"); ?>

    <main class="container section">
        <?php if ($msg != "") { ?>
            <p class="form-msg msg-success" style="margin-bottom:15px;"><?php echo $msg; ?></p>
        <?php } ?>

        <div class="section-title">
            <h1 class="page-title">Customer Order Records</h1>
        </div>
        <div class="table-wrap" style="margin-bottom:35px;">
            <table class="electro-table">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Product / Service</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = mysqli_fetch_array($resOrders)) { ?>
                    <tr>
                        <td>#<?php echo $row['order_id']; ?></td>
                        <td><?php echo $row['firstname'] . " " . $row['lastname']; ?><br><small><?php echo $row['email']; ?></small></td>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><strong>RM <?php echo number_format($row['total_amount'], 2); ?></strong></td>
                        <td>
                            <form method="POST" action="admin_orders.php" style="display:flex; gap:6px;">
                                <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                <select name="order_status" class="form-control" style="padding:5px;">
                                    <option value="Pending" <?php if ($row['order_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Processing" <?php if ($row['order_status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                                    <option value="Completed" <?php if ($row['order_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                    <option value="Cancelled" <?php if ($row['order_status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                </select>
                                <input type="submit" name="update_status" value="Save" class="primary-btn btn-sm">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <div class="card-box">
            <h2 class="card-h">Add New Admin Account (For Team Members)</h2>
            <form method="POST" action="admin_orders.php">
                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group"><label>First Name</label><input type="text" name="firstname" class="form-control" required></div>
                    <div class="form-group"><label>Last Name</label><input type="text" name="lastname" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label>Password (min 8 chars)</label><input type="password" name="password" minlength="8" class="form-control" required></div>
                </div>
                <input type="submit" name="add_admin" value="Create Admin" class="primary-btn btn-sm">
            </form>
        </div>

        <div class="section-title">
            <h2 class="title">Registered Users</h2>
        </div>
        <div class="table-wrap">
            <table class="electro-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered Date</th>
                </tr>
                <?php while ($u = mysqli_fetch_array($resUsers)) { ?>
                    <tr>
                        <td>#<?php echo $u['user_id']; ?></td>
                        <td><?php echo $u['firstname'] . " " . $u['lastname']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><strong><?php echo strtoupper($u['role']); ?></strong></td>
                        <td><?php echo $u['reg_date']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
<?php
mysqli_free_result($resOrders);
mysqli_free_result($resUsers);
mysqli_close($conn);
?>
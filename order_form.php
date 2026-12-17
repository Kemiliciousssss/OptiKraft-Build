<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$product_id = 0;
if (isset($_GET['product_id'])) {
    $product_id = (int)$_GET['product_id'];
} else if (isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
}

$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_array($result);

if (!$product) {
    die("Product not found. <a href='products.php'>Back to Catalog</a>");
}

$msg = "";
$msgClass = "msg-error";

if (isset($_POST['submit'])) {
    $qty      = (int)$_POST['quantity'];
    $phone    = test_input($_POST['phone']);
    $address  = test_input($_POST['address']);
    $city     = test_input($_POST['city']);
    $postcode = test_input($_POST['postcode']);
    $state    = test_input($_POST['state']);
    $payment  = test_input($_POST['payment']);

    if ($qty < 1) {
        $msg = "Quantity must be at least 1.";
    } else if ($qty > $product['stock_qty']) {
        $msg = "Not enough stock available. Remaining capacity: " . $product['stock_qty'];
    } else {
        $user_id   = (int)$_SESSION['user_id'];
        $unitPrice = (float)$product['price'];
        $total     = $unitPrice * $qty;

        $phoneSafe    = mysqli_real_escape_string($conn, $phone);
        $addressSafe  = mysqli_real_escape_string($conn, $address);
        $citySafe     = mysqli_real_escape_string($conn, $city);
        $postcodeSafe = mysqli_real_escape_string($conn, $postcode);
        $stateSafe    = mysqli_real_escape_string($conn, $state);
        $paymentSafe  = mysqli_real_escape_string($conn, $payment);

        $sqlOrder = "INSERT INTO orders (user_id, phone, address, city, postcode, state, payment_method, total_amount, order_status)
                     VALUES ($user_id, '$phoneSafe', '$addressSafe', '$citySafe', '$postcodeSafe', '$stateSafe', '$paymentSafe', $total, 'Pending')";

        if (mysqli_query($conn, $sqlOrder)) {
            $order_id = mysqli_insert_id($conn);

            $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, unit_price)
                        VALUES ($order_id, $product_id, $qty, $unitPrice)";
            mysqli_query($conn, $sqlItem);

            $sqlStock = "UPDATE products SET stock_qty = stock_qty - $qty WHERE product_id = $product_id";
            mysqli_query($conn, $sqlStock);

            header("Location: myOrders.php?success=1");
            exit();
        } else {
            $msg = "Order failed: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Order — OptiKraft</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container section">
        <div class="card-box" style="max-width:650px; margin:0 auto;">
            <span class="eyebrow">Customer Checkout</span>
            <h1 class="page-h1">Order: <?php echo htmlspecialchars($product['name']); ?></h1>
            <p style="margin-bottom:15px;">
                <strong>Price:</strong> RM <?php echo number_format($product['price'], 2); ?> |
                <strong>Available Capacity:</strong> <?php echo $product['stock_qty']; ?>
            </p>

            <?php if ($msg != "") { ?>
                <p class="form-msg <?php echo $msgClass; ?>" style="margin-bottom:15px;"><?php echo $msg; ?></p>
            <?php } ?>

            <form method="POST" action="order_form.php">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock_qty']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" class="form-control" placeholder="+60 12-345 6789" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Street Address *</label>
                    <input type="text" name="address" class="form-control" required>
                </div>

                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Postcode *</label>
                        <input type="text" name="postcode" class="form-control" required>
                    </div>
                </div>

                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group">
                        <label>State *</label>
                        <select name="state" class="form-control" required>
                            <option value="W.P. Kuala Lumpur">W.P. Kuala Lumpur</option>
                            <option value="Selangor">Selangor</option>
                            <option value="Johor">Johor</option>
                            <option value="Perak">Perak</option>
                            <option value="Pulau Pinang">Pulau Pinang</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment" class="form-control" required>
                            <option value="FPX Online Banking">FPX Online Banking</option>
                            <option value="Credit / Debit Card">Credit / Debit Card</option>
                            <option value="PayPal">PayPal</option>
                            <option value="Cash on Delivery">Cash on Delivery</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <input type="submit" name="submit" value="Confirm Order" class="primary-btn" style="flex:1;">
                    <a href="products.php" class="primary-btn btn-dark">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($conn);
?>
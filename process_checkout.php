<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
session_start();
header("Content-Type: application/json; charset=utf-8");

include("db_connect.php");
mysqli_set_charset($conn, "utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["ok" => false, "error" => "Method not allowed."]);
    mysqli_close($conn);
    exit();
}

// Same login requirement as order_form.php (orders.user_id references users.user_id)
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "ok" => false,
        "login_required" => true,
        "error" => "Please log in before placing an order."
    ]);
    mysqli_close($conn);
    exit();
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Invalid checkout payload."]);
    mysqli_close($conn);
    exit();
}

$phone    = trim((string)($data['phone'] ?? ''));
$address  = trim((string)($data['address'] ?? ''));
$city     = trim((string)($data['city'] ?? ''));
$postcode = trim((string)($data['postcode'] ?? ''));
$state    = trim((string)($data['state'] ?? ''));
$payment  = trim((string)($data['payment'] ?? ''));
$items    = $data['items'] ?? [];

$allowedStates = [
    'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang',
    'Perak', 'Perlis', 'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor',
    'Terengganu', 'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya'
];
$allowedPayments = [
    'FPX Online Banking',
    'Credit / Debit Card',
    'PayPal',
    'Cash on Delivery'
];

if ($phone === '' || $address === '' || $city === '' || $postcode === '' || $state === '' || $payment === '') {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Please fill in all required shipping and payment fields."]);
    mysqli_close($conn);
    exit();
}

if (!preg_match('/^[0-9 +\-]{8,25}$/', $phone)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Please enter a valid phone number."]);
    mysqli_close($conn);
    exit();
}

if (!preg_match('/^[0-9]{5}$/', $postcode)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Postcode must be 5 digits."]);
    mysqli_close($conn);
    exit();
}

if (strlen($address) > 255 || strlen($city) > 100) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Address or city exceeds the maximum allowed length."]);
    mysqli_close($conn);
    exit();
}

if (!in_array($state, $allowedStates, true)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Please select a valid state."]);
    mysqli_close($conn);
    exit();
}

if (!in_array($payment, $allowedPayments, true)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Please select a valid payment method."]);
    mysqli_close($conn);
    exit();
}

if (!is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Your cart is empty."]);
    mysqli_close($conn);
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$stmtFind = null;
$stmtOrder = null;
$stmtItem = null;
$stmtStock = null;

mysqli_begin_transaction($conn);

try {
    $stmtFind = mysqli_prepare(
        $conn,
        "SELECT product_id, name, price, stock_qty FROM products WHERE name = ? FOR UPDATE"
    );

    $verifiedItems = [];
    $subtotal = 0.0;

    foreach ($items as $item) {
        if (!is_array($item)) {
            throw new Exception("Invalid item format in cart.");
        }

        $itemName = trim((string)($item['name'] ?? ''));
        $qty = isset($item['qty']) ? (int)$item['qty'] : 0;

        if ($itemName === '' || $qty < 1 || $qty > 99) {
            throw new Exception("Invalid product or quantity in cart.");
        }

        mysqli_stmt_bind_param($stmtFind, "s", $itemName);
        mysqli_stmt_execute($stmtFind);
        $res = mysqli_stmt_get_result($stmtFind);
        $prod = mysqli_fetch_assoc($res);
        mysqli_free_result($res);

        if (!$prod) {
            throw new Exception("Product not found in database: " . $itemName);
        }

        $pid = (int)$prod['product_id'];
        if (isset($verifiedItems[$pid])) {
            $verifiedItems[$pid]['qty'] += $qty;
        } else {
            $verifiedItems[$pid] = [
                'product_id' => $pid,
                'name'       => $prod['name'],
                'unit_price' => (float)$prod['price'],
                'stock_qty'  => (int)$prod['stock_qty'],
                'qty'        => $qty
            ];
        }
    }

    mysqli_stmt_close($stmtFind);
    $stmtFind = null;

    foreach ($verifiedItems as $v) {
        if ($v['qty'] > $v['stock_qty']) {
            throw new Exception(
                "Not enough stock for '" . $v['name'] . "'. Remaining capacity: " . $v['stock_qty']
            );
        }
        $subtotal += $v['unit_price'] * $v['qty'];
    }

    // Match script.js shipping rule: free shipping for RM 500 and above, else RM 15
    $shipping = ($subtotal >= 500.0) ? 0.0 : 15.0;
    $total = round($subtotal + $shipping, 2);

    $stmtOrder = mysqli_prepare(
        $conn,
        "INSERT INTO orders (user_id, phone, address, city, postcode, state, payment_method, total_amount, order_status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')"
    );
    mysqli_stmt_bind_param(
        $stmtOrder,
        "issssssd",
        $user_id,
        $phone,
        $address,
        $city,
        $postcode,
        $state,
        $payment,
        $total
    );
    mysqli_stmt_execute($stmtOrder);
    $order_id = (int)mysqli_insert_id($conn);
    mysqli_stmt_close($stmtOrder);
    $stmtOrder = null;

    $stmtItem = mysqli_prepare(
        $conn,
        "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)"
    );
    $stmtStock = mysqli_prepare(
        $conn,
        "UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ? AND stock_qty >= ?"
    );

    foreach ($verifiedItems as $v) {
        mysqli_stmt_bind_param($stmtItem, "iiid", $order_id, $v['product_id'], $v['qty'], $v['unit_price']);
        mysqli_stmt_execute($stmtItem);

        mysqli_stmt_bind_param($stmtStock, "iii", $v['qty'], $v['product_id'], $v['qty']);
        mysqli_stmt_execute($stmtStock);

        if (mysqli_stmt_affected_rows($stmtStock) !== 1) {
            throw new Exception("Not enough stock for '" . $v['name'] . "'.");
        }
    }

    mysqli_stmt_close($stmtItem);
    mysqli_stmt_close($stmtStock);
    $stmtItem = null;
    $stmtStock = null;

    mysqli_commit($conn);

    echo json_encode([
        "ok"       => true,
        "order_id" => $order_id,
        "total"    => $total
    ]);
} catch (Throwable $e) {
    if ($stmtFind) mysqli_stmt_close($stmtFind);
    if ($stmtOrder) mysqli_stmt_close($stmtOrder);
    if ($stmtItem) mysqli_stmt_close($stmtItem);
    if ($stmtStock) mysqli_stmt_close($stmtStock);

    try {
        mysqli_rollback($conn);
    } catch (Throwable $ignore) {}

    http_response_code(400);
    echo json_encode([
        "ok"    => false,
        "error" => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
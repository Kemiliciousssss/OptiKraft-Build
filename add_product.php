<?php
include("admin_check.php");
include("db_connect.php");

$msg = "";
$msgClass = "msg-error";

if (isset($_POST['submit'])) {
    $sku = test_input($_POST['sku']);
    $name = test_input($_POST['name']);
    $category = test_input($_POST['category']);
    $price = (float)$_POST['price'];
    $stock_qty = (int)$_POST['stock_qty'];
    $image_url = test_input($_POST['image_url']);
    if ($image_url == "") $image_url = "OptiKraft-Logo.jpeg";

    $skuSafe  = mysqli_real_escape_string($conn, $sku);
    $nameSafe = mysqli_real_escape_string($conn, $name);
    $catSafe  = mysqli_real_escape_string($conn, $category);
    $imgSafe  = mysqli_real_escape_string($conn, $image_url);

    $sql = "INSERT INTO products (sku, name, category, price, stock_qty, image_url)
            VALUES ('$skuSafe', '$nameSafe', '$catSafe', $price, $stock_qty, '$imgSafe')";

    if (mysqli_query($conn, $sql)) {
        $msgClass = "msg-success";
        $msg = "Product added successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Product — Admin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("admin_nav.php"); ?>

    <main class="container section">
        <div class="card-box" style="max-width:620px; margin:0 auto;">
            <h1 class="page-h1">Add New Product / Service</h1>

            <?php if ($msg != "") { ?>
                <p class="form-msg <?php echo $msgClass; ?>" style="margin-bottom:15px;"><?php echo $msg; ?></p>
            <?php } ?>

            <form method="POST" action="add_product.php">
                <div class="form-group">
                    <label>Stock Keeping Unit (SKU)*</label>
                    <input type="text" name="sku" class="form-control" placeholder="OK-CAM-03" required>
                </div>
                <div class="form-group">
                    <label>Product / Service Name*</label>
                    <input type="text" name="name" class="form-control" placeholder="Camera Sony A7V" required>
                </div>
                <div class="form-group">
                    <label>Category*</label>
                    <select name="category" class="form-control">
                        <option value="Cameras">Cameras</option>
                        <option value="OEM Parts">OEM Parts</option>
                        <option value="Lenses">Lenses</option>
                        <option value="Repair Service">Repair Service</option>
                    </select>
                </div>
                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group">
                        <label>Price (RM)*</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label>Stock / Slot Capacity*</label>
                        <input type="number" min="0" name="stock_qty" class="form-control" value="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Image Path or URL</label>
                    <input type="text" name="image_url" class="form-control" placeholder="https://example.com/image.jpg" required>
                </div>
                <input type="submit" name="submit" value="Insert Data" class="primary-btn">
                <a href="admin_products.php" class="primary-btn btn-dark">Back</a>
            </form>
        </div>
    </main>
</body>

</html>
<?php mysqli_close($conn); ?>
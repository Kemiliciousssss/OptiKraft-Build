<?php
include("admin_check.php");
include("db_connect.php");

if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    header("Location: admin_products.php");
    exit();
}

$product_id = (int)$_GET['product_id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE product_id = ?");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    mysqli_free_result($result);
    mysqli_close($conn);
    header("Location: admin_products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product — Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("admin_nav.php"); ?>

    <main class="container section">
        <div class="card-box" style="max-width:620px; margin:0 auto;">
            <h1 class="page-h1">Edit Product &amp; Set Capacity</h1>
            <form method="POST" action="update_product.php">
                <input type="hidden" name="product_id" value="<?php echo (int)$row['product_id']; ?>">

                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" class="form-control" value="<?php echo htmlspecialchars($row['sku'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Product / Service Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control">
                        <option value="Cameras" <?php if ($row['category'] == 'Cameras') echo 'selected'; ?>>Cameras</option>
                        <option value="OEM Parts" <?php if ($row['category'] == 'OEM Parts') echo 'selected'; ?>>OEM Parts</option>
                        <option value="Lenses" <?php if ($row['category'] == 'Lenses') echo 'selected'; ?>>Lenses</option>
                        <option value="Repair Service" <?php if ($row['category'] == 'Repair Service') echo 'selected'; ?>>Repair Service</option>
                    </select>
                </div>
                <div class="two-col-grid" style="gap:15px;">
                    <div class="form-group">
                        <label>Price (RM)</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stock / Slot Capacity</label>
                        <input type="number" min="0" name="stock_qty" class="form-control" value="<?php echo (int)$row['stock_qty']; ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Image Path or URL</label>
                    <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($row['image_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://example.com/image.jpg or filename.jpg">
                </div>
                <input type="submit" name="submit" value="Update Product" class="primary-btn">
                <a href="admin_products.php" class="primary-btn btn-dark">Back</a>
            </form>
        </div>
    </main>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($conn);
?>
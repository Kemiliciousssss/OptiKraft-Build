<header>
    <div id="top-header">
        <div class="container top-header-flex">
            <ul class="header-links">
                <li><strong>ADMIN</strong></li>
            </ul>
            <ul class="header-links">
                <li>Admin: <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></li>
                <li><a href="products.php">View Products</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</header>
<nav id="navigation">
    <div class="container">
        <ul class="main-nav">
            <li><a href="admin_products.php">Manage Products &amp; Capacity</a></li>
            <li><a href="add_product.php">+ Add Product</a></li>
            <li><a href="admin_orders.php">Customer Orders &amp; Users</a></li>
            <li><a href="admin_reports.php">Generate Reports</a></li>
        </ul>
    </div>
</nav>
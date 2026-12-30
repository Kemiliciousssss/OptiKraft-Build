<?php
session_start();
include("db_connect.php");


$sql = "SELECT * FROM products ORDER BY product_id ASC";
$result = mysqli_query($conn, $sql);

$products = array();
if ($result) {
    while ($row = mysqli_fetch_array($result)) {
        $products[] = $row;
    }
    mysqli_free_result($result);
}


function getCategorySlug($category)
{
    if ($category == "Cameras") {
        return "cameras";
    } else if ($category == "OEM Parts") {
        return "parts";
    } else if ($category == "Lenses") {
        return "lenses";
    } else if ($category == "Repair Service") {
        return "services";
    } else {
        return "parts";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse OptiKraft cameras, lenses, OEM spare parts and optical repair services with prices in MYR.">
    <title>Cameras, OEM Spare Parts &amp; Services — OptiKraft</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/jpeg" href="OptiKraft-Logo.jpeg">
    <script src="script.js" defer></script>
    <style>
        .catalog-filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--electro-bg-light);
            border: 1px solid var(--electro-border);
            padding: 15px 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .status-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
        }

        .status-pill-out {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body id="top">
    <a class="skip-link" href="#main">Skip to main content</a>

    <header>
        <div id="top-header">
            <div class="container top-header-flex">
                <ul class="header-links">
                    <li><span class="icon-red" aria-hidden="true">☎</span> <a href="tel:+60390013441">+60 3-9001 3441</a></li>
                    <li><span class="icon-red" aria-hidden="true">✉</span> <a href="mailto:support@optikraft.my">support@optikraft.my</a></li>
                    <li><span class="icon-red" aria-hidden="true">📍</span> <a href="https://maps.app.goo.gl/UQxLYgRSZ3BveFzy9" target="_blank" rel="noopener">UPNM Sungai Besi, KL</a></li>
                </ul>
                <ul class="header-links">
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <li><span class="icon-red" aria-hidden="true">👤</span> Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
                        <?php if ($_SESSION['role'] == 'admin') { ?>
                            <li><a href="admin_products.php">Admin Panel</a></li>
                        <?php } else { ?>
                            <li><a href="myOrders.php">My Orders</a></li>
                        <?php } ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php } else { ?>
                        <li id="accountItem"><span class="icon-red" aria-hidden="true">👤</span> <a id="accountLink" href="login.php">My Account</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

        <div id="header">
            <div class="container header-grid">
                <div class="header-logo">
                    <a href="index.html" class="logo" title="OptiKraft Cameras &amp; Parts Home">
                        <img src="OptiKraft-Logo.jpeg" alt="OptiKraft Cameras &amp; Parts logo">
                    </a>
                </div>

                <div class="header-search">
                    <form onsubmit="event.preventDefault(); searchCatalog();" role="search">
                        <select class="input-select" id="catFilter" aria-label="Category" onchange="searchCatalog()">
                            <option value="all">All Categories</option>
                            <option value="cameras">Cameras</option>
                            <option value="parts">OEM Parts</option>
                            <option value="lenses">Lenses</option>
                            <option value="services">Repair Services</option>
                        </select>
                        <input class="input" type="text" id="catalogSearch" placeholder="Type to filter products..." aria-label="Filter products" oninput="searchCatalog()">
                        <button type="submit" class="search-btn">Filter</button>
                    </form>
                </div>

                <div class="header-ctn">
                    <div class="ctn-item">
                        <a href="wishlist.html">
                            <span class="ctn-icon" aria-hidden="true">♡</span>
                            <span>Your Wishlist</span>
                            <div class="qty" id="wishlistQtyBadge">0</div>
                        </a>
                    </div>

                    <div class="ctn-item">
                        <a href="cart.html" role="button" aria-haspopup="true">
                            <span class="ctn-icon" aria-hidden="true">🛒</span>
                            <span>Your Cart</span>
                            <div class="qty" id="cartQtyBadge">0</div>
                        </a>
                        <div class="cart-dropdown" id="cartDropdown">
                            <div class="cart-list" id="cartItemsList">
                                <p class="cart-empty">Your cart is empty.</p>
                            </div>
                            <div class="cart-summary">
                                <small id="cartSummaryCount">0 Item(s) selected</small>
                                <h5 id="cartSubTotalText">SUBTOTAL: RM 0.00</h5>
                            </div>
                            <div class="cart-btns">
                                <a href="cart.html">View Cart</a>
                                <a href="checkout.html" class="checkout-link">Checkout</a>
                            </div>
                        </div>
                    </div>

                    <div class="ctn-item menu-toggle">
                        <a href="#" role="button" aria-controls="mainNav" onclick="toggleMobileMenu(); return false;">
                            <span class="ctn-icon" aria-hidden="true">☰</span>
                            <span>Menu</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav id="navigation" aria-label="Main">
        <div class="container">
            <ul class="main-nav" id="mainNav">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#hot-deal">Hot Deals</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="products.php" class="active" aria-current="page">Cameras &amp; Parts</a></li>
                <li><a href="products.php#services">Repair Services</a></li>
                <li><a href="contact.html">Contact</a></li>
                <?php if (!isset($_SESSION['user_id'])) { ?>
                    <li data-guest-only><a href="login.php">Login</a></li>
                    <li data-guest-only><a href="signup.php">Sign Up</a></li>
                <?php } else if ($_SESSION['role'] == 'customer') { ?>
                    <li><a href="myOrders.php">My Orders</a></li>
                <?php } else if ($_SESSION['role'] == 'admin') { ?>
                    <li><a href="admin_products.php">Admin Panel</a></li>
                <?php } ?>
            </ul>
        </div>
    </nav>

    <main id="main" class="container section">
        <div class="catalog-filter-bar">
            <div>
                
                <span class="muted" style="margin: left 0.5em;"></span>
            </div>
            
        </div>

        <div class="products-grid" id="catalogGrid">
            <?php
            if (count($products) > 0) {
                foreach ($products as $row) {
                    $wlName = htmlspecialchars(json_encode($row['name']), ENT_QUOTES, 'UTF-8');
                    $wlImg  = htmlspecialchars(json_encode($imgUrl), ENT_QUOTES, 'UTF-8');
                    $wlCat  = htmlspecialchars(json_encode($row['category']), ENT_QUOTES, 'UTF-8');
                    $catSlug = getCategorySlug($row['category']);
                    $imgUrl  = !empty($row['image_url']) ? $row['image_url'] : 'OptiKraft-Logo.jpeg';
                    $nameJs  = htmlspecialchars(addslashes($row['name']), ENT_QUOTES);
                    $imgJs   = htmlspecialchars(addslashes($imgUrl), ENT_QUOTES);
                    $price   = (float)$row['price'];
                    $stock   = (int)$row['stock_qty'];
            ?>
                    <div class="product" data-cat="<?php echo $catSlug; ?>">
                        <div class="product-img">
                            <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" width="300" height="300" loading="lazy">
                            <div class="product-label">
                                <?php if ($stock > 0) { ?>
                                    <span class="new">STOCK: <?php echo $stock; ?></span>
                                <?php } else { ?>
                                    <span class="sale">OUT OF STOCK</span>
                                <?php } ?>
                            </div>
                            <div class="add-to-cart">
                                <?php if ($stock > 0) { ?>
                                    <button type="button" class="add-to-cart-btn" onclick="addToCart('<?php echo $nameJs; ?>', <?php echo $price; ?>, '<?php echo $imgJs; ?>')">🛒 add to cart</button>
                                <?php } else { ?>
                                    <button type="button" class="add-to-cart-btn" disabled style="opacity:0.5; cursor:not-allowed;">Out of Stock</button>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="product-body">
                            <p class="product-category"><?php echo htmlspecialchars($row['category']); ?></p>
                            <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <button type="button" onclick="addToWishlist(<?php echo $wlName; ?>, <?php echo $price; ?>, <?php echo $wlImg; ?>, <?php echo $wlCat; ?>)" title="Add to wishlist" aria-label="Add <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?> to wishlist">♡</button>
                            <div class="product-rating" aria-label="5 out of 5 stars">★★★★★</div>
                            <div class="product-btns">
                                <button type="button" onclick="addToWishlist('<?php echo $nameJs; ?>')" title="Add to wishlist" aria-label="Add <?php echo htmlspecialchars($row['name']); ?> to wishlist">♡</button>
                                <?php if ($stock > 0) { ?>
                                    <a href="order_form.php?product_id=<?php echo $row['product_id']; ?>" class="primary-btn btn-sm" style="padding:6px 14px; font-size:11px;">Order Now</a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p class="card-box empty-state">No products found in the database.</p>';
            }
            ?>
        </div>
        <p id="noResults" class="card-box empty-state" style="display:none;" role="status">No products match your search. Try a different word or category.</p>

        <div id="services" style="padding-top:25px;">
            <div class="section-title">
                <h2 class="title">Products &amp; Optical Repair Services</h2>
                <a href="contact.html" class="primary-btn btn-sm">Book a Service →</a>
            </div>

            <div class="table-wrap">
                <table class="electro-table">
                    <caption class="visually-hidden">Product and service price list in Malaysian ringgit</caption>
                    <thead>
                        <tr>
                            <th scope="col">SKU Code</th>
                            <th scope="col">Product / Service Description</th>
                            <th scope="col">Category</th>
                            <th scope="col">Stock / Capacity</th>
                            <th scope="col">Price (MYR)</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $row) {
                            $stock = (int)$row['stock_qty'];
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['sku']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td>
                                    <?php if ($stock > 0) { ?>
                                        <span class="status-pill">In Stock (<?php echo $stock; ?>)</span>
                                    <?php } else { ?>
                                        <span class="status-pill-out">Out of Stock</span>
                                    <?php } ?>
                                </td>
                                <td><strong>RM <?php echo number_format((float)$row['price'], 2); ?></strong></td>
                                <td>
                                    <?php if ($stock > 0) { ?>
                                        <a href="order_form.php?product_id=<?php echo $row['product_id']; ?>" class="red-link">Order / Book →</a>
                                    <?php } else { ?>
                                        <span class="muted">Unavailable</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer id="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer">
                    <h3 class="footer-title">About Us</h3>
                    <a href="index.html">
                        <img src="OptiKraft-Logo.jpeg" alt="OptiKraft Cameras &amp; Parts logo" class="footer-logo-img">
                    </a>
                    <p style="margin-bottom:15px;">OptiKraft Technologies supplies flagship cameras, OEM replacement parts, and studio calibration services.</p>
                    <ul class="footer-links">
                        <li><a href="https://maps.app.goo.gl/UQxLYgRSZ3BveFzy9" target="_blank" rel="noopener">📍 Kem Perdana Sungai Besi, KL</a></li>
                        <li><a href="tel:+60390013441">☎ +60 3-9001 3441</a></li>
                        <li><a href="mailto:support@optikraft.my">✉ support@optikraft.my</a></li>
                    </ul>
                </div>

                <div class="footer">
                    <h3 class="footer-title">Categories</h3>
                    <ul class="footer-links">
                        <li><a href="index.html#hot-deal">Hot deals</a></li>
                        <li><a href="products.php?cat=cameras">Camera Bodies</a></li>
                        <li><a href="products.php?cat=parts">OEM Spare Parts</a></li>
                        <li><a href="products.php?cat=lenses">Prime Lenses</a></li>
                        <li><a href="products.php#services">Repair Services</a></li>
                    </ul>
                </div>

                <div class="footer">
                    <h3 class="footer-title">Information</h3>
                    <ul class="footer-links">
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                        <li><a href="OptiKraft_Catalog.pdf" download>Download Catalog (PDF)</a></li>
                        <li><a href="https://www.leica-camera.com" target="_blank" rel="noopener">Partner: Leica Camera ↗</a></li>
                    </ul>
                </div>

                <div class="footer">
                    <h3 class="footer-title">Service</h3>
                    <ul class="footer-links">
                        <li><a href="login.php">My Account</a></li>
                        <li><a href="signup.php">Create Account</a></li>
                        <li><a href="wishlist.html">Your Wishlist</a></li>
                        <li><a href="cart.html">View Cart</a></li>
                        <li><a href="#top">↑ Back to Top</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div id="bottom-footer">
            <div class="container">
                <ul class="footer-payments" aria-label="Accepted payment methods">
                    <li>VISA</li>
                    <li>MASTERCARD</li>
                    <li>FPX</li>
                    <li>PAYPAL</li>
                </ul>
                <span class="copyright">
                    Copyright &copy; 2026 OptiKraft Technologies. All rights reserved | Adapted from Electro Template for TSP 3243.
                </span>
            </div>
        </div>
    </footer>

    <script>
        var validCats = ["all", "cameras", "parts", "lenses", "services"];

        function searchCatalog() {
            var q = document.getElementById("catalogSearch").value.trim().toLowerCase();
            var cat = document.getElementById("catFilter").value;
            var cards = document.querySelectorAll("#catalogGrid .product");
            var visible = 0;

            for (var i = 0; i < cards.length; i++) {
                var name = cards[i].querySelector(".product-name").textContent.toLowerCase();
                var itemCat = cards[i].getAttribute("data-cat");
                var show = name.indexOf(q) > -1 && (cat === "all" || itemCat === cat);
                cards[i].style.display = show ? "" : "none";
                if (show) visible++;
            }
            document.getElementById("noResults").style.display = visible ? "none" : "";
        }

        window.addEventListener("DOMContentLoaded", function() {
            var params = new URLSearchParams(window.location.search);
            var cat = params.get("cat");
            var q = params.get("q");
            if (cat && validCats.indexOf(cat) !== -1) document.getElementById("catFilter").value = cat;
            if (q) document.getElementById("catalogSearch").value = q;
            searchCatalog();
        });
    </script>
</body>

</html>
<?php mysqli_close($conn); ?>
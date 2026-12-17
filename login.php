<?php
session_start();
include("db_connect.php");

$error = "";
$savedEmail = "";
if (isset($_COOKIE['remember_email'])) {
    $savedEmail = $_COOKIE['remember_email'];
}

if (isset($_POST['Submit'])) {
    $email = strtolower(trim($_POST['nama']));
    $password = $_POST['pwd'];

    if (empty($email) || empty($password)) {
        $error = "Please enter email and password.";
    } else {
        $emailSafe = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM users WHERE email = '$emailSafe'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_array($result);

            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $row['firstname'] . " " . $row['lastname'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['role'] = $row['role'];

                if (isset($_POST['remember'])) {
                    setcookie('remember_email', $email, time() + (60 * 60 * 24 * 30));
                } else {
                    setcookie('remember_email', '', time() - 3600);
                }

                if ($row['role'] == 'admin') {
                    header("Location: admin_products.php");
                } else {
                    header("Location: products.php");
                }
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Email not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Log in to your OptiKraft customer account.">
    <title>My Account Login — OptiKraft</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/jpeg" href="OptiKraft-Logo.jpeg">
    <script src="script.js" defer></script>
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
                    <li id="accountItem"><span class="icon-red" aria-hidden="true">👤</span> <a id="accountLink" href="login.php">My Account</a></li>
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
                    <form action="products.html" method="get" role="search">
                        <select class="input-select" name="cat" aria-label="Category">
                            <option value="all">All Categories</option>
                            <option value="cameras">Cameras</option>
                            <option value="parts">OEM Parts</option>
                            <option value="lenses">Lenses</option>
                        </select>
                        <input class="input" type="text" name="q" placeholder="Search cameras, sensors, shutters..." aria-label="Search products">
                        <button type="submit" class="search-btn">Search</button>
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
                <li><a href="products.html">Cameras &amp; Parts</a></li>
                <li><a href="products.html#services">Repair Services</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li data-guest-only><a href="login.php" class="active" aria-current="page">Login</a></li>
                <li data-guest-only><a href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <main id="main" class="container section">
        <div class="card-box" style="max-width:520px; margin:0 auto;">
            <span class="eyebrow">Member Portal</span>
            <h1 class="page-h1">My Account Login</h1>

            <form id="loginForm" method="POST" action="login.php">
                <input type="hidden" name="recipient" value="support@optikraft.my">

                <fieldset class="electro-fieldset">
                    <legend>Account Credentials</legend>

                    <div class="form-group">
                        <label for="loginEmail">Email *</label>
                        <input type="email" id="loginEmail" name="nama" class="form-control" placeholder="name@example.com" autocomplete="username" value="<?php echo htmlspecialchars($savedEmail); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="pwd">Password *</label>
                        <input type="password" id="pwd" name="pwd" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                    </div>

                    <div class="choice-row" style="justify-content:space-between; font-size:13px;">
                        <label class="check-label"><input type="checkbox" id="remember" name="remember" value="yes" <?php if ($savedEmail != "") echo "checked"; ?>> Remember me</label>
                        <label class="check-label"><input type="checkbox" id="showPwd" aria-controls="pwd"> Show password</label>
                    </div>
                </fieldset>

                <div style="display:flex; gap:10px;">
                    <input type="submit" name="Submit" value="Log In" class="primary-btn" style="flex:1;">
                    <input type="reset" name="reset" value="Reset" class="primary-btn btn-dark">
                </div>

                <p id="loginMsg" class="form-msg msg-error" role="status" aria-live="polite"><?php echo $error; ?></p>
            </form>

            <p class="demo-note">Demo site: THIS IS DEMO - IKMIL</p>

            <p class="card-foot">
                New to OptiKraft? <a href="signup.php" class="red-link">Create an Account →</a>
            </p>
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
                        <li><a href="products.html?cat=cameras">Camera Bodies</a></li>
                        <li><a href="products.html?cat=parts">OEM Spare Parts</a></li>
                        <li><a href="products.html?cat=lenses">Prime Lenses</a></li>
                        <li><a href="products.html#services">Repair Services</a></li>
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
        document.getElementById("showPwd").addEventListener("change", function() {
            document.getElementById("pwd").type = this.checked ? "text" : "password";
        });
    </script>
</body>

</html>
<?php mysqli_close($conn); ?>
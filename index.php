<?php
// SESSION BAŞLATMA KRİTİKTİR! En üstte olmalı.
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering App</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/logo.png">
</head>

<body>

    <nav class="navbar">
        <ul>
            <li><img src="img/logo.png" alt="Logo" width="50" style="margin-right: 20px;"></li>
            <?php $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
            <li><a onclick="showPage('home-page')">Home</a></li>
            <li><a onclick="showPage('menu-page')">Menu</a></li>
            <li><a onclick="showPage('cart-page')">My Cart
                    <?php if ($cartCount > 0)
                        echo "<span class='cart-badge'>$cartCount</span>"; ?></a></li>
            <li><a onclick="showPage('about-page')">About</a></li>

            <div class="auth-buttons">
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <li><a onclick="showPage('history-page')" class="btn-primary" style="background-color: #10b981;">Order
                            History</a></li>
                    <li><a href="php/logout.php" class="btn-primary" style="background-color: #ef4444;">Logout
                            (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a onclick="openModal('login-modal')" class="btn-primary">Login / Register</a></li>
                <?php endif; ?>
            </div>
        </ul>
    </nav>

    <section class="page-section active" id="home-page">
        <div class="welcome-container">
            <h1>Food Ordering App</h1>
            <p class="subtitle">A dynamic B2C platform for seamless online food delivery.</p>

            <div class="simple-info">
                <p>Built as a hands-on learning exercise, this project demonstrates the fundamentals of modern web
                    development. It features a custom-built shopping cart, asynchronous price calculation, and a
                    secure user authentication system using PHP and MySQL.</p>

                <div class="test-credentials">
                    <h3>🛒 Ordering Mechanics</h3>
                    <p>Experience the seamless checkout process with the following features:</p>
                    <ul>
                        <li><strong>Guest Checkout:</strong> Place orders quickly without needing an account.</li>
                        <li><strong>Member Benefits:</strong> Create an account or log in to automatically unlock a
                            <strong>20% discount</strong> on orders over $20!</li>
                        <li><strong>Order History:</strong> Registered users can track their past orders and view
                            detailed receipts.</li>
                    </ul>
                </div>

                <div class="tech-stack">
                    <h3>💻 Tech Stack</h3>
                    <p>PHP • JavaScript • HTML • CSS • MySQL</p>
                </div>

                <div class="usage-notice">
                    <h3>📄 Usage & Disclaimer</h3>
                    <p>
                        This is an open-source educational project. You are completely free to fork, use, modify, and
                        reference this code for your own learning or portfolio projects.
                        <br><br>
                        <strong>⚠️ Important Note:</strong> Since this system was built to demonstrate fundamental
                        backend mechanics, it does not include advanced security measures (such as real payment gateways
                        or
                        CSRF protection). It is <em>not recommended</em> to be used in real-world production
                        environments without further security enhancements.
                    </p>
                    <p style="margin-top: 15px;">
                        <strong>🍔 Mock Data:</strong> All menu items, images, and prices in the database
                        are sample data generated purely for demonstration purposes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section" id="menu-page">
        <div class="products-container">

            <div class="product-card">
                <img src="img/010-burger-3.png" alt="Classic Burger">
                <h3>Classic Burger</h3>
                <div class="price">$12.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-1')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/005-pizza-1.png" alt="Pepperoni Pizza">
                <h3>Pepperoni Pizza</h3>
                <div class="price">$15.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-2')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/001-onion-rings.png" alt="Crispy Onion Rings">
                <h3>Crispy Onion Rings</h3>
                <div class="price">$5.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-3')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/006-taco.png" alt="Mexican Taco">
                <h3>Mexican Taco</h3>
                <div class="price">$8.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-4')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/008-hot-dog-1.png" alt="Hot Dog Combo">
                <h3>Hot Dog Combo</h3>
                <div class="price">$7.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-5')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/016-fried-chicken-1.png" alt="Fried Chicken Bucket">
                <h3>Fried Chicken Bucket</h3>
                <div class="price">$18.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-6')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/015-sandwich.png" alt="Club Sandwich">
                <h3>Club Sandwich</h3>
                <div class="price">$9.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-7')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/019-pancakes.png" alt="Sweet Pancakes">
                <h3>Sweet Pancakes</h3>
                <div class="price">$6.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-8')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/021-burrito.png" alt="Beef Burrito">
                <h3>Beef Burrito</h3>
                <div class="price">$10.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-9')">Add to Cart</button>
            </div>

            <div class="product-card">
                <img src="img/026-doughnut.png" alt="Glazed Doughnut">
                <h3>Glazed Doughnut</h3>
                <div class="price">$3.00</div>
                <button class="add-to-cart-btn" onclick="openModal('modal-item-10')">Add to Cart</button>
            </div>

        </div>
    </section>

    <section class="page-section" id="history-page">
        <div
            style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">My Order History
            </h2>

            <?php
            if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                require_once 'php/db.php';
                $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
                $stmt->execute([$_SESSION['user_id']]);
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($orders) > 0) {
                    foreach ($orders as $order) {
                        echo '<div style="background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #e5e7eb;">';
                        echo '<p style="color: #6b7280; font-size: 13px; margin-bottom: 5px;">Order Date: ' . htmlspecialchars($order['order_date']) . '</p>';
                        echo '<p style="font-weight: 500; margin-bottom: 10px;">' . nl2br(htmlspecialchars($order['order_details'])) . '</p>';
                        echo '<p style="color: #10b981; font-weight: bold;">Total Paid: $' . number_format($order['total_price'], 2) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="text-align: center; color: #6b7280;">You have no past orders.</p>';
                }
            } else {
                echo '<p style="text-align: center; color: #ef4444;">Please login to view your order history.</p>';
            }
            ?>
        </div>
    </section>

    <section class="page-section" id="cart-page">
        <div
            style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">My Cart</h2>

            <?php
            if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
                echo '<p style="text-align: center; color: #6b7280; margin-top: 50px;">Your cart is currently empty. Go to Menu to add some food!</p>';
            } else {
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    echo '<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding: 15px 0;">';
                    echo '<div><strong style="color: #374151;">' . htmlspecialchars($item['name']) . '</strong><br><span style="font-size: 14px; color: #6b7280;">' . htmlspecialchars($item['details']) . '</span></div>';

                    // Dolar işareti burada eklendi
                    echo '<div style="font-weight: bold; color: #10b981;">$' . number_format($item['price'], 2);
                    echo ' <form action="php/remove_from_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="cart_id" value="' . htmlspecialchars($item['id']) . '">
                                <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-weight:bold; margin-left:10px; font-size:16px;">&times;</button>
                           </form>';
                    echo '</div></div>';

                    $total += $item['price'];
                }

                $discountText = "";
                if ($total >= 20) {
                    $discount = $total * 0.20;
                    $total = $total - $discount;
                    $discountText = "<span style='color: #ef4444; font-size: 14px;'><br>(20% Discount Applied)</span>";
                }

                echo '<div style="text-align: right; margin-top: 20px; font-size: 24px; font-weight: bold;">Total: $' . number_format($total, 2) . $discountText . '</div>';

                echo '<div style="margin-top: 30px; text-align: center;">';
                echo '<button onclick="openModal(\'checkout-modal\')" class="add-to-cart-btn" style="width: 100%; font-size: 18px; padding: 15px;">Proceed to Checkout</button>';
                echo '</div>';
            }
            ?>
        </div>
    </section>

    <div class="pages" id="about">
        <div class="about-container">
            <h2>Metin AYIN</h2>

            <div class="social-badges">
                <a href="https://github.com/metinayingit" target="_blank" class="badge-btn github">
                    <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22">
                        </path>
                    </svg>
                    GitHub
                </a>

                <a href="https://linkedin.com/in/metinayin" target="_blank" class="badge-btn linkedin">
                    <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                    LinkedIn
                </a>
            </div>
        </div>
    </div>

    <?php
    $products = [
        1 => ["Classic Burger", 12, "010-burger-3.png"],
        2 => ["Pepperoni Pizza", 15, "005-pizza-1.png"],
        3 => ["Crispy Onion Rings", 5, "001-onion-rings.png"],
        4 => ["Mexican Taco", 8, "006-taco.png"],
        5 => ["Hot Dog Combo", 7, "008-hot-dog-1.png"],
        6 => ["Fried Chicken Bucket", 18, "016-fried-chicken-1.png"],
        7 => ["Club Sandwich", 9, "015-sandwich.png"],
        8 => ["Sweet Pancakes", 6, "019-pancakes.png"],
        9 => ["Beef Burrito", 10, "021-burrito.png"],
        10 => ["Glazed Doughnut", 3, "026-doughnut.png"]
    ];

    foreach ($products as $id => $p):
        ?>
        <div class="modal-overlay" id="modal-item-<?php echo $id; ?>">
            <div class="modal-content">
                <span class="close-modal" onclick="closeModal('modal-item-<?php echo $id; ?>')">&times;</span>
                <form action="php/add_to_cart.php" method="POST" class="item-form" data-base-price="<?php echo $p[1]; ?>">
                    <input type="hidden" name="item_name" value="<?php echo $p[0]; ?>">
                    <input type="hidden" name="base_price" value="<?php echo $p[1]; ?>">

                    <div style="text-align: center;">
                        <img src="img/<?php echo $p[2]; ?>" style="height: 80px;">
                        <h2><?php echo $p[0]; ?></h2>
                        <h1 class="dynamic-price" style="color: #10b981; margin: 15px 0;">
                            $<?php echo number_format($p[1], 2); ?></h1>
                    </div>

                    <div class="quantity-control">
                        <button class="quantity-btn btn-minus">-</button>
                        <input type="text" name="quantity" class="quantity-input" value="1" readonly>
                        <button class="quantity-btn btn-plus">+</button>
                    </div>

                    <div class="form-group">
                        <label>Portion Size:</label>
                        <select name="size" class="form-control extra-cost">
                            <option value="Regular" data-price="0">Regular</option>
                            <option value="Large" data-price="3">Large (+$3.00)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Beverage:</label>
                        <select name="beverage" class="form-control">
                            <option value="None">None</option>
                            <option value="Coca-Cola">Coca-Cola</option>
                            <option value="Sprite">Sprite</option>
                            <option value="Water">Water</option>
                        </select>
                    </div>

                    <button type="submit" class="add-to-cart-btn" style="margin-top: 20px;">Confirm & Add</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="modal-overlay" id="login-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('login-modal')">&times;</span>

            <div id="login-form-container">
                <h2 style="margin-bottom: 20px; text-align:center;">Account Login</h2>
                <form action="php/login.php" method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="add-to-cart-btn" style="margin-top: 10px;">Login</button>
                    <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                        Don't have an account? <a
                            onclick="document.getElementById('login-form-container').style.display='none'; document.getElementById('register-form-container').style.display='block';"
                            style="color: #2563eb; cursor: pointer;">Register Here</a>
                    </p>
                </form>
            </div>

            <div id="register-form-container" style="display: none;">
                <h2 style="margin-bottom: 20px; text-align:center;">Create Account</h2>
                <form action="php/register.php" method="POST">
                    <div class="form-group">
                        <label>Choose Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Choose Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="add-to-cart-btn"
                        style="background-color: #059669; margin-top: 10px;">Register</button>
                    <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                        Already have an account? <a
                            onclick="document.getElementById('register-form-container').style.display='none'; document.getElementById('login-form-container').style.display='block';"
                            style="color: #2563eb; cursor: pointer;">Login Here</a>
                    </p>
                </form>
            </div>

        </div>
    </div>

    <div class="modal-overlay" id="checkout-modal">
        <div class="modal-content" style="width: 500px;">
            <span class="close-modal" onclick="closeModal('checkout-modal')">&times;</span>
            <h2 style="margin-bottom: 20px; text-align:center;">Complete Your Order</h2>

            <?php if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true): ?>
                <div
                    style="background-color: #eff6ff; color: #1e40af; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #bfdbfe;">
                    💡 <strong>Guest Checkout:</strong> Login now to get a <strong>20% discount</strong> on orders over $20!
                    <br><a onclick="closeModal('checkout-modal'); openModal('login-modal');"
                        style="color: #2563eb; font-weight: bold; cursor: pointer; text-decoration: underline; display: inline-block; margin-top: 8px;">Login
                        / Register Here</a>
                </div>
            <?php endif; ?>

            <form action="php/checkout.php" method="POST">

                <?php if (!isset($_SESSION['logged_in'])): ?>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Enter full delivery address..."
                        required></textarea>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method" id="payment_method" class="form-control" required>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="Credit Card">Credit Card</option>
                    </select>
                </div>

                <div id="cc-fields"
                    style="display: none; background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #e5e7eb;">
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" name="demo_card_num" id="cc_number" autocomplete="off" class="form-control"
                            value="4111 1111 1111 1111">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Expiry Date</label>
                            <input type="text" name="demo_card_exp" id="cc_expiry" autocomplete="off"
                                class="form-control" value="12/28">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>CVV</label>
                            <input type="text" name="demo_card_cvv" id="cc_cvv" autocomplete="off" class="form-control"
                                value="123">
                        </div>
                    </div>
                </div>

                <button type="submit" class="add-to-cart-btn"
                    style="background-color: #10b981; margin-top: 10px; padding: 12px; font-size: 16px;">Place
                    Order</button>
            </form>
        </div>
    </div>

    <div id="toast"></div>

    <script src="js/main.js"></script>

    <?php
    if (isset($_SESSION['message'])) {
        $msg = addslashes($_SESSION['message']);
        echo "<script>
            setTimeout(() => { 
                if(typeof window.showToast === 'function') {
                    window.showToast('$msg'); 
                }
            }, 100);
        </script>";
        unset($_SESSION['message']);
    }
    ?>
</body>

</html>
<?php
session_start();
require_once("function.php"); // Database connection
$con = connection();

addOrders();

// ✅ Handle adding to cart (only if order-button wasn't clicked)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_to_cart"])) {
    $product_id = $_POST["product_id"];
    $product_name = $_POST["product_name"];
    $product_price = $_POST["product_price"];
    $product_image = $_POST["product_image"];

    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    if (isset($_SESSION["cart"][$product_id])) {
        $_SESSION["cart"][$product_id]["quantity"] += 1;
    } else {
        $_SESSION["cart"][$product_id] = [
            "product_id" => $product_id,
            "product_name" => $product_name,
            "product_price" => (float)$product_price,
            "product_image" => $product_image,
            "quantity" => 1
        ];
    }

    header("Location: checkout.php");
    exit();
}

// ✅ Handle quantity updates (increase/decrease)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"])) {
    $product_id = $_POST["product_id"];

    if (isset($_SESSION["cart"][$product_id])) {
        if (isset($_POST["increase"])) {
            $_SESSION["cart"][$product_id]["quantity"] += 1;
        } elseif (isset($_POST["decrease"])) {
            $_SESSION["cart"][$product_id]["quantity"] -= 1;
            if ($_SESSION["cart"][$product_id]["quantity"] <= 0) {
                unset($_SESSION["cart"][$product_id]);
            }
        }
    }

    header("Location: checkout.php");
    exit();
}











?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>checkout</title>
    <link rel="stylesheet" href="checkout.css">
</head>
<body>
<div class="backdrop"></div>
    <div class="checkout">
        <div class="navbar">
            <div class="navbar-search">
                <button class="search">
                    <img src="./asset/ic_round-search.png" alt="">
                </button>
    
            </div>
            
            <div class="modal-search">
                <input type="text" class="search-input" placeholder="Search">
                <button class="search-btn">
                    <img src="./asset/ic_round-search.png" alt="Search">
                </button>
            </div>
            
            <div class="navbar-brand">
                <a href="index.php"><p>Rhude</p></a>
                
            </div>
            <div class="navbar-cart-acc">
                <button class="cart">
                    <img src="./asset/mdi_cart-outline.png" alt="">
                </button>

            </div>
        </div>
    
        <div class="breadcrumb">
            <div class="breadcrumb-wrap">
                <p class="breadcrumb-item">home / </p>
                <p class="breadcrumb-item">catalog / </p>
                <p class="breadcrumb-item">shirt</p>
            </div>
            <h3 class="breadcrumb-title">checkout</h3>
        </div>

        <div class="checkout-wrap">
            <!-- LEFT CONTENT -->
            <div class="billing-info">
                <h1 class="title">YOUR DATA</h1>
            <form action="" method="POST">
                <?php
                    // ✅ Ensure messages exist before displaying
                global $product_errors_msg, $product_sakses; 

                if (!empty($product_errors_msg)) {
                    foreach ($product_errors_msg as $message) {
                        echo "<div class='error-msg fade-out'>$message</div>";
                    }

                    
                } 
                ?>
                <div class="input-box">
                    <input class="name" type="text" name="name" id="name" placeholder="">
                    <label for="name">Full Name</label>
                </div>
            
                <div class="wrap-flex">
                    <div class="input-box">
                        <input class="number numeric-input" type="text" name="phone" id="phone" placeholder="">
                        <label for="phone">(63)+ Phone</label>
                    </div>
                    
                    <div class="input-box">
                        <input class="email" type="text" name="email" id="email" placeholder="">
                        <label for="email">E-mail</label>
                    </div>
                </div>
            
                <h1 class="title">DELIVERY ADDRESS</h1>
                <div class="input-box">
                    <input class="address" type="text" name="address" id="address" placeholder="">
                    <label for="address">Address</label>
                </div>

                <div class="wrap-flex">
                    <div class="input-box">
                        <input class="city" type="text" name="city" id="city" placeholder="">
                        <label for="phone">City</label>
                    </div>
                    
                    <div class="input-box">
                        <input class="postal" type="text" name="postal" id="postal" placeholder="">
                        <label for="postal">Postal Code</label>
                    </div>
                </div>

                <h1 class="title">PAYMENT METHOD</h1>
                <div class="wrap-flex">
                    <input type="radio" name="payment" id="COD" value="COD">
                    <label for="COD">CASH ON DELIVERY</label>

                    <input type="radio" name="payment" id="gcash" value="gcash" disabled>
                    <label for="gcash" class="disabled-label">GCASH E-WALLET</label>

                    <input type="radio" name="payment" id="credit" value="credit" disabled>
                    <label for="credit" class="disabled-label">CREDIT CARD</label>
                </div>


                    <button type="submit" class="add-cart" name="order-button">PAY FOR THE ORDER</button>
                </form>

                
            </div>
            
            <!-- RIGHT CONTENT -->
        <div class="order">
            <?php if (!empty($_SESSION["cart"])): ?>
                <?php 
                $total_price = 0;
                foreach ($_SESSION["cart"] as $product_id => $product): 
                    $product_name = htmlspecialchars($product["product_name"] ?? "Unknown Product");
                    $product_price = $product["product_price"] ?? 0;
                    $quantity = $product["quantity"] ?? 1;
                    $subtotal = $product_price * $quantity;
                    $total_price += $subtotal;
                ?>
                <div class="order-wrap">
                    <div class="image">
                    <img src="./uploads/<?php echo htmlspecialchars($product["product_image"]); ?>" 
            alt="<?php echo htmlspecialchars($product["product_name"]); ?>">
                    </div>

            <div class="prod-order">
                <p class="product-name"><?php echo htmlspecialchars($product_name); ?></p>

                <div class="quantity">
                    <form method="POST" action="checkout.php">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <button type="submit" name="decrease" class="minus">-</button>
                            <span><?php echo $quantity; ?></span>
                        <button type="submit" name="increase" class="plus">+</button>
                    </form>
                </div>
            </div>

            <div class="order-price">
                <p class="product-price"> PHP <?php echo number_format($subtotal, 2); ?></p>
            </div>
        </div>
        <?php endforeach; ?>

                <div class="discount-wrap">
    <div class="input-box">
        <input class="discount-field" type="text" name="discount" id="discount" placeholder=" ">
        <label for="discount">Discount Code</label>
    </div>
    <button class="discount-btn" id="apply-discount">APPLY</button>
                    </div>
                    <p id="discount-message"></p>
                    <p class="discount-display"></p>

                    <?php
                    $discount_percent = isset($_SESSION["discount"]) && is_numeric($_SESSION["discount"]) ? (float)$_SESSION["discount"] : 0;
                    $discount_amount = ($total_price * $discount_percent) / 100;
                    $final_price = $total_price - $discount_amount;
                    
                    ?>


                <div class="total-price" id="total-price">
                    <h1>ORDER COST:</h1>
                    <h1>PHP <?php echo number_format($total_price, 2); ?></h1>
                </div>
                    <?php else: ?>
                        <p>Your cart is empty.</p>
                    <?php endif; ?>
            </div>

</div>

        <!-- PHP SETUP NEED MODAL SUCCESS ONLY WAY TO CLOSE IS CLICK BUTTON INDEX WALA PANG FUNCTION-->



        <div class="footer-title-wrapper">
            <p class="title">Rhude</p>
        </div>
        <footer>
            <div class="wrapper">
                <p class="title">client services</p>
                <p>faq</p>
            </div>
            <div class="wrapper">
                <p class="title">adas1</p>

            </div>
            <div class="wrapper">
                <p class="title">adas1</p>

            </div>
            <div class="wrapper">
                <p class="title">adas1</p>

            </div>
        </footer>
    </div>

    

    <script src="index.js"></script>
</body>
</html>
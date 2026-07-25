<?php
    require_once("function.php");
    // session_start();
    // unset($_SESSION["cart"]); // Clears the entire cart session
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Rhude</title>
</head>
<body>
    <div class="container-landing">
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
                <a href="index.php">
                    <p>Rhude</p>
                </a>
            </div>
            <div class="navbar-cart-acc">
            <a href="checkout.php">
                <button class="cart">
                    <img src="./asset/mdi_cart-outline.png" alt="">
                </button>
                </a>
            </div>
        </div>

        <div class="hero">
            <button class="left-arrow">
                <img src="./asset/left-arrow.png" alt="">
            </button>
            <p>PRE SPRING 2025<br>BAY ANGELS</p>
            <button class="right-arrow">
                <img src="./asset/right-arrow.png" alt="">
            </button>
        </div>
    </div>

    <div class="container-rtw">
        <div class="rtw-wrapper">
            <p class="title">READY-TO-WEAR</p>
            <a href="products.php">
                <button class="sub-title">
                    see more
                    <img src="./asset/long arrow.png" alt="">
                </button>
            </a>
        </div>

            <div class="rtw-products">
                <?php rtwProducts(); ?>
            </div>
    </div>

    <div class="categories">
        <p class="title">CATEGORIES</p>
        <?php displayCategories(); ?>
    </div>



    <div class="lookbook">
        <div id="lookbook-content">
            <?php displayActiveLookbook(); ?> <!-- Initial Load -->
        </div>
    </div>

    <div class="footer-title-wrapper">
        <p class="title">Rhude</p>
    </div>
    <footer>
        <div class="wrapper">
            <p class="title">client services</p>
            <p>FAQ</p>
            <p>TRACK ORDERS</p>
            <p>DELIVERY</p>
            <p>PAYMENT</p>

        </div>
        <div class="wrapper">
        <p class="title">CONECT</p>
            <p>FACEBOOK</p>
            <p>INSTAGRAM</p>
            <p>TIKTOK</p>
            <p>INSTAGRAM</p>
        </div>
        <div class="wrapper">
        <p class="title">THE COMPANY</p>
            <p>LEGAL</p>
            <p>PRIVACY</p>
            <p>COOKIES</p>
        </div>
        <div class="wrapper">
        <p class="title">CONTACT US</p>
            <p>CALL US: +63 9353517620</p>
            <p>SEND US AN EMAIL</p>
        </div>
    </footer>
 
    
    <script src="index.js"></script>
</body>
</html>
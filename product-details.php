<?php
require_once("function.php"); // Ensure this contains your database connection

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']); // Ensure it's an integer to prevent SQL injection
    $con = connection();

    // ✅ Fetch Product Details
    $sql = "SELECT p.product_name, p.product_price, p.product_details, p.product_care, p.product_categories
            FROM products p
            WHERE p.product_id = ?";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    // ✅ Fetch All Product Images
    $imageQuery = "SELECT image_path FROM products_images WHERE product_id = ?";
    $stmt = $con->prepare($imageQuery);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $imageResult = $stmt->get_result();
    $images = [];
    while ($row = $imageResult->fetch_assoc()) {
        $images[] = htmlspecialchars($row['image_path']);
    }
    $stmt->close();

// ✅ Mapping size abbreviations to full names
$sizeMapping = [
    "S" => "Small",
    "M" => "Medium",
    "L" => "Large",
    "XL" => "Extra Large",
];

// ✅ Mapping size abbreviations to full names
$sizeMapping = [
    "S" => "Small",
    "M" => "Medium",
    "L" => "Large",
    "XL" => "Extra Large",
];

// ✅ Fetch Product Sizes & Sizing Details (Only Where Quantity > 0)
$sizeQuery = "SELECT size, sizing_details FROM products_sizes 
              WHERE product_id = ? AND quantity > 0 AND size IS NOT NULL AND size != ''";
$stmt = $con->prepare($sizeQuery);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$sizeResult = $stmt->get_result();
$sizes = [];
$sizing_details = "";

while ($row = $sizeResult->fetch_assoc()) {
    $sizeKey = strtoupper(trim($row['size'])); // ✅ Convert to uppercase and remove spaces
    if (isset($sizeMapping[$sizeKey])) { // ✅ Ensure key exists in mapping
        $sizes[] = $sizeMapping[$sizeKey]; // Store only the full-size name
    }
    if (!empty($row["sizing_details"])) {
        $sizing_details = htmlspecialchars($row["sizing_details"]); // Store the sizing details
    }
}
$stmt->close();




    $con->close();
} else {
    die("Product not found.");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>product details</title>
    <link rel="stylesheet" href="product-details.css">
</head>
<body>
    <div class="product-details">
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
    
        <div class="breadcrumb">
        <div class="breadcrumb-wrap">
            <p class="breadcrumb-item">home / </p>
            <p class="breadcrumb-item">catalog / </p>
            <p class="breadcrumb-item"><?php echo htmlspecialchars($product['product_categories']); ?></p>
        </div>
        <h3 class="breadcrumb-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
    </div>

    
 <!-- ✅ Product Details -->
<div class="prod-details">
    <div class="prod-image-wrap">
        <?php if (!empty($images)): ?>
            <?php foreach ($images as $image): ?>
                <div class="prod-image">
                    <img src="./uploads/<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No images available.</p>
        <?php endif; ?>
    </div>

    <div class="prod-info">
        <h1 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h1>
        <p class="product-price">₱<?php echo number_format($product['product_price'], 2); ?></p>
        <p class="product-description"><?php echo nl2br(htmlspecialchars($product['product_details'])); ?></p>

        <!-- ✅ Product Buttons -->
        <div class="button-wrap">
            <div class="dropdown-wrap">  
                <button class="product-material">Product Details
                    <img src="./asset/weui_arrow-outlined (2).png" alt="">
                </button>
                <div class="dropdown-material">
                    <?php echo nl2br(htmlspecialchars($product['product_details'])); ?>
                </div>
            </div>

            <div class="dropdown-wrap">  
                <button class="product-care">Product Care
                    <img src="./asset/weui_arrow-outlined (2).png" alt="">
                </button>
                <div class="dropdown-care">
                    <p><?php echo nl2br(htmlspecialchars($product['product_care'])); ?></p>
                </div>
            </div>

                <div class="dropdown-wrap">  
                    <button class="product-size">Product Size
                        <img src="./asset/weui_arrow-outlined (2).png" alt="">
                    </button>
                    <div class="dropdown-size">
                        <b><p>Available Sizes:</p></b>
                        <?php if (!empty($sizes)): ?>
                            <?php foreach ($sizes as $size): ?>
                                <li><?php echo $size; ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No sizes available.</p>
                        <?php endif; ?>

                        <!-- ✅ Display Sizing Details Below Sizes -->
                        <?php if (!empty($sizing_details)): ?>
                            <br>
                            <li><?php echo $sizing_details; ?></li>
                        <?php endif; ?>
                    </div>
                </div>



        </div>

        <!-- ✅ Add to Cart Button -->
        <form action="checkout.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>">
            <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['product_price']); ?>">
            <input type="hidden" name="product_image" value="<?php echo !empty($images) ? $images[0] : 'default.jpg'; ?>"> <!-- ✅ Send First Image -->
            <button type="submit" name="add_to_cart" class="add-cart">ADD TO CART</button>
        </form>

    </div>
</div>

    
        <div class="footer-title-wrapper">
            <p class="title">Rhude</p>
        </div>
        <footer>
            <div class="wrapper">
                <p>adas1</p>
            </div>
            <div class="wrapper">
                <p>adas2</p>
            </div>
            <div class="wrapper">
                <p>adas3</p>
            </div>
            <div class="wrapper">
                <p>adas4</p>
            </div>
        </footer>
    </div>
    <script src="index.js"></script>
</body>
</html>
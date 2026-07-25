<?php
require_once("function.php"); // Database connection

$con = connection();

// ✅ Get category from URL (default: 'all')
$category = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';

// ✅ Fetch products based on category
$sql = "SELECT p.product_id, p.product_name, p.product_price, p.product_categories,
               (SELECT image_path FROM products_images 
                WHERE product_id = p.product_id LIMIT 1) AS image_path
        FROM products p";

// ✅ Apply category filter if provided
if (!empty($category)) {
    $sql .= " WHERE p.product_categories = '$category'";
}

$sql .= " ORDER BY p.product_timestamp DESC"; // Sort by latest

$result = mysqli_query($con, $sql);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="products.css">
    <title>products</title>
</head>
<body>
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
            <a href="index.php">
                <div class="navbar-brand">
                    <p>Rhude</p>
                </div>
            </a>
            <a href="checkout.php">
                <div class="navbar-cart-acc">
                    <button class="cart">
                        <img src="./asset/mdi_cart-outline.png" alt="">
                    </button>
                </div>
            </a>
        </div>


        <div class="breadcrumb">
        <div class="breadcrumb-wrap">
            <p class="breadcrumb-item">home / </p>
            <p class="breadcrumb-item">catalog / </p>
            <p class="breadcrumb-item"><?php echo htmlspecialchars($category); ?></p>
        </div>
        <h3 class="breadcrumb-title"><?php echo strtoupper(htmlspecialchars($category)); ?></h3>
    </div>

    <div class="filter-sort">
        <button class="filter-options" id="filterBtn">
            Filters
            <img src="./asset/akar-icons_sort.png" alt="">
        </button>
        <button class="sort-options" id="sortBtn">
            Sort By
            <img src="./asset/weui_arrow-outlined (2).png" alt="">
        </button>
    </div>


    
    <div class="product-container">
        <div class="drop-filter-options">
            <li>small</li>
            <li>medium</li>
            <li>large</li>
            <li>extra-large</li>
            <li>reset</li>
        </div>
        
        <div class="drop-sort-options">
            <li>Latest</li>
            <li>Popularity</li>
            <li>Price: Low to High</li>
            <li>Price: High to Low</li>
            <li>reset</li>
        </div>

        <div class="product-container">
        <div class="product-listing">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $productId = $row['product_id'];
            $productName = htmlspecialchars($row['product_name']);
            $productPrice = number_format($row['product_price'], 2);

            // ✅ Fetch two images for hover effect
            $imageQuery = "SELECT image_path FROM products_images WHERE product_id = '$productId' LIMIT 2";
            $imageResult = mysqli_query($con, $imageQuery);

            $images = [];
            while ($imgRow = mysqli_fetch_assoc($imageResult)) {
                $images[] = htmlspecialchars($imgRow['image_path']);
            }

            // ✅ Default and hover image
            $defaultImage = !empty($images[0]) ? "./uploads/" . $images[0] : "./asset/default.jpg";
            $hoverImage = !empty($images[1]) ? "./uploads/" . $images[1] : $defaultImage;
    ?>
            <a href="product-details.php?product_id=<?php echo $productId; ?>">
                <div class="product">
                    <div class="product-image">
                        <img class="default-img" src="<?php echo $defaultImage; ?>" alt="<?php echo $productName; ?>">
                        <img class="hover-img" src="<?php echo $hoverImage; ?>" alt="<?php echo $productName; ?>">
                    </div>
                    <div class="product-details">
                        <div class="product-name"><?php echo $productName; ?></div>
                        <div class="product-price">₱<?php echo $productPrice; ?></div>
                    </div>
                </div>
            </a>
    <?php
        }
    } else {
        echo "<p>No products found in this category.</p>";
    }
    ?>
</div>

    </div>
    </div>
    
    <script src="index.js"></script>
</body>
</html>

<?php
$con->close();
?>
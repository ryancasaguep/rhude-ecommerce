<?php
    function connection() {
        global $con;
        $con = new mysqli("localhost", "root", "", "rhude");

        if (!$con){
            die(mysqli_error($con));
        }
        
        return $con;
    }


    function rtwProducts() {
        $con = connection();
    
        $sql = "SELECT p.product_id, p.product_name, p.product_price, 
                       (SELECT image_path FROM products_images 
                        WHERE products_images.product_id = p.product_id LIMIT 1 OFFSET 0) AS default_image, 
                       (SELECT image_path FROM products_images 
                        WHERE products_images.product_id = p.product_id LIMIT 1 OFFSET 1) AS hover_image 
                FROM products p
                ORDER BY p.product_timestamp DESC 
                LIMIT 4"; // ✅ Limit to 4 products
    
        $result = mysqli_query($con, $sql);
    
        if (!$result) {
            die("Database query failed: " . mysqli_error($con));
        }
    
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                $defaultImage = !empty($row['default_image']) ? "./uploads/" . htmlspecialchars($row['default_image']) : "./asset/default.jpg";
                $hoverImage = !empty($row['hover_image']) ? "./uploads/" . htmlspecialchars($row['hover_image']) : $defaultImage; // If no second image, keep the first
    
                ?>
                <a href="product-details.php?product_id=<?php echo htmlspecialchars($row['product_id']); ?>" class="products">
                    <div class="product-image">
                        <img class="default-img" src="<?php echo $defaultImage; ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                        <img class="hover-img" src="<?php echo $hoverImage; ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                    </div>
                    <div class="product-details">
                        <div class="product-name">
                            <?php echo htmlspecialchars($row['product_name']); ?>
                        </div>
                        <div class="product-price">
                            ₱<?php echo number_format($row['product_price'], 2); ?>
                        </div>
                    </div>
                </a>
                <?php
            }
        } else {
            echo "<p>No products found.</p>";
        }
    
        $con->close();
    }
    

    
    function displayCategories() {
        $con = connection();
        
        // Fetch distinct categories from the products table
        $sql = "SELECT DISTINCT product_categories FROM products ORDER BY product_categories ASC";
        $result = mysqli_query($con, $sql);
    
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $category = htmlspecialchars($row['product_categories']);
                
                // Fetch one image per category
                $imageQuery = "SELECT image_path FROM products_images 
                               JOIN products ON products_images.product_id = products.product_id 
                               WHERE products.product_categories = '$category' LIMIT 1";
                $imageResult = mysqli_query($con, $imageQuery);
                $imageRow = mysqli_fetch_assoc($imageResult);
                $imagePath = $imageRow ? "./uploads/" . htmlspecialchars($imageRow['image_path']) : "./asset/default.jpg"; // Fallback image
                
                echo '<a href="products.php?category=' . urlencode($category) . '">
                        <button class="categories-name">
                            <p>' . strtoupper($category) . ' /</p>
                            <img class="hover-image" src="' . $imagePath . '" alt="' . $category . '">
                            <img class="long-arrow" src="./asset/long arrow.png" alt="">
                        </button>
                      </a>';
            }
        } else {
            echo "<p>No categories found.</p>";
        }
    
        $con->close();
    }
    


    function displayActiveLookbook() {
        $con = connection();
    
        // ✅ Fetch the active lookbook
        $sql = "SELECT lookbook_id, lookbook_intro, lookbook_season 
                FROM lookbook WHERE is_active = 1 LIMIT 1";
        $result = mysqli_query($con, $sql);
        
        if (!$result || mysqli_num_rows($result) == 0) {
            echo "<p>No active lookbook found.</p>";
            return;
        }
        
        $lookbook = mysqli_fetch_assoc($result);
        $lookbook_id = $lookbook['lookbook_id'];
        $lookbook_intro = htmlspecialchars($lookbook['lookbook_intro']);
        $lookbook_season = htmlspecialchars($lookbook['lookbook_season']);
    
        // ✅ Fetch all lookbook products (Main + Side)
        $productsQuery = "SELECT lp.product_id, p.product_name, 
                         (SELECT image_path FROM products_images 
                          WHERE product_id = lp.product_id LIMIT 1) AS image_path
                         FROM lookbook_products lp
                         JOIN products p ON lp.product_id = p.product_id
                         WHERE lp.lookbook_id = ?";
        
        $stmt = $con->prepare($productsQuery);
        $stmt->bind_param("i", $lookbook_id);
        $stmt->execute();
        $productsResult = $stmt->get_result();
        $stmt->close();
    
        if ($productsResult->num_rows == 0) {
            echo "<p>No products found for this lookbook.</p>";
            return;
        }
    
        $products = [];
        while ($row = $productsResult->fetch_assoc()) {
            $products[] = $row;
        }
    
        // ✅ Set the first product as the main product
        $mainProduct = array_shift($products);
        $mainProductId = $mainProduct['product_id'];
        $mainProductName = htmlspecialchars($mainProduct['product_name']);
        $mainProductImage = htmlspecialchars($mainProduct['image_path'] ?? 'default.jpg');
    
        echo '
            <div class="header">
                <p class="title">LOOKBOOK</p>
                <p class="sub-title">' . $lookbook_season . '</p>
            </div>
    
            <div class="wrapper">
                <div class="details">
                    <p>' . $lookbook_intro . '</p>
                </div>
    
                <div class="main-image">
                    <p class="lookbook-details-name">' . $mainProductName . '</p>
                    <div class="lookbook-box">                    
                        <img id="main-lookbook-image" src="./uploads/' . $mainProductImage . '" alt="' . $mainProductName . '">
                    </div>
                    <p class="lookbook-details-id">' . $mainProductId . '</p>
                </div>
    
                <div class="side-lookbook">';
    
        foreach ($products as $sideProduct) {
            echo '
                <div class="side-image">
                    <img src="./uploads/' . htmlspecialchars($sideProduct['image_path']) . '" 
                         alt="' . htmlspecialchars($sideProduct['product_name']) . '" 
                         onclick="swapLookbookImages(\'' . htmlspecialchars($sideProduct['image_path']) . '\', \'' . htmlspecialchars($sideProduct['product_name']) . '\', \'' . $sideProduct['product_id'] . '\', this)">
                </div>';
        }
    
        echo '
                </div>
            </div>
    
            <script>
                function swapLookbookImages(imagePath, productName, productId, sideImageElement) {
                    let mainImage = document.getElementById("main-lookbook-image");
                    let mainProductName = document.querySelector(".lookbook-details-name");
                    let mainProductId = document.querySelector(".lookbook-details-id");
    
                    // ✅ Store the current main product details
                    let currentMainImage = mainImage.src;
                    let currentMainName = mainProductName.textContent;
                    let currentMainId = mainProductId.textContent;
    
                    // ✅ Swap main image with clicked side image
                    mainImage.src = "./uploads/" + imagePath;
                    mainProductName.textContent = productName;
                    mainProductId.textContent = productId;
    
                    // ✅ Update the clicked side image with previous main image
                    sideImageElement.src = currentMainImage;
                    sideImageElement.setAttribute("onclick", "swapLookbookImages(\'" + currentMainImage.split("/").pop() + "\', \'" + currentMainName + "\', \'" + currentMainId + "\', this)");
                }
            </script>
        ';
    
        $con->close();
    }
    
    function addOrders() {
        $con = connection();
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["order-button"])) {
            global $product_errors_msg, $product_sakses;
            $product_errors_msg = [];
            $product_sakses = [];
    
            $email = trim($_POST["email"]);
            $phone = trim($_POST["phone"]);
            $address = trim($_POST["address"]);
            $city = trim($_POST["city"]);
            $postal = trim($_POST["postal"]);
            $payment_method = $_POST["payment"] ?? '';
            $total_price = 0;
    
            if (empty($email) || empty($phone) || empty($address) || empty($city) || empty($postal) || empty($payment_method)) {
                $product_errors_msg[] = "All input fields are required!.";
            }
    
            // ✅ Insert Customer (Prevent duplicate emails)
            $stmt = $con->prepare("INSERT INTO customers (email, phone, address, city, postal_code, created_at) 
                                    VALUES (?, ?, ?, ?, ?, NOW()) 
                                    ON DUPLICATE KEY UPDATE phone = VALUES(phone), address = VALUES(address), 
                                    city = VALUES(city), postal_code = VALUES(postal_code)");
            $stmt->bind_param("sssss", $email, $phone, $address, $city, $postal);
            $stmt->execute();
            $customer_id = $stmt->insert_id ?: $con->insert_id;
    
            foreach ($_SESSION["cart"] as $product) {
                $total_price += $product["product_price"] * $product["quantity"];
            }
    
            $stmt = $con->prepare("INSERT INTO orders (customer_id, order_status, total_amount, payment_status, payment_method, discount_code, created_at) 
                                    VALUES (?, 'Pending', ?, 'Unpaid', ?, '', NOW())");
            $stmt->bind_param("ids", $customer_id, $total_price, $payment_method);
            $stmt->execute();
            $order_id = $stmt->insert_id;
    
            foreach ($_SESSION["cart"] as $product_id => $product) {
                $stmt = $con->prepare("INSERT INTO order_items (order_id, product_id, size, quantity, unit_price, subtotal) 
                                        VALUES (?, ?, '', ?, ?, ?)");
                $subtotal = $product["product_price"] * $product["quantity"];
                $stmt->bind_param("iiidd", $order_id, $product_id, $product["quantity"], $product["product_price"], $subtotal);
                $stmt->execute();
            }
    
            echo '<div class="backdrop show"></div>';
            echo '<div class="success-message show">
                <h1>Thank you for purchasing!</h1>
                <p>We\'ll keep you updated at <span>' . htmlspecialchars($email) . '</span> regarding your order status. If you have any questions, feel free to reach out!</p>
                <button class="index">BACK TO HOMEPAGE</button>
            </div>';
    
            $_SESSION["success"] = true;
            $_SESSION["email"] = $email;
        }
    }


    
    
    
    
    
    
?>




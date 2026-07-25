<?php

     function connection() {
        global $con;
        $con = new mysqli("localhost", "root", "", "rhude");

        if (!$con){
            die(mysqli_error($con));
        }
        
        return $con;
    }

        // PRODUCT
    function tableProducts($search = "") {
        $con = connection(); // Database connection
    
        // Prevent browser caching for fresh data
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
    
        // Base SQL Query
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.product_price, 
                    p.product_categories, 
                    p.product_details, 
                    p.product_care, 
                    p.product_timestamp, 
                    (SELECT pi.image_path FROM products_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS main_image, 
                    GROUP_CONCAT(DISTINCT CONCAT(ps.size, ' - ', ps.quantity) ORDER BY FIELD(ps.size, 'S', 'M', 'L', 'XL') SEPARATOR '|') AS sizes
                FROM products p
                LEFT JOIN products_sizes ps ON p.product_id = ps.product_id
                GROUP BY p.product_id
                ORDER BY p.product_timestamp DESC";
    
        // Apply Search Filter if Query Exists
        if (!empty($search)) {
            $search = mysqli_real_escape_string($con, $search);
            $sql = "SELECT 
                        p.product_id, 
                        p.product_name, 
                        p.product_price, 
                        p.product_categories, 
                        p.product_details, 
                        p.product_care, 
                        p.product_timestamp, 
                        (SELECT pi.image_path FROM products_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS main_image, 
                        GROUP_CONCAT(DISTINCT CONCAT(ps.size, ' - ', ps.quantity) ORDER BY FIELD(ps.size, 'S', 'M', 'L', 'XL') SEPARATOR '|') AS sizes
                    FROM products p
                    LEFT JOIN products_sizes ps ON p.product_id = ps.product_id
                    WHERE p.product_name LIKE '%$search%' 
                        OR p.product_categories LIKE '%$search%' 
                        OR p.product_id LIKE '%$search%'
                    GROUP BY p.product_id
                    ORDER BY p.product_timestamp DESC";
        }
    
        $result = mysqli_query($con, $sql);
    
        if (!$result) {
            die("Database query failed: " . mysqli_error($con)); // Debugging
        }
    
        // Check if products exist
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                // Fetch all images for this product
                $imagesQuery = "SELECT image_path FROM products_images WHERE product_id = " . intval($row['product_id']);
                $imagesResult = mysqli_query($con, $imagesQuery);
    
                $imageArray = [];
                while ($imageRow = mysqli_fetch_assoc($imagesResult)) {
                    $imageArray[] = "../uploads/" . htmlspecialchars($imageRow['image_path']);
                }
    
                $imageJson = htmlspecialchars(json_encode($imageArray)); // Convert to JSON-safe format
                ?>
                <tr>
        <td class="center"><?php echo htmlspecialchars($row['product_id']); ?></td>
        <td class="center"><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td class="center"><?php echo number_format($row['product_price'], 2); ?></td>
        <td class="image">
        <img src="<?php echo !empty($row['main_image']) ? '../uploads/' . htmlspecialchars($row['main_image']) : '../uploads/default.jpg'; ?>" 
            alt="<?php echo htmlspecialchars($row['product_name']); ?>">
        </td>
        <td class="center"><?php echo htmlspecialchars($row['product_categories']); ?></td>
        <td class="center">
            <ul>
                <?php 
                if (!empty($row['sizes'])) {
                    $sizes = explode("|", $row['sizes']);
                    foreach ($sizes as $size) {
                        list($sizeLabel, $quantity) = explode(" - ", $size);
                        echo "<li>" . htmlspecialchars($sizeLabel) . " - " . htmlspecialchars($quantity) . "</li>"; 
                    }
                } else {
                    echo "<li>No Sizes Available</li>";
                }
                ?>
            </ul>
        </td>
            <td class="center"><?php echo date("n/j/Y", strtotime($row['product_timestamp'])); ?></td>
            <td class="action-btn">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="edit_id" value="<?php echo $row['product_id']; ?>">
                    <button type="submit" class="edit-product-btn edit-btn" name="nav-edit-btn">EDIT</button>
                </form>

                <button type="button" class="product-delete-btn delete-btn" data-id="<?php echo htmlspecialchars($row['product_id']); ?>">DELETE</button>
            </td>
        </tr>

                            <?php 
                        }
                    } else {
                        echo "<tr><td colspan='8'>No products found.</td></tr>";
                    }
    }
    
    function add_product() {
        $con = connection();
        global $product_errors_msg, $product_sakses;
        $product_errors_msg = [];
        $product_sakses = [];
    
        if (isset($_POST["add-product-button"])) {
            // Retrieve form data
            $product_name = trim($_POST["product-name"]);
            $product_price = $_POST["product-price"];
            $product_details = $_POST["product-details"];
            $product_category = $_POST["product-category"];
            $product_care = $_POST["product-care"];
            $sizing_details = $_POST["sizing-details"];
            $total_quantity = $_POST["total-quantity"];
            $sizes = [
                "S"  => $_POST['small'],
                "M"  => $_POST['medium'],
                "L"  => $_POST['large'],
                "XL" => $_POST['extra-large']
                
            ];
    
            // ✅ Ensure database changes are committed before checking for duplicates
            $con->query("COMMIT");
            $con->query("FLUSH TABLES products;"); // Refresh MySQL cache
    
            // **Validation**
            if (empty($product_name)) {
                $product_errors_msg[] = "Please enter the product name.";
            } else if (empty($product_price)) {
                $product_errors_msg[] = "Please enter the product price.";
            } else if (empty($product_details)) {
                $product_errors_msg[] = "Please enter the product details.";
            } else if (empty($product_category)) {
                $product_errors_msg[] = "Please select a product category.";
            } else if (empty($product_care)) {
                $product_errors_msg[] = "Please enter the product care instructions.";
            } else if (empty($sizing_details)) {
                $product_errors_msg[] = "Please enter the sizing details.";
            } else if ($total_quantity == 0) {
                $product_errors_msg[] = "Please enter the sizing quantity.";
            } else if (empty($_FILES['product_image']['name'][0])) {
                $product_errors_msg[] = "Please upload at least one product image.";
            } else {
                // ✅ Check if product name already exists
                $stmt = $con->prepare("SELECT COUNT(*) FROM products WHERE product_name = ?");
                $stmt->bind_param("s", $product_name);
                $stmt->execute();
                $stmt->bind_result($existing_count);
                $stmt->fetch();
                $stmt->close();
    
                if ($existing_count > 0) {
                    $product_errors_msg[] = "A product with the name '<strong>$product_name</strong>' already exists.  
                    If this is a different <strong>color</strong> or <strong>material</strong>, please add it as a <strong>variant</strong> instead.";
                } else {
                    // ✅ Check if image file name already exists in the database
                    $imageDuplicates = [];
                    foreach ($_FILES["product_image"]["name"] as $imageName) {
                        $stmt = $con->prepare("SELECT COUNT(*) FROM products_images WHERE image_path = ?");
                        $stmt->bind_param("s", $imageName);
                        $stmt->execute();
                        $stmt->bind_result($image_count);
                        $stmt->fetch();
                        $stmt->close();
    
                        if ($image_count > 0 || file_exists("../uploads/" . $imageName)) {
                            $imageDuplicates[] = $imageName;
                        }
                    }
    
                    if (!empty($imageDuplicates)) {
                        $product_errors_msg[] = "The following images already exist: <strong>" . implode(", ", $imageDuplicates) . "</strong>.  
                        Please rename them before uploading.";
                    } else {
                        // ✅ Insert product into `products` table
                        $stmt = $con->prepare("INSERT INTO products (product_name, product_price, product_details, product_care, product_categories) VALUES (?, ?, ?, ?, ?)");
                        $stmt->bind_param("sdsss", $product_name, $product_price, $product_details, $product_care, $product_category);
    
                        if ($stmt->execute()) {
                            $product_id = $stmt->insert_id;
                        } else {
                            echo "Error inserting product: " . $stmt->error;
                            return;
                        }
                        $stmt->close();
    
                        // ✅ Insert sizes into `products_sizes` table
                        $stmt = $con->prepare("INSERT INTO products_sizes (product_id, size, quantity, sizing_details) VALUES (?, ?, ?, ?)");
                        foreach ($sizes as $size => $quantity) {
                            if ($quantity > 0) {
                                $stmt->bind_param("isis", $product_id, $size, $quantity, $sizing_details);
                                if (!$stmt->execute()) {
                                    echo "Error inserting size $size: " . $stmt->error;
                                }
                            }
                        }
                        $stmt->close();
    
                        // ✅ Handle image uploads
                        $uploadDir = "../uploads/";
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }
    
                        $stmt = $con->prepare("INSERT INTO products_images (product_id, image_path) VALUES (?, ?)");
                        foreach ($_FILES["product_image"]["name"] as $key => $imageName) {
                            $tmpName = $_FILES["product_image"]["tmp_name"][$key];
                            $fileName = basename($imageName);
                            $imagePath = $uploadDir . $fileName;
    
                            if (move_uploaded_file($tmpName, $imagePath)) {
                                $stmt->bind_param("is", $product_id, $fileName);
                                if (!$stmt->execute()) {
                                    echo "Error inserting image path: " . $stmt->error;
                                }
                            } else {
                                echo "Failed to upload: $imageName";
                            }
                        }
                        $stmt->close();
                        $_POST = array();
                        $product_sakses[] = "Product successfully added!";
                    }
                }
            }
        }
    }

    function edit_product() {
        $con = connection();
        global $product_edit_errors, $product_edit_sakses;
        $product_edit_errors = [];
        $product_edit_sakses = [];
    
        if (isset($_POST["edit-button"])) {
            // Retrieve form data
            $product_id = $_POST["product_id"] ?? null; // ✅ Ensure product_id is set
            $product_name = trim($_POST["product-name"]);
            $product_price = $_POST["product-price"];
            $product_details = $_POST["product-details"];
            $product_category = $_POST["product-category"];
            $product_care = $_POST["product-care"];
            $sizing_details = $_POST["sizing-details"];
            $total_quantity = $_POST["total-quantity"];
            $sizes = [
                "S"  => $_POST['small'],
                "M"  => $_POST['medium'],
                "L"  => $_POST['large'],
                "XL" => $_POST['extra-large']
            ];
    
            // ✅ Check if product_id is missing
            if (empty($product_id)) {
                $product_edit_errors[] = "Error: Product ID is missing!";
                return;
            }
    
            // ✅ Ensure the product exists before updating sizes
            $stmt = $con->prepare("SELECT COUNT(*) FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $stmt->bind_result($product_exists);
            $stmt->fetch();
            $stmt->close();
    
            if ($product_exists == 0) {
                $product_edit_errors[] = "Error: The product does not exist!";
                return;
            }
    
            // **Validation**
            if (empty($product_name)) {
                $product_edit_errors[] = "Please enter the product name.";
            } else if (empty($product_price)) {
                $product_edit_errors[] = "Please enter the product price.";
            } else if (empty($product_details)) {
                $product_edit_errors[] = "Please enter the product details.";
            } else if (empty($product_category)) {
                $product_edit_errors[] = "Please select a product category.";
            } else if (empty($product_care)) {
                $product_edit_errors[] = "Please enter the product care instructions.";
            } else if (empty($sizing_details)) {
                $product_edit_errors[] = "Please enter the sizing details.";
            } else if ($total_quantity == 0) {
                $product_edit_errors[] = "Please enter the sizing quantity.";
            }
    
            // ✅ Stop execution if there are validation errors
            if (!empty($product_edit_errors)) {
                return;
            }
    
            // ✅ Update product details in the `products` table
            $stmt = $con->prepare("UPDATE products SET product_name = ?, product_price = ?, product_details = ?, product_care = ?, product_categories = ? WHERE product_id = ?");
            $stmt->bind_param("sdsssi", $product_name, $product_price, $product_details, $product_care, $product_category, $product_id);
    
            if (!$stmt->execute()) {
                $product_edit_errors[] = "Error updating product: " . $stmt->error;
                return;
            }
            $stmt->close();
    
            // ✅ Update or Insert sizes in `products_sizes` table
            foreach ($sizes as $size => $quantity) {
                // Check if size already exists for the product
                $stmt = $con->prepare("SELECT COUNT(*) FROM products_sizes WHERE product_id = ? AND size = ?");
                $stmt->bind_param("is", $product_id, $size);
                $stmt->execute();
                $stmt->bind_result($count);
                $stmt->fetch();
                $stmt->close();
    
                if ($count > 0) {
                    // ✅ Update existing size
                    $stmt = $con->prepare("UPDATE products_sizes SET quantity = ?, sizing_details = ? WHERE product_id = ? AND size = ?");
                    $stmt->bind_param("isis", $quantity, $sizing_details, $product_id, $size);
                } else {
                    // ✅ Insert new size
                    $stmt = $con->prepare("INSERT INTO products_sizes (product_id, size, quantity, sizing_details) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("isis", $product_id, $size, $quantity, $sizing_details);
                }
    
                if (!$stmt->execute()) {
                    $product_edit_errors[] = "Error updating sizes: " . $stmt->error;
                    return;
                }
                $stmt->close();
            }
    
            // ✅ Handle image uploads (if applicable)
            if (!empty($_FILES['product_image']['name'][0])) {
                $uploadDir = "../uploads/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
    
                foreach ($_FILES["product_image"]["name"] as $key => $imageName) {
                    $tmpName = $_FILES["product_image"]["tmp_name"][$key];
                    $fileName = basename($imageName);
                    $imagePath = $uploadDir . $fileName;
    
                    // ✅ Check if image already exists in the database
                    $stmt_check = $con->prepare("SELECT COUNT(*) FROM products_images WHERE image_path = ?");
                    $stmt_check->bind_param("s", $fileName);
                    $stmt_check->execute();
                    $stmt_check->bind_result($image_count);
                    $stmt_check->fetch();
                    $stmt_check->close();
    
                    // ✅ Skip inserting duplicate images
                    if ($image_count > 0 || file_exists($imagePath)) {
                        $product_edit_errors[] = "The image '$fileName' already exists. Please rename and try again.";
                        continue;
                    }
    
                    // ✅ Move and insert only if unique
                    if (move_uploaded_file($tmpName, $imagePath)) {
                        $stmt = $con->prepare("INSERT INTO products_images (product_id, image_path) VALUES (?, ?)");
                        $stmt->bind_param("is", $product_id, $fileName);
                        if (!$stmt->execute()) {
                            $product_edit_errors[] = "Error inserting image path: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $product_edit_errors[] = "Failed to upload: $imageName";
                    }
                }
            }
    
            // ✅ Ensure at least one image exists in the database
            $stmt_check_images = $con->prepare("SELECT COUNT(*) FROM products_images WHERE product_id = ?");
            $stmt_check_images->bind_param("i", $product_id);
            $stmt_check_images->execute();
            $stmt_check_images->bind_result($remaining_images);
            $stmt_check_images->fetch();
            $stmt_check_images->close();
    
            if ($remaining_images == 0) {
                $product_edit_errors[] = "You must have at least one product image.";
            } else if (empty($product_edit_errors)) {
                $product_edit_sakses[] = "Product successfully updated!";
            }
        }
    }
    

    
    

     // LOOKBOOOK PRODUCTS

    function tableLookbookProduct($search = "") {
        $con = connection();

        // Ensure latest data is fetched
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");

        // Base SQL Query
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name,
                    lp.lookbook_timestamp, 
                    (SELECT pi.image_path FROM products_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_path, 
                    lb.lookbook_season
                FROM products p
                LEFT JOIN lookbook_products lp ON p.product_id = lp.product_id
                LEFT JOIN lookbook lb ON lp.lookbook_id = lb.lookbook_id";

        // Search Filter
        if (!empty($search)) {
            $search = mysqli_real_escape_string($con, $search);
            $sql .= " WHERE p.product_name LIKE '%$search%' 
                    OR lb.lookbook_season LIKE '%$search%'";
        }

        $sql .= " ORDER BY lp.lookbook_timestamp DESC, p.product_id DESC";

        

        $result = mysqli_query($con, $sql);

        if (!$result) {
            die("Database query failed: " . mysqli_error($con));
        }

        // Display products
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr id="row-<?php echo htmlspecialchars($row['product_id']); ?>">

                    
                    <td class="center"><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td class="center">
                        <img src="<?php echo !empty($row['image_path']) ? '../uploads/' . htmlspecialchars($row['image_path']) : '../uploads/default.jpg'; ?>" 
                            alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                    </td>
                    <td class="center"><?php echo !empty($row['lookbook_season']) ? htmlspecialchars($row['lookbook_season']) : "Not in Lookbook"; ?></td>
                    <td class="center">
                        <!-- REMOVE FROM LOOKBOOK -->
                    <?php if (!empty($row['lookbook_season'])) { ?>
                            <button type="button" class="nav-remove-lookbook-btn" data-id="<?php echo htmlspecialchars($row['product_id']); ?>">REMOVE FROM LOOKBOOK</button>
                        <?php 
                        }
                        else { ?>
                                <!-- ADD FROM LOOKBOOK -->
                            
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="nav-add-lookbook-id" value="<?php echo $row['product_id']; ?>">
                                    <button type="submit" class="nav-add-lookbook-btn" name="nav-add-lookbook-btn">ADD TO LOOKBOOK</button>
                                </form>


                        <?php } ?>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No products found.</td></tr>";
        }
    }

    function addLookbookProduct() {
        $con = connection();
        global $lookbook_prod_errors, $lookbook_prod_sakses;
        $lookbook_prod_errors = [];
        $lookbook_prod_sakses = [];
    
        if (isset($_POST["confirm-add-lookbook"])) {
            $product_id = $_POST['product_id'] ?? '';
            $lookbook_season = $_POST['season-prod'] ?? '';
    
            // ✅ Check if Lookbook season is selected
            if (empty($lookbook_season)) {
                $lookbook_prod_errors[] = "Please select a Lookbook season.";
                return;
            }
    
            // ✅ Ensure `product_id` exists in `products` table
            $stmt = $con->prepare("SELECT COUNT(*) FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $stmt->bind_result($product_exists);
            $stmt->fetch();
            $stmt->close();
    
            if ($product_exists == 0) {
                $lookbook_prod_errors[] = "Error: Product does not exist.";
                return;
            }
    
            // ✅ Retrieve `lookbook_id` based on `lookbook_season`
            $stmt = $con->prepare("SELECT lookbook_id FROM lookbook WHERE lookbook_season = ?");
            $stmt->bind_param("s", $lookbook_season);
            $stmt->execute();
            $result = $stmt->get_result();
            $lookbook = $result->fetch_assoc();
            $stmt->close();
    
            if (!$lookbook) {
                $lookbook_prod_errors[] = "Invalid Lookbook season selected.";
                return;
            }
    
            $lookbook_id = $lookbook['lookbook_id'];
    
            // ✅ Prevent duplicate entries (Check if product is already in the same Lookbook)
            $stmt = $con->prepare("SELECT COUNT(*) FROM lookbook_products WHERE lookbook_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $lookbook_id, $product_id);
            $stmt->execute();
            $stmt->bind_result($existing_count);
            $stmt->fetch();
            $stmt->close();
    
            if ($existing_count > 0) {
                $lookbook_prod_errors[] = "This product is already in the selected Lookbook.";
                return;
            }
    
            // ✅ Insert the product into `lookbook_products` table
            $stmt = $con->prepare("INSERT INTO lookbook_products (lookbook_id, product_id, lookbook_timestamp) VALUES (?, ?, NOW())");
            $stmt->bind_param("ii", $lookbook_id, $product_id);
    
            if ($stmt->execute()) {
                $lookbook_prod_sakses[] = "Product successfully added to the Lookbook!";
            } else {
                $lookbook_prod_errors[] = "Error adding product: " . $stmt->error;
            }
    
            $stmt->close();
        }
    }
    

    
    // LOOKBOOK SEASON TABLE 

    function lookbookSeasonTable($search = "") {
        $con = connection();
    
        // Ensure latest data is fetched
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
    
        // Base SQL Query (Prioritize Active Lookbooks)
        $sql = "SELECT lookbook_id, lookbook_intro, lookbook_season, created_at, is_active 
                FROM lookbook";
    
        // Apply Search Filter
        if (!empty($search)) {
            $search = mysqli_real_escape_string($con, $search);
            $sql .= " WHERE lookbook_season LIKE '%$search%' 
                      OR lookbook_intro LIKE '%$search%'";
        }
    
        // Order by `is_active` first (Active ones appear on top), then by date
        $sql .= " ORDER BY is_active DESC, created_at DESC, lookbook_id DESC";
    
        $result = mysqli_query($con, $sql);
    
        if (!$result) {
            die("Database query failed: " . mysqli_error($con));
        }
    
        // Display lookbook seasons
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td class="intro"><?php echo htmlspecialchars($row['lookbook_intro']); ?></td>
                    <td class="center setwdith"><?php echo htmlspecialchars($row['lookbook_season']); ?></td>
                    <td class="center setwdith">
                        <strong style="color: <?php echo $row['is_active'] ? 'green' : 'red'; ?>">
                            <?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?>
                        </strong>
                    </td>
                    <td class="center setwdith"><?php echo date("n/j/Y", strtotime($row['created_at'])); ?></td>
                    <td class="action-btn setwdith">
                        <!-- EDIT BUTTON -->
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="lookbook_id" value="<?php echo $row['lookbook_id']; ?>">
                            <button type="submit" class="edit-btn" name="lookbook-season-edit-btn">EDIT</button>
                        </form>
                        
                        <!-- DELETE LOOKBOOK SEASON -->
                        <button type="button" class="lookbook-season-delete-btn" data-id="<?php echo htmlspecialchars($row['lookbook_id']); ?>">DELETE</button>

                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5'>No lookbook seasons found.</td></tr>";
        }
    }
    
    
    function add_lookbook_season() {
        $con = connection();
        global $lookbook_season_error, $season_lookbook_sakses;
    
        if (isset($_POST["add-season-button"])) {
            // $season_name = trim($_POST["season-name"] ?? '');
            // $season_intro = trim($_POST["season-intro"] ?? '');
            $season_name = trim($_POST["season-name"]);
            $season_intro = trim($_POST["season-intro"]);
    
            // ✅ Validation
            if (empty($season_name)) {
                $lookbook_season_error[] = "Season Name is required.";
            }else if(empty($season_intro)) {
                $lookbook_season_error[] = "Season Introduction is required.";
            }
    
            if (!empty($lookbook_season_error)) {
                return; // Stop execution if errors exist
            }
    
            // ✅ Check if season already exists
            $stmt = $con->prepare("SELECT lookbook_id FROM lookbook WHERE lookbook_season = ?");
            $stmt->bind_param("s", $season_name);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
    
            if ($result->num_rows > 0) {
                $lookbook_season_error[] = "Season already exists.";
                return;
            }
    
            // ✅ Insert new season
            $stmt = $con->prepare("INSERT INTO lookbook (lookbook_season, lookbook_intro, created_at) VALUES (?, ?, NOW())");
            $stmt->bind_param("ss", $season_name, $season_intro);
            
            if ($stmt->execute()) {
                $season_lookbook_sakses[] = "Season added successfully!";
                
            } else {
                $lookbook_season_error[] = "Failed to add season.";
            }
            $_POST = array();
            $stmt->close();
        }
    }


    function edit_lookbook_season() {
        $con = connection();
        global $lookbook_season_edit_error, $lookbook_season_edit_sakses;
    
        if (isset($_POST["edit-season-button"])) {
            $seasonId = $_POST["season_id"];
            $seasonName = trim($_POST["season-name"]);
            $seasonIntro = trim($_POST["season-intro"]);
            $isActive = $_POST["is_active"] ?? "0"; // Default to inactive
    
            // ✅ Preserve input values to avoid loss on errors
            $_POST["season_id"] = $seasonId;
            $_POST["season-name"] = $seasonName;
            $_POST["season-intro"] = $seasonIntro;
            $_POST["is_active"] = $isActive;
    
            // ✅ STEP 1: Validate required fields FIRST
            if (empty($seasonName)) {
                $lookbook_season_edit_error[] = "Season Name is required!";
                return;
            }
            if (empty($seasonIntro)) {
                $lookbook_season_edit_error[] = "Season Introduction is required!";
                return;
            }
            if (!in_array($isActive, ["0", "1"])) { // Ensure only valid values
                $lookbook_season_edit_error[] = "Invalid status selected!";
                return;
            }
    
            // ✅ STEP 2: Prevent multiple active seasons
            if ($isActive == "1") {
                $stmt = $con->prepare("SELECT COUNT(*) FROM lookbook WHERE is_active = 1 AND lookbook_id != ?");
                $stmt->bind_param("i", $seasonId);
                $stmt->execute();
                $stmt->bind_result($activeCount);
                $stmt->fetch();
                $stmt->close();
    
                if ($activeCount > 0) {
                    $lookbook_season_edit_error[] = "Only one season can be active at a time! Please deactivate the current active season first.";
                    return;
                }
            }
    
            // ✅ STEP 3: Update season in database
            $stmt = $con->prepare("UPDATE lookbook SET lookbook_season = ?, lookbook_intro = ?, is_active = ? WHERE lookbook_id = ?");
            $stmt->bind_param("ssii", $seasonName, $seasonIntro, $isActive, $seasonId);
    
            if ($stmt->execute()) {
                $lookbook_season_edit_sakses[] = "Lookbook season updated successfully!";
            } else {
                $lookbook_season_edit_error[] = "Failed to update season.";
            }
    
            $stmt->close();
        }
    }
    

    // DISCOUNTS

    function DiscountTable($search = "") {
        $con = connection();
    
        // // Ensure latest data is fetched
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
    
         // ✅ Move header() calls here before any echo


        // Base SQL Query
        $sql = "SELECT discount_id, discount_code, discount_percent, max_uses, used_count, timestamp 
                FROM discount";
    
        // Apply Search Filter
        if (!empty($search)) {
            $search = mysqli_real_escape_string($con, $search);
            $sql .= " WHERE discount_code LIKE '%$search%' 
                      OR discount_percent LIKE '%$search%'
                      OR max_uses LIKE '%$search%'
                      OR used_count LIKE '%$search%'";
        }
    
        // Order by `timestamp` (Newest First)
        $sql .= " ORDER BY timestamp DESC, discount_id DESC";
    
        $result = mysqli_query($con, $sql);
    
        if (!$result) {
            die("Database query failed: " . mysqli_error($con));
        }
    
        // Display Discount Table Rows
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td  class="center setwidth"><?php echo htmlspecialchars($row['discount_id']); ?></td>
                    <td class="center setwidth"><?php echo htmlspecialchars($row['discount_code']); ?></td>
                    <td class="center setwidth"><?php echo htmlspecialchars($row['discount_percent']) . "%"; ?></td>
                    <td class="center setwidth"><?php echo htmlspecialchars($row['max_uses']); ?></td>
                    <td class="center setwidth"><?php echo htmlspecialchars($row['used_count']); ?></td>
                    <td class="center setwidth"><?php echo date("n/j/Y", strtotime($row['timestamp'])); ?></td>
                    <td class="action-btn setwidth">
                        <!-- EDIT BUTTON -->
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="discount_id" value="<?php echo $row['discount_id']; ?>">
                            <button type="submit" class="edit-btn" name="discount-edit-btn">EDIT</button>
                        </form>
                        
                        <!-- DELETE BUTTON -->
                        <button type="button" class="delete-btn-style discount-delete-btn" data-id="<?php echo htmlspecialchars($row['discount_id']); ?>">DELETE</button>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7' style='text-align: center;'>No discounts found.</td></tr>";
        }
    
        $con->close();
    }
    

    function add_discount() {
        global $discount_error_msg, $discount_sakses;
        $discount_error_msg = []; // Reset errors
        $discount_sakses = []; // Reset success messages
    
        if (isset($_POST["add-discount-button"])) {
            // ✅ Trim and fetch form data
            $discount_code = trim($_POST["discount-code"] ?? '');
            $discount_percent = trim($_POST["discount-percentage"] ?? '');
            $max_uses = trim($_POST["max-uses"] ?? '');
    
            // ✅ Validation
            if (empty($discount_code)) {
                $discount_error_msg[] = "Discount Code is required.";
                return;
            }
    
            if (empty($discount_percent) || !is_numeric($discount_percent) || $discount_percent <= 0 || $discount_percent > 100) {
                $discount_error_msg[] = "Discount Percentage must be a number between 1 and 100.";
                return;
            }
    
            if (empty($max_uses) || !is_numeric($max_uses) || intval($max_uses) <= 0) {
                $discount_error_msg[] = "Max Uses must be a valid positive number.";
                return;
            }
    
            // ✅ Stop execution if there are errors
            if (!empty($discount_error_msg)) {
                return;
            }
    
            $con = connection(); // Assuming you have a function to connect to the database
    
            // ✅ Check if the discount code already exists
            $stmt = $con->prepare("SELECT discount_id FROM discount WHERE discount_code = ?");
            $stmt->bind_param("s", $discount_code);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
    
            if ($result->num_rows > 0) {
                $discount_error_msg[] = "Discount code already exists.";
                return;
            }
    
            // ✅ Insert discount, setting `used_count` to 0
            $stmt = $con->prepare("INSERT INTO discount (discount_code, discount_percent, max_uses, used_count, timestamp) 
                                   VALUES (?, ?, ?, 0, NOW())");
            $stmt->bind_param("sii", $discount_code, $discount_percent, $max_uses);
    
            if ($stmt->execute()) {
                $discount_sakses[] = "Discount added successfully!";
            } else {
                $discount_error_msg[] = "Failed to add discount.";
            }
            $_POST = array();
            $stmt->close();
        }
    }
    
    
    function edit_discount() {
        global $discount_error_msg, $discount_sakses;
        $con = connection();
    
        if (isset($_POST["edit-discount-button"])) {
            $discount_id = intval($_POST["discount_id"]);
            $discount_code = trim($_POST["discount-code"] ?? '');
            $discount_percentage = trim($_POST["discount-percentage"] ?? '');
            $max_uses = trim($_POST["max-uses"] ?? '');
    
            // ✅ Preserve input values to avoid losing data on validation errors
            $_POST["discount_id"] = $discount_id;
            $_POST["discount-code"] = $discount_code;
            $_POST["discount-percentage"] = $discount_percentage;
            $_POST["max-uses"] = $max_uses;
    
            // ✅ STEP 1: Validate required fields
            if (empty($discount_code)) {
                $discount_error_msg[] = "Discount Code is required!";
                return;
            }
            if (empty($discount_percentage) || !is_numeric($discount_percentage) || $discount_percentage <= 0 || $discount_percentage > 100) {
                $discount_error_msg[] = "Discount Percentage must be between 1 and 100.";
                return;
            }
            if (empty($max_uses) || !is_numeric($max_uses) || intval($max_uses) <= 0) {
                $discount_error_msg[] = "Max Uses must be a valid positive number.";
                return;
            }
    
            // ✅ STEP 2: Update the discount in the database
            $stmt = $con->prepare("UPDATE discount SET discount_code = ?, discount_percent = ?, max_uses = ?, timestamp = NOW() WHERE discount_id = ?");
            $stmt->bind_param("siii", $discount_code, $discount_percentage, $max_uses, $discount_id);
    
            if ($stmt->execute()) {
                $discount_sakses[] = "Discount updated successfully!";
            } else {
                $discount_error_msg[] = "Failed to update discount.";
            }
    
            $stmt->close();
        }
    }
    

    function viewUsageTable($search = "") {
        $con = connection();
    
        // // Ensure latest data is fetched
        // header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        // header("Pragma: no-cache");
    
        // Base SQL Query
        $sql = "SELECT usage_id, email, discount_code, used_at FROM discount_usage";
    
        // Apply Search Filter
        if (!empty($search)) {
            $search = mysqli_real_escape_string($con, $search);
            $sql .= " WHERE email LIKE '%$search%' 
                      OR discount_code LIKE '%$search%'";
        }
    
        // Order by most recent usage
        $sql .= " ORDER BY used_at DESC, usage_id DESC";
    
        $result = mysqli_query($con, $sql);
    
        if (!$result) {
            die("Database query failed: " . mysqli_error($con));
        }
    
        // Display discount usage records
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td class="center"><?php echo htmlspecialchars($row['usage_id']); ?></td>
                    <td class="center"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="center"><?php echo htmlspecialchars($row['discount_code']); ?></td>
                    <td class="center"><?php echo date("n/j/Y g:i A", strtotime($row['used_at'])); ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No discount usage records found.</td></tr>";
        }
    }
    
    
    

    
    
    
    
    

    
    
    
    


        // AJAX REQUEST FOR TABLE
    if (isset($_POST['query']) && isset($_POST['table'])) {
        $search = $_POST['query'];
        $table = $_POST['table'];
    
        if ($table === "product") {
            tableProducts($search); // Call function with search term
        }
        else if ($table === "lookbook") {
            tableLookbookProduct($search); // Call function with search term
        }
        else if ($table === "lookbook-season") {
            lookbookSeasonTable($search);
        }
        else if ($table === "discount") {
            DiscountTable($search);
        }
        else if ($table === "usage") {
            viewUsageTable($search);
        }
        exit();
    }

    
    // MAY COMMENT SA LOOKBOOK SEASON
?>
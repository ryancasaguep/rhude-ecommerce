<?php
// ✅ Ensure product_id exists before fetching data

if (isset($_POST["edit_id"])) {
    $product_id = $_POST["edit_id"];

    $con = connection();

    // Fetch product details
    $stmt = $con->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    // ✅ Initialize $sizes and $sizing_details (Prevents Undefined Array Warnings)
    $sizes = ["S" => 0, "M" => 0, "L" => 0, "XL" => 0];
    $sizing_details = "";

    // Fetch product sizes **including sizing_details**
    $stmt = $con->prepare("SELECT size, quantity, sizing_details FROM products_sizes WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $sizes[$row["size"]] = $row["quantity"]; // ✅ Update values if found in database
        $sizing_details = $row["sizing_details"]; // ✅ Fetch sizing details
    }
    $stmt->close();

    // Fetch product images
    $images = [];
    $stmt = $con->prepare("SELECT image_path FROM products_images WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $images[] = $row["image_path"];
    }
    $stmt->close();
}
?>

<!-- EDIT PRODUCT FORM -->
<div class="product-edit-container">
    <div class="title-categories">
        <p>EDIT PRODUCTS</p>
    </div>

<form method="POST" enctype="multipart/form-data">  
    <div class="form-container form-edit-style">
        <?php
        // ✅ Ensure messages exist before displaying
        global $product_edit_errors, $product_edit_sakses; 

        if (!empty($product_edit_errors)) {
            foreach ($product_edit_errors as $message) {
                echo "<div class='error-msg fade-out'>$message</div>";
            }
        } 

        if (!empty($product_edit_sakses)) {
            foreach ($product_edit_sakses as $message) {
                echo "<div class='sakses-msg fade-out'>$message</div>";
            }
            
            // ✅ Redirect back to product list after success
            echo "<script>
                setTimeout(function() {
                    document.querySelector('.sidebar-btn[name=\"product\"]').click();
                }, 1000);
            </script>";
        }
        ?>
        <input type="hidden" name="product_id" value="<?php echo isset($_POST['product_id']) ? htmlspecialchars($_POST['product_id']) : htmlspecialchars($product['product_id']); ?>">

        <h1 class="sub-title">PRODUCT INFO</h1>
        <div class="input-box">
            <input class="product-name" type="text" name="product-name" 
                value="<?php echo isset($_POST['product-name']) ? htmlspecialchars($_POST['product-name']) : htmlspecialchars($product['product_name']); ?>" 
                autocomplete="off">
            <label for="product-name">Product Name</label>
        </div>

        <div class="input-box">
            <input class="product-price numeric-input" type="text" id="product-price" name="product-price" 
                value="<?php echo isset($_POST['product-price']) ? htmlspecialchars($_POST['product-price']) : htmlspecialchars($product['product_price']); ?>" 
                autocomplete="off">
            <label for="product-price">Product Price</label>
        </div>

        <div class="input-box">
            <input class="product-details" type="text" name="product-details" 
                value="<?php echo isset($_POST['product-details']) ? htmlspecialchars($_POST['product-details']) : htmlspecialchars($product['product_details']); ?>" 
                autocomplete="off">
            <label for="product-details">Product Details</label>
        </div>

        <div class="input-box">
            <input class="product-care" type="text" name="product-care" 
                value="<?php echo isset($_POST['product-care']) ? htmlspecialchars($_POST['product-care']) : htmlspecialchars($product['product_care']); ?>" 
                autocomplete="off">
            <label for="product-care">Product Care</label>
        </div>

        <div class="categories-wrap">
            <button type="button" class="product-categories">
                Product Categories <img src="../asset/weui_arrow-outlined (2).png" alt="">
            </button>

            <div class="dropdown-categories">
                <ul>    
                    <?php 
                    $categories = ["tee", "shirts", "pants", "shorts", "sweater and fleece"];
                    $selected_category = isset($_POST["product-category"]) ? $_POST["product-category"] : $product["product_categories"];

                    foreach ($categories as $category) {
                        $selected = ($selected_category == $category) ? "class='selected-category'" : "";
                        echo "<li data-value='$category' $selected>$category</li>";
                    }
                    ?>
                </ul>
            </div>

            <!-- ✅ Hidden input field to store selected category -->
            <input type="hidden" name="product-category" id="product-category" 
                value="<?php echo htmlspecialchars($selected_category); ?>">
        </div>

        <h1 class="sub-title">SIZES</h1>
        <div class="input-box">
            <input class="sizing-details" type="text" name="sizing-details" 
                value="<?php echo isset($_POST['sizing-details']) ? htmlspecialchars($_POST['sizing-details']) : htmlspecialchars($sizing_details); ?>" 
                autocomplete="off">
            <label for="sizing-details">Sizing Details</label>
        </div>

        <!-- ✅ SIZE INPUTS (Now Retaining Previous Inputs) -->
        <div class="wrap-grid">
            <div class="input-box">
                <input class="small" type="text" name="small" 
                    value="<?php echo isset($_POST['small']) ? $_POST['small'] : $sizes['S']; ?>" autocomplete="off">
                <label for="small">Small</label>
            </div>

            <div class="input-box">
                <input class="medium" type="text" name="medium" 
                    value="<?php echo isset($_POST['medium']) ? $_POST['medium'] : $sizes['M']; ?>" autocomplete="off">
                <label for="medium">Medium</label>
            </div>

            <div class="input-box">
                <input class="large" type="text" name="large" 
                    value="<?php echo isset($_POST['large']) ? $_POST['large'] : $sizes['L']; ?>" autocomplete="off">
                <label for="large">Large</label>
            </div>

            <div class="input-box">
                <input class="extra-large" type="text" name="extra-large" 
                    value="<?php echo isset($_POST['extra-large']) ? $_POST['extra-large'] : $sizes['XL']; ?>" autocomplete="off">
                <label for="extra-large">Extra Large</label>
            </div>
        </div>

        <div class="quantity-input-box">
            <p class="total-quantity">TOTAL QUANTITY: 
                <span id="quantity">0</span>
            </p>
            <input type="hidden" name="total-quantity" id="total-quantity" value="0">
        </div>

        <h1 class="sub-title">PRODUCT IMAGES</h1>
        <p class="upload-format-info"><strong>Please upload product images in the following order:</strong><br> Model, Front, Back, and Other Details.</p>

<!-- ✅ Hidden input for tracking deleted images -->
<input type="hidden" name="existing_images" id="existing_images" value="<?php echo !empty($images) ? implode(',', $images) : ''; ?>">


<!-- ✅ Image Upload Input -->
<div class="input-box">
    <input type="file" name="product_image[]" id="product_image" multiple accept="image/*">
    <label for="product_image">Products Image</label>
</div>
<!-- ✅ Image Preview Section -->
<div id="image-preview">
    <?php
    // ✅ Preserve existing images after form submission
    $existingImages = isset($_POST["existing_images"]) ? explode(",", $_POST["existing_images"]) : $images;

    if (!empty($existingImages)) :
        foreach ($existingImages as $image) :
            if (!empty($image)) :
    ?>
                <div class="existing-image" data-image="<?php echo htmlspecialchars($image); ?>" style="display: inline-block; position: relative; margin: 5px;">
                    <img src="../uploads/<?php echo htmlspecialchars($image); ?>" class="preview-img" style="width: 100px; border: 1px solid #ccc;">
                    <button type="button" class="remove-btn" data-image="<?php echo htmlspecialchars($image); ?>">✖</button>
                </div>
    <?php
            endif;
        endforeach;
    endif;
    ?>
</div>



        <div class="wrap-flex">
            <button class="cancel-button-style cancel-product-button" type="submit" name="cancel-product-button">Cancel</button>

            <button class="confirm-button-style confirm-button" type="submit" name="edit-button">Update Product</button>
        </div>
    </div>
</form>

</div>
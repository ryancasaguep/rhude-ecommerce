<?php
require_once("function.php");

if (isset($_POST["nav-add-lookbook-id"])) {
    $product_id = $_POST["nav-add-lookbook-id"];
} elseif (isset($_POST["product_id"])) {
    // Retain product ID if form is resubmitted with an error
    $product_id = $_POST["product_id"];
} else {
    $product_id = ''; // Default empty value
}

$con = connection();

// ✅ Fetch Product Details
$stmt = $con->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// ✅ Fetch Product Images
$images = [];
$stmt = $con->prepare("SELECT image_path FROM products_images WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $images[] = $row["image_path"];
}
$stmt->close();

// ✅ Retain previous data if form was submitted with an error
$season_selected = $_POST["season-prod"] ?? '';
$product_name = $_POST["product-name"] ?? ($product["product_name"] ?? '');

// ✅ Retain images if there was an error
if (!empty($_POST["existing_images"])) {
    $images = explode(",", $_POST["existing_images"]);
}
?>

<!-- ADD PRODUCT TO LOOKBOOK FORM -->
<div class="lookbook-prod-add-container">
    <div class="title-categories">
        <p>ADD LOOKBOOK PRODUCT</p>
    </div>

    <form action="" method="post">
        <div class="form-container form-edit-style">
        <?php
        global $lookbook_prod_errors, $lookbook_prod_sakses; 

        if (!empty($lookbook_prod_errors)) {
            foreach ($lookbook_prod_errors as $message) {
                echo "<div class='error-msg fade-out'>$message</div>";
            }
        } 

        if (!empty($lookbook_prod_sakses)) {
            foreach ($lookbook_prod_sakses as $message) {
                echo "<div class='sakses-msg fade-out'>$message</div>";
            }
            
            // ✅ Redirect back to product list after success
            echo "<script>
                setTimeout(function() {
                    document.querySelector('.sidebar-btn[name=\"lookbook\"]').click();
                }, 1000);
            </script>";
        }
        ?>
        
        <br>

        <!-- ✅ Lookbook Season Dropdown (Editable) -->
        <h1 class="sub-title">SELECT LOOKBOOK SEASON</h1>
        <div class="categories-wrap">
            <button type="button" class="lookbook-season-prod dropdown-btn-style">
                Lookbook Season <img src="../asset/weui_arrow-outlined (2).png" alt="">
            </button>
            <div class="dropdown-season-prod dropdown-option-style">
                <ul>
                    <?php
                    $sql = "SELECT DISTINCT lookbook_season FROM lookbook";
                    $result = $con->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $selected = ($season_selected == $row['lookbook_season']) ? "class='selected-category'" : "";
                            echo "<li data-value='" . htmlspecialchars($row['lookbook_season']) . "' $selected>" . htmlspecialchars($row['lookbook_season']) . "</li>";
                        }
                    } else {
                        echo "<li>No seasons available</li>";
                    }
                    ?>
                    <li class="reset-dropdown" data-value="">Reset</li>
                </ul>
            </div>
        </div>
        <input type="hidden" name="season-prod" id="season-prod" value="<?php echo htmlspecialchars($season_selected); ?>">

        <!-- ✅ Product Name (Read-Only) -->
        <h1 class="sub-title">PRODUCT INFO</h1>
        <div class="input-box">
            <input class="product-name" type="text" name="product-name" 
                value="<?php echo htmlspecialchars($product_name); ?>" 
                readonly>
            <label for="product-name">PRODUCT NAME</label>
        </div>

        <!-- ✅ Hidden Input for Product ID -->
        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">

        <!-- ✅ Hidden Input for Retaining Images -->
        <input type="hidden" name="existing_images" value="<?php echo htmlspecialchars(implode(",", $images)); ?>">

        <!-- ✅ Product Images (Display All Images) -->
        <h1 class="sub-title">PRODUCT IMAGES</h1>
        <div class="image-box">
            <?php 
            if (!empty($images)) {
                foreach ($images as $image) {
                    echo "<img src='../uploads/" . htmlspecialchars($image) . "' alt='Product Image' style='width:120px; margin:5px; border: 1px solid #ccc;'>";
                }
            } else {
                echo "<p>No images found for this product.</p>";
            }
            ?>
        </div>

        <!-- ✅ Action Buttons -->
        <div class="wrap-flex">
            <button class="cancel-lookbook-prod-button cancel-button-style" type="submit" id="close-modal" name="cancel-lookbook-prod-button">CANCEL</button>
            <button class="confirm-button-style" type="submit" name="confirm-add-lookbook">CONFIRM</button>
        </div>

        </div>
    </form>
</div>

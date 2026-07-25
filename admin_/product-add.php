<div class="product-edit-container">
    <div class="title-categories">
        <p>ADD PRODUCTS</p>
    </div>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-container form-edit-style">
            <?php
                // ✅ Ensure messages exist before displaying
                global $product_errors_msg, $product_sakses; 

                if (!empty($product_errors_msg)) {
                    foreach ($product_errors_msg as $message) {
                        echo "<div class='error-msg fade-out'>$message</div>";
                    }

                    
                } 

                if (!empty($product_sakses)) {
                    foreach ($product_sakses as $message) {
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
            <h1 class="sub-title">PRODUCT INFO</h1>
            <div class="input-box">
                <input class="product-name" type="text" name="product-name" id="product-name" placeholder=""autocomplete="off">
                <label for="product-name" >Products Name</label>
            </div>

            <div class="input-box">
                <input class="product-price numeric-input" type="text" name="product-price" id="product-price" placeholder="" autocomplete="off" >
                <label for="product-price">Products Price</label>
            </div>

            <div class="input-box">
                <input class="product-details" type="text" name="product-details" id="product-details" placeholder="" autocomplete="off" >
                <label for="product-details">Products Details</label>
            </div>
            
            <div class="input-box">
                <input class="product-care" type="text" name="product-care" id="product-care" placeholder="" autocomplete="off" >
                <label for="product-care">Products Care</label>
            </div>

            <div class="categories-wrap">
                <button type="button" class="product-categories dropdown-btn-style">
                    Product Categories <img src="../asset/weui_arrow-outlined (2).png" alt="">
                </button>

                <div class="dropdown-categories dropdown-option-style">
                    <ul>    
                        <li data-value="tee">Tee</li>
                        <li data-value="shirts">Shirts</li>
                        <li data-value="pants">Pants</li>
                        <li data-value="shorts">Shorts</li>
                        <li data-value="sweater and fleece">Sweater and Fleece</li>
                    </ul>
                </div>

                <!-- Hidden input field to store selected category -->
                <input type="hidden" name="product-category" id="product-category">
            </div>


            <h1 class="sub-title">SIZES</h1>
            
            <div class="input-box">
                <input class="sizing-details" type="text" name="sizing-details" id="sizing-details" placeholder="" autocomplete="off" >
                <label for="sizing-details">Sizing Details</label>
            </div>

            <div class="wrap-grid">
                <div class="input-box" >
                    <input class="small" type="text" name="small" id="small" placeholder="" autocomplete="off">
                    <label for="product-price">Small</label>
                </div> 

                <div class="input-box">
                    <input class="medium" type="text" name="medium" id="medium" placeholder="" autocomplete="off">
                    <label for="medium">Medium</label>
                </div>                    
                
                <div class="input-box">
                    <input class="large" type="text" name="large" id="large" placeholder="" autocomplete="off">
                    <label for="large">Large</label>
                </div>                    
                
                <div class="input-box">
                    <input class="extra-large" type="text" name="extra-large" id="extra-large" placeholder="" autocomplete="off">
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
            <p class="upload-format-info"><strong>Please upload product images in the following order: </strong><br> Model, Front, Back, and Other Details.</p>
            <div class="input-box">
                <input type="file" name="product_image[]" id="product_image-add" multiple accept="image/*">
                <label for="product_image">Products Image</label>
            </div>
            <div id="image-preview-add"></div>

            <div class="wrap-flex">
                <button class="cancel-button-style cancel-product-button" type="submit" name="cancel-product-button">Cancel</button>

                <button class="confirm-button-style" type="submit" name="add-product-button">Add Products</button>
            </div>

        </div>
    </form>
</div>
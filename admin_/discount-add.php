<div class="discount-add-container">
    <div class="title-categories">
        <p>ADD DISCOUNT</p>
    </div>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-container form-edit-style">
            <?php
                // ✅ Ensure messages exist before displaying
                global $discount_error_msg, $discount_sakses; 

                if (!empty($discount_error_msg)) {
                    foreach ($discount_error_msg as $message) {
                        echo "<div class='error-msg fade-out'>$message</div>";
                    }
                } 

                if (!empty($discount_sakses)) {
                    foreach ($discount_sakses as $message) {
                        echo "<div class='sakses-msg fade-out'>$message</div>";
                    }
                    
                    // ✅ Redirect back to discount list after success
                    echo "<script>
                        setTimeout(function() {
                            document.querySelector('.sidebar-btn[name=\"discount\"]').click();
                        }, 1000);
                    </script>";
                }
            ?>
            
            <h1 class="sub-title">DISCOUNT INFO</h1>
            
            <div class="input-box">
                <input class="discount-code" type="text" name="discount-code" id="discount-code" placeholder="" autocomplete="off">
                <label for="discount-code">Discount Code</label>
            </div>

            <div class="input-box">
                <input class="discount-percentage numeric-input" type="text" name="discount-percentage" id="discount-percentage" placeholder="" autocomplete="off">
                <label for="discount-percentage">Discount Percentage</label>
            </div>

            <div class="input-box">
                <input class="max-uses numeric-input" type="text" name="max-uses" id="max-uses" placeholder="" autocomplete="off">
                <label for="max-uses">Max Uses</label>
            </div>

            <div class="wrap-flex">
                <button class="cancel-button-style" name="cancel-discount-button" type="submit">Cancel</button>
                <button class="confirm-button-style" type="submit" name="add-discount-button">Add Discount</button>
            </div>
        </div>
    </form>
</div>

<?php
require_once("function.php");

$con = connection();
$discount = null; // Prevent undefined variable warnings
$discount_id = $_POST["discount_id"] ?? null;

if ($discount_id) {
    // ✅ Fetch discount details
    $stmt = $con->prepare("SELECT * FROM discount WHERE discount_id = ?");
    $stmt->bind_param("i", $discount_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $discount = $result->fetch_assoc();
    } else {
        $discount_error_msg[] = "Discount not found or invalid ID.";
    }

    $stmt->close();
}

// ✅ Preserve form values if there was an error
$discount_code = $_POST["discount-code"] ?? $discount["discount_code"] ?? "";
$discount_percentage = $_POST["discount-percentage"] ?? $discount["discount_percent"] ?? "";
$max_uses = $_POST["max-uses"] ?? $discount["max_uses"] ?? "";
?>

<!-- EDIT DISCOUNT FORM -->
<div class="discount-edit-container">
    <div class="title-categories">
        <p>EDIT DISCOUNT</p>
    </div>

    <form action="" method="POST">
        <div class="form-container form-edit-style">
            <?php
            // ✅ Display validation errors
            if (!empty($discount_error_msg)) {
                foreach ($discount_error_msg as $message) {
                    echo "<div class='error-msg fade-out'>$message</div>";
                }
            }

            // ✅ Show success message and reload
            if (!empty($discount_sakses)) {
                foreach ($discount_sakses as $message) {
                    echo "<div class='sakses-msg fade-out'>$message</div>";
                }

                echo "<script>
                    setTimeout(function() {
                        if (typeof loadPage === 'function') {
                            loadPage('discount.php'); // Reload the discount list
                        } else {
                            console.error('loadPage function not found!');
                        }
                    }, 1000);
                </script>";
            }
            ?>

            <input type="hidden" name="discount_id" value="<?php echo htmlspecialchars($discount_id); ?>">

            <h1 class="sub-title">DISCOUNT INFO</h1>
            <div class="input-box">
                <input class="discount-code" type="text" name="discount-code" value="<?php echo htmlspecialchars($discount_code); ?>" autocomplete="off">
                <label for="discount-code">Discount Code</label>
            </div>

            <div class="input-box">
                <input class="discount-percentage numeric-input" type="text" name="discount-percentage" value="<?php echo htmlspecialchars($discount_percentage); ?>" autocomplete="off">
                <label for="discount-percentage">Discount Percentage</label>
            </div>

            <div class="input-box">
                <input class="max-uses numeric-input" type="text" name="max-uses" value="<?php echo htmlspecialchars($max_uses); ?>" autocomplete="off">
                <label for="max-uses">Max Uses</label>
            </div>

            <div class="wrap-flex">
                <button class="cancel-button-style" name="cancel-discount-button" type="submit">Cancel</button>
                <button class="confirm-button-style" type="submit" name="edit-discount-button">Update Discount</button>
            </div>
        </div>
    </form>
</div>

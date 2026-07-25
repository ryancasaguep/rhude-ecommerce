<?php
// ✅ Debugging: Show POST and FILES data

$con = connection();
$season = null; // Prevent undefined variable warnings
$season_id = $_POST["lookbook_id"] ?? null;
$is_active = "0"; // Default to Inactive if not set

if ($season_id) {
    // ✅ Fetch season details
    $stmt = $con->prepare("SELECT * FROM lookbook WHERE lookbook_id = ?");
    $stmt->bind_param("i", $season_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $season = $result->fetch_assoc();
        $is_active = $season["is_active"]; // ✅ Fetch active status from DB
    } else {
        $lookbook_season_edit_error[] = "Season not found or invalid ID.";
    }

    $stmt->close();
}

// ✅ Preserve form values if there was an error
$season_name = $_POST["season-name"] ?? $season["lookbook_season"] ?? "";
$season_intro = $_POST["season-intro"] ?? $season["lookbook_intro"] ?? "";
?>

<!-- EDIT SEASON FORM -->
<div class="season-edit-container">
    <div class="title-categories">
        <p>EDIT SEASON</p>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-container form-edit-style">
            <?php
            global $lookbook_season_edit_error, $lookbook_season_edit_sakses;

            // ✅ Show validation errors without breaking the form
            if (!empty($lookbook_season_edit_error)) {
                foreach ($lookbook_season_edit_error as $message) {
                    echo "<div class='error-msg fade-out'>$message</div>";
                }
            }

            // ✅ Show success message and redirect
            if (!empty($lookbook_season_edit_sakses)) {
                foreach ($lookbook_season_edit_sakses as $message) {
                    echo "<div class='sakses-msg fade-out'>$message</div>";
                }

                // ✅ Redirect back to season list after success
                echo "<script>
                    setTimeout(function() {
                        if (typeof loadPage === 'function') {
                            loadPage('lookbook-season.php'); // Reload the season list
                        } else {
                            console.error('loadPage function not found!');
                        }
                    }, 1000);
                </script>";
            }
            ?>

            <!-- ✅ Form should always be visible, even if there's an error -->
            <input type="hidden" name="season_id" value="<?php echo htmlspecialchars($season_id); ?>">

            <h1 class="sub-title">SEASON INFO</h1>
            <div class="input-box">
                <input class="season-name" type="text" name="season-name" 
                    value="<?php echo htmlspecialchars($season_name); ?>" 
                    autocomplete="off">
                <label for="season-name">Season Name</label>
            </div>

            <div class="categories-wrap">
                <button type="button" class="active-status-btn dropdown-btn-style">
                    Active Status <img src="../asset/weui_arrow-outlined (2).png" alt="">
                </button>

            <div class="active-status-dropdown dropdown-option-style">
                <ul>
                    <li data-value="1">Active</li>
                    <li data-value="0">Inactive</li>
                </ul>
            </div>

    <!-- Hidden input field to store selected status -->
    <input type="hidden" name="is_active" id="is_active" value="<?php echo htmlspecialchars($is_active); ?>">
</div>


            <h1 class="sub-title">SEASON INTRODUCTION</h1>
            <textarea class="season-intro" name="season-intro" autocomplete="off"><?php 
                echo htmlspecialchars($season_intro);
            ?></textarea>

            <div class="wrap-flex">
                <button class="cancel-button-style cancel-season-button" type="submit" name="cancel-season-button">Cancel</button>
                <button class="confirm-button-style confirm-button" type="submit" name="edit-season-button">Update Season</button>
            </div>
        </div>
    </form>
</div>

<div class="season-add-container">
    <div class="title-categories">
        <p>ADD SEASON</p>
    </div>

    <form method="POST" enctype="multipart/form-data">  
        <div class="form-container form-edit-style">
            <?php
                global $lookbook_season_error, $season_lookbook_sakses; 

                if (!empty($lookbook_season_error)) {
                    foreach ($lookbook_season_error as $message) {
                        echo "<div class='error-msg fade-out'>$message</div>";
                    }

                } 

                if (!empty($season_lookbook_sakses)) {
                    foreach ($season_lookbook_sakses as $message) {
                        echo "<div class='sakses-msg fade-out'>$message</div>";
                    }
                    $_POST = array();
                    // // HAHAHAH TANGINA 
                    echo "<script>
                            setTimeout(function() {
                                document.querySelector('.cancel-season-button[name=\"cancel-season-button\"]').click();
                            }, 1000);
                        </script>";


                

                }
            ?>
            
            <h1 class="sub-title">SEASON INFO</h1>
            <div class="input-box">
                <input class="season-name" type="text" name="season-name" autocomplete="off" placeholder="">
                <label for="season-name">Season Name</label>
            </div>

            <h1 class="sub-title">SEASON INTRODUCTION</h1>
            <textarea class="season-intro" name="season-intro" autocomplete="off"></textarea>

            <div class="wrap-flex">
                <button class="cancel-button-style cancel-season-button" type="submit" name="cancel-season-button">Cancel</button>
                <button class="confirm-button-style confirm-button" type="submit" name="add-season-button">Add Season</button>
            </div>
        </div>
    </form>
</div>

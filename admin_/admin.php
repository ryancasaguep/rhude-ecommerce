<?php
    require_once("function.php");
    // ✅ Start session if not already started

    // echo "<pre>";
    // print_r($_POST);
    // print_r($_FILES); 
    // echo "</pre>";


    // PRODUCTS
    if (isset($_POST["add-product-button"])){
        $_SESSION["product_add_modal"] = true;
        add_product();
    }
    if (isset($_POST["edit-button"])){
        $_SESSION["product_edit_container"] = true;
        edit_product();
    }
    if (isset($_POST["cancel-product-button"])){
        $_SESSION["product-table"] = true;
    }


    // LOOKBOOK PRODUCT
    if(isset($_POST["confirm-add-lookbook"])){
        $_SESSION["lookbook-prod-add-container"] = true;
        addLookbookProduct();
        
    }elseif(isset($_POST["cancel-lookbook-prod-button"])) {
        $_SESSION["lookbook-prod-container"] = true;
    }
    // else if {
    //     $_SESSION["lookbook-prod-add-container"] = true;
    // }


    // LOOKBOOK SEASON nav-season

    if (isset($_POST["add-season-button"])){
        $_SESSION["season-add-container"] = true;
        add_lookbook_season();
    }
    if (isset($_POST["cancel-season-button"])){
        $_SESSION["lookbook-season-container"] = true;
    }

    if (isset($_POST["edit-season-button"])){
        $_SESSION["season-edit-container"] = true;
        edit_lookbook_season();
    }
     
    
    // DISCOUNT

    if (isset($_POST["add-discount-button"])){
        $_SESSION["discount-add-container"] = true;
        add_discount();
    }
    if (isset($_POST["cancel-discount-button"])){
        $_SESSION["discount-container"] = true;
    }
    if (isset($_POST["edit-discount-button"])){
        $_SESSION["discount-edit-container"] = true;
        edit_discount();
    }
    
    
    
    




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-container">
        <!-- LEFT PANEL FIXED -->
        <div class="categories">
            <form action="" method="post">
                <button class="logo-btn" name="logo">Rhude
                    <!-- <div class="logo">
                        <p>Rhude</p>
                    </div> -->
                </button>
                    <button class="sidebar-btn" name="orders">ORDERS</button>
                    <button class="sidebar-btn" name="product">PRODUCTS</button>
                    <button class="sidebar-btn" name="lookbook">LOOKBOOK</button>
                    <button class="sidebar-btn" name="discount">DISCOUNTS</button>
            </form>
        </div>

        <!-- RIGHT PANEL -->
        <div class="categories-content">
            <?php   
                            // ORDERS
                if(isset($_POST["orders"])){
                    require_once("orders.php");
                }

                            // PRODUCTS
                elseif (isset($_POST["product"]) || isset($_SESSION["product-table"])){
                    require_once("product.php");
                    echo "<script>
                            document.addEventListener('DOMContentLoaded', function () {
                               attachSearchProdTable();
                               attachDeleteProduct();
                            });
                        </script>";
                }
                                            // PRODUCTS ADD
                elseif (isset($_POST["nav-product-add"]) || isset($_SESSION["product_add_modal"]) ){
                    require_once("product-add.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                    attachDropdownCategories();
                                    selectedImagePreview();
                                    });
                                </script>";
                }
                                            // PRODUCTS EDIT
                elseif (isset($_POST["nav-edit-btn"]) || isset($_SESSION["product_edit_container"]) ) {
                    require_once("product-edit.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachDropdownCategoriesEdit();
                                        selectedImagePreview();
                                    });
                                </script>";
                }
                                                // LOOKBOOK
                 elseif (isset($_POST["lookbook"]) || isset($_SESSION["lookbook-prod-container"])){
                    require_once("lookbook-product.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachSearchLookbookTable();
                                        attachLookbookButtons();
                                    });
                                </script>";
                }
                                            // LOOKBOOK ADD
                elseif (isset($_POST["nav-add-lookbook-btn"]) || isset($_SESSION["lookbook-prod-add-container"]) ){
                    require_once("lookbook-add-product.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachDropdownLookbookSeason();
                                    });
                                </script>";
                    
                }
                                            // LOOKBOOK SEASON
                elseif (isset($_POST["nav-season"]) || isset($_SESSION["lookbook-season-container"]) ){
                    require_once("lookbook-season.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachSearchSeasonTable();
                                        attachDeleteLookbookSeason();
                                    });
                                </script>";
                }
                                            // LOOKBOOK SEASON ADD
                elseif (isset($_POST["nav-lookbook-season-add"]) || isset($_SESSION["season-add-container"])){
                    require_once("lookbook-season-add.php");
                    
                }
                                            // LOOKBOOK SEASON EDIT
                elseif (isset($_POST["lookbook-season-edit-btn"]) || isset($_SESSION["season-edit-container"]) ){
                    require_once("lookbook-season-edit.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachDropdownActiveStatus();
                                        
                                    });
                                </script>";
                    
                }
                                            // DISCOUNT
                elseif (isset($_POST["discount"]) || isset($_SESSION["discount-container"]) ){
                    require_once("discount.php");
                        echo    "<script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        attachSearchDiscountTable();
                                        attachDeleteDiscount();
                                        attachSearchUsageTable();
                                        
                                    });
                                </script>";
                }
                                            // DISCOUNT ADD
                elseif (isset($_POST["nav-discount-add"]) || isset($_SESSION["discount-add-container"]) ){
                    require_once("discount-add.php");
                }
                                            // DISCOUNT EDIT
                elseif (isset($_POST["discount-edit-btn"]) | isset($_SESSION["discount-edit-container"]) ){
                    require_once("discount-edit.php");
                }
                


                elseif (isset($_POST["logo"])){
                    require_once("orders.php");
                }
                else{
                    require_once("orders.php");
                }
            ?>
        </div>
    </div>    

    <script src="admin.js"></script>
</body>
</html>
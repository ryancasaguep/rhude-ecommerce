<?php
    require_once("function.php");
?>
<div class="modal-overlay"></div>
<div class="title-categories">
    <p>PRODUCTS</p>
</div>
<div class="product-container">
    <div class="input-wrap">
        <div class="input-box search-box">
            <input class="product-search search-bar" type="text" name="product-search" id="product-search" placeholder=" " autocomplete="off">
            <label for="product-search search-bar">SEARCH</label>
        </div>
        <form action="" method="post">
            <button type="submit" class="nav-button" name="nav-product-add" id="nav-product-add">ADD PRODUCT</button>
        </form>
    </div>

    <table class="product-table table-style">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Product Price</th>
                <th>Product Image</th>
                <th>Product Categories</th>
                <th>Available Sizes</th>
                <th>Added Date</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody id="product-body">
            <?php tableProducts(); ?> <!-- Calls the function to populate the table -->
        </tbody>
    </table>
</div>





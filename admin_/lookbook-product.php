<?php
    require_once("function.php");
    
?>
<!-- ✅ Lookbook Management Section -->
<div class="modal-overlay"></div>

<div class="lookbook-product">
    <div class="title-categories">
        <p>LOOKBOOK</p>
    </div>

    <div class="input-wrap">
        <div class="input-box search-box">
            <input class="lookbok-product-search search-bar" type="text" name="lookbok-product-search" id="lookbok-product-search" placeholder=" " autocomplete="off">
            <label for="lookbok-product-search search-bar">SEARCH</label>
        </div>
        <form action="" method="post">
            <button type="submit" class="nav-button" name="nav-season">VIEW SEASON</button>
        </form>
    </div>

    <!-- LOOKBOOK PRODUCT TABLE -->
    <table class="lookbook-prod-table table-style"> 
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Product Image</th>
                <th>Season</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="lookbook-prod-body">
            <?php tableLookbookProduct();?> <!-- Populate table -->
        </tbody>
    </table>
</div>


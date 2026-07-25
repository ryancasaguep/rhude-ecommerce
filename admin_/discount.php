<?php
    require_once("function.php");
?>
<div class="modal-overlay"></div>
<div class="title-categories">
    <p>DISCOUNT</p>
</div>
<div class="product-container">
    <div class="input-wrap">
        <div class="input-box search-box">
            <input class="discount-search search-bar" type="text" name="discount-search" id="discount-search" placeholder=" " autocomplete="off">
            <label for="discount-search search-bar">SEARCH</label>
        </div>

        <form action="" method="post">
            <button type="button" class="nav-button">View Code Usage</button>
            <button type="submit" class="nav-button" name="nav-discount-add" id="nav-discount-add">ADD CODE</button>
        </form>
    </div>

    <table class="discount-table table-style">
        <thead>
            <tr>
                <th>Discount ID</th>
                <th>Discount Code</th>
                <th>Percentage</th>
                <th>Max Uses</th>
                <th>Current Uses</th>
                <th>Added Data</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody id="discount-body">
            <?php DiscountTable();?> <!-- Calls the function to populate the table -->
        </tbody>
    </table>
</div>

<div class="view-usage modal-style">
    <div class="position-wrap">
        <div class="modal-wrap">
            <h1 class="title-modal padding">View Code Usage</h1>
            <button class="modal-close padding">&times;</button>
        </div>

        <div class="input-wrap">
        <div class="input-box search-box">
            <input class="discount-search search-bar" type="text" name="discount-search" id="usage-search" placeholder=" " autocomplete="off">
            <label for="discount-search search-bar">SEARCH</label>
        </div>
    </div>
    </div>
    

    <table class="usage-table table-style">
        <thead >
            <tr>
                <th>Usage ID</th>
                <th>Email</th>
                <th>Code</th>
                <th>Date used</th>
            </tr>
        </thead>
        <tbody id="view-usage-body">
            <?php viewUsageTable();?> <!-- Calls the function to populate the table -->
        </tbody>
    </table>
</div>





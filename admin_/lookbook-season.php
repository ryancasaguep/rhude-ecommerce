<?php
require_once("function.php");    
?>

<!-- Modal Background -->
<div class="modal-overlay"></div>

<!-- LOOKBOOK SEASON TABLE -->
<div class="lookbook-season-container">
    <div class="title-categories">
        <p>LOOKBOOK SEASON</p>
    </div>

    <div class="input-wrap">
        <div class="input-box search-box">
            <input class="lookbook-season-search search-bar" type="text" name="lookbook-season-search" id="lookbook-season-search" placeholder=" " autocomplete="off">
            <label for="lookbook-season-search search-bar">SEARCH</label>
        </div>
        <form action="" method="post">
            <button type="submit" class="nav-button nav-add-season" name="nav-lookbook-season-add">ADD SEASON</button>
        </form>
    </div>

    <table class="lookbook-season-table table-style"> 
        <thead>
            <tr>
                <th>Introduction</th>
                <th>Season</th>
                <th>Active</th>
                <th>Added Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="lookbook-season-body">
            <?php
             lookbookSeasonTable(); 
            ?> <!-- Populate table MAY COMMENT-->
        </tbody>
    </table>


</div>















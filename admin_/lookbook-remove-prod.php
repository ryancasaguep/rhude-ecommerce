<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json"); // ✅ Ensure the response is JSON

require_once("function.php");

if (isset($_POST["product_id"])) {
    $product_id = intval($_POST["product_id"]); // Ensure it's an integer
    $con = connection();

    // ✅ Check if the product exists in the Lookbook before deleting
    $stmt_check = $con->prepare("SELECT * FROM lookbook_products WHERE product_id = ?");
    $stmt_check->bind_param("i", $product_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if ($result_check->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Product not found in Lookbook."]);
        exit();
    }
    $stmt_check->close();

    // ✅ Delete the product from the lookbook_products table
    $stmt = $con->prepare("DELETE FROM lookbook_products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Product removed from Lookbook successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to remove product."]);
    }

    $stmt->close();
    $con->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}
?>

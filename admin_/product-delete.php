<?php
require_once("function.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $con = connection();
    $product_id = $_POST["delete_id"];

    // ✅ 1. Delete product images from folder & database
    $stmt = $con->prepare("SELECT image_path FROM products_images WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $file_path = "../uploads/" . $row["image_path"];
        if (file_exists($file_path)) {
            unlink($file_path); // Delete the image file
        }
    }
    $stmt->close();

    // ✅ 2. Remove images from database
    $stmt = $con->prepare("DELETE FROM products_images WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();

    // ✅ 3. Remove product sizes from database
    $stmt = $con->prepare("DELETE FROM products_sizes WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();

    // ✅ 4. Delete the product itself
    $stmt = $con->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(["success" => true, "message" => "Product deleted successfully"]);
        exit();
    } else {
        $stmt->close();
        echo json_encode(["success" => false, "message" => "Failed to delete product"]);
        exit();
    }
}
?>

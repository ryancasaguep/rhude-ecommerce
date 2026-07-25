<?php
require_once("function.php");
$con = connection();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["image"])) {
    $imageName = $_POST["image"];

    // ✅ Delete from database
    $stmt = $con->prepare("DELETE FROM products_images WHERE image_path = ?");
    $stmt->bind_param("s", $imageName);
    $stmt->execute();
    $stmt->close();

    // ✅ Delete from folder
    $filePath = "../uploads/" . $imageName;
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    echo "success";
}
?>

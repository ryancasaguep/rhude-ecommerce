<?php
require_once("function.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $con = connection();
    $discount_id = $_POST["delete_id"];

    // ✅ 1. Remove Discount from Database
    $stmt = $con->prepare("DELETE FROM discount WHERE discount_id = ?");
    $stmt->bind_param("i", $discount_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(["success" => true, "message" => "Discount deleted successfully"]);
        exit();
    } else {
        $stmt->close();
        echo json_encode(["success" => false, "message" => "Failed to delete discount"]);
        exit();
    }
}
?>

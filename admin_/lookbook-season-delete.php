<?php
require_once("function.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $con = connection();
    $season_id = $_POST["delete_id"];

    // ✅ 1. Remove Lookbook Season from Database
    $stmt = $con->prepare("DELETE FROM lookbook WHERE lookbook_id = ?");
    $stmt->bind_param("i", $season_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(["success" => true, "message" => "Lookbook season deleted successfully"]);
        exit();
    } else {
        $stmt->close();
        echo json_encode(["success" => false, "message" => "Failed to delete Lookbook season"]);
        exit();
    }
}
?>

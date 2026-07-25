<?php
require_once("function.php");
$con = connection();

if (isset($_GET["order_id"])) {
    $order_id = intval($_GET["order_id"]);

    $stmt = $con->prepare("UPDATE orders SET order_status = 'Confirmed' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    echo "Order Confirmed!";
}
?>

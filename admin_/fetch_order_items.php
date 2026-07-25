<?php
require_once("function.php");
$con = connection();

if (isset($_GET["order_id"])) {
    $order_id = intval($_GET["order_id"]);

    $sql = "SELECT 
                p.product_name, oi.size, oi.quantity, oi.unit_price, oi.subtotal 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<table class='table-style'>";
    echo "<tr><th>Product</th><th>Size</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["product_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["size"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["quantity"]) . "</td>";
        echo "<td>PHP " . number_format($row["unit_price"], 2) . "</td>";
        echo "<td>PHP " . number_format($row["subtotal"], 2) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

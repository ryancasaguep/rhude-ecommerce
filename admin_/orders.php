<?php
require_once("function.php");
$con = connection();

$sql = "SELECT 
            o.order_id, c.email, o.order_status, o.total_amount, 
            o.payment_status, o.payment_method, o.created_at
        FROM orders o
        JOIN customers c ON o.customer_id = c.customer_id
        ORDER BY o.created_at DESC";

$result = $con->query($sql);
?>

<table class="orders-table table-style">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Email</th>
            <th>Status</th>
            <th>Total Amount</th>
            <th>Payment Status</th>
            <th>Payment Method</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr class="order-row" data-order-id="<?= $row['order_id'] ?>">
                <td><?= htmlspecialchars($row["order_id"]) ?></td>
                <td><?= htmlspecialchars($row["email"]) ?></td>
                <td id="status-<?= $row['order_id'] ?>"><?= htmlspecialchars($row["order_status"]) ?></td>
                <td>PHP <?= number_format($row["total_amount"], 2) ?></td>
                <td><?= htmlspecialchars($row["payment_status"]) ?></td>
                <td><?= htmlspecialchars($row["payment_method"]) ?></td>
                <td><?= htmlspecialchars($row["created_at"]) ?></td>
                <td>
                    <button class="toggle-details" data-order-id="<?= $row['order_id'] ?>">View</button>
                    <?php if ($row["order_status"] == "Pending") { ?>
                        <button class="confirm-order" data-order-id="<?= $row['order_id'] ?>">Confirm</button>
                        <button class="cancel-order" data-order-id="<?= $row['order_id'] ?>">Cancel</button>
                    <?php } ?>
                </td>
            </tr>
            <tr class="order-details-row" id="details-<?= $row['order_id'] ?>" style="display: none;">
                <td colspan="8">
                    <div class="order-details-content" id="order-content-<?= $row['order_id'] ?>">
                        <!-- Order items will be loaded here using AJAX -->
                    </div>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

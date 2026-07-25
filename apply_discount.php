<?php
session_start();
require_once("function.php"); // Database connection

$con = connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? "";
    $discount_code = $_POST["discount"] ?? "";
    $total_price = $_POST["total_price"] ?? 0; 
    $is_checkout = isset($_POST["checkout"]); // ✅ Detect if this is a real purchase

    if (empty($email) || empty($discount_code)) {
        echo json_encode(["status" => "error", "message" => "Email and discount code are required."]);
        exit();
    }

    // ✅ Check if discount code exists
    $stmt = $con->prepare("SELECT * FROM discount WHERE discount_code = ?");
    $stmt->bind_param("s", $discount_code);
    $stmt->execute();
    $discount = $stmt->get_result()->fetch_assoc();
    
    if (!$discount) {
        echo json_encode(["status" => "invalid_code", "message" => "Invalid discount code."]);
        exit();
    }

    // ✅ Check if max uses reached
    if ($discount["used_count"] >= $discount["max_uses"]) {
        echo json_encode(["status" => "limit_reached", "message" => "This discount code has reached its maximum usage."]);
        exit();
    }

    // ✅ Check if the email has already used this discount code
    $stmt = $con->prepare("SELECT * FROM discount_usage WHERE email = ? AND discount_code = ?");
    $stmt->bind_param("ss", $email, $discount_code);
    $stmt->execute();
    $usage = $stmt->get_result()->fetch_assoc();

    if ($usage) {
        echo json_encode(["status" => "error", "message" => "You have already used this discount code."]);
        exit();
    }

    // ✅ Apply Discount in Real-Time but Don't Insert Yet
    $discount_percent = $discount["discount_percent"];
    $_SESSION["discount"] = $discount_percent; // Store discount in session

    // ✅ Calculate new total price
    $discount_amount = ($total_price * $discount_percent) / 100;
    $new_total_price = $total_price - $discount_amount;

    // ✅ If this is a real purchase, insert into discount_usage
    if ($is_checkout) {
        // Insert discount usage into database
        $stmt = $con->prepare("INSERT INTO discount_usage (email, discount_code, used_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $email, $discount_code);
        $stmt->execute();

        // Update used_count in discount table
        $stmt = $con->prepare("UPDATE discount SET used_count = used_count + 1 WHERE discount_code = ?");
        $stmt->bind_param("s", $discount_code);
        $stmt->execute();
    }

    echo json_encode([
        "status" => "success",
        "discount_amount" => $discount_amount,
        "new_total_price" => number_format($new_total_price, 2), 
        "message" => "Discount applied successfully!"
    ]);
}
?>

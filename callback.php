<?php
include 'connection.php';

$data = file_get_contents("php://input");
$callback = json_decode($data, true);

// Log all callbacks
file_put_contents("mpesa_callback.txt", $data . "\n\n", FILE_APPEND);

// Ignore empty callbacks
if (!isset($callback["Body"]["stkCallback"])) {
    file_put_contents("mpesa_callback.txt", "Empty callback received\n\n", FILE_APPEND);
    exit();
}

$stk = $callback["Body"]["stkCallback"];
$resultCode = $stk["ResultCode"];

// Convert resultCode to lowercase status
$status = ($resultCode == 0) ? "success" : "failed";

$amount = null;
$receipt = null;
$transDate = null;
$phone = null;

// Extract metadata for successful payment
if ($resultCode == 0 && isset($stk["CallbackMetadata"]["Item"])) {
    foreach ($stk["CallbackMetadata"]["Item"] as $item) {
        if ($item["Name"] == "Amount") $amount = $item["Value"];
        if ($item["Name"] == "MpesaReceiptNumber") $receipt = $item["Value"];
        if ($item["Name"] == "TransactionDate") $transDate = $item["Value"];
        if ($item["Name"] == "PhoneNumber") $phone = $item["Value"];
    }
}

// UPDATE latest pending payment for this phone
if ($phone !== null) {

    $stmt = $con->prepare("
        UPDATE payments 
        SET status=?, receipt=?, trans_date=?, amount=?
        WHERE phone=? AND status='pending'
        ORDER BY id DESC
        LIMIT 1
    ");

    $stmt->bind_param("sssds", $status, $receipt, $transDate, $amount, $phone);
    $stmt->execute();
    $stmt->close();
}

echo json_encode(["message" => "Callback processed"]);
?>

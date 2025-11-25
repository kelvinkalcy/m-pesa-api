<?php
session_start();
include ("connection.php");
// gets payment details from database
$result = $con->query("SELECT * FROM payments ORDER BY id DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $payment = $result->fetch_assoc();
    $status = $payment['status'] ?? "unknown"; // fallback
} else {
    $payment = null;
    $status = "no payment";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Status</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<!-- sweetalert message-->
<script>
<?php if ($status == "success"): ?>
Swal.fire({
    icon: 'success',
    title: 'Payment Successful',
    html: `Receipt: <b><?= $payment['receipt'] ?></b><br>Amount: <b><?= $payment['amount'] ?></b>`,
    timer: 5000,
    timerProgressBar: true,
    showConfirmButton: true
});
<?php elseif ($status == "failed"): ?>
Swal.fire({
    icon: 'error',
    title: 'Payment Failed',
    text: 'Please try again.',
    showConfirmButton: true
});
<?php elseif ($status == "pending"): ?>
Swal.fire({
    icon: 'info',
    title: 'Payment Pending',
    text: 'Waiting for M-Pesa confirmation...',
    timer: 1000,
    timerProgressBar: true,
    showConfirmButton: false
}).then(() => {
    // refresh after 3s to check status again
    location.reload(); 
});
<?php endif; ?>
</script>

</body>
</html>

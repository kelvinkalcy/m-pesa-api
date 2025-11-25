<?php
//INCLUDE THE ACCESS TOKEN FILE

session_start();
include ("connection.php");
include 'accessToken.php';

// Get form data
$phone = $_POST['phone'];
$amount = $_POST['amount'];

// Normalize phone number → 254 format
$phone = preg_replace('/^0/', '254', $phone);

// Insert pending payment BEFORE starting STK Push
$stmt = $con->prepare("INSERT INTO payments (amount, phone, status) VALUES (?, ?, 'pending')");
$stmt->bind_param("ds", $amount, $phone);
$stmt->execute();
$stmt->close();
date_default_timezone_set('Africa/Nairobi');

$processrequesturl = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$callbackurl = 'https://97057e555bcb.ngrok-free.app/mpesa/callback.php';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$BusinessShortcode = '174379';
$Timestamp = date('YmdHis');
// ENCRIPT  DATA TO GET PASSWORD
$password = base64_encode($BusinessShortcode . $passkey . $Timestamp);
$phone = '254742839094';//phone number to receive the stk push
$Amount = '1';
$stkpushheader = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];
// initiate curl
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $processrequesturl);
curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);//setting custom header
$curl_post_data = array(
    // fill in request parameters
    'BusinessShortCode' => $BusinessShortcode,
    'Password' => $password,
    'Timestamp' => $Timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $Amount,
    'PartyA' => $phone,
    'PartyB' => $BusinessShortcode, 
    'PhoneNumber' => $phone,
    'CallBackURL' => $callbackurl,
    'AccountReference' => 'KANGE SOLUTIONS',
    'TransactionDesc' => 'stkpush test'
);

$data_string = json_encode($curl_post_data);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);

$curl_response = curl_exec($curl);
//ECHO  RESPONSE
echo $curl_response;

header("Location: status.php");
exit();

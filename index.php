<?php
session_start();
include ("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa STK Push Payment</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        form {
            background: #fff;
            padding: 20px;
            max-width: 350px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 12px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            background: #34b233; /* M-Pesa green */
            border: none;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background: #2e9c2d;
        }
    </style>
</head>
<body>

    <form action="stkPush.php" method="POST">
        <label>Phone (2547xxxxxxx)</label>
        <input type="text" name="phone" required>

        <label>Amount</label>
        <input type="number" name="amount" required>

        <button type="submit">Pay with M-Pesa</button>
    </form>

</body>
</html>

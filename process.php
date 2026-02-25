<?php
// Get form data
$item_name = $_POST['item_name'] ?? '';
$price = $_POST['price'] ?? 0;
$quantity = $_POST['quantity'] ?? 0;

// User-defined functions
function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

function computeDiscount($subtotal) {
    // 5% discount if subtotal > 1000
    if ($subtotal > 1000) {
        return $subtotal * 0.05;
    }
    return 0;
}

function computeTax($amount) {
    // 12% tax
    return $amount * 0.12;
}

function computeFinalAmount($subtotal, $discount, $tax) {
    return ($subtotal - $discount) + $tax;
}

function formatCurrency($amount) {
    return "₱" . number_format($amount, 2);
}

// Built-in PHP functions used:
// 1. strtoupper() - convert item name to uppercase
// 2. number_format() - format currency
// 3. round() - round values

// Calculate
$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$after_discount = $subtotal - $discount;
$tax = computeTax($after_discount);
$final = computeFinalAmount($subtotal, $discount, $tax);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        .summary-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 5px 0;
            border-bottom: 1px dashed #ddd;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-weight: bold;
            font-size: 1.1em;
        }
        .label {
            color: #555;
        }
        .value {
            font-weight: bold;
            color: #007bff;
        }
        .back-btn {
            display: inline-block;
            background: #ff0073;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }
        .back-btn:hover {
            background: #ea58a6;
        }
        .item-name {
            font-size: 1.2em;
            color: #333;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Transaction Summary</h2>
        
        <div class="summary-box">
            <div class="item-name">
                <?php echo strtoupper($item_name); // Built-in function ?>
            </div>
            
            <div class="item-row">
                <span class="label">Price:</span>
                <span class="value"><?php echo formatCurrency($price); ?></span>
            </div>
            
            <div class="item-row">
                <span class="label">Quantity:</span>
                <span class="value"><?php echo $quantity; ?></span>
            </div>
            
            <div class="item-row">
                <span class="label">Subtotal:</span>
                <span class="value"><?php echo formatCurrency($subtotal); ?></span>
            </div>
            
            <div class="item-row">
                <span class="label">Discount:</span>
                <span class="value">- <?php echo formatCurrency($discount); ?></span>
            </div>
            
            <div class="item-row">
                <span class="label">Tax (12%):</span>
                <span class="value">+ <?php echo formatCurrency($tax); ?></span>
            </div>
            
            <div class="total-row">
                <span class="label">Final Amount:</span>
                <span class="value"><?php echo formatCurrency($final); ?></span>
            </div>
        </div>
        
        <a href="index.php" class="back-btn">New Transaction</a>
    </div>
</body>
</html>
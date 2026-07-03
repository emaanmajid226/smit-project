<?php
// Simple PHP script for order handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $order_details = htmlspecialchars($_POST['order_details']);
    $total_amount = htmlspecialchars($_POST['total_amount']);
    $payment_method = htmlspecialchars($_POST['payment_method']);
    $instructions = htmlspecialchars($_POST['instructions']);
    
    // Email content
    $to = "muslimfoodsrawalpindi@gmail.com";
    $subject = "🛒 New Order - Muslim Foods";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; }
            .header { background: #FEA116; color: white; padding: 20px; text-align: center; }
            .content { padding: 25px; }
            .section { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
            .order-details { background: #e9ecef; padding: 15px; border-radius: 5px; font-family: monospace; white-space: pre-wrap; }
            .total { background: #FEA116; color: white; padding: 15px; border-radius: 8px; text-align: center; font-size: 1.2em; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>📦 New Order Received</h1>
                <p>Order Time: " . date('Y-m-d H:i:s') . "</p>
            </div>
            
            <div class='content'>
                <div class='section'>
                    <h3>👤 Customer Details</h3>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>Address:</strong> $address</p>
                    <p><strong>Payment Method:</strong> $payment_method</p>
                    <p><strong>Instructions:</strong> " . ($instructions ? $instructions : 'None') . "</p>
                </div>
                
                <div class='section'>
                    <h3>📋 Order Details</h3>
                    <div class='order-details'>$order_details</div>
                </div>
                
                <div class='total'>
                    <h3>💰 Total Amount: $total_amount</h3>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Muslim Foods <noreply@muslimfoods.com>" . "\r\n";
    $headers .= "Reply-To: muslimfoodsrawalpindi@gmail.com" . "\r\n";
    
    // Send email
    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(['success' => true, 'message' => 'Order placed successfully! We will contact you soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send order. Please call +923369511827']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
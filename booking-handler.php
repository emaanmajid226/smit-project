<?php
// Simple PHP script for booking form handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $datetime = htmlspecialchars($_POST['datetime']);
    $people = htmlspecialchars($_POST['people']);
    $message = htmlspecialchars($_POST['message']);
    
    // Email content
    $to = "muslimfoodsrawalpindi@gmail.com";
    $subject = "📅 New Table Booking - Muslim Foods";
    
    $email_message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; }
            .header { background: #FEA116; color: white; padding: 20px; text-align: center; }
            .content { padding: 25px; }
            .section { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
            .booking-details { background: #e9ecef; padding: 15px; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>📅 New Table Booking</h1>
                <p>Booking received at: " . date('Y-m-d H:i:s') . "</p>
            </div>
            
            <div class='content'>
                <div class='section'>
                    <h3>👤 Customer Details</h3>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Phone:</strong> $phone</p>
                </div>
                
                <div class='section'>
                    <h3>📋 Booking Details</h3>
                    <div class='booking-details'>
                        <p><strong>Date & Time:</strong> $datetime</p>
                        <p><strong>Number of People:</strong> $people</p>
                        <p><strong>Special Request:</strong> " . ($message ? $message : 'None') . "</p>
                    </div>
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
    if (mail($to, $subject, $email_message, $headers)) {
        echo json_encode(['success' => true, 'message' => 'Table booked successfully! We will confirm your reservation shortly.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send booking. Please call +923369511827']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
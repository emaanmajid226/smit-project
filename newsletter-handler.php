<?php
// Simple PHP script for newsletter handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    
    $to = "muslimfoodsrawalpindi@gmail.com";
    $subject = "📧 New Newsletter Subscription";
    
    $message = "
    <html>
    <body>
        <h2>New Newsletter Subscription</h2>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Subscribed at:</strong> " . date('Y-m-d H:i:s') . "</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Muslim Foods <noreply@muslimfoods.com>" . "\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Subscription failed!']);
    }
}
?>
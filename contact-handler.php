<?php
// Simple PHP script for contact form handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // Email content
    $to = "muslimfoodsrawalpindi@gmail.com";
    $email_subject = "📧 Contact Form: $subject";
    
    $email_message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; }
            .header { background: #FEA116; color: white; padding: 20px; text-align: center; }
            .content { padding: 25px; }
            .section { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>📧 New Contact Message</h1>
                <p>Received at: " . date('Y-m-d H:i:s') . "</p>
            </div>
            
            <div class='content'>
                <div class='section'>
                    <h3>👤 Sender Details</h3>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Subject:</strong> $subject</p>
                </div>
                
                <div class='section'>
                    <h3>📝 Message</h3>
                    <p>$message</p>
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
    $headers .= "Reply-To: $email" . "\r\n";
    
    // Send email
    if (mail($to, $email_subject, $email_message, $headers)) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully! We will contact you soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message. Please call +923369511827']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
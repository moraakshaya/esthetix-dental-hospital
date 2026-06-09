<?php
function getContactEmailTemplate($data) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Form Submission - Esthetix Dental</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 600px;
                margin: 0 auto;
                padding: 20px;
                background-color: #f4f4f4;
            }
            .email-container {
                background-color: #ffffff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            .header {
                text-align: center;
                border-bottom: 3px solid #fddb53;
                padding-bottom: 20px;
                margin-bottom: 30px;
            }
            .logo {
                font-size: 28px;
                font-weight: bold;
                color: #3a3737;
                margin-bottom: 10px;
            }
            .subtitle {
                color: #666;
                font-size: 16px;
            }
            .content {
                margin-bottom: 30px;
            }
            .contact-details {
                background-color: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
            }
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-label {
                font-weight: bold;
                color: #3a3737;
                width: 30%;
            }
            .detail-value {
                color: #555;
                width: 70%;
            }
            .message-content {
                background-color: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 4px solid #fddb53;
            }
            .footer {
                text-align: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #eee;
                color: #666;
                font-size: 14px;
            }
            .contact-info {
                background-color: #fddb53;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                text-align: center;
            }
            .contact-info h3 {
                margin: 0 0 10px 0;
                color: #3a3737;
            }
            .contact-info p {
                margin: 5px 0;
                color: #555;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="header">
                <div class="logo">Esthetix Dental</div>
                <div class="subtitle">Your Smile, Our Priority</div>
            </div>
            
            <div class="content">
                <h2>New Contact Form Submission</h2>
                <p>Dear Team,</p>
                <p>A new contact form has been submitted through our website. Please find the details below:</p>
                
                <div class="contact-details">
                    <h3>Contact Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">' . htmlspecialchars($data['fullname']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">' . htmlspecialchars($data['email']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">' . htmlspecialchars($data['phone']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Location:</span>
                        <span class="detail-value">' . htmlspecialchars($data['location']) . '</span>
                    </div>
                </div>
                
                <div class="message-content">
                    <h3>Message</h3>
                    <p>' . nl2br(htmlspecialchars($data['message'])) . '</p>
                </div>
                
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p><strong>Secunderabad:</strong> 9581006663</p>
                    <p><strong>Jubilee Hills:</strong> 8341497999</p>
                    <p><strong>Email:</strong> info@esthetixdental.in</p>
                </div>
                
                <p>Please respond to this inquiry as soon as possible to provide excellent customer service.</p>
                <p>Best regards,<br>Esthetix Dental Website</p>
            </div>
            
            <div class="footer">
                <p>This email was sent from the Esthetix Dental website contact form.</p>
                <p>&copy; ' . date('Y') . ' Esthetix Dental. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

function getContactConfirmationTemplate($data) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Message Received - Esthetix Dental</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 600px;
                margin: 0 auto;
                padding: 20px;
                background-color: #f4f4f4;
            }
            .email-container {
                background-color: #ffffff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            .header {
                text-align: center;
                border-bottom: 3px solid #fddb53;
                padding-bottom: 20px;
                margin-bottom: 30px;
            }
            .logo {
                font-size: 28px;
                font-weight: bold;
                color: #3a3737;
                margin-bottom: 10px;
            }
            .subtitle {
                color: #666;
                font-size: 16px;
            }
            .content {
                margin-bottom: 30px;
            }
            .contact-details {
                background-color: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
            }
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-label {
                font-weight: bold;
                color: #3a3737;
                width: 30%;
            }
            .detail-value {
                color: #555;
                width: 70%;
            }
            .message-content {
                background-color: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 4px solid #fddb53;
            }
            .footer {
                text-align: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #eee;
                color: #666;
                font-size: 14px;
            }
            .contact-info {
                background-color: #fddb53;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                text-align: center;
            }
            .contact-info h3 {
                margin: 0 0 10px 0;
                color: #3a3737;
            }
            .contact-info p {
                margin: 5px 0;
                color: #555;
            }
            .success-message {
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                border: 1px solid #c3e6cb;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="header">
                <div class="logo">Esthetix Dental</div>
                <div class="subtitle">Your Smile, Our Priority</div>
            </div>
            
            <div class="content">
                <h2>Message Received</h2>
                <p>Dear ' . htmlspecialchars($data['fullname']) . ',</p>
                
                <div class="success-message">
                    <strong>Thank you for contacting Esthetix Dental!</strong><br>
                    We have received your message and will get back to you within 24 hours.
                </div>
                
                <p>Here is a summary of your message:</p>
                
                <div class="contact-details">
                    <h3>Your Contact Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">' . htmlspecialchars($data['fullname']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">' . htmlspecialchars($data['email']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">' . htmlspecialchars($data['phone']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Location:</span>
                        <span class="detail-value">' . htmlspecialchars($data['location']) . '</span>
                    </div>
                </div>
                
                <div class="message-content">
                    <h3>Your Message</h3>
                    <p>' . nl2br(htmlspecialchars($data['message'])) . '</p>
                </div>
                
                <div class="contact-info">
                    <h3>Need Immediate Assistance?</h3>
                    <p>If you have urgent dental concerns, please call us directly:</p>
                    <p><strong>Secunderabad:</strong> 9581006663</p>
                    <p><strong>Jubilee Hills:</strong> 8341497999</p>
                    <p><strong>Email:</strong> info@esthetixdental.in</p>
                </div>
                
                <p>We appreciate your interest in Esthetix Dental and look forward to helping you with your dental needs!</p>
                <p>Best regards,<br>Esthetix Dental Team</p>
            </div>
            
            <div class="footer">
                <p>This email was sent from the Esthetix Dental website contact form.</p>
                <p>&copy; ' . date('Y') . ' Esthetix Dental. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}
?>

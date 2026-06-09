<?php
function getAppointmentEmailTemplate($data) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Appointment Booking - Esthetix Dental</title>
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
            .appointment-details {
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
                width: 40%;
            }
            .detail-value {
                color: #555;
                width: 60%;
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
                <h2>New Appointment Booking</h2>
                <p>Dear Team,</p>
                <p>A new appointment has been booked through our website. Please find the details below:</p>
                
                <div class="appointment-details">
                    <h3>Patient Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">' . htmlspecialchars($data['name']) . '</span>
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
                        <span class="detail-label">Location:</span>
                        <span class="detail-value">' . htmlspecialchars($data['location']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Medical Record No.:</span>
                        <span class="detail-value">' . htmlspecialchars($data['record']) . '</span>
                    </div>
                </div>
                
                <div class="appointment-details">
                    <h3>Appointment Details</h3>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Date:</span>
                        <span class="detail-value">' . htmlspecialchars($data['date']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Time:</span>
                        <span class="detail-value">' . htmlspecialchars($data['time']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Location:</span>
                        <span class="detail-value">' . htmlspecialchars($data['preferred_location']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Reason for Visit:</span>
                        <span class="detail-value">' . htmlspecialchars($data['reason']) . '</span>
                    </div>
                </div>
                
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p><strong>Secunderabad:</strong> 9581006663</p>
                    <p><strong>Jubilee Hills:</strong> 8341497999</p>
                    <p><strong>Email:</strong> info@esthetixdental.in</p>
                </div>
                
                <p>Please contact the patient to confirm the appointment and provide any additional information they may need.</p>
                <p>Best regards,<br>Esthetix Dental Team</p>
            </div>
            
            <div class="footer">
                <p>This email was sent from the Esthetix Dental website appointment booking system.</p>
                <p>&copy; ' . date('Y') . ' Esthetix Dental. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

function getAppointmentConfirmationTemplate($data) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Appointment Confirmation - Esthetix Dental</title>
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
            .appointment-details {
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
                width: 40%;
            }
            .detail-value {
                color: #555;
                width: 60%;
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
                <h2>Appointment Request Received</h2>
                <p>Dear ' . htmlspecialchars($data['name']) . ',</p>
                
                <div class="success-message">
                    <strong>Thank you for choosing Esthetix Dental!</strong><br>
                    We have received your appointment request and will contact you shortly to confirm your appointment.
                </div>
                
                <p>Here are the details of your appointment request:</p>
                
                <div class="appointment-details">
                    <h3>Your Appointment Details</h3>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">' . htmlspecialchars($data['name']) . '</span>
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
                        <span class="detail-label">Preferred Date:</span>
                        <span class="detail-value">' . htmlspecialchars($data['date']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Time:</span>
                        <span class="detail-value">' . htmlspecialchars($data['time']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Preferred Location:</span>
                        <span class="detail-value">' . htmlspecialchars($data['preferred_location']) . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Reason for Visit:</span>
                        <span class="detail-value">' . htmlspecialchars($data['reason']) . '</span>
                    </div>
                </div>
                
                <div class="contact-info">
                    <h3>Need to Make Changes?</h3>
                    <p>If you need to reschedule or have any questions, please contact us:</p>
                    <p><strong>Secunderabad:</strong> 9581006663</p>
                    <p><strong>Jubilee Hills:</strong> 8341497999</p>
                    <p><strong>Email:</strong> info@esthetixdental.in</p>
                </div>
                
                <p>We look forward to seeing you soon and providing you with exceptional dental care!</p>
                <p>Best regards,<br>Esthetix Dental Team</p>
            </div>
            
            <div class="footer">
                <p>This email was sent from the Esthetix Dental website appointment booking system.</p>
                <p>&copy; ' . date('Y') . ' Esthetix Dental. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}
?>

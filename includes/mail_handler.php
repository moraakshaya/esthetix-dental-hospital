<?php
require_once 'email_templates/appointment_template.php';
require_once 'email_templates/contact_template.php';

class MailHandler {
    private $admin_email = 'esthetixdentalclinic@gmail.com';
    private $from_email = 'noreply@esthetixdental.in';
    private $from_name = 'Esthetix Dental';
    
    public function __construct() {
        // You can configure SMTP settings here if needed
        // For now, using PHP's built-in mail() function
    }
    
    /**
     * Send appointment booking email to admin and confirmation to patient
     */
    public function sendAppointmentEmails($data) {
        $results = [];
        
        // Send email to admin
        $admin_result = $this->sendEmail(
            $this->admin_email,
            'New Appointment Booking - ' . $data['name'],
            getAppointmentEmailTemplate($data),
            'New appointment booking from website'
        );
        $results['admin'] = $admin_result;
        
        // Send confirmation email to patient
        $patient_result = $this->sendEmail(
            $data['email'],
            'Appointment Request Received - Esthetix Dental',
            getAppointmentConfirmationTemplate($data),
            'Appointment confirmation'
        );
        $results['patient'] = $patient_result;
        
        return $results;
    }
    
    /**
     * Send contact form email to admin and confirmation to user
     */
    public function sendContactEmails($data) {
        $results = [];
        
        // Send email to admin
        $admin_result = $this->sendEmail(
            $this->admin_email,
            'New Contact Form Submission - ' . $data['fullname'],
            getContactEmailTemplate($data),
            'New contact form submission from website'
        );
        $results['admin'] = $admin_result;
        
        // Send confirmation email to user
        $user_result = $this->sendEmail(
            $data['email'],
            'Message Received - Esthetix Dental',
            getContactConfirmationTemplate($data),
            'Contact form confirmation'
        );
        $results['user'] = $user_result;
        
        return $results;
    }
    
    /**
     * Send email using PHP's mail() function
     */
    private function sendEmail($to, $subject, $html_body, $text_body = '') {
        try {
            // Set headers
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                'From: ' . $this->from_name . ' <' . $this->from_email . '>',
                'Reply-To: ' . $this->from_email,
                'X-Mailer: PHP/' . phpversion()
            ];
            
            $headers_string = implode("\r\n", $headers);
            
            // Send email
            $result = mail($to, $subject, $html_body, $headers_string);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Email sent successfully to ' . $to
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to send email to ' . $to
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error sending email: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Validate email address
     */
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Sanitize input data
     */
    public function sanitizeInput($data) {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = trim(strip_tags($value));
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
    }
    
    /**
     * Validate required fields
     */
    public function validateRequiredFields($data, $required_fields) {
        $errors = [];
        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            }
        }
        return $errors;
    }
}
?>

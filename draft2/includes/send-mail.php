<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // Ensure PHPMailer is installed via composer

function sendTixEmail($toEmail, $toName, $subject, $htmlContent) {
    $mail = new PHPMailer(true);

    try {
        // Server settings (Use Mailtrap for testing or Gmail/SendGrid for production)
        $mail->isSMTP();
        // Use these exact values from your Mailtrap image:
        $mail->Host       = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Port       = 2525; // You can also use 587
        $mail->Username   = '62d6f0c7ebc7ed'; 
        $mail->Password   = 'f99ecb1c0f7428'; // I can see the end of it in your pic!

        // Recipients
        $mail->setFrom('noreply@tixcentral.com', 'TixCentral');
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlContent;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}


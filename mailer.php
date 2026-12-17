
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

function sendBookingEmail($recipientEmail, $subject, $message)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = '207roomtest@gmail.com';
        $mail->Password   = 'ocpe thow eawr ylvu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom(
            '207roomtest@gmail.com',
            '207 Room Reservation'
        );

        $mail->addAddress($recipientEmail);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();

        error_log("207 ROOM: Email sent to " . $recipientEmail);

        return true;

    } catch (Exception $e) {

        error_log(
            "207 ROOM Mail Error: " . $mail->ErrorInfo
        );

        return false;
    }
}

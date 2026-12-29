<?php
require __DIR__ . '/vendor/autoload.php';
$mc = __DIR__ . '/mail_config.php';
if (is_file($mc)) {
    require $mc;
} else {
    if (!defined('MAIL_USERNAME')) define('MAIL_USERNAME', 'readershub@gmail.com');
    if (!defined('MAIL_PASSWORD')) define('MAIL_PASSWORD', 'YOUR_GMAIL_APP_PASSWORD');
    if (!defined('MAIL_FROM')) define('MAIL_FROM', 'readershub@gmail.com');
    if (!defined('MAIL_FROM_NAME')) define('MAIL_FROM_NAME', 'READERS-HUB');
    if (!defined('SITE_URL')) define('SITE_URL', 'http://localhost/' . basename(__DIR__) . '/');
}
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_mail($to, $subject, $htmlBody, $altBody = '') {
    // If not configured, do not attempt; log and return.
    if (MAIL_PASSWORD === 'YOUR_GMAIL_APP_PASSWORD' || empty(MAIL_PASSWORD)) {
        error_log('send_mail skipped: MAIL_PASSWORD not configured.');
        return 'not_configured';
    }
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('send_mail error: ' . $mail->ErrorInfo);
        return $mail->ErrorInfo;
    }
}

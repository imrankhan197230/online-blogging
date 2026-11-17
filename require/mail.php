<?php
/*
 * One place for sending e-mail (PHPMailer + SMTP). Credentials come from
 * require/config.php / config.local.php / environment variables - never from source code.
 */

/**
 * Send an HTML e-mail. Returns true on success, false otherwise ($error explains why).
 * Anything user-supplied that goes into $html must already be escaped with e().
 */
function send_mail($to, $subject, $html, &$error = null)
{
    global $app_config;
    $error = null;

    $smtp = $app_config['smtp'];
    if ($smtp['username'] === '' || $smtp['password'] === '') {
        $error = 'Mail is not configured (see require/config.local.sample.php)';
        return false;
    }

    require_once __DIR__ . '/../bootstrap/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/../bootstrap/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../bootstrap/PHPMailer/src/SMTP.php';

    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $smtp['host'];
        $mail->Port       = $smtp['port'];
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp['username'];
        $mail->Password   = $smtp['password'];
        $mail->setFrom($smtp['username'], $smtp['from_name']);
        $mail->addReplyTo($smtp['username'], $smtp['from_name']);
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->msgHTML($html);
        $mail->send();
        return true;
    } catch (Exception $ex) {
        $error = 'Mail could not be sent';
        return false;
    } catch (\Throwable $ex) {
        $error = 'Mail could not be sent';
        return false;
    }
}

<?php
declare(strict_types=1);
namespace NaijaSolarShop\Services;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

final class NewsletterMailer
{
    public function sendConfirmation(string $recipient, string $url, string $unsubscribeUrl): void
    {
        foreach (['SMTP_HOST', 'SMTP_USERNAME', 'SMTP_PASSWORD', 'MAIL_FROM_ADDRESS'] as $name) {
            if (trim((string) getenv($name)) === '')
                throw new RuntimeException('Newsletter email delivery is not configured. Set SMTP_HOST, SMTP_USERNAME, SMTP_PASSWORD, and MAIL_FROM_ADDRESS.');
        }
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string) getenv('SMTP_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = (string) getenv('SMTP_USERNAME');
        $mail->Password = (string) getenv('SMTP_PASSWORD');
        $mail->Port = (int) (getenv('SMTP_PORT') ?: 587);
        $mail->SMTPSecure = $mail->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->SMTPDebug = 0;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom((string) getenv('MAIL_FROM_ADDRESS'), (string) (getenv('MAIL_FROM_NAME') ?: 'NaijaSolarShop'));
        $mail->addAddress($recipient);
        $mail->isHTML(true);
        $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $mail->Subject = 'Confirm your NaijaSolarShop newsletter subscription';
        $safeUnsubscribe = htmlspecialchars($unsubscribeUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $mail->Body = '<p>Please confirm that you want to receive practical solar tips, product updates and expert insights from NaijaSolarShop.</p><p><a href="' . $safeUrl . '">Confirm my subscription</a></p><p>This link expires in 24 hours. If you did not request this, you can ignore this email.</p><p>After subscribing, you can <a href="' . $safeUnsubscribe . '">unsubscribe at any time</a>.</p>';
        $mail->AltBody = "Confirm your NaijaSolarShop newsletter subscription: {$url}\nThis link expires in 24 hours. Unsubscribe: {$unsubscribeUrl}";
        $mail->send();
    }
}

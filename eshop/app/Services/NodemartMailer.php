<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class NodemartMailer
{
    /**
     * Send one HTML email. Uses Laravel mail config (SMTP from .env).
     *
     * @param  array<int, string>  $ccEmails  optional extra recipients
     *
     * @throws PHPMailerException
     */
    public function sendHtml(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $htmlBody,
        array $ccEmails = []
    ): void {
        $mail = new PHPMailer(true);
        $config = config('mail.mailers.smtp');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name', config('app.name'));

        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->isSMTP();
        $mail->Host = (string) ($config['host'] ?? 'localhost');
        $mail->Port = (int) ($config['port'] ?? 587);
        $mail->SMTPAuth = ! empty($config['username']);
        if ($mail->SMTPAuth) {
            $mail->Username = (string) $config['username'];
            $mail->Password = (string) ($config['password'] ?? '');
        }

        $encryption = strtolower((string) ($config['encryption'] ?? ''));
        if (in_array($encryption, ['tls', 'ssl', 'smtps'], true)) {
            $mail->SMTPSecure = $encryption === 'ssl' || $encryption === 'smtps'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPAutoTLS = false;
        }

        $mail->setFrom((string) $fromAddress, (string) $fromName);
        $mail->addAddress($toEmail, $toName ?? '');
        foreach ($ccEmails as $cc) {
            $cc = trim((string) $cc);
            if ($cc !== '') {
                $mail->addCC($cc);
            }
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody)));

        $mail->send();
    }

    /**
     * Send the same HTML message to multiple distinct addresses (BCC-style isolation).
     *
     * @param  iterable<string>  $emails
     */
    public function sendHtmlToEach(iterable $emails, string $subject, string $htmlBody): void
    {
        foreach ($emails as $email) {
            $email = trim((string) $email);
            if ($email === '') {
                continue;
            }
            try {
                $this->sendHtml($email, null, $subject, $htmlBody);
            } catch (PHPMailerException $e) {
                Log::warning('NodemartMailer: failed to send to '.$email.' — '.$e->getMessage());
            }
        }
    }

    /**
     * Wrap inner HTML with the standard Nodemart layout.
     */
    public function renderLayout(string $title, string $innerHtml): string
    {
        return view('mails.layout', [
            'title' => $title,
            'slot' => $innerHtml,
        ])->render();
    }
}

<?php
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';

function kirimOtp(mysqli $conn, int $id, string $email): bool
{
    $otp  = (string) random_int(100000, 999999);
    $hash = password_hash($otp, PASSWORD_DEFAULT);

    $stmt = $conn->prepare('UPDATE users SET otp_hash = ?, otp_percobaan = 0,
        otp_expired = NOW() + INTERVAL 10 MINUTE WHERE id_user = ?');
    $stmt->bind_param('si', $hash, $id);
    $stmt->execute();

    $config = require __DIR__ . '/../config/email.php';
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['user'];
        $mail->Password   = $config['pass'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom($config['user'], 'HotelKu');
        $mail->addAddress($email);
        $mail->Subject = 'Kode Verifikasi HotelKu';
        $mail->Body    = "Kode OTP kamu: $otp (berlaku 10 menit)";
        return $mail->send();
    } catch (Exception $e) {
        error_log($mail->ErrorInfo);
        return false;
    }
}
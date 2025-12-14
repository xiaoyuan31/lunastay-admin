<?php
require 'vendor/autoload.php';
use Libs\Database\MySQL;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = $_POST['email'] ?? '';

if (!$email) {
    die("Email required");
}

// 1. Check if email exists
$stmt = $db->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    die("Email not found");
}

// 2. Create token
$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

// 3. Save token
$stmt = $db->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
$stmt->execute([$token, $expires, $email]);

// 4. Create reset link
$resetLink = "https://yourdomain.com/reset.php?token=" . $token;

// ---------------- SEND EMAIL ---------------- //
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'yourgmail@gmail.com';
    $mail->Password = 'your_app_password';  
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'LunaStay Support');
    $mail->addAddress($email);

    $mail->Subject = "Password Reset Request";
    $mail->isHTML(true);
    $mail->Body = "
        <p>Hello,</p>
        <p>Click the link below to reset your password:</p>
        <a href='$resetLink'>$resetLink</a>
        <p>This link expires in 1 hour.</p>
    ";

    $mail->send();
    echo "Reset link sent!";
} catch (Exception $e) {
    echo "Email failed: {$mail->ErrorInfo}";
}
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Credenciales fuera del código (config.php no se sube a GitHub)
$config = require __DIR__ . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // htmlspecialchars evita que alguien inyecte HTML en el correo
    $name    = htmlspecialchars($_POST['name'] ?? '');
    $phone   = htmlspecialchars($_POST['phone'] ?? '');
    $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = nl2br(htmlspecialchars($_POST['message'] ?? ''));

    if (!$email) {
        echo 'El correo ingresado no es válido.';
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_user'];
        $mail->Password = $config['smtp_pass'];
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom($config['smtp_user'], 'Ruta Comercial Santa Barbara');
        $mail->addReplyTo($email, $name);
        $mail->addAddress(''to_email'');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '<h1>Formulario de contacto</h1>
                       <p><strong>Nombre:</strong> ' . $name . '</p>
                       <p><strong>Número de teléfono:</strong> ' . $phone . '</p>
                       <p><strong>Email:</strong> ' . $email . '</p>
                       <p><strong>Asunto:</strong> ' . $subject . '</p>
                       <p><strong>Mensaje:</strong> ' . $message . '</p>';

        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($_FILES['attachment']['tmp_name'], $_FILES['attachment']['name']);
        }

        $mail->send();
        header("Location: success.html");
        exit;
    } catch (Exception $e) {
        // No mostramos detalles internos al visitante
        error_log('Mail error: ' . $mail->ErrorInfo);
        echo 'El mensaje no pudo ser enviado. Intente de nuevo más tarde.';
    }
}
?>

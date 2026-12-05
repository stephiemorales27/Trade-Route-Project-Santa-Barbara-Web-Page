<?php
// Los errores no se muestran en pantalla (solo se guardan en el registro del servidor)
ini_set('display_errors', 0);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Credenciales y correos privados (archivo fuera de GitHub)
$config = require __DIR__ . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = nl2br(htmlspecialchars($_POST['message'] ?? ''));

    if (!$email) {
        echo 'El correo ingresado no es válido.';
        exit;
    }

    // Crear una instancia de PHPMailer
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_user'];           //credenciales de donde se envian los correos
        $mail->Password = $config['smtp_pass'];
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom($config['smtp_user'], 'Ruta Comercial Santa Barbara');      //send from
        $mail->addReplyTo($email, $name);
        $mail->addAddress($config['to_email']);     //correo destino

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '<h1>Formulario de contacto</h1>
                       <p><strong>Nombre:</strong> ' . $name . '</p>
                       <p><strong>Número de teléfono:</strong> ' . $phone . '</p>
                       <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
                       <p><strong>Asunto:</strong> ' . $subject . '</p>
                       <p><strong>Mensaje:</strong> ' . $message . '</p>';

        // Agregar imagen adjunta si se seleccionó un archivo (solo imágenes, máximo 2 MB)
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed) && $_FILES['attachment']['size'] <= 2 * 1024 * 1024) {
                $mail->addAttachment($_FILES['attachment']['tmp_name'], basename($_FILES['attachment']['name']));
            }
        }

        $mail->send();
        header("Location: success.html");
        exit;
    } catch (Exception $e) {
        error_log('Error de correo: ' . $mail->ErrorInfo);
        echo 'El mensaje no pudo ser enviado. Intente de nuevo más tarde.';
    }
}
?>

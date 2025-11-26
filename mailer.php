<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

function enviarCorreo($destino, $asunto, $mensajeHTML) {
    $mail = new PHPMailer(true);

    try {
        // Depuración SMTP para ver errores
        $mail->SMTPDebug = 0; // 0 = nada, 2 = cliente y servidor
        $mail->Debugoutput = 'html';

        // Configuración SMTP para Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rinan3011611@gmail.com';        // Tu correo Gmail
        $mail->Password   = 'zwgrzudoyahfekfn';      // Contraseña de App (16 caracteres)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Solución SSL para localhost (XAMPP)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Remitente
        $mail->setFrom('rinan3011611@gmail.com', 'Rotechnax10');

        // Destinatario
        $mail->addAddress($destino);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $mensajeHTML;

        // Enviar correo
        if ($mail->send()) {
            
            return true;
        } else {
            echo "❌ Error al enviar correo: " . $mail->ErrorInfo;
            return false;
        }

    } catch (Exception $e) {
        echo "💥 Excepción capturada: " . $e->getMessage();
        return false;
    }
}

// Ejemplo de uso
enviarCorreo('destino@example.com', 'Prueba PHPMailer', '<b>Hola mundo</b>');
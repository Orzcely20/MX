<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// -------------------------
// CONFIGURACIÓN DE LA BD
// -------------------------
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "construcciones_mx";

// Conectar a la base de datos
$conexion = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// -------------------------
// VALIDACIÓN DE ENVÍO
// -------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Capturar y limpiar los datos
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $mensaje  = trim($_POST['mensaje'] ?? '');
    $asunto   = "Nuevo mensaje desde el sitio web";

    // Validaciones básicas
    if (empty($nombre) || empty($correo) || empty($mensaje)) {
        die("Por favor completa todos los campos obligatorios.");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("Correo inválido. Por favor ingresa un correo válido.");
    }

    $fecha_envio = date("Y-m-d H:i:s");

    // -------------------------
    // INSERTAR EN BASE DE DATOS
    // -------------------------
    $stmt = $conexion->prepare("INSERT INTO contactos (nombre, correo, telefono, mensaje, fecha_envio) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $correo, $telefono, $mensaje, $fecha_envio);

    $guardado = $stmt->execute();
    $stmt->close();
    $conexion->close();

    // -------------------------
    // ENVIAR CORREO (PHPMailer)
    // -------------------------
    if ($guardado) {
        $mail = new PHPMailer(true);

        try {
            // Configuración SMTP (Gmail)
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cecyorozco420@gmail.com'; // ← tu correo de pruebas
            $mail->Password = 'fekklvshqbndbzsz';  // ← clave generada en Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Configuración del mensaje
            $mail->setFrom('cecyorozco420@gmail.com', 'Formulario Web');
            $mail->addAddress('cecyorozco420@gmail.com'); // ← DURANTE PRUEBAS: te llega a ti
            // CUANDO SUBAS EL SITIO CAMBIA ESTA LÍNEA POR:
            // $mail->addAddress('direccion@construccionesmixtas.com');

            $mail->Subject = $asunto;
            $mail->Body = <<<EOT
MENSAJE ENVIADO DEL SITIO WEB

Nombre: $nombre
Correo: $correo
Teléfono: $telefono

Mensaje:
$mensaje
EOT;

            $mail->send();

            header("Location: gracias.html");
            exit;

        } catch (Exception $e) {
            echo "Error al enviar el correo: " . $mail->ErrorInfo;
        }
    } else {
        echo "Error al guardar los datos. Intenta nuevamente.";
    }
} else {
    echo "Acceso no permitido.";
}
?>





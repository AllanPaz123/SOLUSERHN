<?php
// Verifica si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibe los datos del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $mensaje = $_POST['mensaje'];

    // Validar los campos (esto es solo un ejemplo básico de validación)
    if (empty($nombre) || empty($apellido) || empty($email) || empty($telefono) || empty($mensaje)) {
        echo "Por favor, rellena todos los campos del formulario.";
        exit;
    }

    // Asegúrate de validar correctamente el email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Por favor, ingresa un correo electrónico válido.";
        exit;
    }

    // Configura el correo
    $to = "pazjuanma614@gmail.com";  // Cambia esto por tu correo
    $subject = "Nuevo mensaje de contacto";
    $body = "
        <h2>Nuevo mensaje de contacto</h2>
        <p><strong>Nombre:</strong> $nombre $apellido</p>
        <p><strong>Correo Electrónico:</strong> $email</p>
        <p><strong>Teléfono:</strong> $telefono</p>
        <p><strong>Mensaje:</strong> $mensaje</p>
    ";

    // Cabeceras del correo
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: $email" . "\r\n";

    // Enviar el correo
    if (mail($to, $subject, $body, $headers)) {
        echo "Gracias por contactarnos, tu mensaje ha sido enviado.";
    } else {
        echo "Hubo un problema al enviar tu mensaje, por favor intenta nuevamente.";
    }

} else {
    echo "Por favor, completa el formulario correctamente.";
}
?>
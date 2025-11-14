<?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $message = $_POST["mensaje"];

    // Recipient email address
    $to = "pazjuanma614@gmail.com";

    // Subject
    $subject = "Formulario de Contacto - $name $apellido";

    // Message body
    $body = "Nombre: $name $apellido\n";
    $body .= "Correo Electronico: $email\n";
    $body .= "Numero Telefonico: $telefono\n";
    $body .= "Mensaje: $message";

    // Headers
    $headers = "From: $email\n";
    $headers .= "Reply-To: $email\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
      echo "Gracias por contactarnos, hemos recibido su mensaje, nos contactaremos contigo en breve";
    } else {
      echo "Error al enviar el mensaje";
    }
  }
?>
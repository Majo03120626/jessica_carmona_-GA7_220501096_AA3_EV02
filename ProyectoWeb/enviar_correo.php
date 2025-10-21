<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';

    if (empty($correo)) {
        $mensaje = "Por favor, ingresa un correo electrónico.";
    } else {
        // Conexión
        require_once "conexion.php";

        // Verificar que el usuario exista
        $stmt = $conexion->prepare("SELECT id FROM usuario WHERE correo_electronico = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            // Generar token único
            $token = bin2hex(random_bytes(16));

            // Guardar token en la base de datos
            $stmt_update = $conexion->prepare("UPDATE usuario SET token_recuperacion = ? WHERE correo_electronico = ?");
            $stmt_update->bind_param("ss", $token, $correo);
            $stmt_update->execute();
            $stmt_update->close();

            // --- ENVÍO DE CORREO CON API DE BREVO ---
            $apiKey = "TU_API_KEY_AQUI"; // clave real removida por seguridad
            $fromEmail = 'jeancaro0312@gmail.com';
            $fromName  = 'Dental Marmajo';
            $subject   = 'Recuperación de contraseña - Dental Marmajo';

            // Generar enlace seguro
            $enlace = "https://dentalmarmajo.infinityfreeapp.com/cambiar_contraseña.php?token=" . urlencode($token);

            $htmlContent = "
            <html>
            <head>
              <meta charset='UTF-8'>
              <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 10px 20px; background-color: #3384c2; color: #fff; text-decoration: none; border-radius: 5px; }
                .footer { margin-top: 20px; font-size: 0.9rem; color: #555; }
              </style>
            </head>
            <body>
              <div class='container'>
                <h2>Recuperación de contraseña</h2>
                <p>Has solicitado restablecer tu contraseña. Haz clic en el botón para continuar:</p>
                <p><a class='button' href='$enlace'>Cambiar contraseña</a></p>
                <p>Si no solicitaste este cambio, simplemente ignora este mensaje.</p>
                <br>
                <p>— Equipo Dental Marmajo</p>
                <div class='footer'>
                  <p>Este correo es automático, por favor no respondas.</p>
                </div>
              </div>
            </body>
            </html>
            ";

            $data = [
                'sender' => ['name' => $fromName, 'email' => $fromEmail],
                'to' => [['email' => $correo]],
                'subject' => $subject,
                'htmlContent' => $htmlContent
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "accept: application/json",
                "api-key: $apiKey",
                "content-type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                $mensaje = "❌ Error al enviar el correo: $err";
            } elseif ($httpcode >= 200 && $httpcode < 300) {
                $mensaje = "✅ Se envió un enlace de recuperación a tu correo electrónico.";
            } else {
                $mensaje = "❌ Error al enviar el correo. Código HTTP: $httpcode. Respuesta: $response";
            }

        } else {
            $mensaje = "❌ El correo no está registrado.";
        }

        $stmt->close();
        $conexion->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enviar Enlace de Recuperación - Dental Marmajo</title>
<link rel="stylesheet" href="https://dentalmarmajo.infinityfreeapp.com/css/estilos.css">
<style>
.form-card {
  background-color: white;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
  padding: 2rem;
  width: 90%;
  max-width: 400px;
  margin: 3rem auto;
  text-align: center;
}
.form-card h2 { color: #3384c2; margin-bottom: 1.5rem; }
.form-card input { width: 100%; padding: 0.75rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; }
.form-card button { background-color: #3384c2; color: white; border: none; padding: 0.75rem; border-radius: 6px; font-size: 1rem; cursor: pointer; width: 100%; }
.form-card button:hover { background-color: #2873a6; }
.form-card a { color: #3384c2; text-decoration: underline; }
.form-card a:hover { color: #2873a6; }
.mensaje { margin-bottom: 1rem; font-size: 0.95rem; color: #0d47a1; }
</style>
</head>
<body>
<div class="form-card">
<h2>Recuperar Contraseña</h2>

<?php if ($mensaje): ?>
    <p class="mensaje"><?= $mensaje ?></p>
    <p><a href="https://dentalmarmajo.infinityfreeapp.com/login.html">Volver al inicio de sesión</a></p>
<?php else: ?>
    <form method="POST">
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <button type="submit">Enviar enlace</button>
    </form>
    <p><a href="https://dentalmarmajo.infinityfreeapp.com/login.html">Volver al inicio de sesión</a></p>
<?php endif; ?>

</div>
</body>
</html>
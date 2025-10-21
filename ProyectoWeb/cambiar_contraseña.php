<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$token = $_GET['token'] ?? '';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $nueva = password_hash($_POST['nueva'], PASSWORD_DEFAULT);

   // Conexión
require_once "conexion.php";

    $stmt = $conexion->prepare("UPDATE usuario SET contrasena = ?, token_recuperacion = NULL WHERE token_recuperacion = ?");
    $stmt->bind_param("ss", $nueva, $token);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $mensaje = "✅ Contraseña actualizada correctamente. Ahora puedes <a href='https://dentalmarmajo.infinityfreeapp.com/login.html'>iniciar sesión</a>.";
    } else {
        $mensaje = "❌ Token inválido o ya usado.";
    }

    $stmt->close();
    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cambiar Contraseña - Dental Marmajo</title>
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

    .form-card h2 {
      color: #3384c2;
      margin-bottom: 1.5rem;
    }

    .form-card input {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    .form-card button {
      background-color: #3384c2;
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      width: 100%;
    }

    .form-card button:hover {
      background-color: #2873a6;
    }

    .form-card a {
      color: #3384c2;
      text-decoration: underline;
    }

    .form-card a:hover {
      color: #2873a6;
    }

    .mensaje {
      margin-bottom: 1rem;
      font-size: 0.95rem;
      color: #0d47a1;
    }
  </style>
</head>
<body>

  <div class="form-card">
    <h2>Cambiar Contraseña</h2>

    <?php if ($mensaje): ?>
        <p class="mensaje"><?= $mensaje ?></p>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="password" name="nueva" placeholder="Nueva contraseña" required>
            <button type="submit">Actualizar contraseña</button>
        </form>
        <p><a href='https://dentalmarmajo.infinityfreeapp.com/login.html'>Volver al inicio de sesión</a></p>
    <?php endif; ?>

  </div>

</body>
</html>
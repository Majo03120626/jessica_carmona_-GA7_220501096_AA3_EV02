<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar Contraseña - Dental Marmajo</title>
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
  </style>
</head>
<body>
  <div class="form-card">
    <h2>Recuperar Contraseña</h2>
    <p>Ingresa tu correo electrónico para recibir un enlace de recuperación.</p>
    <form action="https://dentalmarmajo.infinityfreeapp.com/enviar_correo.php" method="POST">
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <button type="submit">Enviar enlace</button>
    </form>
    <p><a href="https://dentalmarmajo.infinityfreeapp.com/login.html">Volver al inicio de sesión</a></p>
  </div>
</body>
</html>
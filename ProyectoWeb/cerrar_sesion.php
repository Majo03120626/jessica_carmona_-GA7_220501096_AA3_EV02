<?php
session_start();
session_unset(); 
unset($_SESSION['carrito']);
session_destroy(); 
?>
<script>
    localStorage.removeItem('carrito');
    window.location.href = "https://dentalmarmajo.infinityfreeapp.com/index.html";
</script>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=https://dentalmarmajo.infinityfreeapp.com/index.html"> <!-- Redirige en 3 segundos -->
    <title>Sesión cerrada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
            background-color: #f0f4f8;
            color: #0d47a1;
        }
        .mensaje {
            background: white;
            display: inline-block;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="mensaje">
        <h2>Has cerrado sesión</h2>
        <p>Gracias por visitarnos. Serás redirigido en unos segundos...</p>
    </div>
</body>
</html>
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtener datos con validación
    $correo = $_POST['correo_electronico'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($correo) || empty($contrasena)) {
        die("Por favor, complete todos los campos.");
    }

  // Conexión
require_once "conexion.php";

    // Buscar usuario con id
    $stmt = $conexion->prepare("SELECT id, nombre_completo, contrasena FROM usuario WHERE correo_electronico = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($usuario_id, $nombre_completo, $hash);
        $stmt->fetch();

        if (password_verify($contrasena, $hash)) {
            $_SESSION['usuario_id'] = $usuario_id;
            $_SESSION['nombre_completo'] = $nombre_completo;
           $_SESSION['carrito'] = []; // Vaciar carrito al iniciar sesión
           
            header("Location: https://dentalmarmajo.infinityfreeapp.com/catalogo.php");
            exit;
        } else {
            echo "Contrasena incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }

    $stmt->close();
    $conexion->close();
} else {
    echo "Acceso no autorizado.";
}
?>
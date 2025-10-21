<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== NULL) {
        echo "<pre style='color:red;'>";
        print_r($error);
        echo "</pre>";
    }
});

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['nombre_completo'], $_POST['correo_electronico'], $_POST['contrasena'])) {

        require_once "conexion.php";

        $nombre = trim($_POST['nombre_completo']);
        $correo = trim($_POST['correo_electronico']);
        $contrasena = trim($_POST['contrasena']);

        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            die("Por favor, complete todos los campos.");
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            die("Correo electrónico inválido.");
        }

        // Encriptar la contraseña
        $contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

        // Asegúrate del nombre correcto de la tabla
        $stmt = $conexion->prepare("INSERT INTO usuario (correo_electronico, nombre_completo, contrasena) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $correo, $nombre, $contrasena);

        try {
            $stmt->execute();
            echo "<script>
                alert('✅ Registro exitoso. Ahora puede iniciar sesión.');
                window.location.href = 'https://dentalmarmajo.infinityfreeapp.com/login.html';
            </script>";
        } catch (Exception $e) {
            echo "<script>
                alert('❌ Error al registrar el usuario. Intenta de nuevo.');
                window.history.back();
            </script>";
        }

        $stmt->close();
        $conexion->close();
    } else {
        echo "Faltan datos del formulario.";
    }
} else {
    echo "Acceso no autorizado.";
}
?>
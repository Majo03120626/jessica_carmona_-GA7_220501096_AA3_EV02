<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['nombre_completo'])) {
    header("Location: https://dentalmarmajo.infinityfreeapp.com/login.html");
    exit;
}
$nombreUsuario = $_SESSION['nombre_completo'];

// Conexión
require_once "conexion.php";

// Obtener categorías
$sql = "SELECT * FROM categoria ORDER BY id";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo Dental Marmajo</title>
  <link rel="stylesheet" href="https://dentalmarmajo.infinityfreeapp.com/css/estilos.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-color: #f0f4f8;
    }

    header {
      background-color: #0077b6;
      color: white;
      padding: 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo-box {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo-box img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background-color: white;
      padding: 3px;
    }

    h1 {
      font-size: 1.8rem;
      margin: 0;
    }

    .acciones {
      display: flex;
      gap: 1rem;
    }

    .acciones a {
      background-color: #00b4d8;
      color: white;
      padding: 8px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: 0.3s;
    }

    .acciones a:hover {
      background-color: #023e8a;
    }

    .bienvenida {
      text-align: center;
      margin-top: 2rem;
      font-size: 1.2rem;
      color: #023e8a;
    }

    .categorias {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1.5rem;
      margin: 2rem;
    }

    .categoria {
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 12px;
      padding: 1rem 2rem;
      text-align: center;
      font-weight: bold;
      color: #0077b6;
      text-decoration: none;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s, background-color 0.3s;
    }

    .categoria:hover {
      transform: translateY(-5px);
      background-color: #caf0f8;
    }

    footer {
      text-align: center;
      padding: 1rem;
      background-color: #0077b6;
      color: white;
      margin-top: 3rem;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo-box">
      <img src="https://dentalmarmajo.infinityfreeapp.com/logomarmajo.png" alt="Logo Dental Marmajo">
      <h1>Catálogo Dental Marmajo</h1>
    </div>

    <div class="acciones">
      <a href="https://dentalmarmajo.infinityfreeapp.com/cerrar_sesion.php" class="boton-cerrar">Cerrar sesión</a>
      <a href="https://dentalmarmajo.infinityfreeapp.com/ayuda.php">Ayuda en Línea</a>
       <a href="#" onclick="mostrarModalCarrito()">🛒 Carrito de compras</a>
    </div>
  </header>

  <p class="bienvenida">Bienvenido <?= htmlspecialchars($nombreUsuario) ?>, Selecciona una categoría:</p>

  <section class="categorias">
    <?php if ($resultado->num_rows > 0): ?>
      <?php while ($categoria = $resultado->fetch_assoc()): ?>
        <a href="https://dentalmarmajo.infinityfreeapp.com/productos.php?id_categoria=<?= $categoria['id'] ?>" class="categoria">
          <?= htmlspecialchars($categoria['nombre']) ?>
        </a>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No hay categorías disponibles.</p>
    <?php endif; ?>
</section>
<!-- Modal Carrito -->
<div id="modalCarrito" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
  <div style="background:white; padding:20px; border-radius:10px; width:400px; max-height:80%; overflow:auto;">
    <h2>🛒 Carrito de Compras</h2>
    <ul id="lista-carrito"></ul>
    <p><strong>Total:</strong> $<span id="total">0</span></p>

    <!-- Formulario de pago -->
    <form method="POST" action="https://dentalmarmajo.infinityfreeapp.com/procesar_pago.php" onsubmit="return enviarCarrito()">
      <label for="metodo_pago">Método de pago:</label>
      <select name="metodo_pago" id="metodo_pago" required>
        <option value="">Seleccione...</option>
        <option value="Tarjeta">Tarjeta</option>
        <option value="Transferencia">Transferencia</option>
        <option value="Efectivo">Efectivo</option>
      </select>
      <input type="hidden" name="carrito_json" id="carrito_json">
      <button type="submit">Proceder al Pago</button>
      <button type="button" onclick="cerrarModalCarrito()">Cerrar</button>
    </form>
  </div>
</div>

<script>
// Mostrar carrito en el modal
function mostrarModalCarrito() {
    mostrarCarrito();
    document.getElementById('modalCarrito').style.display = 'flex';
}

function cerrarModalCarrito() {
    document.getElementById('modalCarrito').style.display = 'none';
}

function mostrarCarrito() {
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    let lista = document.getElementById('lista-carrito');
    let total = 0;
    lista.innerHTML = '';

    carrito.forEach(item => {
        lista.innerHTML += `<li>${item.nombre} - $${item.precio}</li>`;
        total += item.precio;
    });

    document.getElementById('total').innerText = total;
}

function enviarCarrito() {
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    if (carrito.length === 0) {
        alert("El carrito está vacío");
        return false;
    }
    document.getElementById('carrito_json').value = JSON.stringify(carrito);
    return true;
}
</script>

</body>
</html>
  
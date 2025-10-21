<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['nombre_completo'])) {
    header("Location: https://dentalmarmajo.infinityfreeapp.com/login.php");
    exit;
}
$nombreUsuario = $_SESSION['nombre_completo'];

// Conexión
require_once "conexion.php";

// Obtener productos según categoría
if (isset($_GET['id_categoria'])) {
    $id_categoria = intval($_GET['id_categoria']);
    $sql = "SELECT * FROM producto WHERE categoria_id = $id_categoria";
    $resultado = $conexion->query($sql);
} else {
    echo "Categoría no especificada.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos por Categoría</title>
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

    .productos {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 1.5rem;
      padding: 2rem;
    }

    .producto {
      background: white;
      border-radius: 10px;
      padding: 1rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s;
    }

    .producto:hover {
      transform: translateY(-5px);
    }

    .producto img {
      max-width: 100%;
      border-radius: 8px;
    }

    .producto button {
      background-color: #0077b6;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 8px;
      transition: background-color 0.3s;
    }

    .producto button:hover {
      background-color: #023e8a;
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
        <a href="https://dentalmarmajo.infinityfreeapp.com/catalogo.php">← Categorías</a>
        <a href="https://dentalmarmajo.infinityfreeapp.com/ayuda.php">Ayuda en Línea</a>
        <a href="https://dentalmarmajo.infinityfreeapp.com/cerrar_sesion.php">Cerrar sesión</a>
        <a href="#" onclick="mostrarModalCarrito()">🛒 Carrito de compras</a>
    </div>
</header>

<section class="productos">
    <?php if ($resultado->num_rows > 0): ?>
      <?php while ($producto = $resultado->fetch_assoc()): ?>
        <div class="producto">
          <img src="https://dentalmarmajo.infinityfreeapp.com/imagenes/<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
          <h2><?= htmlspecialchars($producto['nombre']) ?></h2>
          <p><?= htmlspecialchars($producto['descripcion']) ?></p>
          <p><strong>$<?= htmlspecialchars($producto['precio']) ?></strong></p>
          <button onclick="agregarAlCarrito(
    <?= $producto['id'] ?>, 
    '<?= addslashes($producto['nombre']) ?>', 
    <?= str_replace('.', '', $producto['precio']) ?>
)">Agregar al carrito</button>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;">No hay productos en esta categoría.</p>
    <?php endif; ?>
</section>

<!-- Modal Carrito -->
<div id="modalCarrito" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
  <div style="background:white; padding:30px; border-radius:10px; width:80%; max-width:900px; max-height:90%; overflow:auto; font-size:1.2rem;">
    <h2>🛒 Carrito de Compras</h2>
    <ul id="lista-carrito"></ul>
    <p><strong>Total:</strong> $<span id="total">0</span></p>

    <form method="POST" action="procesar_pago.php" onsubmit="return enviarCarrito()">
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
function agregarAlCarrito(id, nombre, precio) {
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    let productoExistente = carrito.find(p => p.id === id);
    if (productoExistente) {
        productoExistente.cantidad += 1;
    } else {
        carrito.push({ id, nombre, precio: Number(precio), cantidad: 1 });
    }
    localStorage.setItem('carrito', JSON.stringify(carrito));
    alert(nombre + " se agregó al carrito");
}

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
        let subtotal = item.precio * item.cantidad; 
        let li = document.createElement('li');
        li.textContent = `${item.nombre} (x${item.cantidad}) - $${subtotal.toLocaleString('es-CO', { style: 'decimal', minimumFractionDigits: 0 })}`;
        lista.appendChild(li);
        total += subtotal;
    });

    document.getElementById('total').textContent = total.toLocaleString('es-CO', { style: 'decimal', minimumFractionDigits: 0 });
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
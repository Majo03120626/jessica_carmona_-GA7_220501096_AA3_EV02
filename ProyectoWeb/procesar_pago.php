<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    die("Acceso no autorizado. Por favor, inicie sesión.");
}

$usuario_id = $_SESSION['usuario_id'];
$metodo_pago = $_POST['metodo_pago'] ?? '';
$carrito_json = $_POST['carrito_json'] ?? '';

// Validación de datos
if (!$metodo_pago || !$carrito_json) {
    die("Datos incompletos. Seleccione un método de pago y asegúrese de que el carrito no esté vacío.");
}

$carrito = json_decode($carrito_json, true);
if (!$carrito || !is_array($carrito)) {
    die("Carrito inválido o vacío.");
}

// Conexión
require_once "conexion.php";

// Verificar stock de cada producto antes de registrar el pedido
foreach ($carrito as $item) {
    $producto_id = intval($item['id']);
    $cantidad = intval($item['cantidad']);

    $result = $conexion->query("SELECT stock FROM producto WHERE id = $producto_id");
    if (!$result || $result->num_rows === 0) {
        die("Producto no encontrado: " . htmlspecialchars($item['nombre']));
    }

    $row = $result->fetch_assoc();
    if ($row['stock'] < $cantidad) {
        die("No hay suficiente stock del producto: " . htmlspecialchars($item['nombre']) . ". Stock disponible: " . $row['stock']);
    }
}

// Calcular total
$total = 0;
foreach ($carrito as $item) {
    $precio = floatval($item['precio']);
    $cantidad = intval($item['cantidad']);
    $total += $precio * $cantidad;
}

// Registrar pedido
$stmt = $conexion->prepare("INSERT INTO pedidos (usuario_id, metodo_pago, total, fecha) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isds", $usuario_id, $metodo_pago, $total, $fecha);
if (!$stmt->execute()) {
    die("Error al registrar el pedido: " . $stmt->error);
}
$pedido_id = $stmt->insert_id;
$stmt->close();

// Registrar detalles y actualizar stock
$stmt_detalle = $conexion->prepare(
    "INSERT INTO detalles_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)"
);

foreach ($carrito as $item) {
    $producto_id = intval($item['id']);
    $cantidad = intval($item['cantidad']);
    $precio_unitario = floatval($item['precio']);

    // Registrar detalle del pedido
    $stmt_detalle->bind_param("iiid", $pedido_id, $producto_id, $cantidad, $precio_unitario);
    if (!$stmt_detalle->execute()) {
        die("Error al registrar detalle del pedido: " . $stmt_detalle->error);
    }

    // Actualizar stock
    $stmt_stock = $conexion->prepare("UPDATE producto SET stock = stock - ? WHERE id = ?");
    $stmt_stock->bind_param("ii", $cantidad, $producto_id);
    if (!$stmt_stock->execute()) {
        die("Error al actualizar stock: " . $stmt_stock->error);
    }
    $stmt_stock->close();
}

$stmt_detalle->close();
$conexion->close();

// Vaciar carrito después de compra
$_SESSION['carrito'] = [];
session_write_close();
echo "<script>localStorage.removeItem('carrito');</script>";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Confirmación de compra</title>
<style>
  body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 0; }
  .container { max-width: 600px; background: white; margin: 3rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
  h1 { color: #0077b6; text-align: center; }
  table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
  th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
  th { background-color: #0077b6; color: white; }
  .total { font-weight: bold; font-size: 1.3rem; text-align: right; margin-top: 1rem; }
  .metodo-pago { font-weight: bold; text-align: center; margin-top: 0.5rem; }
  a.button { display: block; max-width: 200px; margin: 2rem auto 0; padding: 12px 25px; background-color: #00b4d8; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; text-align: center; transition: background-color 0.3s; }
  a.button:hover { background-color: #0077b6; }
</style>
</head>
<body>
  <div class="container">
    <h1>¡Compra exitosa!</h1>
    <p>Gracias por su compra. Su pedido ha sido registrado correctamente.</p>

    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Precio unitario</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($carrito as $item): 
            $cantidad = intval($item['cantidad']);
            $precio = floatval($item['precio']);
            $subtotal = $cantidad * $precio;
        ?>
          <tr>
            <td><?= htmlspecialchars($item['nombre']) ?></td>
            <td><?= $cantidad ?></td>
            <td>$<?= number_format($precio, 0, ',', '.') ?></td>
            <td>$<?= number_format($subtotal, 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <p class="total">Total pagado: $<?= number_format($total, 0, ',', '.') ?></p>
    <p class="metodo-pago">Método de pago: <?= htmlspecialchars($metodo_pago) ?></p>
    <a href="https://dentalmarmajo.infinityfreeapp.com/catalogo.php" class="button">Volver al catálogo</a>
  </div>
</body>
</html>
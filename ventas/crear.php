<?php
require_once __DIR__ . '/conexion.php';

$error = '';
$cliente_creado = isset($_GET['cliente_creado']) ? true : false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente_id  = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : 0;
    $producto_id = isset($_POST['producto_id']) ? (int)$_POST['producto_id'] : 0;
    $cantidad    = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;

    if ($cliente_id > 0 && $producto_id > 0 && $cantidad > 0) {
        try {
            $stmt = $conn->prepare("CALL sp_CrearVentas(?, ?, ?)");
            
            if ($stmt) {
                $stmt->bind_param("iii", $cliente_id, $producto_id, $cantidad);
                
                if ($stmt->execute()) {
                    $stmt->close();

                    while ($conn->more_results() && $conn->next_result()) {
                        if ($result = $conn->store_result()) {
                            $result->free();
                        }
                    }

                    $conn->close();
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Error al ejecutar el registro: " . $stmt->error;
                }
            } else {
                $error = "Error al preparar el procedimiento almacenado: " . $conn->error;
            }
        } catch (mysqli_sql_exception $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor selecciona un cliente, un producto y una cantidad mayor a 0.";
    }
}

$resClientes  = $conn->query("SELECT cliente_id, nombre FROM clientes ORDER BY nombre ASC");
$resProductos = $conn->query("SELECT producto_id, nombre_producto, precio FROM productos ORDER BY nombre_producto ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nueva Venta</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .formulario-container { background-color: #fff; padding: 25px; max-width: 480px; margin: 20px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 18px; }
        .label-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        label { font-weight: bold; font-size: 14px; }
        select, input[type="number"] { width: 100%; padding: 9px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .acciones-cliente { display: flex; gap: 6px; }
        .btn-add-cliente { font-size: 12px; color: #17a2b8; text-decoration: none; font-weight: bold; background-color: #eaf7f9; padding: 3px 8px; border-radius: 4px; border: 1px solid #17a2b8; }
        .btn-add-cliente:hover { background-color: #17a2b8; color: white; }
        .btn-del-cliente { font-size: 12px; color: #dc3545; text-decoration: none; font-weight: bold; background-color: #fdf2f2; padding: 3px 8px; border-radius: 4px; border: 1px solid #dc3545; cursor: pointer; }
        .btn-del-cliente:hover { background-color: #dc3545; color: white; }
        .btn-submit { background-color: #28a745; color: white; padding: 11px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; margin-top: 10px; }
        .btn-submit:hover { background-color: #218838; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #6c757d; font-size: 14px; }
        .alerta-exito { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 15px; font-size: 14px; }
    </style>
    <script>
        // Función JS para redirigir al borrado del cliente seleccionado en el menú desplegable
        function borrarClienteSeleccionado() {
            var select = document.getElementById('cliente_id');
            var clienteId = select.value;
            if (clienteId && clienteId > 0) {
                window.location.href = 'eliminar_cliente.php?id=' + clienteId;
            } else {
                alert('Por favor selecciona primero un cliente de la lista para eliminar.');
            }
        }
    </script>
</head>
<body>

    <div class="formulario-container">
        <h2 style="text-align: center; margin-top: 0;">Nueva Venta</h2>

        <?php if ($cliente_creado): ?>
            <div class="alerta-exito">
                ¡Cliente registrado con éxito!
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 4px; border: 1px solid red; text-align: center; font-size: 14px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <div class="label-header">
                    <label for="cliente_id">Cliente (Cédula - Nombre):</label>
                    <div class="acciones-cliente">
                        <a href="crear_cliente.php" class="btn-add-cliente">+ Nuevo</a>
                        <button type="button" onclick="borrarClienteSeleccionado()" class="btn-del-cliente">- Eliminar</button>
                    </div>
                </div>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">-- Selecciona un cliente --</option>
                    <?php if ($resClientes): ?>
                        <?php while ($c = $resClientes->fetch_assoc()): ?>
                            <option value="<?= $c['cliente_id'] ?>">
                                [Cédula: <?= htmlspecialchars($c['cliente_id']) ?>] <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="producto_id" style="display:block; margin-bottom:6px;">Producto (Código - Nombre):</label>
                <select id="producto_id" name="producto_id" required>
                    <option value="">-- Selecciona un producto --</option>
                    <?php if ($resProductos): ?>
                        <?php while ($p = $resProductos->fetch_assoc()): ?>
                            <option value="<?= $p['producto_id'] ?>">
                                [Cod: <?= htmlspecialchars($p['producto_id']) ?>] <?= htmlspecialchars($p['nombre_producto']) ?> ($<?= number_format($p['precio'], 2) ?>)
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cantidad" style="display:block; margin-bottom:6px;">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" min="1" value="1" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Venta</button>
        </form>

        <a href="index.php" class="btn-volver">← Volver al historial</a>
    </div>

</body>
</html>
<?php
$conn->close();
?>
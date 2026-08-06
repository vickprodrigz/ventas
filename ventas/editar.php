<?php
require_once __DIR__ . '/conexion.php';

$error = '';
$venta_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($venta_id <= 0) {
    header("Location: index.php");
    exit();
}

$venta_actual = null;
$stmt_venta = $conn->prepare("SELECT * FROM ventas WHERE venta_id = ?");

if ($stmt_venta) {
    $stmt_venta->bind_param("i", $venta_id);
    $stmt_venta->execute();
    $res_venta = $stmt_venta->get_result();
    $venta_actual = $res_venta->fetch_assoc();
    $stmt_venta->close();
}

if (!$venta_actual) {
    die("Error: La venta especificada no existe o fue eliminada.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente_id  = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : 0;
    $producto_id = isset($_POST['producto_id']) ? (int)$_POST['producto_id'] : 0;
    $cantidad    = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;

    if ($cliente_id > 0 && $producto_id > 0 && $cantidad > 0) {
        try {
            $stmt_update = $conn->prepare("CALL sp_ActualizarVenta(?, ?, ?, ?)");
            
            if ($stmt_update) {
                $stmt_update->bind_param("iiii", $venta_id, $cliente_id, $producto_id, $cantidad);
                
                if ($stmt_update->execute()) {
                    $stmt_update->close();

                    while ($conn->more_results() && $conn->next_result()) {
                        if ($result = $conn->store_result()) {
                            $result->free();
                        }
                    }

                    $conn->close();
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Error al actualizar la venta: " . $stmt_update->error;
                }
            } else {
                $stmt_direct = $conn->prepare("UPDATE ventas SET cliente_id = ?, producto_id = ?, cantidad = ? WHERE venta_id = ?");
                if ($stmt_direct) {
                    $stmt_direct->bind_param("iiii", $cliente_id, $producto_id, $cantidad, $venta_id);
                    if ($stmt_direct->execute()) {
                        $stmt_direct->close();
                        $conn->close();
                        header("Location: index.php");
                        exit();
                    } else {
                        $error = "Error al actualizar la venta: " . $stmt_direct->error;
                    }
                }
            }
        } catch (mysqli_sql_exception $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor selecciona un cliente, producto y cantidad válidos.";
    }
}

$resClientes  = $conn->query("SELECT cliente_id, nombre FROM clientes ORDER BY nombre ASC");
$resProductos = $conn->query("SELECT producto_id, nombre_producto, precio FROM productos ORDER BY nombre_producto ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Venta #<?= htmlspecialchars($venta_id) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .formulario-container { background-color: #fff; padding: 20px; max-width: 450px; margin: 0 auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { background-color: #ffc107; color: #000; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-submit:hover { background-color: #e0a800; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #6c757d; }
    </style>
</head>
<body>

    <div class="formulario-container">
        <h2 style="text-align: center;">Editar Venta #<?= htmlspecialchars($venta_id) ?></h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 4px; border: 1px solid red; text-align: center;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="cliente_id">Cliente (Cédula - Nombre):</label>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">-- Selecciona un cliente --</option>
                    <?php if ($resClientes): ?>
                        <?php while ($c = $resClientes->fetch_assoc()): ?>
                            <option value="<?= $c['cliente_id'] ?>" <?= ($c['cliente_id'] == $venta_actual['cliente_id']) ? 'selected' : '' ?>>
                                [Cédula: <?= htmlspecialchars($c['cliente_id']) ?>] <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="producto_id">Producto (Código - Nombre):</label>
                <select id="producto_id" name="producto_id" required>
                    <option value="">-- Selecciona un producto --</option>
                    <?php if ($resProductos): ?>
                        <?php while ($p = $resProductos->fetch_assoc()): ?>
                            <option value="<?= $p['producto_id'] ?>" <?= ($p['producto_id'] == $venta_actual['producto_id']) ? 'selected' : '' ?>>
                                [Cod: <?= htmlspecialchars($p['producto_id']) ?>] <?= htmlspecialchars($p['nombre_producto']) ?> ($<?= number_format($p['precio'], 2) ?>)
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" min="1" value="<?= htmlspecialchars($venta_actual['cantidad']) ?>" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>

        <a href="index.php" class="btn-volver">Cancelar y volver al historial</a>
    </div>

</body>
</html>
<?php
$conn->close();
?>
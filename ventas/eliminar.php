<?php
require_once __DIR__ . '/conexion.php';

$error = '';
$venta_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($venta_id <= 0) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("CALL sp_EliminarVenta(?)");

        if ($stmt) {
            $stmt->bind_param("i", $venta_id);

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
                $error = "Error al eliminar la venta: " . $stmt->error;
            }
        } else {
            $stmt_direct = $conn->prepare("DELETE FROM ventas WHERE venta_id = ?");
            if ($stmt_direct) {
                $stmt_direct->bind_param("i", $venta_id);
                if ($stmt_direct->execute()) {
                    $stmt_direct->close();
                    $conn->close();
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Error al eliminar la venta: " . $stmt_direct->error;
                }
            }
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Error en la base de datos: " . $e->getMessage();
    }
}

$venta_info = null;
$stmt_info = $conn->prepare("
    SELECT v.venta_id, c.nombre AS cliente, p.nombre_producto AS producto, v.cantidad
    FROM ventas v
    INNER JOIN clientes c ON v.cliente_id = c.cliente_id
    INNER JOIN productos p ON v.producto_id = p.producto_id
    WHERE v.venta_id = ?
");

if ($stmt_info) {
    $stmt_info->bind_param("i", $venta_id);
    $stmt_info->execute();
    $res = $stmt_info->get_result();
    $venta_info = $res->fetch_assoc();
    $stmt_info->close();
}

if (!$venta_info) {
    die("La venta especificada no existe o ya fue eliminada.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Venta #<?= htmlspecialchars($venta_id) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .card-container { background-color: #fff; padding: 25px; max-width: 420px; margin: 40px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        .alert-warning { background-color: #fff3cd; color: #856404; padding: 12px; border-radius: 4px; border: 1px solid #ffeeba; margin-bottom: 20px; }
        .detalles-box { text-align: left; background-color: #f8f9fa; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; }
        .btn-danger { background-color: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-danger:hover { background-color: #bd2130; }
        .btn-cancelar { display: block; margin-top: 15px; text-decoration: none; color: #6c757d; }
    </style>
</head>
<body>

    <div class="card-container">
        <h2>¿Eliminar Venta #<?= htmlspecialchars($venta_id) ?>?</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 4px; border: 1px solid red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php else: ?>
            <div class="alert-warning">
                <strong>Atención:</strong> Esta acción no se puede deshacer.
            </div>
        <?php endif; ?>

        <div class="detalles-box">
            <p><strong>Cliente:</strong> <?= htmlspecialchars($venta_info['cliente']) ?></p>
            <p><strong>Producto:</strong> <?= htmlspecialchars($venta_info['producto']) ?></p>
            <p><strong>Cantidad:</strong> <?= htmlspecialchars($venta_info['cantidad']) ?></p>
        </div>

        <form method="POST" action="">
            <button type="submit" class="btn-danger">Sí, Eliminar Venta</button>
        </form>

        <a href="index.php" class="btn-cancelar">Cancelar y volver al historial</a>
    </div>

</body>
</html>
<?php
$conn->close();
?>
<?php
require_once __DIR__ . '/conexion.php';

$error = '';
$cliente_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($cliente_id <= 0) {
    header("Location: index.php");
    exit();
}

// Procesar el borrado tras confirmar el formulario POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Llamada al procedimiento almacenado sp_EliminarCliente
        $stmt_delete = $conn->prepare("CALL sp_EliminarCliente(?)");
        if ($stmt_delete) {
            $stmt_delete->bind_param("i", $cliente_id);
            if ($stmt_delete->execute()) {
                $stmt_delete->close();

                // Limpiar el buffer de resultados de MySQLi tras ejecutar el SP
                while ($conn->more_results() && $conn->next_result()) {
                    if ($result = $conn->store_result()) {
                        $result->free();
                    }
                }

                $conn->close();
                header("Location: index.php?cliente_eliminado=1");
                exit();
            } else {
                $error = "Error al eliminar el cliente: " . $stmt_delete->error;
            }
        } else {
            $error = "Error al preparar el procedimiento almacenado: " . $conn->error;
        }
    } catch (mysqli_sql_exception $e) {
        // Capturar error si el cliente tiene registros asociados en la tabla ventas (clave foránea)
        if ($e->getCode() == 1451) {
            $error = "No se puede eliminar este cliente porque tiene ventas registradas asociadas. Elimina primero sus ventas.";
        } else {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    }
}

// Obtener datos del cliente para la confirmación visual
$cliente_info = null;
$stmt_info = $conn->prepare("SELECT cliente_id, nombre FROM clientes WHERE cliente_id = ?");
if ($stmt_info) {
    $stmt_info->bind_param("i", $cliente_id);
    $stmt_info->execute();
    $res = $stmt_info->get_result();
    $cliente_info = $res->fetch_assoc();
    $stmt_info->close();
}

if (!$cliente_info) {
    die("El cliente especificado no existe o ya fue eliminado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Cliente #<?= htmlspecialchars($cliente_id) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .card-container { background-color: #fff; padding: 25px; max-width: 420px; margin: 40px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        .alert-warning { background-color: #fff3cd; color: #856404; padding: 12px; border-radius: 4px; border: 1px solid #ffeeba; margin-bottom: 20px; font-size: 14px; }
        .detalles-box { text-align: left; background-color: #f8f9fa; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; }
        .btn-danger { background-color: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-danger:hover { background-color: #bd2130; }
        .btn-cancelar { display: block; margin-top: 15px; text-decoration: none; color: #6c757d; font-size: 14px; }
    </style>
</head>
<body>

    <div class="card-container">
        <h2>¿Eliminar Cliente?</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 4px; border: 1px solid red; font-size: 14px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php else: ?>
            <div class="alert-warning">
                <strong>Atención:</strong> Esta acción no se puede deshacer.
            </div>
        <?php endif; ?>

        <div class="detalles-box">
            <p><strong>Cédula/ID:</strong> <?= htmlspecialchars($cliente_info['cliente_id']) ?></p>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($cliente_info['nombre']) ?></p>
        </div>

        <form method="POST" action="">
            <button type="submit" class="btn-danger">Sí, Eliminar Cliente</button>
        </form>

        <a href="index.php" class="btn-cancelar">Cancelar y volver al historial</a>
    </div>

</body>
</html>
<?php
$conn->close();
?>
<?php
require_once __DIR__ . '/conexion.php';

$error = '';
$exito = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

    if (!empty($nombre)) {
        try {
            // Llamada al procedimiento almacenado sp_CrearCliente
            $stmt = $conn->prepare("CALL sp_CrearCliente(?)");
            
            if ($stmt) {
                $stmt->bind_param("s", $nombre);
                
                if ($stmt->execute()) {
                    $stmt->close();

                    // Limpiar el buffer de resultados de MySQLi tras ejecutar el SP
                    while ($conn->more_results() && $conn->next_result()) {
                        if ($result = $conn->store_result()) {
                            $result->free();
                        }
                    }

                    $conn->close();
                    header("Location: crear.php?cliente_creado=1");
                    exit();
                } else {
                    $error = "Error al guardar el cliente: " . $stmt->error;
                }
            } else {
                $error = "Error al preparar el procedimiento almacenado: " . $conn->error;
            }
        } catch (mysqli_sql_exception $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor ingresa un nombre válido para el cliente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nuevo Cliente</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .formulario-container { background-color: #fff; padding: 25px; max-width: 420px; margin: 30px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn-submit { background-color: #17a2b8; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-submit:hover { background-color: #138496; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #6c757d; }
    </style>
</head>
<body>

    <div class="formulario-container">
        <h2 style="text-align: center; margin-top: 0;">Nuevo Cliente</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 4px; border: 1px solid red; text-align: center;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre Completo del Cliente:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej: Juan Pérez" required autofocus>
            </div>

            <button type="submit" class="btn-submit">Guardar Cliente</button>
        </form>

        <a href="crear.php" class="btn-volver">← Volver al formulario de ventas</a>
    </div>

</body>
</html>
<?php
$conn->close();
?>
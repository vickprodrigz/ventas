<?php
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_input = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave         = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    if (!empty($usuario_input) && !empty($clave)) {
        try {
            // Busca coincidencia por la columna 'nombre'
            $stmt = $conn->prepare("SELECT usuario_id, nombre, clave FROM usuarios WHERE nombre = ?");
            
            if ($stmt) {
                $stmt->bind_param("s", $usuario_input);
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($usuario = $resultado->fetch_assoc()) {
                    if ($clave === $usuario['clave'] || password_verify($clave, $usuario['clave'])) {
                        $_SESSION['usuario_id'] = $usuario['usuario_id'];
                        $_SESSION['usuario_nombre'] = $usuario['nombre'];

                        $stmt->close();
                        $conn->close();

                        header("Location: index.php");
                        exit();
                    } else {
                        header("Location: login.php?error=Contraseña+incorrecta");
                        exit();
                    }
                } else {
                    header("Location: login.php?error=El+usuario+no+existe");
                    exit();
                }
            } else {
                header("Location: login.php?error=Error+en+la+consulta");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            header("Location: login.php?error=Error+en+la+base+de+datos");
            exit();
        }
    } else {
        header("Location: login.php?error=Por+favor+llena+todos+los+campos");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
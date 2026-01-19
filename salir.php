<?php
require_once 'comunes.php';
session_start();

$fecha_inicio = $_SESSION['inicio'] ?? '';
$usuario = $_SESSION['usuario'] ?? 'Usuario';
$fecha_fin = date('Y-m-d H:i:s');

session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Cerrada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
            margin: 0;
            padding: 20px;
        }
        .panel {
            background: #fff;
            border: 1px solid #ddd;
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }
        h1 {
            margin-top: 0;
            font-size: 22px;
        }
        .mensaje {
            margin: 10px 0 20px;
            font-size: 14px;
            color: #2d6a2d;
        }
        .detalle {
            text-align: left;
            font-size: 14px;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 10px;
        }
        .detalle p {
            margin: 6px 0;
        }
        .volver {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            border: 1px solid #333;
            text-decoration: none;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Sesión cerrada</h1>
        <p class="mensaje">La sesión se cerró correctamente.</p>

        <div class="detalle">
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?></p>
            <p><strong>Inicio:</strong> <?php echo htmlspecialchars($fecha_inicio); ?></p>
            <p><strong>Fin:</strong> <?php echo htmlspecialchars($fecha_fin); ?></p>
        </div>

        <a class="volver" href="acceso.php">Volver al acceso</a>
    </div>
</body>
</html>

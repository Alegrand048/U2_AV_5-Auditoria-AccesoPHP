<?php
require_once 'comunes.php';
require_once 'Usuario.php';

$usuario = $_SESSION['usuario'] ?? 'Usuario';
$horaEntrada = $_SESSION['inicio'] ?? date('Y-m-d H:i:s');

$accesos = [];
$bd = new BD('config.ini');
$pdo = $bd->getConexion();
$stmt = $pdo->query('SELECT u.usuario, a.fechahora FROM accesos a JOIN usuarios u ON a.id_usuario = u.id ORDER BY a.fechahora DESC');
$accesos = $stmt->fetchAll();
$bd->cerrarConexion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Personal</title>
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
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            margin-top: 0;
            font-size: 22px;
            text-align: center;
        }
        .welcome {
            text-align: center;
            margin: 10px 0 20px;
            font-size: 14px;
        }
        .menu a {
            display: block;
            border: 1px solid #333;
            padding: 10px;
            margin-bottom: 10px;
            text-decoration: none;
            color: #333;
            text-align: center;
        }
        .acceso-info {
            background: #e8f5e9;
            border: 1px solid #4caf50;
            padding: 10px;
            margin-top: 15px;
            font-size: 13px;
            text-align: center;
        }
        .historial {
            margin-top: 20px;
            font-size: 13px;
        }
        .historial h3 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 16px;
            color: #333;
        }
        .historial table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .historial th {
            background: #2c3e50;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #1a252f;
            font-weight: bold;
            color: #fff;
        }
        .historial td {
            padding: 10px 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .historial tr:hover {
            background: #f9f9f9;
        }
        .historial tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Área Personal</h1>
        <p class="welcome">Bienvenido, <strong><?php echo htmlspecialchars($usuario); ?></strong></p>

        <div class="menu">
            <a href="correos.php">Correos</a>
            <a href="salir.php">Salir</a>
        </div>

        <div class="historial">
            <h3>Registro de Accesos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Fecha y Hora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($accesos as $a): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['usuario']); ?></td>
                            <td><?php echo htmlspecialchars($a['fechahora']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

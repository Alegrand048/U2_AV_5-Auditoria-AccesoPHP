<?php
require_once 'comunes.php';
session_start();

$usuario = $_SESSION['usuario'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correos</title>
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
        }
        .usuario {
            margin-bottom: 20px;
            font-size: 14px;
        }
        .correo {
            border-top: 1px solid #eee;
            padding: 12px 0;
        }
        .correo:first-of-type {
            border-top: none;
        }
        .correo strong {
            display: block;
        }
        .correo small {
            color: #555;
        }
        .correo p {
            margin: 8px 0 0;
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
        <h1>Correos</h1>
        <p class="usuario">Usuario: <strong><?php echo htmlspecialchars($usuario); ?></strong></p>

        <div class="correo">
            <strong>Ayuda Victor</strong>
            <small>De: abetanz@gmail.com</small>
            <p>Ayuda Victor no deja de enviar tareas</p>
        </div>

        <div class="correo">
            <strong>Bienvenido</strong>
            <small>De: ejemplo@ejemplo.com</small>
            <p>Hola Victor</p>
        </div>

        <div class="correo">
            <strong>Area personal</strong>
            <small>De: abetanz@gmail.com</small>
            <p>Un 8 Victor</p>
        </div>

        <a class="volver" href="areapersonal.php">Volver al área personal</a>
    </div>
</body>
</html>

<?php
require_once 'comunes.php';
require_once 'Usuario.php';
session_start();

$usuario = '';
$error = '';

if (isset($_COOKIE['Recuerda'])) {
    $usuario = $_COOKIE['Recuerda'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = '';
    $password_input = '';
    
    if (isset($_POST['usuario'])) {
        $usuario_input = trim($_POST['usuario']);
    }
    
    if (isset($_POST['password'])) {
        $password_input = trim($_POST['password']);
    }
    
    $recordar = false;
    if (isset($_POST['recordar'])) {
        $recordar = true;
    }
    
    if (empty($usuario_input) || empty($password_input)) {
        $error = 'Debe completar todos los campos (usuario y password).';
        $usuario = $usuario_input;
    } else {
        $idUsuario = Usuario::validaCredenciales($usuario_input, $password_input);
        
        if ($idUsuario > 0) {
            $_SESSION['misesion'] = session_id();
            $_SESSION['usuario'] = $usuario_input;
            $_SESSION['id_usuario'] = $idUsuario;
            $_SESSION['inicio'] = date('Y-m-d H:i:s');

            Usuario::registraAcceso($idUsuario);

            if ($recordar) {
                $fecha_expira = time() + (86400 * 30);
                setcookie('Recuerda', $usuario_input, $fecha_expira, '/');
            }

            header('Location: areapersonal.php');
            exit();
        } else {
            $error = 'Usuario o password incorrecto.';
            $usuario = $usuario_input;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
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
        }
        h1 {
            margin-top: 0;
            font-size: 22px;
            text-align: center;
        }
        .error {
            background: #ffe5e5;
            border: 1px solid #cc4444;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .campo {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 14px;
        }
        .recordar {
            margin-bottom: 15px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 10px;
            border: 1px solid #333;
            background: #fff;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Acceso al Sistema</h1>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="campo">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
            </div>

            <div class="campo">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <label class="recordar">
                <input type="checkbox" id="recordar" name="recordar">
                Recordar usuario
            </label>

            <button type="submit">Validar</button>
        </form>
    </div>
</body>
</html>

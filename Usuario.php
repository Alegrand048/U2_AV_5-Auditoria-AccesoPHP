<?php
require_once '../Crud_Basico/clase_bd.php';

class Usuario {
    public $id;
    public $usuario;
    public $password;

    public function __construct($id = null, $usuario = null, $password = null) {
        $this->id = $id;
        $this->usuario = $usuario;
        $this->password = $password;
    }

    public static function validaCredenciales($usuario, $password) {
        $bd = new BD('config.ini');
        $pdo = $bd->getConexion();
        $stmt = $pdo->prepare('SELECT id, password FROM usuarios WHERE usuario = ? LIMIT 1');
        $stmt->execute([$usuario]);
        $row = $stmt->fetch();
        $bd->cerrarConexion();
        if ($row && $row['password'] == $password) {
            return (int)$row['id'];
        }
        return 0;
    }

    public static function registraAcceso($idUsuario) {
        if (!$idUsuario) return false;
        $bd = new BD('config.ini');
        $pdo = $bd->getConexion();
        $stmt = $pdo->prepare('INSERT INTO accesos (id_usuario) VALUES (?)');
        $ok = $stmt->execute([$idUsuario]);
        $bd->cerrarConexion();
        return $ok;
    }
}

?>

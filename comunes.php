<?php
require_once 'Usuario.php';

function fValidaAcceso($usuario, $password) {
    $id = Usuario::validaCredenciales($usuario, $password);
    return $id > 0 ? 1 : 0;
}
?>

<?php

$conexion = new mysqli("sql104.infinityfree.com", "if0_42004241", "ZaoHR8YWuTvllY", "if0_42004241_musica");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

?>
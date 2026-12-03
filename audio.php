<?php

require_once 'conexion.php';

$id = intval($_GET['id']);

$sql = "SELECT mp3 FROM canciones WHERE id_cancion = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$stmt->store_result();

$stmt->bind_result($audio);

$stmt->fetch();

header("Content-Type: audio/mpeg");

echo $audio;

?>
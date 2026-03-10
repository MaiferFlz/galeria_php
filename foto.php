<?php 
require 'funciones.php';

$conexion = conecxion('galeria', 'root', '');
if (!$conexion) {
  die();
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : false;
if (!$id) {

    header('Location: index.php');
}

$vic = $conexion->prepare('SELECT * FROM fotos WHERE ID = :id');
$vic ->execute(array(':id' => $id));
$foto = $vic->fetch();
if (!$foto) {
    header('Location: index.php');
}

require 'vew/foto.view.php';
?>
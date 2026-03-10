<?php

require 'funciones.php';
$fotos_por_pagina =6;
$pagina_actual = (isset($_GET['p'])  ? (int)$_GET['p'] : 1);
$inicio = ($pagina_actual > 1) ? $pagina_actual * $fotos_por_pagina - $fotos_por_pagina : 0;
$conexion = conecxion('galeria', 'root', '');
if (!$conexion) {
    
   die();
}
$vic = $conexion -> prepare(" SELECT SQL_CALC_FOUND_ROWS * FROM fotos LIMIT $inicio, $fotos_por_pagina");
$vic ->execute();
$fotos = $vic->fetchAll();
if (!$fotos) {
   header('Location: index.php');
}
$vic = $conexion -> prepare("SELECT FOUND_ROWS() as total_filas");
$vic->execute();
$total_post = $vic ->fetch()['total_filas'];
$total_paginas = ceil($total_post/ $fotos_por_pagina);
require 'vew/index.view.php' ;
?>


<?php 
require 'funciones.php';
$error = "";

$conexion = conecxion('galeria', 'root', '');
if (!$conexion) {
    
   die();
}
if ($_SERVER['REQUEST_METHOD']== 'POST' && !empty($_FILES)) {

  if (!empty($_FILES['foto']['tmp_name'])) {  
     $check= getimagesize($_FILES['foto']['tmp_name']);
                if ($check != false) {
        
               $carpeta_destino= 'fotos/';
               $archivo_subido = $carpeta_destino . $_FILES['foto'] ['name'];
               move_uploaded_file($_FILES['foto'] ['tmp_name'], $archivo_subido);

               $vic = $conexion -> prepare('INSERT INTO fotos( imagen, titulo, descripcion) VALUES ( :imagen, :titulo, :descripcion)');
                $vic->execute(array(
        
                    ':imagen' => $_FILES['foto'] ['name'],
                   ':titulo' => $_POST['titulo'],
        
                  ':descripcion' => $_POST['descripcion']));
                  header('location: index.php');
        
                }else {
                 $error= "El archivo no es una imagen";
    }
  }else {
    $error= "no se ha seleccionado ninguna imagen";
  }

    
}
require 'vew/subir.view.php';



?>
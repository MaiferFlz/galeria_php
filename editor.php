<?php
require 'funciones.php';

$conexion = conecxion('galeria', 'root', '');

if (!$conexion) die();

$id = isset($_GET['id']) ? (int)$_GET['id'] : false;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Obtener datos actuales
$vic = $conexion->prepare('SELECT * FROM fotos WHERE ID = :id');
$vic->execute(array(':id' => $id));
$foto = $vic->fetch();
if (!$foto) {
    header('Location: index.php');
    exit;
}

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $nuevaImagen = $_FILES['nueva_imagen'];
   

    if ($nuevaImagen['error'] === UPLOAD_ERR_OK) {
      $carpeta_destino = 'fotos/';
      $nombreArchivo = uniqid() . '_' . basename($nuevaImagen['name']);
      $rutaCompleta = $carpeta_destino . $nombreArchivo;
  
      // Mover la nueva imagen a la carpeta
      if (move_uploaded_file($nuevaImagen['tmp_name'], $rutaCompleta)) {
          // Borrar la imagen anterior si existe
          if (!empty($foto['imagen']) && file_exists('fotos/' . $foto['imagen'])) {
              unlink('fotos/' . $foto['imagen']);
          }
  
          // Actualizar la base de datos con nueva imagen
          $update = $conexion->prepare("UPDATE fotos SET titulo = :titulo, descripcion = :descripcion, imagen = :imagen WHERE ID = :id");
          $update->execute([
              ':titulo' => $titulo,
              ':descripcion' => $descripcion,
              ':imagen' => $nombreArchivo,
              ':id' => $id
          ]);
      }
  } else {
      // Si no se subió nueva imagen, actualiza solo título y descripción
      $update = $conexion->prepare("UPDATE fotos SET titulo = :titulo, descripcion = :descripcion WHERE ID = :id");
      $update->execute([
          ':titulo' => $titulo,
          ':descripcion' => $descripcion,
          ':id' => $id
      ]);
  }

    header("Location: foto.php?id=" . $id);
    exit;
}
require 'vew/editar.view.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Foto</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilazos.css">
    <link rel="stylesheet" href="css/estilazos.css">
</head>
<body>
    <div class="contenedor">
        <h1 class="titulo">Editar Foto: <?php echo $foto['titulo'] ?? 'Sin título'; ?></h1>

        <form action="" method="post" enctype="multipart/form-data" class="formulario">
            <label>Título:</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($foto['titulo']); ?>" required>

            <label>Descripción:</label>
            <textarea name="descripcion" required><?php echo htmlspecialchars($foto['descripcion']); ?></textarea>
            
    <label>Reemplazar imagen:</label>
    <input type="file" name="nueva_imagen" accept="image/*">

            <button type="submit">Guardar Cambios</button>
        </form>

        <a href="foto.php?id=<?php echo $foto['ID']; ?>" class="regresar">← Cancelar</a>
    </div>
</body>
<footer>

<p class="footer">gallery created by-MalvadosComp.</p>
</footer>
</html>
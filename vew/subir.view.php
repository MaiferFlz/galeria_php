
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilazos.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gallery</title>
</head>
<body>
    <header class="">
      <div class= "contenedor">

      <h1 class= "titulo"  >subir una foto</h1>
      
      </div>
      <script>
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("modoNocturnoBtn");
        const body = document.body;
        
        // Verificar si el usuario ya tiene un modo guardado
        if (localStorage.getItem("modo") === "nocturno") {
            body.classList.add("modo-nocturno");
            btn.innerHTML = '<i class="fas fa-sun"></i>';
        }

        btn.addEventListener("click", function () {
            body.classList.toggle("modo-nocturno");
            
            // Guardar la preferencia en localStorage
            if (body.classList.contains("modo-nocturno")) {
                localStorage.setItem("modo", "nocturno");
                btn.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                localStorage.setItem("modo", "diurno");
                btn.innerHTML = '<i class="fas fa-moon"></i>';
            }
        });
    });
</script>
    </header>

    
     <div class="contenedor">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="formulario" method= "post" enctype ="multipart/form-data">
        <label for="foto">selecciona tu  foto</label>
        <input type="file" id = "foto" name= "foto">

        <label for="titulo">titulo de la foto</label>
        <input type="text" id = "titulo" name= "titulo">
        
        <label for="descripcion">agrega una descripcion</label>
        <textarea name="descripcion" id="descripcion" placeholder = "ingresa una descripcion"></textarea>
        
       <?php if (!empty($error)): ?>



     <div class="errores">
        <ul>
        <?php echo $error; ?>
         </ul>
     </div>

       <?php endif; ?>
        <input type="submit" class="submit" value = "subir foto">
        <a href="index.php" class = "bot" >volver <i class="fas fa-home"></i></a>
    
      </div>
      </form>


 
    <footer>

      <p class="footer">gallery created by-MalvadosComp.</p>
    </footer>
</body>
</html>



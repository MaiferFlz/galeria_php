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
    <header >
      <div class= "contenedor">

      <h1 class= "titulo"  >foto:<?php if ( !empty($foto['titulo'])) {
        echo $foto['titulo'];
      }else {
        echo "No titulada";
      } ?></h1>
      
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
    <div class="foto">

   
           <img src="fotos/<?php echo $foto['imagen'];?>" alt="">
         
           <p class="texto"> descripcion: <?php echo $foto['descripcion'];?></p>
           <a href="index.php" class= "regresar"><i class="fas fa-arrow-left-long"></i> regresar</a>
           <a href="editor.php?id=<?php echo $foto['ID']; ?>" class = "regresar" ><i class="fas fa-pen-to-square"></i> Editar imagen</a>

    </div>

 
         
    
   </div>



    <footer>

      <p class="footer">gallery created by-MalvadosComp.</p>
    </footer>
</body>
</html>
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
        <button id="modoNocturnoBtn" class="modo-btn">
    <i class="fas fa-moon"></i>
</button>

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

      <h1 class= "titulo"  >Galeria de arte</h1>
      
      
      </div>
    </header>

    <section class="fotos">
   <div class="contenedor">

   <?php foreach ($fotos as $foto): ?>
    <div class="thumb">
               <a href="foto.php?id=<?php echo $foto['ID']; ?>">
               <img src="fotos/<?php echo $foto['imagen'] ?>" alt="">
               </a>
    </div>
<?php endforeach; ?>
              

          <div class="paginacion">
          <?php if ($pagina_actual> 1): ?>
           <a href="index.php?p=<?php echo $pagina_actual - 1;?>" class= "izquierda"><i class="fas fa-arrow-left-long"></i>  pagina anterior</a>
          <?php endif; ?>
          <a href="subir.php" class = "bot" >subir foto <i class="fas fa-camera"></i></a>

          <?php if ($total_paginas != $pagina_actual): ?>
           <a href="index.php?p=<?php echo $pagina_actual + 1;?>" class = "derecha" >pagina siguiente <i class="fas fa-arrow-right-long"></i></a>
           <?php endif; ?>
          

          </div>
    
   </div>


    </section>
    <footer>

      <p class="footer">gallery created by-MalvadosComp.</p>

      <a href="foto.php"></a>
    </footer>
    
</body>

</html>
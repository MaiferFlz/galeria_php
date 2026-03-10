<?php
function conecxion($base, $usuario, $contra) {


    
    try {
        $conexion = new PDO ("mysql: host=localhost;dbname=$base", $usuario, $contra);
        return $conexion;
    } catch (PDOException $e) {
        return false;

    }



}


?>
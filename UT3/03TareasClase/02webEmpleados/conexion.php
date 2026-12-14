<?php
    // DATOS DE LA BASE DE DATOS
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empleados";

    try{
        // 1. CONEXIÓN
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e){
        echo "Fallo en la conexión: " . $e->getMessage();

        exit; // Para que no intente ninguna acción si no conectó bien
    }
?>
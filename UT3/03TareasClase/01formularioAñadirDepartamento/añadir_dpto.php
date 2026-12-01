<?php 
    // --- FUNCIÓN DE LIMPIEZA DE DATOS ---
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // --- FUNCION AÑADIR A LA BASE DE DATOS
    function añadirElemento(){
        
    }

?>
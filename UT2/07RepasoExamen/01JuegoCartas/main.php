<?php
    include "funciones.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])){

        // 1. Recogemos los datos
        $nombres = [
            test_input($_POST["jugador1"]),
            test_input($_POST["jugador2"]),
            test_input($_POST["jugador3"]),
            test_input($_POST["jugador4"])
        ];

        $bote = (float) test_input($_POST["bote"]);

        // 2. Si falta un nombre o el bote no vale, no se juega
        validar_datos($nombres, $bote);

        // 3. Repartimos y guardamos la ficha de cada jugador
        $baraja = crear_baraja();
        $jugadores = [];

        foreach($nombres as $nombre){
            
        }

    }

?>
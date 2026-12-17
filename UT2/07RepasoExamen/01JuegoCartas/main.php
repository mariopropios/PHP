<?php
    include "funciones.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])){
        try{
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

            // 4. Creamos los jugadores
            foreach($nombres as $nombre){

                $cartas = [];

                for ($i=0; $i < 3; $i++) { 

                    $cartas[] = array_shift($baraja); // saca el primer valor del array y lo quita de ahí

                }

                $jugadores[] = [
                    "nombre" => $nombre,
                        "iniciales" => iniciales($nombre),
                        "cartas" => $cartas,
                        "jugada" => calcular_jugada($cartas),
                        "premio" => 0
                ];
            }

            // 5. Premio
            // 5.1. Posiciones de quienes ganan. Ejemplo: [1] o, si empatan, [0, 3]
            $ganadores = buscar_ganador($jugadores);

            // 5.2. La jugada del primero de esa lista. Si empatan, los dos tienen la misma
            $posicion = $ganadores[0];
            $ganador = $jugadores[$posicion];
            $tipo = $ganador["jugada"]["tipo"];

            // 5.3. calcular_premio devuelve tres datos. Los sacamos a variables
            $premio = calcular_premio($tipo, $bote, count($ganadores));
            $premio_individual = $premio["premio_individual"];
            $total_repartido = $premio["total_repartido"];
            $num_ganadores = $premio["num_ganadores"];

            // 5.4. Escribimos el premio solo en las fichas ganadoras
            foreach ($ganadores as $indice) {
                if ($premio_individual > 0) {
                    $jugadores[$indice]["premio"] = $premio_individual;
                }
            }

            // 6. Tabla
            echo "<h1>Resultado</h1>";
            echo "<table border='1'>";
            echo "<tr><th>Nombre</th><th>Cartas</th><th>Jugada</th><th>Premio</th></tr>";

            foreach ($jugadores as $jugador) {
                $cartas_texto = $jugador["cartas"][0] . " " . $jugador["cartas"][1] . " " . $jugador["cartas"][2];
                echo "<tr>";
                echo "<td>" . $jugador["nombre"] . "</td>";
                echo "<td>" . $cartas_texto . "</td>";
                echo "<td>" . $jugador["jugada"]["tipo"] . " de " . $jugador["jugada"]["numero"] . "</td>";
                echo "<td>" . $jugador["premio"] . "</td>";
                echo "</tr>";
            }

            echo "</table>";

            // 7. Ganadores
            if ($tipo == "Carta alta") {
                    echo "<p>No hay premio. El bote no se reparte.</p>";
            } else {
                echo "<p>Ganadores:</p>";
                echo "<ul>";
                foreach ($ganadores as $indice) {
                    echo "<li>" . $jugadores[$indice]["nombre"] . " recibe " . $premio_individual . "</li>";
                }
                echo "</ul>";
            }

            // 8. Fichero resultado
            $nombre_fichero = "resultado" . ".txt";
            guardar_resultado($nombre_fichero, $jugadores, $num_ganadores, $total_repartido);
            echo "<p>Fichero creado: " . $nombre_fichero . "</p>";

        } catch (Exception $e){
            echo "<p>" . $e->getMessage() . "</p>";
        }

    }

?>
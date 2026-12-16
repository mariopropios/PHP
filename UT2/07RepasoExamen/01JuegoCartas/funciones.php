<?php
    // 1. LIMPIAR ENTRADA DE DATOS
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    // 2. VALIDAR DATOS
    function validar_datos($nombres,$bote){

        // validamos si falta algun nombre
        foreach($nombres as $nombre){
            if($nombre == ""){
                echo "Falta el nombre de un jugador";
            }
        }

        // validamos el bote
        if($bote<=0){
            echo "El bote debe de ser mayor a 0";
        }
    }

    // 3. CREAMOS BARAJA
    function crear_baraja(){

        // creamos la baraja
        $baraja = [];

        for ($copia=1; $copia <=4 ; $copia++) { 
            for ($numero=1; $numero <= 6 ; $numero++) { 
                $baraja[] = $numero;
            }
        }

        // mezclamos
        shuffle($baraja);

        return $baraja;

    }

    // 4. CALCULAR JUGADA
    function calcular_jugada($cartas){

        $conteo = array_count_values($cartas); // cuenta cuantas veces sale cada número
        
        //Caso de que gana carta alta        
        $tipo = "Carta alta";
        $numero = max($cartas);
        $victoria_tipo = 1;

        //Leemos array conteo
        foreach ($conteo as $valor => $veces) {
            // $valor es 6 y $veces es 2
            // luego $valor es 2 y $veces es 1
            if($veces == 3){
                $tipo = "Trio";
                $numero = $valor;
                $victoria_tipo = 3;
            }elseif($veces == 2){
                $tipo = "Pareja";
                $numero = $valor;
                $victoria_tipo = 2;
            }
            
        }

        return [
            "tipo" => $tipo,
            "numero" => $numero,
            "nivel"=> $victoria_tipo
            ];

    }

    // 5. BUSCAR GANADOR
    function buscar_ganador($jugadores){

        $mejor_victoria = 0;
        $mejor_numero = 0;
        $ganadores = [];

        foreach($jugadores as $indice => $jugador){
            $nivel = $jugador["jugada"]["nivel"];
            $numero = $jugador["jugada"]["numero"];

            if($nivel > $mejor_victoria || $nivel == $mejor_victoria && $numero > $mejor_numero){
                $mejor_victoria = $nivel;
                $mejor_numero = $numero;
                $ganadores = [$indice];
            }elseif ($nivel == $mejor_victoria && $numero == $mejor_numero){
                $ganadores[] = $indice;
            }
        }

        return $ganadores;

    }

    // 6. CALCULAR PREMIO
    function calcular_premio($tipo, $bote, $num_ganadores){

        if ($tipo == "Trio") {
            $total_ganancias = $bote;
        } elseif ($tipo == "Pareja") {
            $total_ganancias = $bote * 0.5;
        }else{
            $total_ganancias = 0;
            $num_ganadores = 0;
        }

        if($num_ganadores == 0){
            $premio_a_repartir = 0;
        }else{
            $premio_a_repartir = round($total_ganancias/ $num_ganadores,2);
            $total_ganancias = round($premio_a_repartir * $num_ganadores);
        }

        return [
            "premio_individual" => $premio_a_repartir,
            "total_repartido" => $total_ganancias,
            "num_ganadores" => $num_ganadores
        ];

        
    }

    // ---- FUNCIONES DE FICHERO

    // 1. SACAMOS INICIALES DE NOMBRE
    function iniciales($nombre){
         // "Ana Lopez" se separa por el espacio: ["Ana", "Lopez"]
        $partes = explode(" ", $nombre);
        $ini = "";

        // Primera letra de cada palabra
        foreach ($partes as $parte) {
            if ($parte != "") {
                $letra = substr($parte, 0, 1); // "Ana" -> "A"
                $ini = $ini . $letra;           // "" + "A" + "L" = "AL"
            }
        }

        // "Mario" solo tiene una palabra, así que $ini vale "M".
        // Si hay menos de 2 letras, se cogen las dos primeras del nombre: "Ma"
        if (strlen($ini) < 2) {
            $ini = substr($nombre, 0, 2);
        }

        // "AL" o "Ma" pasan a mayúsculas: "AL", "MA"
        return strtoupper($ini);
    }

    // 2. GUARDAR EN UN FICHERO
    function guardar_resultado($nombre_fichero, $jugadores, $num_ganadores, $total_repartido) {
        $archivo = fopen($nombre_fichero, "w");

        foreach ($jugadores as $jugador) {
            $linea = $jugador["iniciales"] . "#" . $jugador["jugada"]["tipo"] . "#" . $jugador["premio"];
            fwrite($archivo, $linea . "\n");
        }

        $linea_total = "TOTAL#" . $num_ganadores . "#" . $total_repartido;
        fwrite($archivo, $linea_total . "\n");
        fclose($archivo);
    }
?>
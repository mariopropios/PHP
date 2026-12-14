<?php
    include "conexion.php";
    //Para informar que $conn es una variable de conexion.php
    /** @var PDO $conn */ 

    if(isset($_POST["enviar"])){
        // 1. RECOGEMOS DATOS
        $nombre_dpto = trim($_POST["nombre"]);

        // 2. BLOQUE AÑADIR DEPARTAMENTO
        try{
            // 2.1 TRANSACCIÓN
            $conn->beginTransaction();

            // Sacamos último departamento que hay en la BD
            $stmt = $conn -> prepare("SELECT cod_dpto FROM departamento ORDER BY cod_dpto DESC LIMIT 1");
            $stmt->execute();
            // Guardamos ese último departamento en una variable
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $fila = $stmt->fetch();

            // Backend sumar cod_dpto
            if($fila){
                $ultimo = $fila["cod_dpto"];
                $sinLetra = substr($ultimo, 1);
                $numero = $sinLetra + 1;

                if($numero < 10){
                    $cod_dpto = "D00" . $numero;
                }else{
                    $cod_dpto = "D0" . $numero;
                }

            }else{
                $cod_dpto = "D001"; // Cuando no haya ningun departamento
            }

            // 2.2 PREPARE
            $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nombre_dpto) VALUES (:cod_dpto,:nombre_dpto)");
            $stmt->bindParam(':cod_dpto', $cod_dpto);
            $stmt->bindParam(':nombre_dpto', $nombre_dpto);
            $stmt->execute();

            // 2.4 COMMIT PARA GUARDAR DPTO
            $conn->commit();
            echo "Departamento añadido correctamente: $cod_dpto - $nombre_dpto<br>";

        } catch (PDOException $e){
            $conn -> rollBack();
            echo "Error: " . $e->getMessage();
        }
    }

    // 3. CERRAMOS CONEXIÓN
    $conn = null;
?>
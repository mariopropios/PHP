<?php
    include "funciones.php";

    if(isset($_POST["enviar"])){
        // 1. REALIZAMOS CONEXIÓN
        $conn = conexion_base_datos();

        // 1.1 RECOGEMOS DATOS
        $nombre_dpto = test_input($_POST["nombre"]);

        // 2. BLOQUE AÑADIR DEPARTAMENTO
        try{
            // 2.1 TRANSACCIÓN
            $conn->beginTransaction();

            // 2.2 Función buscar último departamento
            $cod_dpto = buscar_ultimo_departamento($conn);

            // 2.2 Función insertar departamento
            insertar_departamento($conn,$cod_dpto, $nombre_dpto);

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
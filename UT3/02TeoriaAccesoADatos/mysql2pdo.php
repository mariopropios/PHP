<?php
    /*Inserción en tabla - mysql PDO*/

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname="empresa";

    try {
        // 1. CONEXIÓN
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 2. TRANSACCIÓN
        $conn->beginTransaction(); // --- Necesario para dividir en bloques las sentencias

        // 2.1. SENTENCIA SQL
        $sql = "INSERT INTO departamento (cod_dpto, nom_dpto) 
            VALUES ('D004', 'DIRECTORES')";

        $sql1 = "INSERT INTO departamento (cod_dpto, nom_dpto) 
            VALUES ('D005', 'INFORMATICA')";

        // 3. EJECUTAR
        $conn->exec($sql);
        $conn->exec($sql1);

        $conn->commit(); // --- Necesario para guardar la inserción
        echo "Departamento añadido correctamente";
    }
    catch(PDOException $e){
        echo $sql . "<br>" . $e->getMessage();
        $conn->rollback();
    }

    // 4. CERRAR CONEXIÓN
    $conn = null;
?>
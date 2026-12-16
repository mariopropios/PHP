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
        $sql = "INSERT INTO empleado (dni, nombre,ape1,ape2,fecha_nac,salario) 
            VALUES ('111222333A', 'JOSE','ALDO','PÉREZ','2023-05-20',34000)";

        $sql1 = "INSERT INTO departamento_empleado (cod_dpto, dni, fecha_ini,fecha_fin) 
            VALUES ('D005', '111222333A','2023-09-20',NULL)";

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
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

        // 2.1. PREPARE
        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nom_dpto) VALUES (:cod_dpto,:nom_dpto)");
        $stmt->bindParam(':cod_dpto', $cod_dpto);
        $stmt->bindParam(':nom_dpto', $nom_dpto);

        // 2.2. INSERT
        $cod_dpto = 'D008';
	    $nom_dpto = 'COMPRAS';
        $stmt->execute();

        // 2.2. OTHER INSERT
        $cod_dpto = 'D009';
	    $nom_dpto = 'VENTAS';
        $stmt->execute();
        
        // 3. COMMIT PARA GUARDAR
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
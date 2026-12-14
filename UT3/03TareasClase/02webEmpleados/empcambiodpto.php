<?php
    include "conexion.php";
    //Para informar que $conn es una variable de conexion.php
    /** @var PDO $conn */

    if(isset($_POST["enviar"])){

        // 1. RECOGEMOS DATOS
        $dni = $_POST["dni"];
        $cod_dpto = $_POST["cod_dpto"];

        // 2. CAMBIAR DEPARTAMENTO
        try{
            // Agarramos el empleado con su dni
            $stmt = $conn->prepare("SELECT cod_dpto FROM emple_depart WHERE dni = :dni AND fecha_fin IS NULL");
            $stmt->bindParam(":dni", $dni);
            $stmt->execute();
            $empleado_a_cambiar = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$empleado_a_cambiar){
                echo ("Ese empleado no tiene departamento asignado actualmente <br>");
            }elseif($empleado_a_cambiar["cod_dpto"] == $cod_dpto){
                echo ("El empleado ya está en ese departamento <br>");
            }else{
                // 2.1 TRANSACCIÓN
                $conn->beginTransaction();

                // 2.2 PREPARE
                $stmt = $conn->prepare("UPDATE emple_depart SET fecha_fin = CURDATE() WHERE dni = :dni AND fecha_fin IS NULL");
                $stmt->bindParam(":dni", $dni);
                $stmt->execute();

                $stmt = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini, fecha_fin) VALUES (:dni, :cod_dpto, CURDATE(), NULL)");
                $stmt->bindParam(":dni", $dni);
                $stmt->bindParam(":cod_dpto", $cod_dpto);
                $stmt->execute();

                // 2.3 COMMIT
                $conn->commit();
                echo "Departamento cambiado correctamente <br>";
            }

        }catch(PDOException  $e){
            $conn->rollback();
            echo "Error: " . $e->getMessage();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambio de departamento</title>
</head>
<body>
    <h1>Cambio de departamento</h1>
</body>
</html>
<?php
    // Cerrar conexión
    $conn = null;
?>
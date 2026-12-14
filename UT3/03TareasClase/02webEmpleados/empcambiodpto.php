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
            /*
            $conn->rollback();
            echo "Error: " . $e->getMessage();
            */
            
            if ($conn->inTransaction()) {
                $conn->rollback();
            }
            echo "Error: " . $e->getMessage();
        }
    }

    // 3. LISTAS PARA EL FORMULARIO
    $stmt = $conn->prepare("SELECT dni, nombre, apellidos FROM empleado ORDER BY apellidos, nombre");
    $stmt->execute();
    $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento ORDER BY nombre_dpto");
    $stmt->execute();
    $departamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <form name="cambio" action="empcambiodpto.php" method="post">
        <label for="dni">DNI del Empleado:</label><br>
        <select id="dni" name="dni" required>
            <?php
                foreach ($empleados as $empleado) {
                    echo "<option value='" . $empleado["dni"] . "'>";
                    echo $empleado["apellidos"] . ", " . $empleado["nombre"];
                    echo "</option>";
                }
            ?>
        </select><br><br>

        <label for="cod_dpto">Nuevo departamento:</label><br>
        <select id="cod_dpto" name="cod_dpto" required>
            <?php
                foreach ($departamentos as $departamento) {
                    echo "<option value='" . $departamento["cod_dpto"] . "'>";
                    echo $departamento["nombre_dpto"];
                    echo "</option>";
                }
            ?>
        </select><br><br>

        <input type="submit" name="enviar" value="enviar">
    </form>
</body>
</html>
<?php
    // Cerrar conexión
    $conn = null;
?>
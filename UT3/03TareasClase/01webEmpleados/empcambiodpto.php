<?php
    include "funciones.php";
    
    // 1. REALIZAMOS CONEXIÓN
    $conn = conexion_base_datos();

    if(isset($_POST["enviar"])){
        

        // 1.1 RECOGEMOS DATOS
        $dni = test_input($_POST["dni"]);
        $cod_dpto = test_input($_POST["cod_dpto"]);

        // 2. BLOQUE CAMBIAR DEPARTAMENTO
        try{
            // 2.1 Funcion buscar empleado (por su dni)
            $empleado_a_cambiar = buscar_empleado_dni($conn,$dni);

            if(!$empleado_a_cambiar){
                echo ("Ese empleado no tiene departamento asignado actualmente <br>");
            }elseif($empleado_a_cambiar["cod_dpto"] == $cod_dpto){
                echo ("El empleado ya está en ese departamento <br>");
            }else{
                // 2.2 TRANSACCIÓN
                $conn->beginTransaction();

                // 2.3 Función cerrar departamento
                cerrar_departamento($conn,$dni);

                // 2.4 Función insertar empleado en departamento
                insertar_empleado_en_departamento($conn,$dni,$cod_dpto);

                // 2.5 COMMIT
                $conn->commit();
                echo "Departamento cambiado correctamente <br>";
            }

        }catch(PDOException  $e){
            $conn->rollback();
            echo "Error: " . $e->getMessage();
        }
    }

    // 3. LISTAS PARA EL FORMULARIO
    $empleados = visualizar_empleados($conn);

    $departamentos = visualizar_departamentos($conn);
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
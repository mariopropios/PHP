<?php
    include "funciones.php";

    // 1. REALIZAMOS CONEXIÓN
    $conn = conexion_base_datos();

    if(isset($_POST["enviar"])){
        // 1. RECOGEMOS DATOS
        $cod_dpto = test_input($_POST["cod_dpto"]);

        // 2. EMPLEADOS ACTUALES DE ESE DEPARTAMENTO
        $empleados_dpto = empleados_actuales_departamento($conn, $cod_dpto);
        
        echo "<h2>Empleados actuales</h2>";

        if (!$empleados_dpto) {
            echo "No hay empleados en ese departamento.<br><br>";
        } else {
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            echo "<tr><th>DNI</th><th>Nombre</th><th>Apellidos</th><th>Salario</th></tr>";

            foreach ($empleados_dpto as $empleado) {
                echo "<tr>";
                echo "<td>" . $empleado["dni"] . "</td>";
                echo "<td>" . $empleado["nombre"] . "</td>";
                echo "<td>" . $empleado["apellidos"] . "</td>";
                echo "<td>" . $empleado["salario"] . "</td>";
                echo "</tr>";
            }

            echo "</table><br>";
        }
    }
    
    // 3. VISUALIZAR DEPARTAMENTOS
    $departamentos = visualizar_departamentos($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados por departamento</title>
</head>
<body>
    <h1>Empleados de un departamento</h1>

    <form name="listado" action="emplistadpto.php" method="post">
        <label for="cod_dpto">Departamento:</label><br>
        <select id="cod_dpto" name="cod_dpto" required>
            <?php
                foreach ($departamentos as $departamento) {
                    echo "<option value='" . $departamento["cod_dpto"] . "'>";
                    echo $departamento["nombre_dpto"];
                    echo "</option>";
                }
            ?>
        </select><br><br>

        <input type="submit" name="enviar" value="mostrar">
    </form>
</body>
</html>
<?php
    // Cerrar conexión
    $conn = null;
?>
<?php
    include "funciones.php";

    if (isset($_POST["enviar"])) {
        // 1. REALIZAMOS CONEXIÓN
        $conn = conexion_base_datos();

        // 1.1 RECOGEMOS DATOS
        $dni = test_input($_POST["dni"]);
        $nombre = test_input($_POST["nombre"]);
        $apellidos = test_input($_POST["apellidos"]);
        $fecha_nac = $_POST["fecha_nac"];
        $salario = $_POST["salario"];
        $cod_dpto = $_POST["cod_dpto"];

        // 2. BLOQUE AÑADIR EMPLEADO
        try {
            // 2.1 TRANSACCIÓN
            $conn->beginTransaction();

            // 2.2 Función insertar empleado
            insertar_empleado($conn,$dni,$nombre,$apellidos,$fecha_nac,$salario);

            // 2.3 Función insertar empleado en departamento
            insertar_empleado_en_departamento($conn,$dni,$cod_dpto);

            // 2.4 COMMIT PARA GUARDAR
            $conn->commit();
            echo "Empleado dado de alta correctamente";

        } catch (PDOException $e) {
            $conn->rollback();
            echo "Error: " . $e->getMessage();
        }
    }

    // 3. DEPARTAMENTOS PARA EL DESPLEGABLE
    $stmt = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento ORDER BY nombre_dpto");
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $departamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta Empleado</title>
</head>
<body>
    <h1>¿Quieres dar de alta a un empleado?</h1>
    <form name="alta_empleado" action="empaltaemp.php" method="post">
        <label for="dni">DNI:</label><br>
        <input type="text" id="dni" name="dni" maxlength="9" required><br><br>

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="apellidos">Apellidos:</label><br>
        <input type="text" id="apellidos" name="apellidos" required><br><br>

        <label for="fecha_nac">Fecha de nacimiento:</label><br>
        <input type="date" id="fecha_nac" name="fecha_nac" required><br><br>

        <label for="salario">Salario:</label><br>
        <input type="number" id="salario" name="salario" min="0" step="0.01" required><br><br>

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

        <input type="submit" name="enviar" value="enviar">
        <input type="reset" value="borrar">
    </form>

</body>
</html>
<?php
    // POR ÚLTIMO CERRAMOS CONEXIÓN
    $conn = null;
?>
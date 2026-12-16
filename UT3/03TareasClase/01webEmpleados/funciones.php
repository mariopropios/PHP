<?php
    //--------- FUNCIONES DE BASE DE DATOS

    // 1. CONEXIÓN A LA BASE DE DATOS
    function conexion_base_datos(){
        // DATOS DE LA BASE DE DATOS
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "empleados";

        try{
            // 1. CONEXIÓN
            $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
            
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;
        } catch (PDOException $e){
            echo "Fallo en la conexión: " . $e->getMessage();

            exit; // Para que no intente ninguna acción si no conectó bien
        }
    }

    // 2. BUSCAR EL ÚLTIMO DEPARTAMENTO Y SUMAR 1
    function buscar_ultimo_departamento($conn){
        // Sacamos último departamento que hay en la BD
        $stmt = $conn -> prepare("SELECT cod_dpto FROM departamento ORDER BY cod_dpto DESC LIMIT 1");
        $stmt->execute();
        // Guardamos ese último departamento en una variable
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $fila = $stmt->fetch();

        // Backend sumar cod_dpto
        if ($fila) {
            // 1º sacamos el número (Quitando el primer carácter)
            $numero = substr($fila["cod_dpto"], 1) + 1;
            // 2º volver a poner los 0 
            $cod_dpto = "D" . str_pad($numero, 3, "0", STR_PAD_LEFT);
        } else {
            $cod_dpto = "D001";
        }

        return $cod_dpto;
    }

    // 3. INSERTAR DEPARTAMENTO
    function insertar_departamento($conn,$cod_dpto, $nombre_dpto){
        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nombre_dpto) VALUES (:cod_dpto,:nombre_dpto)");
        $stmt->bindParam(':cod_dpto', $cod_dpto);
        $stmt->bindParam(':nombre_dpto', $nombre_dpto);
        $stmt->execute();
    }

    // 4. INSERTAR EMPLEADO
    function insertar_empleado($conn,$dni,$nombre,$apellidos,$fecha_nac,$salario){
        $stmt = $conn->prepare("INSERT INTO empleado (dni, nombre, apellidos, fecha_nac, salario) VALUES (:dni, :nombre, :apellidos, :fecha_nac, :salario)");
        $stmt->bindParam(":dni", $dni);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":apellidos", $apellidos);
        $stmt->bindParam(":fecha_nac", $fecha_nac);
        $stmt->bindParam(":salario", $salario);
        $stmt->execute();
    }

    // 5. INSERTAR EMPLEADO EN DEPARTAMENTO
    function insertar_empleado_en_departamento($conn,$dni,$cod_dpto){
        $stmt = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini, fecha_fin) VALUES (:dni, :cod_dpto, CURDATE(), NULL)");
        $stmt->bindParam(":dni", $dni);
        $stmt->bindParam(":cod_dpto", $cod_dpto);
        $stmt->execute();
    }

    // 6. BUSCAR EMPLEADO POR SU DNI
    function buscar_empleado_dni($conn,$dni){
        $stmt = $conn->prepare("SELECT cod_dpto FROM emple_depart WHERE dni = :dni AND fecha_fin IS NULL");
        $stmt->bindParam(":dni", $dni);
        $stmt->execute();
        $empleado_a_cambiar = $stmt->fetch(PDO::FETCH_ASSOC);

        return $empleado_a_cambiar;
    }

    // 7. CERRAR DEPARTAMENTO
    function cerrar_departamento($conn,$dni){
        $stmt = $conn->prepare("UPDATE emple_depart SET fecha_fin = CURDATE() WHERE dni = :dni AND fecha_fin IS NULL");
        $stmt->bindParam(":dni", $dni);
        $stmt->execute();
    }

    // 8. VISUALIZAR FORMULARIO EMPLEADOS
    function visualizar_empleados($conn){
        $stmt = $conn->prepare("SELECT dni, nombre, apellidos FROM empleado ORDER BY apellidos, nombre");
        $stmt->execute();
        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $empleados;
    }

    // 9. VISUALIZAR FORMULARIO DEPARTAMENTOS
    function visualizar_departamentos($conn){
        $stmt = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento ORDER BY nombre_dpto");
        $stmt->execute();
        $departamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $departamentos;
    }

    // 10. EMPLEADOS QUE HAY EN UN DEPARTAMENTO
    function empleados_actuales_departamento($conn, $cod_dpto){
        $stmt = $conn->prepare("SELECT empleado.dni, empleado.nombre, empleado.apellidos, empleado.salario
                                FROM departamento, emple_depart, empleado
                                WHERE departamento.cod_dpto = emple_depart.cod_dpto
                                AND emple_depart.dni = empleado.dni
                                AND emple_depart.fecha_fin IS NULL
                                AND departamento.cod_dpto = :cod_dpto");

        $stmt->bindParam(":cod_dpto", $cod_dpto);
        $stmt->execute();

        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $empleados;
    }
    
    //--------- FUNCIONES DE PROGRAMA

    // 1. LIMPIAR DATOS
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>
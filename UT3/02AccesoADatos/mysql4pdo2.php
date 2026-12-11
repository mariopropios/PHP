<?php
/*SELECTs - mysql PDO*/

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "empresa";

try {
	
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT nom_dpto, nombre, ape1, ape2 
							FROM departamento, departamento_empleado, empleado
							WHERE departamento.cod_dpto=departamento_empleado.cod_dpto
							AND departamento_empleado.dni=empleado.dni
							AND departamento.nom_dpto=:nom_dpto
							AND fecha_fin IS NULL");
	$stmt->bindParam(':nom_dpto',$nombre);
	$nombre= 'CONTABILIDAD';
    $stmt->execute();

    // set the resulting array to associative
     $stmt->setFetchMode(PDO::FETCH_ASSOC);
	 $resultado=$stmt->fetchAll();
	 foreach($resultado as $fila) {
        echo "Dpto: " . $fila["nom_dpto"]. " - Nombre empleado: " . $fila["nombre"]. " ". $fila["ape1"]. " ". $fila["ape2"]."<br>";
     }
}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;

?>
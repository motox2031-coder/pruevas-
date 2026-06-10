<?php

$servidor = "localhost:3306";
$usuario = "root";
$contrasena = "";
$base_de_datos = "pruebas-4";

$conexion = new mysqli($servidor, $usuario, $contrasena, $base_de_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $codigo = $_POST['codigo'];
    $valor_unitario = $_POST['valor_unitario'];
    $unidades = $_POST['unidades'];

    $sql = "INSERT INTO `producto-venta`
            (nombre, codigo, `valor unitario`, unidades)
            VALUES
            ('$nombre', '$codigo', '$valor_unitario', '$unidades')";


    if ($conexion->query($sql) === TRUE) {
        header("Location: ../id.html");
        exit();
    } else {
        echo "Error: " . $conexion->error;
    }
}

$conexion->close();

?>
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
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(nombre, email, password)
            VALUES('$nombre', '$email', '$password')";

    if ($conexion->query($sql) === TRUE) {
        echo "Usuario registrado con éxito";

    } else {
        echo "Error: " . $conexion->error;
    }

}

$conexion->close();

?>
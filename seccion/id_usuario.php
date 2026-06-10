<?php

$conexion = mysqli_connect(
    "localhost:3306",
    "root",
    "",
    "pruebas-4"
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE nombre='$usuario'";

$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {

    $usuario_db = mysqli_fetch_assoc($resultado);

    if (password_verify($contrasena, $usuario_db['password'])) {
        header("Location: ../usuario/id.html");
    exit();
    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no encontrado";
}

?>
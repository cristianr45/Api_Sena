<?php
include 'conexion.php';

$usuario = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

// Buscamos al usuario por su username exacto
$sql = "SELECT * FROM users WHERE username = '$usuario'";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $user_data = mysqli_fetch_assoc($resultado);
    
    // Comparamos la clave ingresada con la contrasela guardada
    if (password_verify($pass, $user_data['password'])) {
        // Cumple con el requerimiento de autenticación satisfactoria
        echo json_encode(["mensaje" => "autenticación satisfactoria"]);
    } else {
        echo json_encode(["mensaje" => "error en la autenticación usuario o contraseña invalida"]);
    }
} else {
    echo json_encode(["mensaje" => "error en la autenticación usuario o contraseña invalida"]);
}
mysqli_close($conexion);
?>
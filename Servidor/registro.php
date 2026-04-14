<?php
include 'conexion.php';

// Recibir datos
$usuario = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

if (!empty($usuario) && !empty($pass)) {
    // Encriptación con BCRYPT
    $password_encriptada = password_hash($pass, PASSWORD_BCRYPT);

    // Se realiza el insert con la clave encriptada
    $sql = "INSERT INTO users (username, password) VALUES ('$usuario', '$password_encriptada')";
    
    if (mysqli_query($conexion, $sql)) {
        echo json_encode(["mensaje" => "Usuario registrado con éxito"]);
    } else {
        echo json_encode(["error" => "Error en BD: " . mysqli_error($conexion)]);
    }
} else {
    echo json_encode(["error" => "Campos vacíos"]);
}
mysqli_close($conexion);
?>
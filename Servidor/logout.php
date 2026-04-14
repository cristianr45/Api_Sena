<?php
// Iniciamos la sesión para poder destruirla
session_start();
session_unset();
session_destroy();

//Se limpia la sesión y se responde al cliente
echo json_encode(["mensaje" => "Sesión cerrada correctamente"]);
?>
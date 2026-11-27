<?php
include("../controlador/ClassUsuarioP.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $correo = $_POST['correo'] ?? ($_POST['email'] ?? '');
    $pw = $_POST['pw'] ?? ($_POST['password'] ?? '');
    
    if (empty($nombre) || empty($correo) || empty($pw)) {
        echo 'Por favor, llena todos los campos requeridos.';
    } else {
        $user = new UsuarioP($correo, $pw, $nombre, $apellido);
        $user->alta();
    }
}
?>



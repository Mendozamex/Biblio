<?php
include("../controlador/ClassUsuarioP.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($nombre) || empty($email) || empty($password)) {
        echo 'Campos requeridos vacíos';
    } else {
        $user = new UsuarioP($email, $password, $nombre, $apellido);
        $user->alta();
    }
}
?>
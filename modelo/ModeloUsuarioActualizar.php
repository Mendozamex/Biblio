<?php
include("../controlador/ClassUsuarioP.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['iduser'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = $_POST['pw'];

    if (empty($nombre) || empty($email) || empty($password)) {
        echo 'Campos requeridos vacíos';
    } else {
        $user = new UsuarioP($email, $password, $nombre, $apellido, $id);
        $user->actualizar();
    }
}
?>
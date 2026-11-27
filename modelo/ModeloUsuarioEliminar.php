<?php
include("../controlador/ClassUsuarioP.php");
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {


    $id = $_GET['id'];
    
    if (empty($id)) {
        echo 'Campos vacios';
    } else {
        $user = new UsuarioP("", "");
        $user->eliminar($id);
    }
}
?>
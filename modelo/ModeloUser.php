<?php
include("../controlador/ClassUsuarioP.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los datos del formulario de login
    $correo = $_POST['email'] ?? '';
    $pw = $_POST['pw'] ?? '';
    
    if (empty($correo) || empty($pw)) {
        echo "<script>alert('Por favor, llena todos los campos.');
        window.location.href = '../index.php'</script>";
    } else {
        // Instanciamos el usuario solo con correo y contraseña (los demás en null)
        $user = new UsuarioP($correo, $pw);
        
        $user->login();
    }
}
?>
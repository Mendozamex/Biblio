<?php

use Dba\Connection;
function conection()
{
    $host = "localhost";
    $port = 3306;
    $user = "root";
    $pass = "";
    $bd = "biblio";
    $conec = mysqli_connect($host, $user, $pass, $bd, $port);
    //Verificar conexion 
    if (!$conec) {
        die("Error de conexion: " . mysqli_connect_error());
    }
    // configurar caracteres que sea utf8
    mysqli_set_charset($conec, "utf8");
    //echo "Conexion exitosa a MYSQL";
    return $conec;

}
//conection();
?>
<?php
class UsuarioP
{
    private $id_user;
    private $nombre;
    private $apellido;
    private $email;
    private $pw;
    private $tipo;
    public function __construct($email, $pw, $nombre = null, $apellido = null, $id_user = null, $tipo = null)
    {
        $this->email = $email;
        $this->pw = $pw;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->id_user = $id_user;
        $this->tipo = $tipo;
    }
    public function login()
   {
        include_once('../modelo/ConexionDB.php');
        $con = conection();

        $emailSeguro = mysqli_real_escape_string($con, $this->email);
        $pwSeguro = mysqli_real_escape_string($con, $this->pw);

        // Consultar si el correo y la contraseña coinciden en la base de datos
        $sql = "SELECT * FROM usuario WHERE email = '$emailSeguro' AND password = '$pwSeguro'";
        $query = mysqli_query($con, $sql);

        if (mysqli_num_rows($query) > 0) {
           
            
            header("Location: ../vista/Dashboard.php");
            exit();
        } else {
            echo "<script>alert('Usuario o contraseña incorrectos');
            window.location.href = '../index.php'</script>";
        }
        
        mysqli_close($con);
    }
    public function alta()
    {
        include_once('../modelo/ConexionDB.php');
        $con = conection();
        
        $sql = "INSERT INTO usuario (nombre, apellido, email, password) VALUES ('$this->nombre', '$this->apellido', '$this->email', '$this->pw')";
        $query = mysqli_query($con, $sql);
        
        if ($query) {
            header("Location: ../vista/Dashboard.php");
            exit();
        } else {
            echo 'Error al agregar: ' . mysqli_error($con);
        }
        
        mysqli_close($con);
    }
    public function eliminar($id)
    {
        include('../modelo/ConexionDB.php');
        $con = conection();
        $sql = "DELETE FROM usuario WHERE id_user = $id";
        $query = mysqli_query($con, $sql);
        if ($query) {
            if (mysqli_affected_rows($con) > 0) {
                echo "<script>alert('Datos incorrectos');
            window.location.href = '../vista/dashboard.php'</script>";
            } else {
                echo 'Error al eliminar' . mysqli_error($con);

            }
        } else {
            echo 'Error al eliminar' . mysqli_error($con);
        }
        mysqli_close($con);
    }
    public function actualizar()
    {
    include_once('../modelo/ConexionDB.php');
        $con = conection();
        
        $sql = "UPDATE usuario SET nombre = '$this->nombre', apellido = '$this->apellido', email = '$this->email', password = '$this->pw' WHERE id_user = '$this->id_user'";
        $query = mysqli_query($con, $sql);
        
        if ($query) {
            header("Location: ../vista/Dashboard.php");
            exit();
        } else {
            echo 'Error al actualizar: ' . mysqli_error($con);
        }
        
        mysqli_close($con);
    }
}
?>
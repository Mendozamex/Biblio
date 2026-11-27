<?php
include("../controlador/ClassUsuarioP.php");
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {


    $id = $_GET['id'];
    $nombre = "";
    $apellido = "";
    $email = "";
    $pw = "";
    $pw2 = "";
    include_once('../modelo/ConexionDB.php');
    $con = conection();
    $sql = "SELECT * FROM usuario WHERE id_user = $id";
    $query = mysqli_query($con, $sql);

    if ($query && mysqli_num_rows($query) > 0) {
        $datos = mysqli_fetch_assoc($query);
        $nombre = $datos['nombre'];
        $apellido = $datos['apellido'];
        $email = $datos['email'];
        $pw = $datos['password'];
        $pw2 = $datos['password'];
    }
    mysqli_close($con);

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
</head>

<body>
    <h2 style="text-align: center; color: red">ACTUALIZAR DATOS DE USUARIO DEL ID <?= $id ?></h2>
    <div style="max-width: 40%; margin: 0 auto;">
        <div class="card">
            <form class="form" style="padding: 2%" method="POST" action="../modelo/ModeloUsuarioActualizar.php">
                <input readonly class="form-control" name="iduser" value="<?= $id ?>">
                <label class="form-label">Nombre</label>
                <input required class="form-control" name="nombre" value="<?= $nombre ?>" />

                <label class="form-label">Apellido</label>
                <input class="form-control" name="apellido" value="<?= $apellido ?>" />

                <label class="form-label">Correo</label>
                <input required class="form-control" name="email" value="<?= $email ?>" />

                <label class="form-label">Contraseña</label>
                <input required class="form-control" type="password" name="pw" value="<?= $pw ?>" />

                <label class="form-label">Confirmar Contraseña</label>
                <input required class="form-control" type="password" name="pw2" value="<?= $pw2 ?>" />

                <label class="form-label">Tipo usuario</label>
                <select required class="form-control" name="tipo">
                    <option value="1">Alumno</option>
                    <option value="2">Maestro</option>
                    <option value="3">Admin</option>
                </select>
                <br />
                <button class="btn-outline theme-danger" type="submit">Registrar</button>
                <button class="btn-outline theme-danger" type="Reset">Cancelar</button>
            </form>
        </div>
    </div>
</body>

</html>
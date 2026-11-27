<?php
include ("../modelo/ConexionDB.php");
$con = conection();
$sql = "SELECT * FROM usuario";
$query = mysqli_query($con, $sql);
$total = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
</head>

<body>
    <h2>Bienvenido al panel de control</h2>
    <br/>
    <br/>
    <br/>
    <div style="max-width: 70%; margin: 0 auto">
        <h2>Usuarios</h2>
        <h3>Total: <?=$total?> </h3>
        
        <!-- Botón de Agregar Usuario agregado aquí -->
<a href="FormularioUsuario.php" class="btn btn-success" style="margin-bottom: 15px; display: inline-block;">Agregar Usuario</a>
        <table class="table table-striped table-bordered border-primary">
            <thead>
                <tr>
                    <th>ID_User</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Acción</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while($row = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td><?= $row['id_user'] ?></td>
                    <td><?= $row['nombre'] ?></td>
                    <td><?= $row['apellido'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['password'] ?></td>
                    <td>
                        <a class="btn-outline theme-primary" href="FormularioUsuarioActualizar.php?id=<?= $row['id_user'] ?>">Editar</a> 
                    </td>
                    <td>
                        <a class="btn-outline theme-danger" onclick="return confirm ('¿Deseas eliminar este usuario?')" href="../modelo/ModeloUsuarioEliminar.php?id=<?= $row['id_user'] ?>">Eliminar</a>
                    </td>
                </tr>
                <?php
                } 
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BibliotecaUTRM</title> <!-- este es el titulo del la paguina, pero de parte de arriba-->
    <Link rel="stylesheet" href="src/css/style.css">
</head>
<!-- Estre es el cuerpo del html y para la pagina web -->

<body>
    <!-- el h1 es para el titulo de la paguina -->
    <h1 id="titulo" style="color: blue;">
        Bienvenido
    </h1><!-- aqui termina, se abre con <h1> y se cierra con </h1> -->

    <div class="card" id="contenedorform"> 
        <!-- el div inicia aqui-->
        <div class="card-body">
            <form method="POST" action="modelo/ModeloUser.php"> 
                <label class="form-label">Email</label>

                <input class="form-control" name="email" placeholder="admin@admin.com" type="Email" required/>
                <label class="form-label" required>password</label>

                <input class="form-control" name="pw" placeholder="*******" type="password" />
                <div class="text-center mt-3" style=" margin-top:2%;" >
                    <button type="submit" class="btn-outline theme-primary"> Login </button>
                    <button type="reset" class="btn-outline theme-primary"> Cancelar </button> <br>
                    
                </div>
            </form><!-- aqui termina el formaulario -->
        </div>
    </div> 

</body>
<footer>
</footer>

</html>
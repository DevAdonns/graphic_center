<?php
require_once("admin/connection/conexion.php");
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $usuario = $_POST['usuario'];
    $contraseña = hash("sha256",$_POST['contraseña']);

    $sql = "SELECT Usuario.id, Usuario.contraseña FROM usuario WHERE usuario = '$usuario' AND contraseña = '$contraseña'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        session_start();
        $_SESSION['usuario'] = $usuario;
        $_SESSION['logueado'] = true;
        
        header("Location: admin/inicio.php");
    }else{
        $msj = "Usuario o Contraseña Incorrecta";
    }
}

?>
 
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar Sesion</title>
        <link rel="stylesheet" href="admin/css/bootstrap.min.css">
        <link rel="stylesheet" href="admin/css/style.css">
        <link rel="icon" href="admin/css/icons/logo.png">
        
    </head>

    <body>
        <main>
            <section class="container text-center">
                <div class="card text-center"
                    style="width: 30rem; margin-top: 5rem; margin-bottom: 5rem; margin-left: auto; margin-right:auto; border-radius: 10px;border: 4px solid #627988ff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                    <?php
                    if(isset($msj)) { ?>
                        <div class="alert alert-danger shake-horizontal" style="margin: 10px;" role="alert">
                            <?php echo $msj; ?>
                        </div>
                    <?php } ?>
                    
                    <div class="card-header">
                        <strong>Iniciar Seccion</strong>
                    </div>

                    <div class="card-body text-center">
                        <h4 class="card-title">Login</h4>

                        <form action="index.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="usuario" class="form-label"><strong>Usuario: </strong></label>
                                <input type="text" class="form-control text-center" name="usuario" id="usuario"
                                    aria-describedby="helpId" placeholder="Escriba el usuario " required />
                            </div>

                            <div class="mb-3">
                                <label for="contraseña" class="form-label"><strong>Contraseña: </strong></label>
                                <input type="password" class="form-control text-center" name="contraseña"
                                    id="contraseña" aria-describedby="helpId" placeholder="Escriba su contraseña" required />
                            </div>

                            <input type="submit" value="Entrar" class="btn btn-success">

                            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
                        </form>
                    </div>

                    <div class="card-footer text-muted"></div>
                </div>
            </section>

        
        </main>
    <footer class="text-center p-3" style="color: white; width: 100%;">
            <p> 2025. Todos los derechos reservados.</p>
    </footer>

        
    </body>
</html>
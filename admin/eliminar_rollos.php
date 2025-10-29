<?php include_once ('templates/header.php'); ?>
<?php
if($_SERVER["REQUEST_METHOD"] === "POST"){
    include_once("connection/conexion.php");
    $txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
    $rollos_a_eliminar = (isset($_POST['rollos_a_eliminar'])) ? $_POST['rollos_a_eliminar'] : "";

    // Obtener la cantidad actual de rollos y cantidad disponible del producto
    $sql_rollos = "SELECT * FROM Productos WHERE id = $txtID";
    $result_rollos = mysqli_query($conn,$sql_rollos);

    if(mysqli_num_rows($result_rollos) > 0){
        $row = mysqli_fetch_assoc($result_rollos); 
        $rollos_disponibles = $row['rollos_disponibles'];
        $cantidad_disponible = $row['rollos_disponibles'];
        // Verificar si hay la cantidad disponible
        if($rollos_a_eliminar <= $rollos_disponibles ){
            $rollos_nuevos = $rollos_disponibles- $rollos_a_eliminar;
            $cantidad_nueva = $cantidad_disponible - ($rollos_a_eliminar * 30);
            
            // Actualizar la base de datos con los nuevos valores
            $sql_eliminar="UPDATE productos SET rollos_disponibles = $rollos_nuevos, cantidad_disponible = $cantidad_nueva WHERE id = $txtID";
            $result_eliminar = $conn->query($sql_eliminar);

            if(isset($result_eliminar)){
            echo '<script>alert("Rollos eliminados exitosamente");</script>';
            echo '<script>window.location.href = "ver_productos.php";</script>';
            } else {
            echo "Error al actualizar el producto: " . $conn->error;
            }
        }else{
            echo '<script>alert("No hay rollos suficientes para hacer esta acción");</script>';
        }
    }
}

?>

<div class="card" style=" width:80%; border: 1px solid #4e5d6cff;">
    <div class="card-body">
        <h1 class="card-title"><strong>Eliminar Rollos</strong></h1>
            <form action="eliminar_rollos.php" method="post">
                <div class="mb-3">
                <input type="hidden" name="txtID" value="<?php echo (isset($_GET["txtID"])) ? $_GET["txtID"] : ""; ?>">
                
                <label for="rollos_a_eliminar"><strong>Rollos a Eliminar:</strong></label>
                <input type="number" id="rollos_a_eliminar" name="rollos_a_eliminar" required class="form-control">
                </div>
                
                <div class="mb-3 btn-group">
                <input type="submit" value="Eliminar" class="form-control btn btn-success" style="border: 1px solid #4e5d6cff;">
                <a class="btn btn-primary" href="ver_productos.php" role="button" style="border: 1px solid #4e5d6cff;">Cancelar</a>
                </div>
                
            </form>
    </div>
</div>

<?php include_once ('templates/footer.php'); ?>
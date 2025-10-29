<?php include_once("connection/conexion.php"); ?>
<?php
if($_SERVER["REQUEST_METHOD"] === "GET"){
    $id_venta= (isset($_GET["txtID"])) ? $_GET["txtID"] : "";

    try{
        $conn->begin_transaction();
        $sql_consultar = "SELECT * FROM ventas WHERE id = '$id_venta'";
        $result_consultar = $conn->query($sql_consultar);

        if(mysqli_num_rows($result_consultar) > 0){
            $row = mysqli_fetch_assoc($result_consultar);
            $id_producto = $row["id_producto"];
            $cantidad_vendida = $row["cantidad_vendida"];
        }else{
            throw new Exception("No se encontro la venta").$conn->error();
        }
        // eliminar la venta
        $eliminar_venta = "DELETE FROM ventas WHERE id = '$id_venta'";
        $eliminar_venta_result= $conn->query($eliminar_venta);
        if(isset($eliminar_venta_result)){
            $sql_consultar_producto = "SELECT * FROM productos WHERE id = '$id_producto'";
            $result_producto= $conn->query($sql_consultar_producto);
            if(isset($result_producto)){
                $row_producto = mysqli_fetch_assoc($result_producto);
                $cantidad_disponible = $row_producto["cantidad_disponible"];
                $cantidad_nueva = $cantidad_disponible + $cantidad_vendida;
                // Actualizar cantidad disponible del producto
                $sql_actualizar = "UPDATE productos SET cantidad_disponible = $cantidad_nueva WHERE id = '$id_producto'";
                mysqli_query($conn,$sql_actualizar);
            }else{
                throw new Exception("No se encontro el producto").$conn->error();
            }
        }else{
            throw new Exception("No se pudo eliminar la venta").$conn->error();
        }

        $conn->commit();

        echo '<script>alert("La venta asociada al producto ha sido eliminada correctamente."); window.location.href = "ver_ventas.php";</script>';
    }catch(Exception $e){
        $conn->rollback();

        echo '<script>alert("Error: ' . $e->getMessage() . '"); window.location.href = "ver_ventas.php";</script>';
    }
}












?>
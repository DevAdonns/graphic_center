<?php
include_once 'templates/header.php';
include_once 'connection/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validar y normalizar el id recibido
    $id_producto = (isset($_GET['txtID'])) ?  ($_GET['txtID']) : "";

    // Eliminar el producto y manejar la restricción de clave externa
    try {
        $conn->begin_transaction();
        
        // Eliminar primero las ventas asociadas al producto
        $sql_delete_ventas = "DELETE FROM Ventas WHERE id_producto = {$id_producto}";
        $result_delete_ventas = $conn->query($sql_delete_ventas);
        if (!isset($result_delete_ventas)) {
            throw new Exception('Error al eliminar las ventas asociadas: ' . $conn->error);
        }

        // Luego eliminar el producto
        $sql_eliminar_producto = "DELETE FROM Productos WHERE id = {$id_producto}";
        $result_delete_producto = mysqli_query($conn,$sql_eliminar_producto);
        if (!isset($result_delete_producto)) {
            throw new Exception('Error al eliminar el producto: ' . $conn->error);
        }

        // Confirmar la transacción si todo fue exitoso
        $conn->commit();

        // Mostrar mensaje de éxito y redirigir
        echo '<script>alert("El producto y las ventas asociadas han sido eliminados correctamente."); window.location.href = "ver_productos.php";</script>';
        
    } catch (Exception $e) {
        // Revertir la transacción si hubo algún error
        $conn->rollback();

        // Mostrar mensaje de error
        $mensaje_error = addslashes($e->getMessage());
        echo '<script>alert("Error: ' . $mensaje_error . '"); window.location.href = "ver_productos.php";</script>';
    }
}

include_once 'templates/footer.php';
?>
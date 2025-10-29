<?php include_once("templates/header.php"); ?>
<?php include_once("connection/conexion.php"); ?>

<?php
// Obtener la venta actual
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $venta_id   = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    $sql_venta  = "SELECT Ventas.id, Ventas.fecha, Ventas.id_producto, Ventas.cantidad_vendida, Ventas.precio_total, Ventas.metodo_de_pago, Ventas.descripcion FROM Ventas WHERE Ventas.id = $venta_id";
    $result_venta = $conn->query($sql_venta);

    if ($result_venta->num_rows > 0) {
        $row_venta = mysqli_fetch_assoc($result_venta);
        $id            = $row_venta['id'];
        $fecha         = $row_venta['fecha'];
        $id_producto   = $row_venta['id_producto'];
        $cantidad_vendida = $row_venta['cantidad_vendida'];
        $precio_total  = $row_venta['precio_total'];
        $metodo_de_pago = $row_venta['metodo_de_pago'];
        $descripcion   = $row_venta['descripcion'];
    } else {
        echo "No se encontró la venta.";
    }
}

// recoger los datos del formulario al enviarlo
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $venta_id               = (isset($_POST['ID'])) ? $_POST['ID'] : "";
    $fecha                  = (isset($_POST['fecha'])) ? $_POST['fecha'] : "";
    $id_producto            = (isset($_POST['id_producto'])) ? $_POST['id_producto'] : "";
    $cantidad_vendida_nueva = (isset($_POST['cantidad_vendida'])) ? $_POST['cantidad_vendida'] : "";
    $metodo_de_pago         = (isset($_POST['metodo_de_pago'])) ? $_POST['metodo_de_pago'] : "";
    $descripcion            = (isset($_POST['descripcion'])) ? $_POST['descripcion'] : "";

    // Obtener la cantidad disponible actual del producto
    $sql_producto   = "SELECT Productos.cantidad_disponible FROM Productos WHERE Productos.id = $id_producto";
    $result_producto = $conn->query($sql_producto);

    if ($result_producto->num_rows > 0) {
        $row_producto              = mysqli_fetch_assoc($result_producto);
        $cantidad_disponible_actual = $row_producto['cantidad_disponible'];

        $cantidad_nueva = $cantidad_disponible_actual + ($cantidad_vendida_anterior - $cantidad_vendida_nueva); // Sumar la cantidad vendida anterior

        // Calcular la diferencia de cantidad vendida
        $diferencia_cantidad = $cantidad_vendida_nueva - $cantidad_vendida;

        // Validar si la nueva cantidad vendida excede la cantidad disponible
        if ($diferencia_cantidad > $cantidad_disponible_actual) {
            echo '<script>alert("La cantidad vendida excede la cantidad disponible del producto."); history.go(-1);</script>';
            exit; // Detener la ejecución si la nueva cantidad excede la disponible
        }
    } else {
        echo "Producto no encontrado.";
    }

    // Actualizar la venta
    $sql_update = "UPDATE Ventas 
                   SET fecha = '$fecha', id_producto = '$id_producto', cantidad_vendida = '$cantidad_vendida_nueva', 
                       metodo_de_pago = '$metodo_de_pago', descripcion = '$descripcion' 
                   WHERE id = $venta_id";

    if ($conn->query($sql_update) === TRUE) {
        // Actualizar la cantidad disponible del producto
        $sql_update_producto = "UPDATE Productos 
                                SET cantidad_disponible = $cantidad_nueva 
                                WHERE id = $id_producto";

        if ($conn->query($sql_update_producto) === TRUE) {
            echo '<script>alert("Venta actualizada correctamente."); window.location.href = "ver_ventas.php";</script>';
        } else {
            echo '<script>alert("Error al actualizar la cantidad disponible del producto."); history.go(-1);</script>';
        }
    } else {
        echo '<script>alert("Error al actualizar la venta."); history.go(-1);</script>';
    }
}
?>

<div class="card text-center"
     style="width: 30rem; margin-top: 1rem; margin-bottom: 2rem; margin-left: auto; margin-right:auto; border-radius: 10px;border: 4px solid #627988ff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
    <div class="card-body text-center">
        <h4 class="card-title">Editar Venta</h4>

        <form action="editar_venta.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="ID" value="<?php echo $venta_id; ?>" />

            <div class="mb-3">
                <label for="fecha" class="form-label"><strong>fecha: </strong></label>
                <input
                    type="date"
                    class="form-control text-center"
                    name="fecha"
                    id="fecha"
                    aria-describedby="helpId"
                    max="<?php echo date('Y-m-d'); ?>"
                    required
                    value="<?php echo date('Y-m-d'); ?>"
                />
            </div>

            <div class="mb-3">
                <label for="id_producto">Producto:</label>
                <select id="id_producto" name="id_producto" class='form-select' required>
                    <?php
                    // Mostrar lista de productos:
                    $sql_productos    = "SELECT Productos.id, Productos.codigo, Productos.tipo_producto, Productos.cantidad_disponible FROM Productos";
                    $result_productos = $conn->query($sql_productos);

                    if ($result_productos->num_rows > 0) {
                        foreach ($result_productos as $row) {
                            $selected = ($row['id'] == $id_producto) ? 'selected' : '';
                            echo "<option value='" . $row["id"] . "' $selected>" . $row["codigo"] . " (" . $row["tipo_producto"] . ") (Disponible: " . $row["cantidad_disponible"] . " metros)</option>";
                        }
                    } else {
                        echo "<option value=''>No hay productos disponibles</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="cantidad_vendida">Cantidad Vendida (en metros):</label>
                <input
                    type="number"
                    step="0.01"
                    id="cantidad_vendida"
                    name="cantidad_vendida"
                    class="form-control text-center"
                    value="<?php echo $row_venta['cantidad_vendida']; ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="metodo_de_pago">Método de Pago:</label>
                <select id="metodo_de_pago" name="metodo_de_pago" class="form-select" required>
                    <option value="Dollar" <?php echo ($metodo_de_pago === 'Dollar') ? 'selected' : 'Dollar'; ?>>Dollar</option>
                    <option value="Efectivo Bs" <?php echo ($metodo_de_pago === 'Efectivo Bs') ? 'selected' : 'Efectivo Bs'; ?>>Efectivo Bs</option>
                    <option value="Pago Movil" <?php echo ($metodo_de_pago === 'Pago Movil') ? 'selected' : 'Pago Movil'; ?>>Pago Movil</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4" class="form-control" required><?php echo $descripcion; ?></textarea>
            </div>

            <input type="submit" value="Guardar Cambios" class="btn btn-success">
            <a class="btn btn-primary" href="ver_ventas.php" role="button">Cancelar</a>
        </form>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<?php include_once("templates/footer.php"); ?>
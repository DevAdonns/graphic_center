<?php include_once("templates/header.php"); ?>
<?php include_once("connection/conexion.php"); ?>

<?php
// Recoger los datos del formulario al enviarlo
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fecha = $_POST["fecha"];
    $id_producto = $_POST["id_producto"];
    $cantidad_vendida = floatval($_POST["cantidad_vendida"]);
    $descripcion = $_POST["descripcion"];
    $metodo_de_pago = $_POST["metodo_de_pago"];

    // Obtener el precio y el precio por metro del producto seleccionado
    $sql_precio = "SELECT productos.precio_por_metro, productos.precio, productos.cantidad_disponible, productos.tipo_producto FROM Productos WHERE id = '$id_producto'";
    $result_precio = $conn->query($sql_precio);

    if ($result_precio->num_rows > 0) {
        $row = $result_precio->fetch_assoc();
        $precio_por_metro = floatval($row['precio_por_metro']);
        $precio = floatval($row['precio']);
        $cantidad_disponible = $row['cantidad_disponible'];
        $tipo_producto = $row['tipo_producto'];

        // Validar si la cantidad vendida es mayor que la cantidad disponible
        if ($cantidad_vendida > $cantidad_disponible) {
            echo '<script>alert("La cantidad disponible es insuficiente para completar la venta."); history.go(-1);</script>';
            exit; // Detener la ejecución si la cantidad vendida es mayor que la disponible
        }

        // Calcular el precio total
        if ($tipo_producto == 'vinil') {
            $precio_total = $cantidad_vendida * $precio_por_metro;
        } else {
            $precio_total = $cantidad_vendida * $precio;
        }

        // Registrar la venta
        $sql_venta = "INSERT INTO Ventas (fecha, id_producto, cantidad_vendida, precio_total, metodo_de_pago, descripcion) 
                      VALUES ('$fecha', '$id_producto', '$cantidad_vendida', '$precio_total', '$metodo_de_pago', '$descripcion')";

        if ($conn->query($sql_venta) === TRUE) {
            // Actualizar la cantidad disponible del producto
            $nueva_cantidad_disponible = $cantidad_disponible - $cantidad_vendida;
            $sql_update_producto = "UPDATE Productos SET cantidad_disponible = $nueva_cantidad_disponible WHERE id = $id_producto";

            if ($conn->query($sql_update_producto) === TRUE) {
                echo '<script>alert("Venta registrada exitosamente"); window.location.href = "ver_ventas.php";</script>';
            } else {
                echo "Error al actualizar el producto: " . $conn->error;
            }
        } else {
            echo "Error al registrar la venta: " . $sql_venta . "<br>" . $conn->error;
        }
    } else {
        echo "Producto no encontrado";
    }

    $conn->close();
}
?>

<script>
    function mostrarCampos() {
        var productoSeleccionado = document.getElementById('id_producto').value;
        var tipoProducto = document.querySelector('option[value="' + productoSeleccionado + '"]').dataset.tipo;

        var todosLosCampos = document.querySelectorAll('.campos');
        todosLosCampos.forEach(campo => campo.style.display = 'none');

        if (tipoProducto === 'vinil') {
            document.getElementById('vinil_campos').style.display = 'block';
        } else if (tipoProducto === 'lamina_acrilico') {
            document.getElementById('acrilico_campos').style.display = 'block';
        } else if (tipoProducto === 'lamina_pvc') {
            document.getElementById('pvc_campos').style.display = 'block';
        } else if (tipoProducto === 'impresion_tabloide') {
            document.getElementById('tabloide_campos').style.display = 'block';
        }
    }

    // Llamar a mostrarCampos al cargar la página
    window.onload = function() {
        mostrarCampos();
    };
</script>

<div class="card text-center"
     style="width: 30rem; margin-top: 1rem; margin-bottom: 2rem; margin-left: auto; margin-right:auto; border-radius: 10px;border: 4px solid #627988ff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
    <div class="card-body text-center">
        <h4 class="card-title">Agregar Venta</h4>

        <form action="agregar_venta.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="ID" value="<?php echo $venta_id; ?>" />

            <div class="mb-3">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" required max="<?php echo date('Y-m-d'); ?>" class="form-control text-center">
            </div>

            <div class="mb-3">
                <label for="id_producto">Producto:</label>
                <select id="id_producto" name="id_producto" onchange="mostrarCampos()" required class='form-select'>
                    <option value="">Seleccione una opción</option>
                    <?php
                    $sql_productos    = "SELECT Productos.id, Productos.codigo, Productos.tipo_producto, Productos.cantidad_disponible FROM Productos";
                    $result_productos = $conn->query($sql_productos);
                    if ($result_productos->num_rows > 0) {
                        foreach($result_productos as $row) {
                            echo "<option value='" . $row["id"] . "' data-tipo='" . $row["tipo_producto"] . "'>" . $row["codigo"] . " (" . $row["tipo_producto"] . ") - Disponible: " . $row["cantidad_disponible"] . " metros</option>";
                        }
                    } else {
                        echo "<option value=''>No hay productos disponibles</option>";
                    }
                    ?>
                </select>
            </div>

            <div id="vinil_campos" class="mb-3 campos" style="display: none;">
                <label for="cantidad_vendida">Cantidad Vendida (en metros):</label>
                <input type="number" step="0.01" id="cantidad_vendida" name="cantidad_vendida" class="form-control">
            </div>

            <div id="acrilico_campos" class="mb-3 campos" style="display: none;">
                <label for="cantidad_vendida">Cantidad Vendida:</label>
                <input type="number" step="0.01" id="cantidad_vendida" name="cantidad_vendida" class="form-control">
            </div>

            <div id="pvc_campos" class="mb-3 campos" style="display: none;">
                <label for="cantidad_vendida">Cantidad Vendida:</label>
                <input type="number" step="0.01" id="cantidad_vendida" name="cantidad_vendida" class="form-control">
            </div>

            <div id="tabloide_campos" class="mb-3 campos" style="display: none;">
                <label for="cantidad_vendida">Cantidad Vendida:</label>
                <input type="number" step="0.01" id="cantidad_vendida" name="cantidad_vendida" class="form-control">
            </div>

            <div class="mb-3">
                <label for="metodo_de_pago">Método de Pago:</label>
                <select id="metodo_de_pago" name="metodo_de_pago" required class='form-select'>
                    <option value="">Seleccione una opción</option>
                    <option value="Dollar">Dollar</option>
                    <option value="Efectivo Bs">Efectivo Bs</option>
                    <option value="Pago Movil">Pago Móvil</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="descripcion">Descripción de la venta:</label>
                <textarea id="descripcion" name="descripcion" rows="4" required class="form-control"></textarea>
            </div>

            <input type="submit" value="Registrar Venta" class="btn btn-success">
            <a class="btn btn-primary" href="ver_ventas.php" role="button">Cancelar</a>
        </form>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<?php include_once("templates/footer.php"); ?>

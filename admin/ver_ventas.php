<?php include_once("templates/header.php"); ?>
<?php include_once("connection/conexion.php"); ?>
<?php
if($_SERVER["REQUEST_METHOD"] === "GET"){
$fecha_seleccionada = (isset($_GET['fecha'])) ? $_GET['fecha'] : "-";
}
$sql = "SELECT Ventas.id, Ventas.fecha, Productos.codigo , Ventas.cantidad_vendida, Ventas.precio_total, Ventas.metodo_de_pago, Ventas.descripcion 
            FROM Ventas 
            INNER JOIN Productos ON Ventas.id_producto = Productos.id 
            WHERE Ventas.fecha = '$fecha_seleccionada'";
    $result_ventas = $conn->query($sql);
    if(mysqli_num_rows($result_ventas) > 0){
        $row_ventas = mysqli_fetch_assoc($result_ventas);
    }
?>

<br>
<h4 class="text-center"><strong>Ventas - Tienda de Vinil e Impresión</strong></h4>
<br>
<a id="" class="btn btn-success" href="agregar_venta.php" role="button">Agregar Venta</a>
<br />
<br />

<!-- Seleccionar Fecha -->
<div class="card" style="border-top:1px solid red";>
    <div class="card-header">
        <h4>Seleccionar Fecha:</h4>
        <div class="mb-3">
        <form action="ver_ventas.php" method="get" class="select-form" style="width: 20%;">
            <select name="fecha"  class="form-select" onchange="this.form.submit()" >
                <?php 
                $sql = "SELECT DISTINCT fecha FROM ventas ORDER BY fecha DESC";
                $result_fechas = $conn->query($sql);
                foreach ($result_fechas as $row) { ?>
                     <option value="<?php echo $row["fecha"]; ?>" <?php echo ($row["fecha"] === $fecha_seleccionada) ? 'selected' : ''; ?>><?php echo $row["fecha"]; ?></option>
                        <?php } ?>
            </select>
        </div>
    </div>

    <div class="card-body" >
        <div class="table-responsive-sm">
            <h4>Ventas del <?php echo isset($fecha_seleccionada) ? $fecha_seleccionada : 'hoy'; ?></h4>
            <table class="table table-primary">
                <thead>
                    <tr>
                        <th>Fecha</th>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Cantidad Vendida</th>
                            <th>Precio Total</th>
                            <th>Método de Pago</th>
                            
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    if ($result_ventas->num_rows > 0) {
                        
                            echo "<tr>";
                            echo "<td>" . $row_ventas ['fecha'] . "</td>";
                            echo "<td>" . $row_ventas ['codigo'] . "</td>";
                            echo "<td>" . $row_ventas ['descripcion'] . "</td>";
                            echo "<td>$" . $row_ventas ['cantidad_vendida'] . "</td>";
                            echo "<td>" . $row_ventas ['precio_total'] . "</td>";
                            echo "<td>" . $row_ventas ['metodo_de_pago'] . "</td>";
                            echo "<td class='d-flex gap-2 btn-group' role='group' aria-label='Basic example' style='margin-bottom:4px; border:1px solid gray;'>"
                                . "<a class='btn btn-info' href='editar_venta.php?txtID=" . $row_ventas ['id'] . "'>Editar Venta</a>"
                                . "<a class='btn btn-danger' href='eliminar_venta.php?txtID=" . $row_ventas ['id'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar Venta</a>"
                                . "</td>";
                            echo "</tr>";
                          
                    } else {
                        echo "<tr><td>No hay ventas disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<?php include_once("templates/footer.php"); ?>

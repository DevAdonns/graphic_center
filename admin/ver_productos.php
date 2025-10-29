<?php include_once("templates/header.php"); ?>
<?php include_once("connection/conexion.php"); ?>

<br>
<h4 class="text-center"><strong>Productos - Tienda de Vinil e Impresión</strong></h4>
<br>
<a id="" class="btn btn-success" href="agregar_producto.php" role="button">Agregar Producto</a>
<br />
<br />

<!-- Vinil -->
<div class="card" style="border-top:1px solid red";>
    <div class="card-header">
        
        
        <h4>Vinil</h4>
    </div>

    <div class="card-body" >
        <div class="table-responsive-sm">
            <table class="table table-primary">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Bobina</th>
                        <th>Precio por Metro</th>
                        <th>Cantidad Disponible (Metros)</th>
                        <th>Rollos Disponibles</th>
                        <th>Color</th>
                        <th>Cantidad Mínima</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_vinil = "SELECT * FROM Productos WHERE tipo_producto = 'vinil' ORDER BY id ASC LIMIT 4";
                    $result_vinil = mysqli_query($conn, $sql_vinil);
                    
                    if ($result_vinil->num_rows > 0) {
                        foreach ($result_vinil as $row) {
                            // Calcular cantidad de rollos disponibles
                            $metros_por_rollo   = 30;
                            $cantidad_metros    = $row['cantidad_disponible'];
                            $rollos_disponibles  = floor($cantidad_metros / $metros_por_rollo);

                            echo "<tr>";
                            echo "<td>" . $row['codigo'] . "</td>";
                            echo "<td>" . $row['descripcion'] . "</td>";
                            echo "<td>" . $row['bobina'] . "</td>";
                            echo "<td>$" . $row['precio_por_metro'] . "</td>";
                            echo "<td>" . $row['cantidad_disponible'] . "</td>";
                            echo "<td>" . $rollos_disponibles . "</td>";
                            echo "<td>" . $row['color'] . "</td>";
                            echo "<td>" . $row['cantidad_minima'] . "</td>";
                            echo "<td class='d-flex gap-2 btn-group' role='group' aria-label='Basic example' style='margin-bottom:4px; border:1px solid gray;'>"
                                . "<a class='btn btn-info' href='editar_producto.php?txtID=" . $row['id'] . "'>Editar Producto</a>"
                                . "<a class='btn btn-danger' href='eliminar_producto.php?txtID=" . $row['id'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar Producto</a>"
                                . "<a href='eliminar_rollos.php?txtID=" . $row['id'] . "' class='btn btn-danger'>Restar Rollo</a>"
                                . "<a href='agregar_rollos.php?txtID=" . $row['id'] . "' class='btn btn-success'>Sumar Rollos</a>"
                                . "</td>";
                            echo "</tr>";
                          
                           
                        }
                    } else {
                        echo "<tr><td>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<br />
<br />

 <!-- Lámina Acrílico -->
<div class="card" style="border-top:1px solid red";>
    <div class="card-header">
       
        
        <h4>Lámina Acrílico</h4>
    </div>

    <div class="card-body">
        <div class="table-responsive-sm">
            <table class="table table-primary">
                <thead>
                    <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Cantidad Disponible</th>
                    <th>Color</th>
                    <th>Grosor</th>
                    <th>Cantidad Mínima</th>
                    <th>Precio</th>
                    <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_lamina_acrilico = "SELECT * FROM Productos WHERE tipo_producto = 'lamina_acrilico' ORDER BY id ASC LIMIT 3";
                    $result_lamina_acrilico = $conn->query($sql_lamina_acrilico);
                    
                    if ($result_lamina_acrilico->num_rows > 0) {
                        foreach ($result_lamina_acrilico as $row) {
                           
                            echo "<tr>";
                            echo "<td>" . $row['codigo'] . "</td>";
                            echo "<td>" . $row['descripcion'] . "</td>";
                            echo "<td>" . $row['cantidad_disponible'] . "</td>";
                            echo "<td>" . $row['color'] . "</td>";
                            echo "<td>" . $row['grosor_lamina_acrilico'] . "</td>";
                            echo "<td>" . $row['cantidad_minima'] . "</td>";
                            echo "<td>" . $row['precio'] . "</td>";

                            echo "<td class='d-flex gap-2 btn-group' role='group' aria-label='Basic example' style='border:1px solid gray;'>"
                                . "<a class='btn btn-info' href='editar_producto.php?txtID=" . $row['id'] . "'>Editar Producto</a>"
                                . "<a class='btn btn-danger' href='eliminar_producto.php?txtID=" . $row['id'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar Producto</a>"
                                . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<br />
<br />

<!-- Impresión Tabloide -->
<div class="card" style="border-top:1px solid red";>
    <div class="card-header">
        <h4>Impresión Tabloide</h4>
    </div>

    <div class="card-body">
        <div class="table-responsive-sm">
            <table class="table table-primary">
                <thead>
                    <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Cantidad Disponible</th>
                    <th>Formato</th>
                    <th>Cantidad Mínima</th>
                    <th>Precio</th>
                    <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_impresion_tabloide = "SELECT * FROM Productos WHERE tipo_producto = 'impresion_tabloide' ORDER BY id ASC LIMIT 3";
                    $result_impresion_tabloide = $conn->query($sql_impresion_tabloide);
                    
                    if ($result_impresion_tabloide->num_rows > 0) {
                        foreach ($result_impresion_tabloide as $row) {
                           
                            echo "<tr>";
                            echo "<td>" . $row['codigo'] . "</td>";
                            echo "<td>" . $row['descripcion'] . "</td>";
                            echo "<td>" . $row['cantidad_disponible'] . "</td>";
                            echo "<td>" . $row['formato_impresion_tabloide'] . "</td>";
                            echo "<td>" . (isset($row["cantidad_minima"]) ? number_format($row["cantidad_minima"], 2 ) : 'N/A') . "</td>"; // Muestra la cantidad mínima
                            echo "<td>" . $row['precio'] . "</td>";

                            echo "<td class='d-flex gap-2 btn-group' role='group' aria-label='Basic example' style='border:1px solid gray;'>"
                                . "<a class='btn btn-info' href='editar_producto.php?txtID=" . $row['id'] . "'>Editar Producto</a>"
                                . "<a class='btn btn-danger' href='eliminar_producto.php?txtID=" . $row['id'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar Producto</a>"
                                . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<br />
<br />

<!-- Lámina PVC -->
<div class="card" style="border-top:1px solid red";>
    <div class="card-header">
        <h4>Lámina PVC</h4>
    </div>

    <div class="card-body">
        <div class="table-responsive-sm">
            <table class="table table-primary">
                <thead>
                    <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Cantidad Disponible</th>
                    <th>Color</th>
                    <th>Grosor</th>
                    <th>Cantidad Mínima</th>
                    <th>Precio</th>
                    <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_lamina_pvc = "SELECT * FROM Productos WHERE tipo_producto = 'lamina_pvc' ORDER BY id ASC LIMIT 3";
                    $result_lamina_pvc = $conn->query($sql_lamina_pvc);
                    
                    if ($result_lamina_pvc->num_rows > 0) {
                        foreach ($result_lamina_pvc as $row) {
                           
                            echo "<tr>";
                            echo "<td>" . $row['codigo'] . "</td>";
                            echo "<td>" . $row['descripcion'] . "</td>";
                            echo "<td>" . $row['cantidad_disponible'] . "</td>";
                            echo "<td>" . $row['color'] . "</td>";
                            echo "<td>" . $row['grosor_lamina_pvc'] ."</td>";
                            echo "<td>" . $row['cantidad_minima'] ."</td>";
                            echo "<td>" . $row['precio'] . "</td>";

                            echo "<td class='d-flex gap-2 btn-group' role='group' aria-label='Basic example' style='border:1px solid gray;'>"
                                . "<a class='btn btn-info' href='editar_producto.php?txtID=" . $row['id'] . "'>Editar Producto</a>"
                                . "<a class='btn btn-danger' href='eliminar_producto.php?txtID=" . $row['id'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar Producto</a>"
                                . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td>No hay productos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer text-muted"></div>
</div>

<br />
<style>
    
.scrollToTopButton {
    position: fixed;
    bottom: 40px;
    right: 40px;
    z-index: 99;
    background-color: #627988ff;
    color: white;
    border: none;
    outline: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s;
}
.scrollToTopButton:hover {
    background-color: #4e5d6cff;
}
</style>
<button id="scrollToTopButton" class="scrollToTopButton" title="Ir arriba">
      &#8593; <!-- Este es el símbolo de flecha hacia arriba -->
</button>

<?php include_once("templates/footer.php"); ?>
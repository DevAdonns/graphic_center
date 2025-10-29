<?php include_once('templates/header.php'); ?>
<?php include_once('connection/conexion.php'); ?>

<?php
// Recuperar los valores del elemento seleccionado
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $txtID = isset($_GET["txtID"]) ? $_GET["txtID"] : "";
    $sql = "SELECT * FROM productos WHERE id = $txtID";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $producto = mysqli_fetch_assoc($result);
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recuperar los valores desde el formulario:
    $id = $_POST['id'];
    $codigo = isset($_POST['codigo']) ? $_POST['codigo'] : '';
    $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
    $precio_por_metro = isset($_POST['precio_por_metro']) ? $_POST['precio_por_metro'] : null;
    $precio = isset($_POST['precio']) ? $_POST['precio'] : null; // Nuevo campo precio
    $rollos_disponibles = isset($_POST['rollos_disponibles']) ? $_POST['rollos_disponibles'] : 0;
    $bobina = isset($_POST['bobina']) ? $_POST['bobina'] : 0;
    $tipo_producto = isset($_POST['tipo_producto']) ? $_POST['tipo_producto'] : '';
    $color = isset($_POST['color']) ? $_POST['color'] : '';
    $grosor_lamina_acrilico = isset($_POST['grosor_lamina_acrilico']) ? $_POST['grosor_lamina_acrilico'] : null;
    $grosor_lamina_pvc = isset($_POST['grosor_lamina_pvc']) ? $_POST['grosor_lamina_pvc'] : null;
    $formato_impresion_tabloide = isset($_POST['formato_impresion_tabloide']) ? $_POST['formato_impresion_tabloide'] : null;
    $cantidad_minima = isset($_POST['cantidad_minima']) ? $_POST['cantidad_minima'] : 0;

    // Calcular cantidad disponible basada en los rollos y la bobina
    $cantidad_disponible = $rollos_disponibles * $bobina;

    // Construir consulta SQL en función del tipo de producto
    switch ($tipo_producto) {
        case "vinil":
            $sql = "UPDATE Productos SET 
                    codigo='$codigo', 
                    descripcion='$descripcion', 
                    precio_por_metro='$precio', 
                    cantidad_disponible='$cantidad_disponible', 
                    color='$color', 
                    cantidad_minima='$cantidad_minima' 
                WHERE id='$id'";
            $result_editar = mysqli_query($conn, $sql);
            if ($result_editar) {
                echo '<script>alert("Producto actualizado exitosamente"); window.location.href = "ver_productos.php";</script>';
            }
            break;

        case 'lamina_acrilico':
            $sql = "UPDATE Productos SET 
                    codigo='$codigo', 
                    descripcion='$descripcion', 
                    precio='$precio', 
                    cantidad_disponible='$cantidad_disponible', 
                    color='$color', 
                    grosor_lamina_acrilico='$grosor_lamina_acrilico', 
                    cantidad_minima='$cantidad_minima' 
                WHERE id='$id'";
            $result_editar = mysqli_query($conn, $sql);
            if ($result_editar) {
                echo '<script>alert("Producto actualizado exitosamente"); window.location.href = "ver_productos.php";</script>';
            }
            break;

        case 'lamina_pvc':
            $sql = "UPDATE Productos SET 
                    codigo='$codigo', 
                    descripcion='$descripcion', 
                    precio='$precio', 
                    cantidad_disponible='$cantidad_disponible', 
                    color='$color', 
                    grosor_lamina_pvc='$grosor_lamina_pvc', 
                    cantidad_minima='$cantidad_minima' 
                WHERE id='$id'";
            $result_editar = mysqli_query($conn, $sql);
            if ($result_editar) {
                echo '<script>alert("Producto actualizado exitosamente"); window.location.href = "ver_productos.php";</script>';
            }
            break;

        case 'impresion_tabloide':
            $sql = "UPDATE Productos SET 
                    codigo='$codigo', 
                    descripcion='$descripcion', 
                    precio='$precio', 
                    cantidad_disponible='$cantidad_disponible', 
                    formato_impresion_tabloide='$formato_impresion_tabloide', 
                    cantidad_minima='$cantidad_minima' 
                WHERE id='$id'";
            $result_editar = mysqli_query($conn, $sql);
            if ($result_editar) {
                echo '<script>alert("Producto actualizado exitosamente"); window.location.href = "ver_productos.php";</script>';
            }
            break;

        default:
            echo "<script>alert('No se ha seleccionado ningun producto');</script>";
    }
}
?>

<script>
    function mostrarCampos() {
        var tipoProducto = document.getElementById('tipo_producto').value;
        var todosLosCampos = document.querySelectorAll('.campo');
        todosLosCampos.forEach(campo => campo.style.display = 'none');

        document.querySelectorAll('.campo input, .campo textarea, .campo select').forEach(input => input.required = false);

        if (tipoProducto === 'vinil') {
            document.getElementById('vinil_campos').style.display = 'block';
            document.querySelectorAll('#vinil_campos input, #vinil_campos textarea, #vinil_campos select').forEach(input => input.required = true);
        } else if (tipoProducto === 'lamina_acrilico') {
            document.getElementById('acrilico_campos').style.display = 'block';
            document.querySelectorAll('#acrilico_campos input, #acrilico_campos textarea, #acrilico_campos select').forEach(input => input.required = true);
        } else if (tipoProducto === 'lamina_pvc') {
            document.getElementById('pvc_campos').style.display = 'block';
            document.querySelectorAll('#pvc_campos input, #pvc_campos textarea, #pvc_campos select').forEach(input => input.required = true);
        } else if (tipoProducto === 'impresion_tabloide') {
            document.getElementById('tabloide_campos').style.display = 'block';
            document.querySelectorAll('#tabloide_campos input, #tabloide_campos textarea, #tabloide_campos select').forEach(input => input.required = true);
        }
    }

    window.onload = function() {
        mostrarCampos();
    };
</script>

<!-- Obtener el tipo de producto -->

<div class="card">
    <div class="card-body">
        <h4 class="card-title shake-horizontal"><strong>Selecciona  el producto a editar:</strong></h4>
        <div class="btn-group" style="border: 1px solid #627988ff; border-radius: 10px; padding: 10px;">
            <form action="editar_producto.php"  method="post" enctype="multipart/form-data" onchange="mostrarCampos()">
                <select id="tipo_producto" name="tipo_producto" required class="form-select">
                    <option value="vinil" <?php echo ($producto['tipo_producto'] == 'vinil') ? 'selected' : ""; ?>>Vinil</option>
                    <option value="lamina_acrilico" <?php if ($producto['tipo_producto'] == 'lamina_acrilico') echo 'selected'; ?>>Lámina de Acrílico</option>
                    <option value="lamina_pvc" <?php if ($producto['tipo_producto'] == 'lamina_pvc') echo 'selected'; ?>>Lámina de PVC</option>
                    <option value="impresion_tabloide" <?php if ($producto['tipo_producto'] == 'impresion_tabloide') echo 'selected'; ?>>Impresión en Tabloide</option>
                </select>
            </form>
        </div>
    </div>
</div>
<br>
<br>

<!-- Formulario para Editar productos de vinil -->
<div id="vinil_campos" class="card campo" style="width:80%; border: 1px solid #4e5d6cff; display: none;">
    <div class="card-body">
        <h4 class="card-title"><strong>Editar Producto Vinil:</strong></h4>
        <form action="editar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
            <input type="hidden" name="tipo_producto" value="vinil">
            <div class="mb-3">
                <label for="codigo">Código:</label>
                <input type="text" id="codigo" name="codigo" required class="form-control" value="<?php echo $producto['codigo']; ?>">
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required class="form-control"><?php echo $producto['descripcion']; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="precio_por_metro">Precio por Metro:</label>
                <input type="number" step="0.01" id="precio_por_metro" name="precio_por_metro" required class="form-control" value="<?php echo $producto['precio_por_metro']; ?>">
            </div>

            <div class="mb-3">
                <label for="color">Color:</label>
                <input type="text" id="color" name="color" required class="form-control" value="<?php echo $producto['color']; ?>">
            </div>

            <div class="mb-3">
                <label for="cantidad_minima">Cantidad Mínima:</label>
                <input type="number" step="0.01" id="cantidad_minima" name="cantidad_minima" required class="form-control" value="<?php echo $producto['cantidad_minima']; ?>">
            </div>

            <input type="submit" value="Actualizar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para Editar productos de lámina de acrílico -->
<div class="card campo" id="acrilico_campos" style="width:80%; border: 1px solid #4e5d6cff; display: none;">
    <div class="card-body">
        <h4 class="card-title"><strong>Editar Producto Lamina Acrilico:</strong></h4>
        <form action="editar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
            <input type="hidden" name="tipo_producto" value="lamina_acrilico">
            <div class="mb-3">
                <label for="codigo_acrilico">Código:</label>
                <input type="text" id="codigo_acrilico" name="codigo" required class="form-control" value="<?php echo $producto['codigo']; ?>">
            </div>

            <div class="mb-3">
                <label for="descripcion_acrilico">Descripción:</label>
                <textarea id="descripcion_acrilico" name="descripcion" required class="form-control"><?php echo $producto['descripcion']; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="color_acrilico">Color:</label>
                <input type="text" id="color_acrilico" name="color" required class="form-control" value="<?php echo $producto['color']; ?>">
            </div>

            <div class="mb-3">
                <label for="grosor_lamina_acrilico" class="form-label mt-4">Grosor de la Lámina:</label>
                <select class="form-select" id="grosor_lamina_acrilico" name="grosor_lamina_acrilico">
                    <option value="" selected>Seleccione una opción</option>
                    <option value="2mm" <?php if ($producto['grosor_lamina_acrilico'] == '2mm') echo 'selected'; ?>>2mm</option>
                    <option value="3mm" <?php if ($producto['grosor_lamina_acrilico'] == '3mm') echo 'selected'; ?>>3mm</option>
                    <option value="4mm" <?php if ($producto['grosor_lamina_acrilico'] == '4mm') echo 'selected'; ?>>4mm</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_acrilico">Precio:</label>
                <input type="number" step="0.01" id="precio" name="precio_acrilico" class="form-control" value="<?php echo $producto['precio']; ?>">
            </div>

            <input type="submit" value="Actualizar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para Editar productos de lamina pvc -->
<div class="card  campo" id="pvc_campos" style="width:80%; border: 1px solid #4e5d6cff; display: none;">
    <div class="card-body">
        <h4 class="card-title"><strong>Editar Producto Lamina PVC:</strong></h4>
        <form action="editar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
            <input type="hidden" name="tipo_producto" value="lamina_pvc">

            <div class="mb-3">
                <label for="codigo_pvc">Código:</label>
                <input type="text" id="codigo_pvc" name="codigo" required class="form-control" value="<?php echo $producto['codigo']; ?>">
            </div>

            <div class="mb-3">
                <label for="descripcion_pvc">Descripción:</label>
                <textarea id="descripcion_pvc" name="descripcion" required class="form-control"><?php echo $producto['descripcion']; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="color_pvc">Color:</label>
                <input type="text" id="color_pvc" name="color" required class="form-control" value="<?php echo $producto['color']; ?>">
            </div>

            <div class="mb-3">
                <label for="grosor_lamina_pvc" class="form-label mt-4">Grosor de la Lámina:</label>
                <select class="form-select" id="grosor_lamina_pvc" name="grosor_lamina_pvc">
                    <option value="" selected>Seleccione una opción</option>
                    <option value="3mm" <?php if ($producto['grosor_lamina_pvc'] == '3mm') echo 'selected'; ?>>3mm</option>
                    <option value="5mm" <?php if ($producto['grosor_lamina_pvc'] == '5mm') echo 'selected'; ?>>5mm</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_pvc">Precio:</label>
                <input type="number" step="0.01" id="precio_pvc" name="precio" class="form-control" value="<?php echo $producto['precio']; ?>">
            </div>

            <input type="submit" value="Actualizar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para Editar productos: impresion tabloide -->
<div class="card  campo" id="tabloide_campos" style="width:80%; border: 1px solid #4e5d6cff; display: none;">
    <div class="card-body">
        <h4 class="card-title"><strong>Editar Producto Impresion Tabloide:</strong></h4>
        <form action="editar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo_producto" value="impresion_tabloide">
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

            <div class="mb-3">
                <label for="codigo_tabloide">Código:</label>
                <input type="text" id="codigo_tabloide" name="codigo" required class="form-control" value="<?php echo $producto['codigo']; ?>">
            </div>

            <div class="mb-3">
                <label for="descripcion_tabloide">Descripción:</label>
                <textarea id="descripcion_tabloide" name="descripcion" required class="form-control"><?php echo $producto['descripcion']; ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label mt-4" for="formato_impresion_tabloide">Formato de Impresión:</label>
                <select class="form-select" id="formato_impresion_tabloide" name="formato_impresion_tabloide" required>
                    <option value="">Seleccione una opción</option>
                    <option value="Papel boom" <?php if ($producto['formato_impresion_tabloide'] == 'Papel boom') echo 'selected'; ?>>Papel boom</option>
                    <option value="Glasee 150" <?php if ($producto['formato_impresion_tabloide'] == 'Glasee 150') echo 'selected'; ?>>Glasee 150</option>
                    <option value="Glasee 115" <?php echo ($producto['formato_impresion_tabloide'] == 'Glasee 115') ? 'selected' : ""; ?>>Glasee 115</option>
                    <option value="Glasee 300" <?php if ($producto['formato_impresion_tabloide'] == 'Glasee 300') echo 'selected'; ?>>Glasee 300</option>
                    <option value="Glasee adhesivo" <?php if ($producto['formato_impresion_tabloide'] == 'Glasee adhesivo') echo 'selected'; ?>>Glasee adhesivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_tabloide">Precio:</label>
                <input type="number" step="0.01" id="precio_tabloide" name="precio" class="form-control" value="<?php echo $producto['precio']; ?>">
            </div>

            <input type="submit" value="Actualizar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<!-- estilos para el boton de scroll to top -->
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
    &#8593; <!-- flecha hacia arriba -->
</button>

<?php include_once 'templates/footer.php'; ?>
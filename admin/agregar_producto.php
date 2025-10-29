<?php include_once('templates/header.php'); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recuperar los valores desde el formulario:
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

    // Verificar y asignar valores para campos de productos específicos
    switch ($tipo_producto) {
        case "vinil":
            // ya están asignados arriba
            break;

        case 'lamina_acrilico':
            $codigo = isset($_POST['codigo_acrilico']) ? $_POST['codigo_acrilico'] : $codigo;
            $descripcion = isset($_POST['descripcion_acrilico']) ? $_POST['descripcion_acrilico'] : $descripcion;
            $color = isset($_POST['color_acrilico']) ? $_POST['color_acrilico'] : $color;
            $cantidad_disponible = isset($_POST['cantidad_disponible_acrilico']) ? $_POST['cantidad_disponible_acrilico'] : 0;
            $cantidad_minima = isset($_POST['cantidad_minima_acrilico']) ? $_POST['cantidad_minima_acrilico'] : 0;
            $precio = isset($_POST['precio_acrilico']) ? $_POST['precio_acrilico'] : $precio;
            $grosor_lamina_acrilico = isset($_POST['grosor_lamina_acrilico']) ? $_POST['grosor_lamina_acrilico'] : $grosor_lamina_acrilico;
            break;

        case 'lamina_pvc':
            $codigo = isset($_POST['codigo_pvc']) ? $_POST['codigo_pvc'] : $codigo;
            $descripcion = isset($_POST['descripcion_pvc']) ? $_POST['descripcion_pvc'] : $descripcion;
            $color = isset($_POST['color_pvc']) ? $_POST['color_pvc'] : $color;
            $grosor_lamina_pvc = isset($_POST['grosor_lamina_pvc']) ? $_POST['grosor_lamina_pvc'] : $grosor_lamina_pvc;
            $cantidad_disponible = isset($_POST['cantidad_disponible_pvc']) ? $_POST['cantidad_disponible_pvc'] : 0;
            $cantidad_minima = isset($_POST['cantidad_minima_pvc']) ? $_POST['cantidad_minima_pvc'] : 0;
            break;

        case 'impresion_tabloide':
            $codigo = isset($_POST['codigo_tabloide']) ? $_POST['codigo_tabloide'] : $codigo;
            $descripcion = isset($_POST['descripcion_tabloide']) ? $_POST['descripcion_tabloide'] : $descripcion;
            $formato_impresion_tabloide = isset($_POST['formato_impresion_tabloide']) ? $_POST['formato_impresion_tabloide'] : $formato_impresion_tabloide;
            $cantidad_disponible = isset($_POST['cantidad_disponible_tabloide']) ? $_POST['cantidad_disponible_tabloide'] : 0;
            $cantidad_minima = isset($_POST['cantidad_minima_tabloide']) ? $_POST['cantidad_minima_tabloide'] : 0;
            $precio = isset($_POST['precio_tabloide']) ? $_POST['precio_tabloide'] : $precio;
            break;

        default:
            echo "<script>alert('No se ha seleccionado ningun producto');</script>";
    }

    // Agregar producto
    if (isset($tipo_producto)) {
        function agregar_producto($codigo, $descripcion, $precio_por_metro, $precio, $cantidad_disponible, $rollos_disponibles, $bobina, $tipo_producto, $color, $grosor_lamina_acrilico, $grosor_lamina_pvc, $formato_impresion_tabloide, $cantidad_minima)
        {
            include_once('connection/conexion.php');

            $sql_agregar = "INSERT INTO Productos (codigo, descripcion, precio_por_metro, precio, cantidad_disponible, rollos_disponibles, bobina, tipo_producto, color, grosor_lamina_acrilico, grosor_lamina_pvc, formato_impresion_tabloide, cantidad_minima) 
                VALUES ('$codigo', '$descripcion', '$precio_por_metro', '$precio', '$cantidad_disponible', '$rollos_disponibles', '$bobina', '$tipo_producto', '$color', '$grosor_lamina_acrilico', '$grosor_lamina_pvc', '$formato_impresion_tabloide', '$cantidad_minima')";
            $producto_result = $conn->query($sql_agregar);

            if ($producto_result) {
                echo "<script>alert('Producto Registrado Correctamente');</script>";
                echo "<script>window.location.href='ver_productos.php';</script>";
            } else {
                echo "<script>alert('Error: ');</script>" . $conn->error;
            }
        }

        agregar_producto($codigo, $descripcion, $precio_por_metro, $precio, $cantidad_disponible, $rollos_disponibles, $bobina, $tipo_producto, $color, $grosor_lamina_acrilico, $grosor_lamina_pvc, $formato_impresion_tabloide, $cantidad_minima);
    }

    $conn->close();
}

?>

<!-- Obtener el tipo de producto -->
<div class="card">
    <div class="card-body">
        <h4 class="card-title shake-horizontal"><strong>Selecciona de manera rápida el producto a registrar:</strong></h4>
        <div class="btn-group" style="border: 2px solid #627988ff; border-radius: 10px; padding: 10px;">
            <a href="#vinil" class="btn btn-success">Vinil</a>
            <a href="#lamina_acrilico" class="btn btn-success">Lámina de Acrílico</a>
            <a href="#pvc_campos" class="btn btn-success">Lámina de PVC</a>
            <a href="#impresion_tabloide" class="btn btn-success">Impresión en Tabloide</a>
        </div>
    </div>
</div>
<br>
<br>

<!-- Formulario para registrar productos de vinil -->
<div class="card" id="vinil" style="width:80%; border: 1px solid #4e5d6cff;">
    <div class="card-body">
        <h4 class="card-title"><strong>Registrar Producto Vinil:</strong></h4>
        <form action="agregar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo_producto" value="vinil">
            <div class="mb-3">
                <label for="codigo">Código:</label>
                <input type="text" id="codigo" name="codigo" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea id="descripcion" name="descripcion" required class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="precio_por_metro">Precio por Metro:</label>
                <input type="number" step="0.01" id="precio_por_metro" name="precio_por_metro" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="rollos_disponibles">Rollos Disponibles:</label>
                <input type="number" id="rollos_disponibles" name="rollos_disponibles" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="exampleSelect1" class="form-label mt-4">Metros por Bobina:</label>
                <select class="form-select" id="exampleSelect1" name="bobina">
                    <option value="" selected>Seleccione una opción</option>
                    <option value="30">30 metros</option>
                    <option value="50">50 metros</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="color">Color:</label>
                <input type="text" id="color" name="color" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_minima">Cantidad Mínima:</label>
                <input type="number" step="0.01" id="cantidad_minima" name="cantidad_minima" required class="form-control">
            </div>

            <input type="submit" value="Registrar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para registrar productos de lámina de acrílico -->
<div class="card" id="lamina_acrilico" style="width:80%; border: 1px solid #4e5d6cff;">
    <div class="card-body">
        <h4 class="card-title"><strong>Registrar Producto Lámina Acrílico:</strong></h4>
        <form action="agregar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo_producto" value="lamina_acrilico">
            <div class="mb-3">
                <label for="codigo_acrilico">Código:</label>
                <input type="text" id="codigo_acrilico" name="codigo_acrilico" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="descripcion_acrilico">Descripción:</label>
                <textarea id="descripcion_acrilico" name="descripcion_acrilico" required class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="color_acrilico">Color:</label>
                <input type="text" id="color_acrilico" name="color_acrilico" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_disponible_acrilico">Cantidad Disponible:</label>
                <input type="number" id="cantidad_disponible_acrilico" name="cantidad_disponible_acrilico" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_minima_acrilico">Cantidad Mínima:</label>
                <input type="number" step="0.01" id="cantidad_minima_acrilico" name="cantidad_minima_acrilico" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="grosor_lamina_acrilico" class="form-label mt-4">Grosor de la Lámina:</label>
                <select class="form-select" id="grosor_lamina_acrilico" name="grosor_lamina_acrilico">
                    <option value="" selected>Seleccione una opción</option>
                    <option value="2mm">2mm</option>
                    <option value="3mm">3mm</option>
                    <option value="4mm">4mm</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_acrilico">Precio:</label>
                <input type="number" step="0.01" id="precio_acrilico" name="precio_acrilico" class="form-control text-center">
            </div>

            <input type="submit" value="Registrar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para registrar productos de lamina pvc -->
<div class="card" id="pvc_campos" style="width:80%; border: 1px solid #4e5d6cff;">
    <div class="card-body">
        <h4 class="card-title"><strong>Registrar Producto Lamina PVC:</strong></h4>
        <form action="agregar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo_producto" value="lamina_pvc">

            <div class="mb-3">
                <label for="codigo_pvc">Código:</label>
                <input type="text" id="codigo_pvc" name="codigo_pvc" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="descripcion_pvc">Descripción:</label>
                <textarea id="descripcion_pvc" name="descripcion_pvc" required class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="color_pvc">Color:</label>
                <input type="text" id="color_pvc" name="color_pvc" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_disponible_pvc">Cantidad Disponible:</label>
                <input type="number" id="cantidad_disponible_pvc" name="cantidad_disponible_pvc" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_minima_pvc">Cantidad Mínima:</label>
                <input type="number" step="0.01" id="cantidad_minima_pvc" name="cantidad_minima_pvc" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="grosor_lamina_pvc" class="form-label mt-4">Grosor de la Lámina:</label>
                <select class="form-select" id="grosor_lamina_pvc" name="grosor_lamina_pvc">
                    <option value="" selected>Seleccione una opción</option>
                    <option value="3mm">3mm</option>
                    <option value="5mm">5mm</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_pvc">Precio:</label>
                <input type="number" step="0.01" id="precio_pvc" name="precio_pvc" class="form-control">
            </div>

            <input type="submit" value="Registrar Producto" class="btn btn-success">
            <a class="btn btn-primary" href="ver_productos.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<br>

<!-- formulario para registrar productos: impresion tabloide -->
<div class="card" id="impresion_tabloide" style="width:80%; border: 1px solid #4e5d6cff;">
    <div class="card-body">
        <h4 class="card-title"><strong>Registrar Producto Impresión Tabloide:</strong></h4>
        <form action="agregar_producto.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo_producto" value="impresion_tabloide">
            <div class="mb-3">
                <label for="codigo_tabloide">Código:</label>
                <input type="text" id="codigo_tabloide" name="codigo_tabloide" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="descripcion_tabloide">Descripción:</label>
                <textarea id="descripcion_tabloide" name="descripcion_tabloide" required class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="cantidad_disponible_tabloide">Cantidad Disponible:</label>
                <input type="number" id="cantidad_disponible_tabloide" name="cantidad_disponible_tabloide" required class="form-control">
            </div>

            <div class="mb-3">
                <label for="cantidad_minima_tabloide">Cantidad Mínima:</label>
                <input type="number" step="0.01" id="cantidad_minima_tabloide" name="cantidad_minima_tabloide" required class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label mt-4" for="formato_impresion_tabloide">Formato de Impresión:</label>
                <select class="form-select" id="formato_impresion_tabloide" name="formato_impresion_tabloide" required>
                    <option value="">Seleccione una opción</option>
                    <option value="Papel boom">Papel boom</option>
                    <option value="Glasee 150">Glasee 150</option>
                    <option value="Glasee 115">Glasee 115</option>
                    <option value="Glasee 300">Glasee 300</option>
                    <option value="Glasee adhesivo">Glasee adhesivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio_tabloide">Precio:</label>
                <input type="number" step="0.01" id="precio_tabloide" name="precio_tabloide" class="form-control">
            </div>

            <input type="submit" value="Registrar Producto" class="btn btn-success">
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
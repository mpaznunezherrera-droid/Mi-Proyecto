<?php /* @María Paz Núñez */
include '../class/autoload.php';
$listaProductos = Productos::seleccionar_productosTB();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css" />
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <ul class="nav-links">
                    <li><a href="./views/home.html">Home</a></li>
                    <li><a href="./lista_categorias.php">Lista de Categorías</a></li>
                    <li><a href="./lista_productos.php">Lista de Productos</a></li>
                    <li><a href="./views/categorias.html">Registrar Categoria</a></li>
                    <li><a href="./views/productos.html">Registrar Producto</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <h1 class= "subt">Lista de Productos</h1>
        <div class="tabla-container">
            <table class= "tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Imagen</th>
                        <th>Categoría</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $rutaCarpetaImagenes = '../assets/img/'; // Ruta de la carpeta de imágenes
                    foreach ($listaProductos as $producto) {
                        $nombreImagen = $producto['imgproduct']; // Nombre de la imagen desde la base de datos
                        $rutaCompletaImagen = $rutaCarpetaImagenes . $nombreImagen; // Ruta completa de la imagen

                        echo '<tr>';
                        echo '<td>' . $producto['idproduct'] . '</td>';
                        echo '<td>' . $producto['nombreproduct'] . '</td>';
                        echo '<td>' . $producto['descripcion'] . '</td>';
                        echo '<td>' . $producto['precioproduct'] . '</td>';
                        echo '<td><img src="' . $rutaCompletaImagen . '" alt="Imagen del producto"></td>';
                        echo '<td>' . $producto['catproduct'] . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <a href="../backend/views/productos.html?agregar">Agregar Producto</a>
    </main>
    <footer>
    <div class="tag">María Paz Núñez</div>
    </footer>
</body>

</html>
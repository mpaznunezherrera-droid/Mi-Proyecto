<?php /* @María Paz Núñez */
include '../class/autoload.php';
$listaCategorias = Categorias::seleccionar_categoriaTB();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lista de Categorías</title>
    <link rel="stylesheet" href="../assets/css/estilos.css" />
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <ul class="nav-links">
                    <li><a href="../backend/views/home.html">Home</a></li>
                    <li><a href="./lista_categorias.php">Lista de Categorías</a></li>
                    <li><a href="./lista_productos.php">Lista de Productos</a></li>
                    <li><a href="./views/categorias.html">Registrar Categoría</a></li>
                    <li><a href="./views/productos.html">Registrar Producto</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <h1 class="subt" >Lista de Categorías</h1>
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($listaCategorias as $categoria) { ?>
                    <tr>
                        <td>
                            <?php echo $categoria['idcat'] ?>
                        </td>
                        <td>
                            <?php echo $categoria['nombrecat'] ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="../backend/views/categorias.html?agregar">Agregar Categoría</a>
    </main>
    <footer>
    <div class="tag">María Paz Núñez</div>
    </footer>
</body>
</html>
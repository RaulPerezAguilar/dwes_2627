<!doctype html>
<html lang="es">

<head>
    <!-- Head layout -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 4.3 - CRUD Libros - POO Sin Encapsulamiento</title>
</head>

<body>
    <div class="container mt-3">

       <!-- header y menu layout -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de libros - POO</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Título</th>
                            <th scope="col">Publicación</th>
                            <th scope="col">Autor</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Páginas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                       <!-- Detalles libros (formateados con las funciones auxiliares de libs/functions.php) -->
                        <?php foreach ($libros as $indice => $libro): ?>
                            <tr>
                                <th scope="row" class="text-end"><?= $libro->id ?></th>
                                <td><?= e($libro->titulo) ?></td>
                                <td><?= formatear_fecha($libro->fecha_publicacion) ?></td>
                                <td><?= e($libro->autor) ?></td>
                                <td><?= nombre_categoria($libro->categoria, $categorias) ?></td>
                                <td><?= implode(', ', etiquetas_a_nombres($libro->etiquetas, $etiquetas)) ?></td>
                                <td class="text-end"><?= $libro->numero_paginas ?></td>
                                <td class="text-end"><?= $libro->stock ?></td>
                                <td class="text-end"><?= formatear_precio($libro->precio) ?></td>
                                <!-- botones de accion -->
                                <td>
                                    <!--  editar -->
                                    <a href="edit.php?id=<?= $libro->id ?>" class="btn-solid theme-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <!--  borrar dejo el # para no llamar a la funcion se activa cambiandolo por href="delete.php?id=<?= $libro->id ?>" -->
                                    <a href="#" class="btn-solid theme-danger" onclick="return false;" title="Borrar (desactivado)">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <!--  mostrar -->
                                    <a href="#" class="btn-solid theme-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- mostrar el total de libros en la tabla -->
                            <td colspan="8"><?= count($libros) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <!-- footer y js bootstrap layout -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>

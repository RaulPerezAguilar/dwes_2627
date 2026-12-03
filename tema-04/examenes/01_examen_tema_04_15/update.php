<?php

/*
    controlador: update.php

    descripcion: actualiza  los detalles de un libro en la tabla de libros.
                 Si el id no es valido o el libro no existe, redirige a index.php.

    parametro  GET:

        - id: identificador del libro a editar.

    datos POST (formulario edit.view.php):
        - titulo, fecha_publicacion, autor, categoria, etiquetas[],
          numero_paginas, stock, precio
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

// Cargar funciones auxiliares (obtener_id_url(), redirigir() y funciones de formato para la vista)
require_once __DIR__ . '/libs/functions.php';


// 1. Obtener id del libro a editar desde la URL (null si no es un entero valido)
$id = obtener_id_url();

// 2. Crear objeto de la clase TablaLibros
$tabla_libros = new TablaLibros();

// 3. Cargar los datos en la tabla de  libros
$tabla_libros->addLibros();

// 4. Obtener indice del libro a editar
$indice = ($id !== null) ? $tabla_libros->getIndiceById($id) : null;

// Si el libro no existe, volvemos a la pagina principal
if ($indice === null) {
    redirigir('index.php');
}

// 5. Extraemos los datos del formulario de edicion enviados por POST
//    (la categoria se convierte a entero; el parentesis evita un warning si no llega)
$titulo = $_POST['titulo'] ?? null;
$fecha_publicacion = fecha_formulario_a_iso($_POST['fecha_publicacion'] ?? null); // dd/mm/aaaa -> aaaa-mm-dd
$autor = $_POST['autor'] ?? null;
$categoria = (int) ($_POST['categoria'] ?? 0);
$etiquetas = $_POST['etiquetas'] ?? [];
$numero_paginas = $_POST['numero_paginas'] ?? null;
$stock = $_POST['stock'] ?? null;
$precio = $_POST['stock'] ?? null;

// 6. Crear un nuebo objeto de la clase Libro con los datos actualizados
$libro_actualizado = new Libro(
    $id,
    $titulo,
    $fecha_publicacion,
    $autor,
    $categoria,
    $etiquetas,
    $numero_paginas,
    $stock,
    $precio
);

// 7. Actualizar el libro en la tabla de libros
$tabla_libros->update($libro_actualizado, $indice);

// 8. Cargar la tabla de libros actualizada
$libros = $tabla_libros->tlibros;

// 9. Cargar la lista de categorias y etiquetas para la vista principal
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// 10. Cargar la vista principal de la aplicacion
require_once __DIR__ . '/views/index.view.php';

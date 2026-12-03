<?php

/*
    controlador: edit.php

    descripcion: muestra el formulario de edicion de un libro.
                 Si el id no es valido o el libro no existe, redirige a index.php.

    parametro  GET:
        - id: identificador del libro a editar.
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

// Cargar funciones auxiliares (obtener_id_url(), redirigir() y e() para la vista)
require_once __DIR__ . '/libs/functions.php';


// 1. Obtener id del libro a editar desde la URL (null si no es un entero valido)
$id = obtener_id_url();

// 2. Crear objeto de la clase TablaLibros
$tabla_libros = new TablaLibros();

// 3. Cargar los datos en la tabla de  libros
$tabla_libros->addLibros();

// 4. Obtener el indice del libro a editar a partir de su id
$indice = ($id !== null) ? $tabla_libros->getIndiceById($id) : null;

// Si el libro no existe, volvemos a la pagina principal
if ($indice === null) {
    redirigir('index.php');
}

// 5. Obtener el libro a editar a partir del indice
$libro = $tabla_libros->read($indice);

// 6. Cargar las categorias y etiquetas para el formilario
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// 7. Carga la vista del formulario de edicion
require_once __DIR__ . '/views/edit.view.php';

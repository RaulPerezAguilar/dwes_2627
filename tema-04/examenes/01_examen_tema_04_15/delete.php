<?php

/*
    controlador: delete.php

    descripcion: elimina un libro de la tabla a partir de  su id y muestra la tabla actualizada.
                 Si el id no es valido o el libro no existe, redirige a index.php.

    NOTA: el controlador esta completo y funciona (se puede probar con delete.php?id=2),
          pero el boton de borrar de views/index.view.php esta desactivado a proposito
          y no llama a este archivo.

    parametro  URL (GET):

        - id: identificador del libro a eliminar.
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

// Cargar funciones auxiliares (obtener_id_url(), redirigir() y funciones de formato para la vista)
require_once __DIR__ . '/libs/functions.php';


// 1. Obtener id del libro a eliminar desde la URL (null si no es un entero valido)
$id = obtener_id_url();

// 2. Crear objeto de la clase TablaLibros
$tabla_libros = new TablaLibros();

// 3. Cargar los datos en la tabla de  libros
$tabla_libros->addLibros();

// 4. Vuscar el indice del libro a eliminar por su id
$indice = ($id !== null) ? $tabla_libros->getIndiceById($id) : null;

// Si el libro no existe, volvemos a la pagina principal
if ($indice == null) {
    redirigir('index.php');
}

// 5. Eliminar el libro de la tabla de libros
$tabla_libros->delete($indice);

// 6. Cargo la tabla de libros actualizada
$libros = $tabla_libros->tlibros;

// 7. Cargar las categorias y etiquetas para la vista principal
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// 8. Cargar la vista principal de la aplicacion
require_once __DIR__ . '/views/index.view.php';

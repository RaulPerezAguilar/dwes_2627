<?php

/*
    controlador: create.php
    descripcion: Añade un nuevo libro al  array de libros.

    datos POST (formulario new.view.php):
        - titulo, fecha_publicacion, autor, categoria, etiquetas[],
          numero_paginas, stock, precio
*/

// Cargamos las clases necesarias
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

// Cargamos las funciones auxiliares (nuevo_id_libro() y funciones de formato para la vista)
require_once __DIR__ . '/libs/functions.php';

// 1. Cargamos los detayes del formulario
//    (la categoria se convierte a entero; el parentesis evita un warning si no llega)
$titulo = $_POST['titulo'] ?? null;
$fecha_publicacion = fecha_formulario_a_iso($_POST['fecha_publicacion'] ?? null); // dd/mm/aaaa -> aaaa-mm-dd
$autor = $_POST['autor'] ?? null;
$categoria = (int) ($_POST['categoria'] ?? 0);
$etiquetas = $_POST['etiquetas'] ?? [];
$numero_paginas = $_POST['numero_paginas'] ?? null;
$stock = $_POST['stock'] ?? null;
$precio = $_POST['precio'] ?? null;

// Validacion no se  hace

// 2. Creamos un objeto de la clase TablaLibros
$tabla_libros = new TablaLibros();

// 3. Cargamos los datos
$tabla_libros->addLibros();

// 4. Generar id del nuevo libro con la funcion auxiliar (id mas alto + 1)
$id = nuevo_id_libro($tabla_libros->tlibros);

// 5. Creamos un nuevo libro de la clase Libro
$libro = new Libro(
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

// 6. Añadimos el nuevo libro al array de libros
$tabla_libros->create($libro);

// 7. Cargamos los arrays de categorias y etiquetas para mostrar sus nombres en la tabla
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// 8. Cargamos la tabla de libros
$libros = $tabla_libros->tlibros;

// 9. Cargamos la vista principal de la aplicacion
require_once __DIR__ . '/views/index.view.php';

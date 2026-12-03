<?php

/**
 * index.php
 *
 * Pagina principal del proyecto CRUD de libros. Muestra la tabla de libros, cada libro es un objeto de la clase Libro
 *
 * @package    CRUD Libros
 * @author     Raul Perez Aguilar
 * @version    1.0
 *
 * Tabla libros:
 *  - id
 *  - titulo
 *  - fecha_publicacion
 *  - autor
 *  - categoria
 *  - etiquetas (array)
 *  - numero_paginas
 *  - stock
 *  - precio
 */

// Cargar clases
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

// Cargar funciones auxiliares (formateo de precio, fecha, categoria y etiquetas en la vista)
require_once __DIR__ . '/libs/functions.php';

// Models - no lo necesitamos NO BASE DE DATOS

// 1. Crear un array de objetos de la clase Libro
$tabla_libros = new TablaLibros();

// 2. Añadir libros al array
$tabla_libros->addLibros();

// 3. Obtener el arrai de libros
$libros = $tabla_libros->tlibros;

// 4. Obtener el array de categorias - es  metodo estatico, no necesitamos crear un objeto de la clase TablaLibros
$categorias = TablaLibros::getCategorias();

// 5. Obtener el array de etiquetas - es  metodo estatico, no necesitamos crear un objeto de la clase TablaLibros
$etiquetas = TablaLibros::getEtiquetas();

// Views
include __DIR__ . '/views/index.view.php';

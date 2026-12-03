<?php

/**
 * new.php
 *
 * Muestra el formulario para añadir un nuevo libro al array de libros. No se guarda en base de datos, solo en memoria.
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

// Cargar funciones auxiliares (e() para escapar los textos en la vista)
require_once __DIR__ . '/libs/functions.php';

// Models - no lo necesitamos NO BASE DE DATOS

// 1. Cargar el array de categorias - es  metodo estatico, no necesitamos crear un objeto de la clase TablaLibros
$categorias = TablaLibros::getCategorias();

// 2. Cargar el array de etiquetas - es  metodo estatico, no necesitamos crear un objeto de la clase TablaLibros
$etiquetas = TablaLibros::getEtiquetas();

// Views
include __DIR__ . '/views/new.view.php';

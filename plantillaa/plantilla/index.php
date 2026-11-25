<?php

/**
 * index.php
 *
 * Página principal del proyecto.
 *
 * @package    Plantilla
 * @author     Raúl Pérez Aguilar
 * @version    1.0
 */

// Cargar clases
// require_once __DIR__ . '/class/Clase.php';

// Cargar librerías
require_once __DIR__ . '/libs/functions.php';

// Models - no lo necesitamos NO BASE DE DATOS

// Negociado

// Views
include __DIR__ . '/views/index.view.php';

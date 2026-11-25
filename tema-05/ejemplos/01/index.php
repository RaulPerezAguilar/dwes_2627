<?php

/**
 * index.php
 * @package    Ejemplos
 * @subpackage Tema 5
 * @author     Raúl Pérez Aguilar
 * @version    1.0
 */

$conexion = mysqli_connect("localhost", "root", "", "dwes_tienda");
$resultado = mysqli_query($conexion, "SELECT * FROM producto");

var_dump($resultado);
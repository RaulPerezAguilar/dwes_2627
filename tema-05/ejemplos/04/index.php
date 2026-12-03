<?php

/*
    Ejemplo: conexion mysql estilo procedural
    Base de datos: dwes_tienda
    Usuario: user_dwes_tienda
    Contraseña: 123456
    Obtener todos los productos de la tabla productos
*/
declare(strict_types=1);
// Conexion a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
// Comprobar si hay errores de conexión
// Ya no es necesario comprobar si la conexión es falsa, ya que mysqli_connect devuelve un objeto mysqli o lanza una excepción en caso de error. Sin embargo, podemos comprobar si hay errores de conexión utilizando el método connect_error.
if ($conexion->connect_error) {
    die('Error de conexión (' . $conexion->connect_errno . ') ' . $conexion->connect_error);
}
// Juego de caracteres en español UTF-8

$conexion -> set_charset('utf8');
// Consulta a la base de datos
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

var_dump($resultado);
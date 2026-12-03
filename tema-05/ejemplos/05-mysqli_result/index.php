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
// Juego de caracteres en español UTF-8
$conexion -> set_charset('utf8');
// Consulta a la base de datos
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

var_dump($resultado);

// Mostrar el resultado de la consulta
echo 'numero de filas ' . $resultado -> num_rows . '<br>';

// Obtener Array de rtesultados
$filas = [];

// mostrar el array de resultados
while ($fila = $resultado -> fetch_assoc()) {
    $filas[] = $fila;
}
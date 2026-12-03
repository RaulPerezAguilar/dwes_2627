<?php

/*
    Ejemplo: conexion mysql estilo procedural
    Base de datos: dwes_tienda
    Usuario: user_dwes_tienda
    Contraseña: 123456
    Obtener todos los productos de la tabla productos
*/

$conexion = mysqli_connect('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

var_dump($resultado);
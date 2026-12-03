<?php

/*
    fichero: Libro.php
    @autor: Raul Perez Aguilar
    @fecha:
    @proyecto: examen 4.1
*/

/**
 * Clase Libro
 *
 * @description Clase que representa un libro con propiedades y metodos para manejar su informacion. NO cumple la propiedad de encapsulamiento
 *
 * @abributos:
 *  - $id: Identificador unico del libro.
 *  - $titulo: titulo del libro.
 *  - $fecha_publicacion: fecha de publicacion del libro
 *  - $autor: autor del libro
 *  - $categoria: selecciona la categoria de una lista desplegable (almacena el indice)
 *  - $etiquetas: selecciona las etiquetas de una lista checbox (almacena array de indices)
 *  - $numero_paginas: numero de paginas del libro
 *  - $stock: stock en almacen de este libro
 *  - $precio: precio del libro
 *
 * @metodos:
 *  - constructor: parametros opcionales
 *
 */

Class Libro {

    public ?int $id;
    public ?string $titulo;
    public ?string $fecha_publicacion;
    public ?string $autor;
    public ?int $categoria;
    public ?array $etiquetas;
    public ?int $numero_paginas;
    public ?int $stock;
    public ?float $precio;

    // Metodo constructor sin encapsulamiento
    public function __construct(
        ?int $id = null,
        ?string $titulo = null,
        ?string $fecha_publicacion = null,
        ?string $autor = null,
        ?int $categoria = null,
        ?array $etiquetas = [],
        ?int $numero_paginas = null,
        ?int $stock = null,
        ?float $precio = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->etiquetas = $etiquetas;
        $this->numero_paginas = $numero_paginas;
        $this->stock = $stock;
        $this->precio = $precio;
    }

}

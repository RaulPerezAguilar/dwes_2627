<?php

/*
    Archivo: TablaLibros.php
    Descripcion: Clase TablaLibros, se trata de un array de  objetos de la clase Libro.
    Caracteristicas: POO sin encapsulamiento.
    Atributos:
        - tlibros []
    Metodos:
        - constructor
        - getCategorias()
        - getEtiquetas()
        - addLibros()
        - create()
        - read()
        - getIndiceById()
        - update()
        - delete()

    Nota: el antiguo metodo indice_etiquetas_a_nombres() se ha movido a libs/functions.php
          como la funcion auxiliar etiquetas_a_nombres(), ya que solo sirve para mostrar
          datos en la vista y no es una operacion sobre la tabla de libros.
*/

// Tabla que va a contener una array de objetos de la clase Libro
class TablaLibros
{

    public ?array $tlibros;

    public function __construct()
    {
        $this->tlibros = [];
    }


    /*
        Metodo getCategorias()
        Descripcion: Devuelve un array con todas las categorias disponivles
        Con este array tengo que generar el select  dinamico del campo categoria.
        Cuando  estemos trabajando con base  de datos: SELECT id, categoria FROM categorias order by id.
    */
    static public function getCategorias(): ?array
    {
        $categorias = [
            'Novela',
            'Ciencia ficción',
            'Fantasía',
            'Historia',
            'Poesía',
            'Ensayo',
            'Infantil'
        ];

        return $categorias;
    }

    /*

        Metodo getEtiquetas()
        Descripcion: Devuelve un array con todas las etiquetas disponibles
        Con este array tengo que generar una lista de checbox dinamico del campo etiquetas.
        Cuando  estemos trabajando con base  de datos: SELECT id, etiqueta FROM etiquetas order by id.
    */
    public static function getEtiquetas(): ?array
    {
        $etiquetas = [
            'Bestseller',
            'Clásico',
            'Programación',
            'Técnico',
            'Divulgación',
            'Recomendado'
        ];

        return $etiquetas;
    }

    /*
        Metodo addLibros()
        Descripcion: Añade a la tabla al menos 5 objetos de la clase Libro
    */
    public function addLibros()
    {

        // Crear un objeto de la clase Libro
        $libro = new Libro(
            1,
            'Cien años de soledad',
            '1967-05-30',
            'Gabriel García Márquez',
            0,
            [0, 1, 5],
            471,
            12,
            19.99
        );

        $this->tlibros[] = $libro;

        // Añadir mas libros al array
        $libro = new Libro(
            2,
            '1984',
            '1949-06-08',
            'George Orwell',
            1,
            [1, 5],
            328,
            8,
            14.99
        );

        $this->tlibros[] = $libro;

        $libro = new Libro(
            3,
            'El señor de los anillos',
            '1954-07-29',
            'J.R.R. Tolkien',
            2,
            [0, 1, 5],
            1216,
            5,
            29.99
        );

        $this->tlibros[] = $libro;

        $libro = new Libro(
            4,
            'Sapiens',
            '2011-09-04',
            'Yuval Noah Harari',
            5,
            [0, 4, 5],
            496,
            10,
            22.50
        );

        $this->tlibros[] = $libro;

        $libro = new Libro(
            5,
            'El Principito',
            '1943-04-06',
            'Antoine de Saint-Exupéry',
            6,
            [1, 5],
            96,
            20,
            10.99
        );

        $this->tlibros[] = $libro;
    }

    /*
        metodo: create()
        Descripcion: Añade un nuevo objeto de la clase Libro a la tabla
    */
    public function create(Libro $libro): void
    {
        $this->tlibros[] = $libro;
    }

    /*
        metodo: read()
        Descripcion: Devuelve un objeto de la clase Libro a partir del indice
    */
    public function read(int $indice): ?Libro
    {
        return $this->tlibros[$indice] ?? null;
    }

    /*
        metodo: getIndiceById()
        Descripcion: Devuelve el indice del array de libros a partir de su id
    */
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->tlibros as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }
        return null;
    }

    /*
        metodo: update()
        Descripcion: Actualiza los detalles de un libro, los parametros son el objeto libro y el indice
    */
    public function update(Libro $libro_actualizado, int $indice): void
    {

        // Obtener el libro a actualizar y sustituirlo por el nuevo
        $libro = $this->tlibros[$indice];
        $libro = $libro_actualizado;

    }

    /*
        metodo: delete()
        Descripcion: Elimina un objeto de la clase Libro a partir de su indice
    */
    public function delete(int $indice): void
    {
        unset($this->tlibros[$indice]);

    }
}

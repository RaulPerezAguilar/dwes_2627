<?php

/*
    libreria: functions.php
    @autor: Raul Perez Aguilar
    @proyecto: examen 4.1 - CRUD Libros POO sin encapsulamiento

    Funciones auxiliares para el proyecto CRUD de libros.
    Aqui van las funciones de apoyo que NO pertenecen a la clase Libro ni a la
    clase TablaLibros: formateo de datos para las vistas, generacion de ids,
    lectura de parametros de la URL, redirecciones, etc.

    Funciones incluidas:
        - e($texto): Escapa un texto para mostrarlo de forma segura en HTML.
        - nuevo_id_libro($libros): Devuelve el id del nuevo libro (ultimo id + 1).
        - obtener_id_url(): Devuelve el id recibido por GET como entero o null si no es valido.
        - redirigir($url): Redirige a otra pagina y detiene la ejecucion.
        - nombre_categoria($indice, $categorias): Devuelve el nombre de una categoria a partir de su indice.
        - etiquetas_a_nombres($indices, $etiquetas): Devuelve los nombres de las etiquetas a partir de sus indices.
        - formatear_precio($precio): Devuelve el precio con formato español (1.234,56 €).
        - formatear_fecha($fecha): Convierte una fecha de formato Y-m-d a d/m/Y.
        - fecha_formulario_a_iso($fecha): Convierte la fecha escrita en el formulario (d/m/Y) a Y-m-d para guardarla.
        - fecha_iso_a_formulario($fecha): Convierte una fecha Y-m-d a d/m/Y para mostrarla en el formulario de edicion.
*/


/*
    Funcion: e()
    Descripcion: Escapa los caracteres especiales de HTML para evitar hataques XSS
                 al mostrar en las vistas datos introducidos por el usuario.
    Parametros:
        - $texto: texto a escapar (admite null y numeros)
    Devuelve: string escapado
*/
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}


/*
    Funcion: nuevo_id_libro()
    Descripcion: Calcula el id del nuevo libro buscando el id mas alto de la tabla
                 y sumandole 1. Si la tabla esta vacia devuelve 1.
                 Cuando trabajemos con base de datos esto lo hara el AUTO_INCREMENT.
    Parametros:
        - $libros: array de objetos de la clase Libro
    Devuelve: int con el nuevo id
*/
function nuevo_id_libro(array $libros = []): int
{
    if (empty($libros)) {
        return 1;
    }

    // Extraer todos los ids y quedarnos con el mayor
    return count($libros) + 1;
}


/*
    Funcion: obtener_id_url()
    Descripcion: Lee el parametro id de la URL (GET) y comprueba que es un entero positivo.
    Devuelve: int con el id, o null si no existe o no es valido
*/
function obtener_id_url(): ?int
{
    $id = $_GET['id'] ?? null;

    if ($id === null || !ctype_digit((string) $id)) {
        return null;
    }

    return (int) $id;
}


/*
    Funcion: redirigir()
    Descripcion: Redirige el navegador a la URL indicada y detiene el script.
                 Se usa, por egemplo, cuando el libro que se quiere editar o borrar no existe.
    Parametros:
        - $url: pagina a la que se redirige (por defecto index.php)
*/
function redirigir(string $url = 'index.php'): void
{
    header('Location: ' . $url);
    exit;
}


/*
    Funcion: nombre_categoria()
    Descripcion: Devuelve el nombre de la categoria a partir de su indice.
    Parametros:
        - $indice: indice de la categoria almacenado en el libro
        - $categorias: array de categorias (TablaLibros::getCategorias())
    Devuelve: string con el nombre o 'Sin categoria' si el indice no existe
*/
function nombre_categoria(?int $indice, array $categorias): string
{
    return $categorias[$indice] ?? 'Sin categoría';
}


/*
    Funcion: etiquetas_a_nombres()
    Descripcion: Devuelve un array con los nombres de las etiquetas a partir de sus indices.
                 (Antes era el metodo indice_etiquetas_a_nombres() de TablaLibros; se ha movido aqui
                 porque es una funcion auxiliar para la vista, no una operacion de la tabla.)
    Parametros:
        - $indices: array de indices de etiquetas almacenado en el libro
        - $etiquetas: array de etiquetas (TablaLibros::getEtiquetas())
    Devuelve: array con los nombres de las etiquetas
*/
function etiquetas_a_nombres(?array $indices, array $etiquetas): array
{
    $nombres = [];

    foreach ($indices ?? [] as $indice) {
        if (isset($etiquetas[$indice])) {
            $nombres[] = $etiquetas[$indice];
        }
    }

    return $nombres;
}


/*
    Funcion: formatear_precio()
    Descripcion: Devuelve el precio con 2 decimales y formato español, seguido del simbolo €.
    Parametros:
        - $precio: precio del libro
    Devuelve: string, por ejemplo "1.234,56 €"
*/
function formatear_precio(?float $precio): string
{
    return number_format($precio ?? 0, 2, '.', ',') . ' €';
}


/*
    Funcion: formatear_fecha()
    Descripcion: Convierte una fecha del formato del input date (Y-m-d) al formato español (d/m/Y).
    Parametros:
        - $fecha: fecha en formato Y-m-d
    Devuelve: string con la fecha en formato d/m/Y, o la fecha original si no es valida
*/
function formatear_fecha(?string $fecha): string
{
    $objeto_fecha = DateTime::createFromFormat('Y-m-d', (string) $fecha);

    return $objeto_fecha ? $objeto_fecha->format('d/m/y') : (string) $fecha;
}


/*
    Funcion: fecha_formulario_a_iso()
    Descripcion: Convierte la fecha escrita por el usuario en el formulario (dia/mes/año)
                 al formato Y-m-d, que es como se guardan las fechas de los libros.
    Parametros:
        - $fecha: fecha en formato d/m/Y (por ejemplo 30/05/1967)
    Devuelve: string con la fecha en formato Y-m-d, o la fecha original si no es valida
*/
function fecha_formulario_a_iso(?string $fecha): ?string
{
    $objeto_fecha = DateTime::createFromFormat('d/m/Y', (string) $fecha);

    return $objeto_fecha ? $objeto_fecha->format('Y-m-d') : $fecha;
}


/*
    Funcion: fecha_iso_a_formulario()
    Descripcion: Convierte una fecha guardada (Y-m-d) a dia/mes/año para rellenar
                 el campo de fecha del formulario de edicion.
    Parametros:
        - $fecha: fecha en formato Y-m-d
    Devuelve: string con la fecha en formato d/m/Y, o la fecha original si no es valida
*/
function fecha_iso_a_formulario(?string $fecha): string
{
    $objeto_fecha = DateTime::createFromFormat('Y-m-d', (string) $fecha);

    return $objeto_fecha ? $objeto_fecha->format('d/m/Y') : (string) $fecha;
}

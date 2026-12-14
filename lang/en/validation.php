<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string'   => 'El campo :attribute debe ser texto.',
    'integer'  => 'El campo :attribute debe ser un número entero.',
    'image'    => 'El archivo :attribute debe ser una imagen válida.',
    'mimes'    => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'in'       => 'El valor seleccionado en :attribute no es válido.',
    'min'      => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'max'      => [
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string'  => 'El campo :attribute no debe superar los :max caracteres.',
        'file'    => 'La imagen :attribute no debe pesar más de :max KB.',
    ],

    'attributes' => [
        'titulo'           => 'título',
        'anio_estreno'     => 'año de estreno',
        'genero'           => 'género',
        'duracion_minutos' => 'duración (minutos)',
        'clasificacion'    => 'clasificación',
        'estado'           => 'estado',
        'sinopsis'         => 'sinopsis',
        'imagen_archivo'   => 'póster (archivo)',
        'imagen_url'       => 'enlace de imagen',
    ],
];
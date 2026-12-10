<?php

// Textos de la documentación de la API (Scribe) en español.
// Después de cambiarlos: php artisan scribe:generate

return [
    'labels' => [
        'search' => 'Buscar',
        'base_url' => 'URL base',
    ],

    'auth' => [
        'none' => 'Esta API no usa autenticación.',
        'instruction' => [
            'query' => <<<'TEXT'
                Para autenticarte, envía el parámetro **`:parameterName`** en la dirección.
                TEXT,
            'body' => <<<'TEXT'
                Para autenticarte, envía el parámetro **`:parameterName`** en el cuerpo de la petición.
                TEXT,
            'query_or_body' => <<<'TEXT'
                Para autenticarte, envía el parámetro **`:parameterName`** en la dirección o en el cuerpo de la petición.
                TEXT,
            'bearer' => <<<'TEXT'
                Para autenticarte, envía la cabecera **`Authorization`** con el valor **`"Bearer :placeholder"`**.
                TEXT,
            'basic' => <<<'TEXT'
                Para autenticarte, envía la cabecera **`Authorization`** con el formato **`"Basic {credenciales}"`**.
                TEXT,
            'header' => <<<'TEXT'
                Para autenticarte, envía la cabecera **`:parameterName`** con el valor **`":placeholder"`**.
                TEXT,
        ],
        'details' => <<<'TEXT'
            Las rutas que necesitan token tienen la etiqueta `requires authentication`.
            TEXT,
    ],

    'headings' => [
        'introduction' => 'Introducción',
        'auth' => 'Cómo autenticarse',
    ],

    'endpoint' => [
        'request' => 'Petición',
        'headers' => 'Cabeceras',
        'url_parameters' => 'Parámetros de la URL',
        'body_parameters' => 'Parámetros del cuerpo',
        'query_parameters' => 'Parámetros de consulta',
        'response' => 'Respuesta',
        'response_fields' => 'Campos de la respuesta',
        'example_request' => 'Ejemplo de petición',
        'example_response' => 'Ejemplo de respuesta',
        'responses' => [
            'binary' => 'Datos binarios',
            'empty' => 'Respuesta vacía',
        ],
    ],

    'try_it_out' => [
        'open' => 'Probar ⚡',
        'cancel' => 'Cancelar 🛑',
        'send' => 'Enviar petición 💥',
        'loading' => '⏱ Enviando...',
        'received_response' => 'Respuesta recibida',
        'request_failed' => 'La petición falló con el error',
        'error_help' => <<<'TEXT'
            Revisa que la API esté encendida (php artisan serve) y que tengas conexión.
            TEXT,
    ],

    'links' => [
        'postman' => 'Ver colección de Postman',
        'openapi' => 'Ver especificación OpenAPI',
    ],
];

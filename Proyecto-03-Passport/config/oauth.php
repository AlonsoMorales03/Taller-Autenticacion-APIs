<?php

return [
    'library' => [
        'client_name' => 'Sistema de Biblioteca',
        'redirect_uri' => env(
            'PASSPORT_LIBRARY_REDIRECT_URI',
            'https://passport.localhost/oauth/callback'
        ),
        'scopes' => [
            'estudiantes:read',
            'estudiantes:write',
            'materias:read',
            'matriculas:read',
        ],
        'ca_certificate' => env('OAUTH_CA_CERTIFICATE'),
    ],
];

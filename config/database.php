<?php

declare(strict_types=1);

/**
 * Ajusta host, base, usuario y clave de MySQL (Laragon por defecto).
 * Puedes sobreescribir con variables de entorno JC_DB_*.
 *
 * @return array{host: string, port: int, database: string, username: string, password: string, charset: string}
 */
return [
    'host' => getenv('JC_DB_HOST') !== false && getenv('JC_DB_HOST') !== '' ? getenv('JC_DB_HOST') : '127.0.0.1',
    'port' => (int) (getenv('JC_DB_PORT') !== false && getenv('JC_DB_PORT') !== '' ? getenv('JC_DB_PORT') : '3306'),
    'database' => getenv('JC_DB_NAME') !== false && getenv('JC_DB_NAME') !== '' ? getenv('JC_DB_NAME') : 'jc_crud_usuarios',
    'username' => getenv('JC_DB_USER') !== false && getenv('JC_DB_USER') !== '' ? getenv('JC_DB_USER') : 'root',
    'password' => getenv('JC_DB_PASS') !== false ? getenv('JC_DB_PASS') : '',
    'charset' => 'utf8mb4',
];

<?php
// Conexión a la BD 
function conectarDB(): mysqli // Esto va a retornar una conexión de mysqli con la forma Orientada a Objetos.
{
    $db = new mysqli($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME']); // Forma Orientada a Objeto.

    $db->set_charset('utf8');

    if (!$db) {
        echo "Error en la conexión. No se pudo conectar";
        exit; // Si no se pudo conectar detiene la ejecución.
    }

    return $db;
}

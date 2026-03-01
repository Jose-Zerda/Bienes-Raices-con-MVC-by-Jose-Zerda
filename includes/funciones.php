<?php
define('TEMPLATES_URL', __DIR__ . '/templates'); //Clave-Valor: define la ubicación de los templates.
define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETA_IMAGENES', $_SERVER['DOCUMENT_ROOT'] . '/imagenes/');

function incluirTemplate(string $nombre, bool $inicio = false)
{
    include TEMPLATES_URL .  "/{$nombre}.php";
}

function estaAutenticado(): bool
{
    session_start();

    if (!$_SESSION['login']) {
        header('location: /');
    }
    return true;
}

function debuguear($variable) // Función para visualizar y salir del código.
{
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Función para escapar y sanitizar el HTML
function sani($html): string
{
    $s = htmlspecialchars($html);
    return $s;
}

// Validar tipo de contenido
function validarTipoContenido($tipo)
{
    $tipos = ['vendedor', 'propiedad'];
    // Genera un array para que solo esos valores sean válidos.
    return in_array($tipo, $tipos);
    // in_array busca un valor dentro de un array (2 param: 1ro lo que se busca, 2do el array donde se va a buscar).
}


// Muestra los mensajes
function mostrarNotificacion($codigo)
{
    $mensaje = '';

    switch ($codigo) {
        case 1:
            $mensaje = 'Creado Correctamente';
            break;
        case 2:
            $mensaje = 'Actualizado Correctamente';
            break;
        case 3:
            $mensaje = 'Eliminado Correctamente';
            break;
        default:
            $mensaje = false;
            break;
    }
    return $mensaje;
}

function validarORedireccionar(string $url)
{
    // Validar la URl por ID válido
    $id = $_GET['id']; // Asigna a la var $id el valor de GET en su posición ['id']
    $id = filter_var($id, FILTER_VALIDATE_INT); // Verifica si $id es un entero (int)

    if (!$id) { // Si $id no es un entero lo redirecciona a /admin
        header("Location: {$url}");
    }

    return $id;
}

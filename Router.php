<?php

namespace MVC;

class Router
{
    public $rutasGET = [];
    public $rutasPOST = [];

    public function get($url, $fn)
    { // Todas las url's que reaccionan a un GET. Tiene 2 param: la url actual($url) y la función asociada a esa url($fn).
        $this->rutasGET[$url] = $fn;
    }

    public function post($url, $fn)
    {
        $this->rutasPOST[$url] = $fn;
    }

    public function comprobarRutas()
    {
        session_start();

        $auth = $_SESSION['login'] ?? null;

        // Arreglo de rutas protegidas..
        $rutas_protegidas = ['/admin', '/propiedades/crear', '/propiedades/actualizar', '/propiedades/eliminar', '/vendedores/crear', '/vendedores/actualizar', '/vendedores/eliminar'];

        $urlActual = strtok($_SERVER['REQUEST_URI'], '?') ?? '/';
        $metodo = $_SERVER['REQUEST_METHOD'];

        if ($metodo === 'GET') {

            $urlActual = explode('?', $urlActual)[0];

            $fn = $this->rutasGET[$urlActual] ?? null; // Va a ser un array asociativo (clave:url - valor:función). Se posiciona en una determinada url que se está visitando de acuerdo al REQUEST_URI. Si no hay corchetes se muestran todas las urls declaradas en index.php. Si no existe (??) se le asigna null.
        } else {
            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        // Proteger las rutas
        if (in_array($urlActual, $rutas_protegidas) && !$auth) {
            header('Location: /');
        }


        if ($fn) {
            // La url existe y hay una función asociada.

            call_user_func($fn, $this); // Se le pasa la función($fn) y todas las rutas del GET y POST.
            // Llama a una función cdo NO se sabe como se llama esa función. Será de acuerdo a la url que visite el usuario.
        } else {
            echo "Página NO DISPONIBLE";
        }
    }

    // Muestra una vista
    public function render($view, $datos = [])
    { // El metodo render toma datos en forma de array
        foreach ($datos as $key => $value) { // Se usa foreach xq se usa un array asociativo.
            $$key = $value; // $$ variable de variable. Genera var con el nombre de los key del array asoc q se le está pasando hacia la vista.
        }

        ob_start(); // Inicia el almacenamiento en memoria.

        include __DIR__ . "/views/$view.php"; // Toma la vista que se le pasa en $view

        $contenido = ob_get_clean(); // Limpia el almacenamiento en memoria

        include __DIR__ . "/views/propiedades/layout.php";
    }
}

<?php
// PropiedadController: modelo asociado a este Controlador.
namespace Controllers;

use MVC\Router;
use Model\Propiedad;
use Model\Vendedor;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager as Image;


// Aquí se define un Controlador

class PropiedadController
{ // Al ser static no se requiere instanciar la clase
    public static function index(Router $router) // Router $router es para pasar el objeto que viene desde index a PropiedadController
    {

        $propiedades = Propiedad::all(); // Consulta en la BD y trae todas las propiedades.

        $vendedores = Vendedor::all(); // Idem pero con los vendedores.

        $resultado = $_GET['resultado'] ?? null;

        $router->render('propiedades/admin', [ // Pasa como array asociativo($key-$values), los datos hacia la vista.
            'propiedades' => $propiedades, //El nombre del key (propiedades) es igual al nombre de la var($propiedades).
            //Ej: 'mensaje' => 'Desde la vista': $key=mensaje-$value=Desde la vista.
            'resultado' => $resultado,
            'vendedores' => $vendedores

        ]);
    }
    public static function crear(Router $router)
    {
        $propiedad = new Propiedad;
        $vendedores = Vendedor::all();
        $resultado = null;

        // Array con mensajes de errores.
        $errores = Propiedad::getErrores();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $propiedad = new Propiedad($_POST['propiedad']);

            // Generar un nombre único
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

            if ($_FILES['propiedad']['tmp_name']['imagen']) { // Si existe la imagen, ejecuta el siguiente código de Intervention Image (II).
                $manager = new Image(Driver::class); // Al instanciarse toma el driver nativo de Gd
                $imagen = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600, 'center'); //read método de II que lee la imagen. cover método que aplica una transformación: en forma combinada corta y redimensiona la imagen (width y height)
                $propiedad->setImagen($nombreImagen);
            }

            $errores = $propiedad->validar(); // Llama al método validar y en caso de errores los guarda en $errores.

            // Revisa si el array de errores está vacío para guardar el registro en la BD.
            if (empty($errores)) {

                // Crea la carpeta para subir imagenes
                if (!is_dir(CARPETA_IMAGENES)) { // Si no existe $carpetaImagenes:
                    mkdir(CARPETA_IMAGENES); // la crea.
                }

                // Subir la imagen

                // Guarda la imagen en el servidor
                $imagen->save(CARPETA_IMAGENES . $nombreImagen); // save método de II que almacena la imagen en el sistema.

                $resultado = 1;

                $propiedad->guardar();
            }
        }

        $router->render('propiedades/crear', [
            'propiedad' => $propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }
    public static function actualizar(Router $router)
    {
        $id = validarORedireccionar('/admin');

        $propiedad = Propiedad::find($id);

        $vendedores = Vendedor::all();

        $errores = Propiedad::getErrores();


        //Metodo POST para actualizar
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // SERVER es un array que contiene toda la información del servidor.

            // Asignar los atributos
            $args = $_POST['propiedad']; // Asigna los datos de propiedad

            $propiedad->sincronizar($args); // Sincroniza los datos de propiedad pasados a args[] y los guarda en $propiedad.

            // Validar
            $errores = $propiedad->validar();

            // Subida de archivos de imagen
            // Generar un nombre único
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

            if ($_FILES['propiedad']['tmp_name']['imagen']) { // Si existe la imagen, ejecuta el siguiente código de Intervention Image (II).
                $manager = new Image(Driver::class); // Al instanciarse toma el driver nativo de Gd
                $imagen = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600, 'center'); //read método de II que lee la imagen. cover método que aplica una transformación: en forma combinada corta y redimensiona la imagen (width y height)
                $propiedad->setImagen($nombreImagen);
            }

            // Revisa si el array de errores está vacío para guardar el registro en la BD.
            if (empty($errores)) {
                if ($_FILES['propiedad']['tmp_name']['imagen']) {
                    // Almacenar la imagen
                    $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                }

                $propiedad->guardar();
            }
        }


        $router->render('/propiedades/actualizar', [
            'propiedad' => $propiedad,
            'errores' => $errores,
            'vendedores' => $vendedores
        ]);
    }

    public static function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Validar ID
            $id = $_POST['id'];
            $id = filter_var($id, FILTER_VALIDATE_INT); // Valida que el id sea un entero.

            if ($id) {

                $tipo = $_POST['tipo']; // Asigna a la var $tipo lo ingresado por POST en su campo 'tipo' (propiedad o vendedor), que es lo que se va a eliminar.

                if (validarTipoContenido($tipo)) {
                    $propiedad = Propiedad::find($id);
                    $propiedad->eliminar();
                }
            }
        }
    }
}

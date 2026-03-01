<?php

namespace Model;
// Clase padre
class ActiveRecord
{
    // Base de Datos (Creamos la conexión a la BD con un método estático).
    // Creamos un atributo nuevo para evitar crear un nueva conexión cada vez que se crea un nuevo objeto.
    protected static $db;  // protected para que solo se pueda acceder a él solo dentro de la clase. Es por seguridad.
    // static xq todos los objetos requieren la misma conexión. No cambia el tipo de conexión.
    protected static $columnasDB = [];
    protected static $tabla = '';

    // Errores
    protected static $errores = []; // protected xq solo se va a modificar en la clase. static xq no requiere instanciarse. Es un array vacío para rellenar con los errores. Se heredan a Propiedad y a Vendedor (clases hijo)

    // Definir la conexión a la BD. Al ser la conexión de tipo estático, el método también tiene que ser estático.
    public static function setDB($database)
    {
        self::$db = $database; // self hace referencia a los atributos estáticos de una misma clase.
    }

    public function guardar()
    {
        if (!is_null($this->id)) { // Si $this->id no es null:
            // Actualizar
            $this->actualizar(); // Llama el metodo actualizar
        } else {
            // Crear un nuevo registro
            $this->crear(); // llama el metodo crear
        }
    }
    public function crear()
    {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        // Insertar en la Base de Datos
        $query = " INSERT INTO " . static::$tabla . " ( ";
        $query .= join(', ', array_keys($atributos)); // join crea un nuevo string a partir de un array. Toma 2 parámetros: el separador (', )(coma y un espacio) y el 2do es el array a aplanar. arrays_keys permite acceder a las llaves de un array. array_values a los valores.
        // .= se usa para concatenar la sentencia.
        $query .= ") VALUES ('";
        $query .= join("', '", array_values($atributos));
        $query .= "')";

        $resultado = self::$db->query($query);

        // Mensaje de éxito
        if ($resultado) {
            // Redireccionar al usuario una vez que se insertó correctamente en la BD.
            header('Location: /admin?resultado=1'); // Evita la duplicación de datos. header funciona si no hay nada de HTML previamente. Envía tb resultado = 1 para validar que se insertó correctamente.
        }
    }

    public function actualizar()
    {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        $valores = [];
        foreach ($atributos as $key => $value) { // Va al objeto en memoria, une los atributos con sus valores y los guarda en el array $valores[].
            $valores[] = "{$key}='{$value}'";
        }

        $query = " UPDATE " . static::$tabla . " SET ";
        $query .= join(', ', $valores); // Une los valores
        $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
        $query .= " LIMIT 1 ";

        $resultado = self::$db->query($query);

        if ($resultado) {
            // Redireccionar al usuario una vez que se insertó correctamente en la BD.
            header('Location: /admin?resultado=2'); // Evita la duplicación de datos. header funciona si no hay nada de HTML previamente. Envía tb resultado = 2 para validar que se actualizó correctamente.
        }
    }

    // Eliminar un registro
    public function eliminar()
    {
        $query = "DELETE FROM " . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";

        $resultado = self::$db->query($query);

        if ($resultado) {
            $this->borrarImagen();
            header('location: /admin?resultado=3'); // Envía resultado=3 para que muestre que se eliminó correctamente.
        }
    }

    // Identifica y une los atributos de la BD
    public function atributos() // Se va encargar de iterar sobre columnasDB
    {
        $atributos = []; // Con el foreach se va a ir mapeando
        foreach (static::$columnasDB as $columna) {
            if ($columna === 'id') continue; // Si se cumple la condición ignora ese elemento del foreach y pasa al sgte.
            $atributos[$columna] = $this->$columna; // Se va a mapear y dar las formas que hay en las columnas del objeto en memoria
        }
        return $atributos;
    }
    // Sanitiza cada una de las columnasDB. Es la forma Orientada a Objetos.
    public function sanitizarAtributos()
    {
        $atributos = $this->atributos();
        $sanitizado = [];

        foreach ($atributos as $key => $value) { // Arreglo asociativo para mantener la referencia de llave - valor.
            $sanitizado[$key] = self::$db->escape_string($value); // self::$db hace referencia a la BD. escape_string sanitiza los valores ($value).
        }
        return $sanitizado;
    }
    // Subida de archivos    
    public function setImagen($imagen)
    {
        // Elimina la imagen previa
        if (!is_null($this->id)) {
            $this->borrarImagen();
        }
        if ($imagen) {
            $this->imagen = $imagen; // Asigna al atributo de imagen el nombre de la imagen.
        }
    }
    //Eliminar archivo de imagen
    public function borrarImagen()
    {
        // Comprueba si existe el archivo
        $existeArchivo = file_exists(CARPETA_IMAGENES . $this->imagen);
        if ($existeArchivo) {
            unlink(CARPETA_IMAGENES . $this->imagen);
        }
    }
    // Validación
    public static function getErrores()
    {
        return static::$errores; // static para que vaya al atributo $errores en la clase hijo.
    }
    public function validar()
    {
        static::$errores = []; // Cada vez que se valide, se limpia el array y se generan los nuevos errores de ser necesarios.
        return static::$errores;
    }
    // Lista todas los registros
    public static function all()
    {
        $query = "SELECT * FROM " . static::$tabla; // Static hereda éste método (all) y busca el atributo $tabla en la clase que está heredando.
        $resultado = self::consultarSQL($query);
        return $resultado;
    }
    // Obtiene determinado número de registros.
    public static function get($cantidad)
    {
        $query = "SELECT * FROM " . static::$tabla . " LIMIT " . $cantidad;
        $resultado = self::consultarSQL($query);
        return $resultado;
    }
    // Busca un registro por su id
    public static function find($id)
    {
        $query = "SELECT * FROM " . static::$tabla . " WHERE id = {$id}";
        $resultado = self::consultarSQL($query);
        return array_shift($resultado); // Función q retorna el 1er elem de un array.
    }
    public static function consultarSQL($query)
    {
        // Consultar la BD
        $resultado = self::$db->query($query);
        // Iterar los resultados
        $array = [];
        while ($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }
        // Liberar la memoria
        $resultado->free();
        // Retornar los resultados
        return $array;
    }
    protected static function crearObjeto($registro) // Se lo declara como protected xq se va a poder acceder solo en esta clase. A $registro, que viene como array y es un array asociativo (clave-valor), lo convierte en objeto. 
    {
        $objeto = new static;
        foreach ($registro as $key => $value) {
            if (property_exists($objeto, $key)) { // property_exists verifica que exista la propiedad. 1er param el objeto a comparar, 2do param la propiedad. Si existe $key, entonces ejecuta el código.
                $objeto->$key = $value; // Mapea el objeto
            }
        }

        return $objeto;
    }
    // Sincronizar el objeto en memoria con los cambios realizados por el usuario.
    public function sincronizar($args = [])
    {
        foreach ($args as $key => $value) {
            if (property_exists($this, $key) && !is_null($value)) { // $this hace referencia al objeto actual.
                $this->$key = $value;
            }
        }
    }
}

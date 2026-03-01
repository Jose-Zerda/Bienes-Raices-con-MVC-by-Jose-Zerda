<?php

namespace Model;

class Vendedor extends ActiveRecord
{
    protected static $tabla = 'vendedores';

    protected static $columnasDB = ['id', 'nombre', 'apellido', 'telefono'];
    public $id;
    public $nombre;
    public $apellido;
    public $telefono;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
    }

    public function validar()
    {

        if (!$this->nombre) {
            self::$errores[] = "El Nombre es obligatorio";
        }
        if (!$this->apellido) {
            self::$errores[] = "El Apellido es obligatorio";
        }
        if (!$this->telefono) {
            self::$errores[] = "El teléfono es obligatorio";
        }
        if (!preg_match('/[0-9]{10}/', $this->telefono)) {
            self::$errores[] = "Formato de teléfono No Válido. Debe ser de diez números";
            // Ejecuta el código de una expresión regular (buscar un patrón dentro de un texto). Tiene 2 param. 1ero la expresión: // indica un tamaño fijo. [0-9] los valores aceptados. {10} la cantidad de dígitos. Y como 2do param lo que se va a revisar. Esto es: va a buscar que $this->telefono tenga 10 dígitos entre 0 y 9.
        }
        return self::$errores;
    }
}

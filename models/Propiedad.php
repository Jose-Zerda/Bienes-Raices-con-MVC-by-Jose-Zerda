<?php

namespace Model;

class Propiedad extends ActiveRecord
{ // La clase Propiedad HEREDA de la clase ActiveRecord
    protected static $tabla = 'propiedades';

    protected static $columnasDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedoresid']; // Crea un array de columnas para identificar que forma van a tener los datos para mapear el objeto (new Propiedad($_POST) creado en crear.php) y que se va alojar en la memoria.

    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $estacionamiento;
    public $creado;
    public $vendedoresid;

    public function __construct($args = [])
    {
        // En public se hace referencia con $this y NO llevan $. En static se usa self:: y SI llevan $.
        $this->id = $args['id'] ?? null;
        $this->titulo = $args['titulo'] ?? ''; // ?? placeholder con string vacío por las dudas que al crear por 1a vez una instancia no tenga todos los valores llenos
        $this->precio = $args['precio'] ?? '';
        $this->imagen = $args['imagen'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
        $this->habitaciones = $args['habitaciones'] ?? '';
        $this->wc = $args['wc'] ?? '';
        $this->estacionamiento = $args['estacionamiento'] ?? '';
        $this->creado = date('Y/m/d');
        $this->vendedoresid = $args['vendedoresid'] ?? '';
    }

    public function validar()
    {
        // Valida que los campos a guardar en la BD no estén vacíos.
        if (!$this->titulo) { // this xq forma parte de la instancia (declarado como public)
            self::$errores[] = "Debes añadir un Título"; // self xq errores[] está como static
        }
        if (!$this->precio) {
            self::$errores[] = "Debes añadir un Precio";
        }
        if (strlen($this->descripcion) < 50) { // Verifica que la descripción tenga mínimo 50 caracteres.
            self::$errores[] = "Debes añadir una desripción (min 50 caracteres)";
        }
        if (!$this->habitaciones) {
            self::$errores[] = "Debes añadir la cantidad de habitaciones";
        }
        if (!$this->wc) {
            self::$errores[] = "Debes añadir la cantidad de baños";
        }
        if (!$this->estacionamiento) {
            self::$errores[] = "Debes añadir la cantidad de cocheras";
        }
        if (!$this->vendedoresid) {
            self::$errores[] = "Debes añadir el vendedor";
        }
        if (!$this->imagen) {
            self::$errores[] = 'La imagen de la propiedad es obligatoria';
        }
        return self::$errores;
    }
}

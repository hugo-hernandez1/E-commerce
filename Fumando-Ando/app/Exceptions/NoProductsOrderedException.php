<?php

namespace App\Exceptions;

use Exception;

class NoProductsOrderedException extends Exception
{
    // Puedes agregar propiedades personalizadas aquí
    public $detalle;

    public function __construct($message = "", $code = 0, Exception $previous = null, $detalle = "")
    {
        parent::__construct($message, $code, $previous);
        $this->detalle = $detalle;
    }
}

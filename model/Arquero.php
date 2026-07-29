<?php

require_once __DIR__ . '/Personaje.php';

class Arquero extends Personaje {
    private int $precision;

    public function __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $precision) {
        parent:: __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $precision);
        $this->precision = $precision;
    }

    //GETTERS Y SETTERS
    public function getPrecision() {
        return $this->precision;
    }

    public function setPrecision($precision) {
        $this->precision = $precision;
    }

    public function mostrarInfo () {
        return parent::mostrarInfo() . "| Precision:
        {$this->precision} %";
    }
}
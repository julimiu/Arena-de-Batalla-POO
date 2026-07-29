<?php

require_once __DIR__ . '/Personaje.php';

class Guerrero extends Personaje {
    private int $energia;

    public function __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $energia) {
        parent:: __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $energia);
        $this->energia = $energia;
    }

    //GETTERS Y SETTERS
    public function getEnergia() {
        return $this->energia;
    }

    public function setEnergia($energia) {
        $this->energia = $energia;
    }

    public function mostrarInfo () {
        return parent::mostrarInfo() . "| Energia:
        {$this->energia} %";
    }
}
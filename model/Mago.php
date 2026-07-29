<?php

require_once __DIR__ . '/Personaje.php';

class Mago extends Personaje {
    private string $hechizo;

    public function __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $hechizo) {
        parent:: __construct($nombre, $cantidadVida, $ataque, $defensa, $arma, $hechizo);
        $this->hechizo = $hechizo;
    }

    //GETTERS Y SETTERS
    public function getHechizo() {
        return $this->hechizo;
    }

    public function setHechizo($hechizo) {
        $this->hechizo = $hechizo;
    }

    public function mostrarInfo () {
        return parent::mostrarInfo() . "| Hechizo:
        {$this->hechizo}";
    }
}
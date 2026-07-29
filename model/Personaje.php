<?php

class Personaje {
    private string $nombre;
    private int $cantidadVida;
    private int $ataque;
    private int $defensa;
    private string $arma;

    public function __construct($nombre, $cantidadVida, $ataque, $defensa, $arma) {
        $this->nombre = $nombre;
        $this->cantidadVida = $cantidadVida;
        $this->ataque = $ataque;
        $this->defensa = $defensa;
        $this->arma = $arma;
    }

    //GETTERS
    public function getNombre() {
        return $this->nombre;
    }

    public function getCantidadVida() {
        return $this->cantidadVida;
    }

    public function getAtaque() {
        return $this->ataque;
    }

    public function getDefensa() {
        return $this->defensa;
    }

    public function getArma() {
        return $this->arma;
    }




    //SETTERS
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setCantidadVida($cantidadVida) {
        $this->cantidadVida = $cantidadVida;
    }

    public function setAtaque($ataque) {
        $this->ataque = $ataque;
    }

    public function setDefensa($defensa) {
        $this->defensa = $defensa;
    }

    public function setArma($arma) {
        $this->arma = $arma;
    }


    //POLIMORFISMO
    public function mostrarInfo() {
        return "<br> Nombre: {$this->nombre} | Cantidad de Vida: {$this->cantidadVida} hp | Ataque: {$this->ataque} atk | Defensa: {$this->defensa} pv ";
    }

    public function atacar() {
        return "Arma: {$this->arma}";
    }
}
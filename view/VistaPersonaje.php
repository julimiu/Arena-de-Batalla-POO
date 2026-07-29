<?php

class VistaPersonaje {
    /** @param Personaje $personaje */

    public function mostrarPersonaje(Personaje $personaje) {
        echo $personaje->mostrarInfo();
    }

    public function mostrarSeparador() {
        // echo str_repeat('-', 30);
    }

    /** @param string $titulo */
    public function mostrarTitulo($titulo) {
        echo "==={$titulo}===";
    }
}
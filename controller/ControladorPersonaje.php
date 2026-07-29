<?php

//Importación de las clases del Modelo que el controller usará
require_once __DIR__ . '/../model/Personaje.php';
require_once __DIR__ . '/../model/Guerrero.php';
require_once __DIR__ . '/../model/Mago.php';
require_once __DIR__ . '/../model/Arquero.php';

//Importación de la view que el controller utilizará
require_once __DIR__ . '/../view/VistaPersonaje.php';

class ControladorPersonaje {
    private $vista;

    /** @param VistaPersonaje $vista */
    public function __construct(VistaPersonaje $vista) {
        $this->vista = $vista;
    }

    public function demostrar() {
        //Titulo inicial
        $this->vista->mostrarTitulo('Demostración POO -- Personajes (MVC)');

        $personajes = array (
            new Personaje ('NN', 0, 0, 0, 'Generica'),
            new Guerrero ('Liam', 500, 50, 20, 'Espada', 100),
            new Mago ('Harry', 400, 100, 50, 'Varita', 'Congelamiento'),
            new Arquero ('Moncriff', 300, 70, 100, 'Arco y Flechas', 50)
        ); 
        
        $this->vista->mostrarSeparador();
        foreach ($personajes as $personaje) {
            $this->vista->mostrarPersonaje($personaje);
        }
        $this->vista->mostrarSeparador();

        echo "<br> Pilares POO aplicados <br>";
        echo "- Encapsulamiento: atributos privados (nombre, cantidad de vida, ataque, defensa, arma) <br>";
        echo "- Herencia: Guerrero, Mago y Arquero heredan de Personaje <br>";
        echo "- Polimorfismo: MostrarInfo() se comporta distinto en cada subclase <br>";
    }
}
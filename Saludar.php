<?php

class Saludar{
    public $nombre;
    public $apellido;

    public function __construct($nombre, $apellido)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
    }

    public function saludoFormal($horario){
        $saludo = "";
        if ($horario >= 5 && $horario <= 13){
            $saludo = "<h1>" . "Buenos dias " . $this->nombre . $this->apellido . "</h1>";
        }
        elseif ($horario >= 13 && $horario <= 21){
            $saludo = "<h1>" . "Buenas tardes" . $this->nombre . $this->apellido . "</h1>";
        }
        elseif ($horario <= 5 || $horario >= 21 && $horario <= 24){
            $saludo = "<h1>" . "Buenas noches" . $this->nombre . $this->apellido . "</h1>";
        }
        return $saludo;
    }


}
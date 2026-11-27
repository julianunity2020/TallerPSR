<?php

// require_once "Persona.php";
namespace Model;


class Administrativo extends Persona{

    private $cargo;

    public function __construct($n,$d,$c,$cargo){
        parent::__construct($n,$d,$c);
        $this->cargo=$cargo;
    }

    public function mostrarInformacion(){

        return "Administrativo: ".$this->nombre.
               " Cargo: ".$this->cargo;
    }
}

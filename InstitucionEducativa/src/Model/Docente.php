<?php

// require_once "Persona.php";
namespace Model;


class Docente extends Persona{

    private $curso;

    public function __construct($n,$d,$c,$curso){
        parent::__construct($n,$d,$c);
        $this->curso=$curso;
    }

    public function mostrarInformacion(){

        return "Docente: ".$this->nombre.
               " Curso: ".$this->curso;
    }
}

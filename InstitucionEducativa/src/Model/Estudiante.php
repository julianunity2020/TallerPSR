<?php

// require_once "Persona.php";
namespace Model;


class Estudiante extends Persona{

    private $curso;
    private $notas=[];

    public function __construct($n,$d,$c,$curso){
        parent::__construct($n,$d,$c);
        $this->curso=$curso;
    }

    public function agregarNota($nota){
        $this->notas[]=$nota;
    }

    public function calcularPromedio(){

        return array_sum($this->notas)/count($this->notas);
    }

    public function mostrarInformacion(){

        return "Estudiante: ".$this->nombre.
               " Curso: ".$this->curso.
               " Promedio: ".number_format($this->calcularPromedio(),2);
    }
}
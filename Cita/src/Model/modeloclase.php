<?php

namespace Model;

class cita {

    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $valorFinal;

    public function __construct($numero, $tipo, $tarifa){
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
        $this->valorFinal = 0;
    }

    //GETTERS

    public function getNumero(){
        return $this->numero;
    }

    public function getTipo(){
     if ($this->tipo <= 3 && $this->tipo >=1) {
        return "General";
     }
        else if ($this->tipo == 5 || $this->tipo == 4) {
            return "especialista";
        }else {
            return "El tipo de cita ingresado es incorrecto";
        }
    }

    public function getTarifa(){
        return $this->tarifa;
    }

    public function getValorfinal(){
        if ($this->tipo <= 3 && $this->tipo >=1) {
            return $this->tarifa * 0.5;
        }
        else if ($this->tipo == 5 || $this->tipo == 4) {
            return $this->tarifa * 1.5;
        }
    }

    //SETTERS

    // public function setNumero($numero){
    //     $this->numero = $numero;
    // }

    // public function setTipo($tipo){
    //     $this->tipo = $tipo;
    // }

    // public function setTarifa($tarifa){
    //     $this->tarifa = $tarifa;
    // }

    // public function setValorfinal ($valorfinal){
    //     $this->valorFinal = $valorfinal;
    // }

    public function mostrarInfo(){
        return "El número de cita es: " . $this->numero . "<br>" . 
        "Esta cita es de tipo: " . $this->tipo . "<br>" . 
        "Su tarifa normal es: " . $this->tarifa . "<br>".
        "Pero por ser de tipo: " .$this->tipo . "<br>" .
        "El valor final es de: " . $this->valorFinal . "<br>";
    }



}




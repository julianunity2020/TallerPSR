<?php

namespace Model;

class Pelicula {

    private $titulo;
    private $genero;
    private $duracion;
    private $clasificacion;
    private $calificacion;

    private static $totalPeliculas = 0;

    public function __construct($titulo,$genero,$duracion,$clasificacion,$calificacion){

        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->duracion = $duracion;
        $this->clasificacion = $clasificacion;

        if($calificacion >= 1 && $calificacion <= 5){
            $this->calificacion = $calificacion;
        }else{
            $this->calificacion = 1;
        }

        self::$totalPeliculas++;
    }

    public function getTitulo(){
        return $this->titulo;
    }

    public function getGenero(){
        return $this->genero;
    }

    public function getDuracion(){
        return $this->duracion;
    }

    public function getClasificacion(){
        return $this->clasificacion;
    }

    public function getCalificacion(){
        return $this->calificacion;
    }

    public function esRecomendada(){
        return $this->calificacion >= 4;
    }

    public function horasAMinutos($horas){
        return $horas * 60;
    }

    public static function getTotalPeliculas(){
        return self::$totalPeliculas;
    }
}
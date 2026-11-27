<?php

namespace Model;

abstract class Cliente {

    protected $nombre;

    public function __construct($nombre){
        $this->nombre = $nombre;
    }

    public function getNombre(){
        return $this->nombre;
    }

    abstract public function getIdentificacion();
}
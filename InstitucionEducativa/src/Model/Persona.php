<?php

namespace Model;

abstract class Persona{

    protected $nombre;
    protected $documento;
    protected $correo;

    protected static $totalPersonas = 0;

    public function __construct($nom,$doc,$cor){

        $this->nombre=$nom;
        $this->documento=$doc;
        $this->correo=$cor;

        self::$totalPersonas++;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getDocumento(){
        return $this->documento;
    }

    public function getCorreo(){
        return $this->correo;
    }

    public static function validarDocumento($doc){
        return is_numeric($doc);
    }

    public function validarCorreo(){
        return filter_var($this->correo,FILTER_VALIDATE_EMAIL);
    }

    public static function getTotalPersonas(){
        return self::$totalPersonas;
    }

    abstract public function mostrarInformacion();
}
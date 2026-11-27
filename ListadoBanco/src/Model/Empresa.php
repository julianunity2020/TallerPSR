<?php

namespace Model;


require_once __DIR__ . "/cliente.php";


class Empresa extends Cliente {

    private $nit;
    private $representante;

    public function __construct($nit,$nombre,$representante){
        parent::__construct($nombre);
        $this->nit = $nit;
        $this->representante = $representante;
    }

    public function getIdentificacion(){
        return $this->nit;
    }

    public function getRepresentante(){
        return $this->representante;
    }
}
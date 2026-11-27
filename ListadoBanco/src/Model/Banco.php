<?php

namespace Model;

class Banco {

    private $nombre;
    private $clientes=[];

    public function __construct($nombre){
        $this->nombre = $nombre;
    }

    public function addCliente($cliente){
        $this->clientes[] = $cliente;
    }

    public function getClientes(){
        return $this->clientes;
    }
}
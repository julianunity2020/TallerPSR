<?php

namespace Model;

class Bus {
    private string $placa;
    private int $capacidadPasajeros;
    private float $precioPasaje;
    private int $pasajerosActuales;
    private int $totalPasajeros;
    
    public function __construct($placa, $capacidad, $pasaje){
        $this->placa = $placa;
        $this->capacidadPasajeros = $capacidad;
        $this->precioPasaje = $pasaje;
        $this->pasajerosActuales = 0;
        $this->totalPasajeros = 0;
    }

    //SETTERS
    public function getPlaca(){
        return $this->placa;
    }

    public function getCapacidad(){
        return $this->capacidadPasajeros;
    }

    public function getPrecioPasaje(){
        return $this->precioPasaje;
    }

    public function getPasajerosActuales(){
        return $this->pasajerosActuales;
    }

    public function subirPasajeros(int $pasajeros){
        if($this->pasajerosActuales + $pasajeros <= $this->capacidadPasajeros) {
            $this->pasajerosActuales += $pasajeros;
            $this->totalPasajeros += $pasajeros;
        } else {
            echo "No se puede subir mas pasajeros, 
            la capacidad máxima es: " . $this->capacidadPasajeros . "<br>";

        }
        }

    public function bajarPasajeros(int $pasajeros){
        if($pasajeros <= $this->pasajerosActuales ) {
            $this->pasajerosActuales -= $pasajeros;
        } else {
            echo "No se puede bajar mas pasajeros de los que hay <br>";

        }
        }

    public function getDineroAcumulado() {
        return $this->totalPasajeros * $this->precioPasaje;
    }
    }

    ?>

    

   
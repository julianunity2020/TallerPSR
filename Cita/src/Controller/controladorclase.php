<?php

//IMPORTACION DE LA CLASE MODELO QUE EL CONTROLADOR USARÁ.

// require_once __DIR__ . '/../model/modeloclase.php';

//IMPORTACION A LA VIEW QUE EL CONTROLADOR USARÁ.

// require_once __DIR__ . '/../view/vistaclase.php';

namespace Controller;

use model\Cita;
// use view\vistaclase;

class controladorClase {
    private $vista;

    /** @param vistaclase  $vista*/

    public function __construct(vistaclase $vista){
        $this->vista = $vista;
    }

    public function mostrarClase(cita $clase){

        $this->vista->mostrarClase($clase); 

        $cita = array(
            new cita(1, 5, 100.3, 100.4),
            new cita(2, 3, 200.3, 200.4),
            new cita(3, 4, 300.4, 300.4)

        );

        foreach ($cita as $c){
            echo "<br><br>";
            echo "El número de cita es: " . $c->getNumero() . "<br>";
            echo "Esta cita es de tipo: " . $c->getTipo() . "<br>";
            echo "Su tarifa normal es: " . $c->getTarifa() . " pero por ser
            de tipo " . $c->getTipo() . "<br>";
            echo "Queda con un valor final de: " . $c->getvalorFinal() . "<br>";
        }
    }

}




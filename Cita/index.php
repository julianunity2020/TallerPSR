<?php

// require_once __DIR__ . '/controller/controladorclase.php';

// require_once __DIR__ . '/model/modeloclase.php';

// use Controller\controladorClase; 
require_once __DIR__ . '/vendor/autoload.php';

use Model\cita;

// spl_autoload_register(function (string $class){
//     $path = str_replace("\\", "/", "$class"). '.php';
//     $path = 'src/'. $path;
//     require $path;
// });
    
    require_once __DIR__ . '/view/vistaclase.php';
    
    // $vista = new vistaclase();
    // $controlador = new controladorclase($vista);

// $controlador->mostrarClase(new cita(1, 1, 100.3, 100.4));

if (isset($_POST["numero"]) && isset($_POST["tipo"]) && isset($_POST["tarifa"])){
    $numero = $_POST['numero'];
    $tipo = $_POST['tipo'];
    $tarifa = $_POST['tarifa'];

        
    $Cita = new cita($numero, $tipo, $tarifa);
    $Cita->getValorfinal();

    echo "El numero de cita es: " . $Cita->getNumero() . "<br> <br>";
    echo "La cita es de tipo: " . $Cita->getTipo() . "<br> <br>";
    echo "La tarifa normal es de :" . $Cita->getTarifa() . "<br> <br>";
    echo "Al ser una cita tipo " . $Cita->getTipo() . 
    " queda con un valor final de: " . $Cita->getValorfinal() . "<br> <br>";

    }else{
    formulario();
}

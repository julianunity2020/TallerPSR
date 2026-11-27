<?php

//require_once __DIR__ . '/Model/bus.php';

// spl_autoload_register(function (string $class){
//     $path = str_replace("\\", "/", "$class"). '.php';
//     $path = 'src/'. $path;
//     require $path;
// });

require_once __DIR__ . '/vendor/autoload.php';

use Model\Bus;

require_once __DIR__ . '/view/vista.php';

if(isset($_POST["placa"]) && isset($_POST["capacidad"]) && isset($_POST["precio"]) && isset($_POST["subir"]) && isset($_POST["bajar"])){

$placa = $_POST['placa'];
$capacidad = $_POST['capacidad'];
$precio = $_POST['precio'];
$subir = $_POST['subir'];
$bajar = $_POST['bajar'];

$bus = new Bus($placa, $capacidad, $precio);
$bus->subirPasajeros($subir);
$bus->bajarPasajeros($bajar);

echo "Placa: " . $bus->getPlaca() . "<br>";
echo "Capacidad de pasajeros: " . $bus->getCapacidad() . "<br>";
echo "Precio del pasaje: " . $bus->getPrecioPasaje() . "<br>";
echo "Pasajeros actuales: " . $bus->getPasajerosActuales() . "<br>";
echo "Total dinero recaudado: " . $bus->getDineroAcumulado() . "<br>";
}else {
    formularioBus();
}


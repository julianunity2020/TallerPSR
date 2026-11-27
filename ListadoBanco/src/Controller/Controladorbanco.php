<?php

// require_once __DIR__ . "/../model/banco.php";
// require_once __DIR__ . "/../model/persona.php";
// require_once __DIR__ . "/../model/empresa.php";
// spl_autoload_register(function (string $class){
//     $path = str_replace("\\", "/", "$class"). '.php';
//     $path = 'src/'. $path;
//     require $path;
// });


use Model\Banco;
use Model\Persona;
use Model\Empresa;

$banco = new Banco("Banco Solnaciente");

$banco->addCliente(new Persona("10101010", "Andres Ramirez", 68));
$banco->addCliente(new Persona("20202020", "Valentina Castro", 17));
$banco->addCliente(new Persona("30303030", "Miguel Herrera", 12));
$banco->addCliente(new Persona("40404040", "Paula Torres", 35));
$banco->addCliente(new Persona("50505050", "Camilo Rojas", 28));
$banco->addCliente(new Empresa("900100100", "Inversiones Alpha S.A.S.", "Ricardo Moreno"));
$banco->addCliente(new Empresa("900200200", "Distribuciones Beta Ltda.", "Diana Vargas"));

$resultado = "<h1>Banco Solnaciente - Listado de Clientes</h1>";

$resultado .= "<h2>1. Todos los nombres de los clientes</h2><ul>";
foreach ($banco->getClientes() as $cliente) {
    $resultado .= "<li>" . $cliente->getNombre() . "</li>";
}
$resultado .= "</ul>";

$resultado .= "<h2>2. Nombres y cedulas de las personas</h2><ul>";
foreach ($banco->getClientes() as $cliente) {
    if ($cliente instanceof Persona) {
        $resultado .= "<li>" . $cliente->getNombre() . " - Cedula: "
            . $cliente->getIdentificacion() . "</li>";
    }
}
$resultado .= "</ul>";

$resultado .= "<h2>3. Nombre y representante de cada empresa</h2><ul>";
foreach ($banco->getClientes() as $cliente) {
    if ($cliente instanceof Empresa) {
        $resultado .= "<li>" . $cliente->getNombre() . " - Representante: "
            . $cliente->getRepresentante() . "</li>";
    }
}
$resultado .= "</ul>";

$resultado .= "<h2>4. Clientes menores de edad</h2><ul>";
foreach ($banco->getClientes() as $cliente) {
    if ($cliente instanceof Persona && $cliente->getEdad() < 18) {
        $resultado .= "<li>" . $cliente->getNombre() . "</li>";
    }
}
$resultado .= "</ul>";

$masJoven = null;
$masViejo = null;
foreach ($banco->getClientes() as $cliente) {
    if ($cliente instanceof Persona) {
        if ($masJoven === null || $cliente->getEdad() < $masJoven->getEdad()) {
            $masJoven = $cliente;
        }
        if ($masViejo === null || $cliente->getEdad() > $masViejo->getEdad()) {
            $masViejo = $cliente;
        }
    }
}

$resultado .= "<h2>5. Cliente mas joven</h2>";
$resultado .= "<p>Nombre: " . $masJoven->getNombre() . " - Edad: "
    . $masJoven->getEdad() . " anos</p>";
$resultado .= "<h2>6. Cliente mas viejo</h2>";
$resultado .= "<p>Nombre: " . $masViejo->getNombre() . " - Edad: "
    . $masViejo->getEdad() . " anos</p>";

include __DIR__ . "/../../view/vista.php";
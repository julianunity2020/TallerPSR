<?php

// require_once "../model/Estudiante.php";
// require_once "../model/Docente.php";
// require_once "../model/Administrativo.php";

// spl_autoload_register(function (string $class){
//     $path = str_replace("\\", "/", "$class"). '.php';
//     $path = 'src/'. $path;
//     require $path;
// });

use Model\Estudiante;
use Model\Docente;
use Model\Administrativo;
use Model\Persona;

$estudiantes=[];
$docentes=[];
$administrativos=[];

/* ESTUDIANTES */

$e1=new Estudiante(
    "Juan Perez",
    "123456",
    "juan@gmail.com",
    "PHP"
);

$e1->agregarNota(4.0);
$e1->agregarNota(3.5);
$e1->agregarNota(5.0);

$e2=new Estudiante(
    "Ana Torres",
    "654321",
    "ana@gmail.com",
    "Java"
);

$e2->agregarNota(4.5);
$e2->agregarNota(4.2);
$e2->agregarNota(4.8);

$estudiantes[]=$e1;
$estudiantes[]=$e2;

/* DOCENTES */

$docentes[]=new Docente(
    "Carlos Ruiz",
    "111111",
    "carlos@gmail.com",
    "PHP"
);

$docentes[]=new Docente(
    "Maria Lopez",
    "222222",
    "maria@gmail.com",
    "Java"
);

/* ADMINISTRATIVOS */

$administrativos[]=new Administrativo(
    "Laura Gomez",
    "333333",
    "laura@gmail.com",
    "Coordinadora"
);

$resultado="<h1>Plataforma Académica</h1>";

$resultado.="<h2>Estudiantes</h2>";

foreach($estudiantes as $e){
    $resultado.=$e->mostrarInformacion()."<br>";
}

$resultado.="<h2>Docentes</h2>";

foreach($docentes as $d){
    $resultado.=$d->mostrarInformacion()."<br>";
}

$resultado.="<h2>Administrativos</h2>";

foreach($administrativos as $a){
    $resultado.=$a->mostrarInformacion()."<br>";
}

$resultado.="<h2>Total Personas</h2>";
$resultado.=Persona::getTotalPersonas();

include __DIR__ . '/../../View/vista.php';

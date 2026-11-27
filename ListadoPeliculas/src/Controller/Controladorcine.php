<?php

// require_once "../model/pelicula.php";

// spl_autoload_register(function (string $class){
//     $path = str_replace("\\", "/", "$class"). '.php';
//     $path = 'src/'. $path;
//     require $path;
// });

use Model\pelicula;

$peliculas = [];

$peliculas[] = new Pelicula(
    "Interestelar",
    "Ciencia Ficcion",
    169,
    "+13",
    5
);

$peliculas[] = new Pelicula(
    "Avatar",
    "Accion",
    162,
    "+13",
    4
);

$peliculas[] = new Pelicula(
    "Frozen",
    "Animacion",
    102,
    "Todo Publico",
    3
);

$suma = 0;

$resultado = "<h1>CinePlus</h1>";

$resultado .= "<h2>Películas Registradas</h2>";

foreach($peliculas as $p){

    $resultado .= "<hr>";

    $resultado .= "Título: ".$p->getTitulo()."<br>";
    $resultado .= "Género: ".$p->getGenero()."<br>";
    $resultado .= "Duración: ".$p->getDuracion()." min<br>";
    $resultado .= "Clasificación: ".$p->getClasificacion()."<br>";
    $resultado .= "Calificación: ".$p->getCalificacion()."<br>";

    $suma += $p->getCalificacion();
}

$resultado .= "<h2>Películas Recomendadas</h2>";

foreach($peliculas as $p){

    if($p->esRecomendada()){
        $resultado .= $p->getTitulo()."<br>";
    }
}

$promedio = $suma / count($peliculas);

$resultado .= "<h2>Promedio de Calificaciones</h2>";
$resultado .= $promedio."<br>";

$resultado .= "<h2>Total Películas</h2>";
$resultado .= Pelicula::getTotalPeliculas();

include __DIR__ . "/../../View/resultado.php";
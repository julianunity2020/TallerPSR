<?php

function formularioBus(){

echo "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Bus</title>
</head>
<body>
    <form action='index.php' method='post'>
        Placa: 
        <input type='text' name='placa'> <br> <br>

        Capacidad pasajeros:
        <input type='number' name='capacidad'> <br> <br>

        Precio pasaje:
        <input type='number' name='precio'> <br> <br>

        Subir pasajeros:
        <input type='number' name='subir'> <br> <br>

        Bajar pasajeros:
        <input type='number' name='bajar'> <br> <br>

        <input type='submit' value='Crear bus'> <br> <br>
    </form>
</body>
</html>";
}
?>
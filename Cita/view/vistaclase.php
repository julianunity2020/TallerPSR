<?php

function formulario (){
    
echo    "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, 
            initial-scale=1.0'>
            <title>Cita</title>
        </head>
        <body>
            <form action='index.php' method='post'>
                Número de cita:
                <input type='number' name='numero'> <br> <br>

                Tipo de cita: 
                <input type='number' name='tipo'> <br> <br>

                Tarifa:
                <input type='number' name='tarifa'> <br> <br>

                <input type='submit' value='enviar'> <br> <br>

            </form>
        </body>
    </html>";
}

?>
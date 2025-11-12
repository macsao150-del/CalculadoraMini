<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Mini</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php
    $a = 20;
    $b = 7;
    $aNuevo = 20;
    
    $suma = $a + $b;
    $resta = $a - $b;
    $multiplicacion = $a * $b;
    $division = $a / $b;
    $modulo = $a % $b;
    $asignacion = $aNuevo += 16;       
    ?>

<div class="tarjeta">
    <h1>Calculadora Mini</h1>

    
        <ul>
            <li><?php echo "<strong>Primer número:</strong> " . $a; ?></li>
            <li><?php echo "<strong>Segundo número:</strong> " . $b; ?></li>
            <li><?php echo "<strong>Ejemplo re-asignación del primer número:</strong> " . $aNuevo; ?></li>
        </ul>
        <ul>
            <li><?php echo "<strong>Suma:</strong> " . $a . " + " . $b . " = " . $suma; ?></li>
            <li><?php echo "<strong>Resta:</strong> " . $a . " - " . $b . " = " . $resta; ?></li>
            <li><?php echo "<strong>Multiplicación:</strong> " . $a . " * " . $b . " = " . $multiplicacion; ?></li>
            <li><?php echo "<strong>División:</strong> " . $a . " / " . $b . " = " . $division; ?></li>
            <li><?php echo "<strong>Modulo:</strong> " . $a . " % " . $b . " = " . $modulo; ?></li>
            <li><?php echo "<strong>Asignación:</strong> " . $a . " += " . 16 . " = " . $asignacion; ?></li>
        </ul>
</div>
</div>

</body>
</html>

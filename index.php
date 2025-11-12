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
    $op = $_POST["operacion"];
    $resultado = "";

    switch ($op) {
        case "suma":
            $resultado = $a + $b;
            $operador = "+";
            break;
        case "resta":
            $resultado = $a - $b;
            $operador = "-";
            break;
        case "multiplicacion":
            $resultado = $a * $b;
            $operador = "×";
            break;
        case "division":
            $resultado = $a / $b;
            $operador = "÷";
            break;
        case "modulo":
            $resultado = $a % $b;
            $operador = "%";
            break;
        case "asignacion":
            $resultado = $a += 16; 
            $operador = "+";
            $resultado = "";
            $b = "";
            break;
    }        
    ?>

<div class="tarjeta">
    <h1>Calculadora Mini</h1>

    <form method="post">
        <ul>
            <li><?php echo "<strong>Primer número:</strong> " . $a; ?></li>
            <li><?php echo "<strong>Segundo número:</strong> " . $b; ?></li>
        </ul>

        <label><input type="radio" name="operacion" value="suma" required> Suma (+)</label>
        <label><input type="radio" name="operacion" value="resta"> Resta (-)</label>
        <label><input type="radio" name="operacion" value="multiplicacion"> Multiplicación (×)</label>
        <label><input type="radio" name="operacion" value="division"> División (÷)</label>
        <label><input type="radio" name="operacion" value="modulo"> Módulo (%)</label>
        <label><input type="radio" name="operacion" value="asignacion">Re-asignación (primer número += 16)</label>

        <input type="submit" value="Calcular">
        
    </form>
    <div class='resultado'>
    <strong>Resultado:</strong> 
    <?php echo $a . " " . $operador . " " . $b . " = <strong>" . $resultado . "</strong>"; ?>
</div>
</div>

</body>
</html>

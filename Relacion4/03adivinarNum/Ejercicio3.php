<?php
// 1. Recuperar el número secreto, o "pensar" uno nuevo si no existe
if (isset($_GET["secreto"])) {
    $secreto = (int) $_GET["secreto"];
} else {
    $secreto = rand(1, 100);
}

$mensaje = "";

if (isset($_GET["num"])) {
    $num = (int) $_GET["num"];

    if ($num > $secreto) {
        $mensaje = "Te has pasado. Prueba otra vez.";
    } elseif ($num < $secreto) {
        $mensaje = "Te has quedado corto. Prueba otra vez.";
    } else {
        $mensaje = "¡Enhorabuena! Has acertado, era el $secreto. He pensado otro número.";
        $secreto = rand(1, 100); // nueva partida
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="get">
        <label for="num">Número del 1 al 100</label>
        <input type="number" step="1" name="num"><br>
        <input type="hidden" name="secreto" value="<?php echo $secreto ?>"/><br>

        <button type="submit">Enviar</button>
    </form>
    
    <?php if($mensaje !== "") echo "<p>$mensaje</p>";?>

</body>

</html>
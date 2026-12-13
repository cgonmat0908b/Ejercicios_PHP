<?php 
    session_start();
    
    if (!isset($_SESSION["aleatorio"])){
        $_SESSION["aleatorio"] = rand(1,100);
    }

    if($_SERVER["REQUEST_METHOD"] == "GET"){
        if(isset($_GET["num"])){
            $num = $_GET["num"];
            $mensaje = "";

            if($num > $_SESSION["aleatorio"]){
                $mensaje = "El número introducido es mayor al generado";
            }else if($num < $_SESSION["aleatorio"]){
                $mensaje = "El número introducido es menor al generado";
            }else{
                $mensaje = "Número acertado, generando nuevo número";
                $_SESSION["aleatorio"] = rand(1,100);
            }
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

        <button type="submit">Enviar</button>
    </form>

    <?php echo $mensaje; ?>

    <p> La mejor opción es a través de una variable de sesión, ya que con el campo hidden, el número también esta en el navegador del cliente
        y lo puede modificar
    </p>
    
</body>

</html>
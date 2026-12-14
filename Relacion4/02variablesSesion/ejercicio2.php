<?php session_start();

    if(!isset($_SESSION["a"]) && !isset($_SESSION["b"])){
            $_SESSION["a"] = 0;
            $_SESSION["b"] = 0;
    }
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $opcion = $_POST["op"];
        
        switch($opcion){
            case 1:
                $_SESSION["a"] += 1;
                break;
            case 2:
                $_SESSION["a"] -= 1;
                break;
            case 3:
                $_SESSION["b"] += 1;
                break;
            case 4:
                $_SESSION["b"] -= 1;
                break;
            case 5:
                $_SESSION["a"] = 0;
                break;
            case 6:
                $_SESSION["b"] = 0;
                break;
            case 7:
                session_destroy();
                $_SESSION["a"] = 0;
                $_SESSION["b"] = 0;
                header("Refresh: 0");
                exit;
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

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <select name="op" id="op">
            <option value="1">Aumentar a</option>
            <option value="2">Disminuir a</option>
            <option value="3">Aumentar b</option>
            <option value="4">Disminuir b</option>
            <option value="5">Resetear a</option>
            <option value="6">Resetear b</option>
            <option value="7">Destruir sesion</option>
        </select>

        <button type="submit">Enviar opcion</button>

    </form>

    <?php  
    
        echo "<p>Valor actual de a: " .  $_SESSION["a"] . "</p>" . "<p>Valor actual de b: " . $_SESSION["b"] . "</p>"; 
    
    ?>
    
</body>

</html>
    <?php  
    
        // Inicio de sesion
        session_start();

        // Validación del método y datos enviados con valores
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["id"]) && isset($_POST["pass"])){
                $id = $_POST["id"];
                $pass = $_POST["pass"];

                if(comprobarCredenciales($id,$pass)){
                    setcookie("id_usuario",$id, time() + 30, "/");
                    $_SESSION["id_usuario"] = $_POST["id"];
                }else{
                    echo "Error, datos invalidos.";
                    exit;
                }
            }
        }

        if(!isset($_SESSION["id_usuario"])){
            header("Location: login.php");
            exit;
        }

        header("Refresh: 5");

        $cuki = $_COOKIE["id_usuario"] ?? "cookie no disponible";

        function comprobarCredenciales($id,$pass){
                    $idCorrecto = "ABCD";
                    $passCorrecta = "ABCD";

                    $login = true;

                    if($id !== $idCorrecto || $pass !== $passCorrecta){
                        $login = false;
                    }

                    return $login;
                }

    ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proceso</title>
</head>

<body>
    
    <?php  
    
        echo "Nombre por cookie:" .  htmlspecialchars($cuki) . "<br>";
        echo "Nombre por sesion:" .  htmlspecialchars($_SESSION["id_usuario"]) . "<br>";
    
    ?>

</body>

</html>
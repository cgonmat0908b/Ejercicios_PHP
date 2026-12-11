<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>

    <form action="<?php echo htmlspecialchars("proceso.php") ?>" id="login" method="post">
        <label for="id">Id usuario:</label>
        <input type="text" id="id" name="id" ><br>
        <div id="idHelp" style="visibility: hidden;">El usuario no puede estar vacio</div>

        <label for="pass">Contraseña:</label>
        <input type="password" id="pass" name="pass" ><br>
        <div id="passHelp" style="visibility: hidden;">La contraseña no puede estar vacia.</div>
        
        <button type="submit">Enviar</button>
    </form>

    <?php  
        if(isset($_SESSION['errorLogin'])){
            echo "<p class='text-danger'>Usuario o contraseña desconocidos</p>";
            unset($_SESSION['errorLogin']);
        }
    ?>
    
    <script src="./validacion.js"></script>

</body>

</html>
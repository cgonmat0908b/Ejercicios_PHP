<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>

    <form action="./proceso.php" method="post">
        <label for="id">Id usuario:</label>
        <input type="text" id="id" name="id" required><br>

        <label for="pass">Contraseña:</label>
        <input type="password" id="pass" name="pass" required><br>
        
        <button type="submit">Enviar</button>
    </form>
    
    <script src="./validacion.js"></script>

</body>

</html>
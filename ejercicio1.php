<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_GET['name'])) {
       $name = htmlspecialchars ($_GET['name']);
       $surname = htmlspecialchars ($_GET['surname']);
       echo "Nombre: " . $name ." "."<br>". "Apellido: " . $surname;
    }


    ?>

    <h3>Datos Personales</h3>
    <form method="get">
        Nombre: <input type="text" name="name">
        <br>
        Apellido: <input type="text" name="surname">
        <br>
        <input type="submit" value="Enviar">
        </form>
</body>
</html>


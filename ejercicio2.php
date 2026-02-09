<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
   
    if (isset($_GET['num1'])) {
        
        $numbers1 = htmlspecialchars($_GET['num1']);
        $numbers2 = htmlspecialchars($_GET['num2']);
        
        if ($numbers1 > $numbers2) {
            echo "<h3>$numbers1 es mayor que $numbers2<h3>";
            
        } else if($numbers1<$numbers2){
            echo "<h3>$numbers1 es menor que $numbers2<h3>";
        
        }else{
            echo"<h3>$numbers1 es igual que $numbers2<h3>";
        }
    }
    

    ?>
    <h3>Introduce Números</h3>
    <form method="get">
        Número1: <input type="text" name="num1">
        <br>
        Número2: <input type="text" name="num2">
        <br>
        <input type="submit" value="Enviar">
        
    </form>
</body>

</html>
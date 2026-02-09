<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_GET['num1']) && isset($_GET['num2'])) {

        $num1 = (int) $_GET['num1'];
        $num2 = (int) $_GET['num2'];

        if ($num1 > 20 || $num2 > 20 || $num1 < 0 || $num2 < 0) {
            echo "<p style='color:red;'>Los números deben estar entre 0 y 20.</p>";
        } else {
         
            echo "<h3>Lista de menor a mayor:</h3>";
            echo "<ul style='color:red;'>";
            for ($i = min($num1, $num2); $i <= max($num1, $num2); $i++) {
                echo "<li>$i</li>";
            }
            echo "</ul>";

            
            echo "<h3>Lista de mayor a menor:</h3>";
            echo "<ul style='color:blue;'>";
            for ($i = max($num1, $num2); $i >= min($num1, $num2); $i--) {
                echo "<li>$i</li>";
            }
            echo "</ul>";
        }
    }
    ?>


    <h3>Introduce Números Entre 0 y 20</h3>
    <form method="get">
        Número 1: <input type="text" name="num1">
        <br>
        Número 2: <input type="text" name="num2">
        <br>
        <input type="submit" value="Enviar">
        
    </form>



</body>
</html>
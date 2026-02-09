<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Pares/Impares</title>
</head>
<body>

<?php
if (isset($_GET['name']) && $_GET['name'] !== "") {
    $name = htmlspecialchars($_GET['name']);
    echo "<h2>Welcome $name!</h2>";
}

if (isset($_GET['num1']) && isset($_GET['num2']) && $_GET['num1'] !== "" && $_GET['num2'] !== "") {

    $raw1 = trim($_GET['num1']);
    $raw2 = trim($_GET['num2']);

    if (is_numeric($raw1) && is_numeric($raw2)) {

        $num1 = (int) $raw1;
        $num2 = (int) $raw2;

        if ($num1 >= 0 && $num1 <= 15 && $num2 >= 0 && $num2 <= 15) {

            $num1Text = ($num1 % 2 == 0) ? "even" : "odd";
            $num2Text = ($num2 % 2 == 0) ? "even" : "odd";

            echo "<p>$num1 is $num1Text and $num2 is $num2Text.</p>";

            $start = min($num1, $num2);
            $end = max($num1, $num2);

            for ($i = $start; $i <= $end; $i++) {
                if ($i % 2 == 0) {
                    echo "<div style='color:#3aa63f'>$i</div>";
                } else {
                    echo "<div style='color:#e68a00'>$i</div>";
                }
            }

        }
    } 
}
?>

<form method="get">
    Nombre: <input type="text" name="name" value="<?php echo isset($_GET['name'])? htmlspecialchars($_GET['name']):''; ?>">
    <br>
    Número1: <input type="text" name="num1" value="<?php echo isset($_GET['num1'])? htmlspecialchars($_GET['num1']):''; ?>">
    <br>
    Número2: <input type="text" name="num2" value="<?php echo isset($_GET['num2'])? htmlspecialchars($_GET['num2']):''; ?>">
    <br>
    <input type="submit" value="Enviar">
</form>

</body>
</html>
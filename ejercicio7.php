<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<?php

$l1 = "";
$l2 = "";
$o1 = "";
$o2 = "";
$rondas = 0;

$tabla = "";
$resumen = "";
$imagenes = "";

if(
    isset($_GET['luchador1']) &&
    isset($_GET['objeto1']) &&
    isset($_GET['luchador2']) &&
    isset($_GET['objeto2']) &&
    isset($_GET['rondas'])
){

    $l1 = $_GET['luchador1'];
    $o1 = $_GET['objeto1'];

    $l2 = $_GET['luchador2'];
    $o2 = $_GET['objeto2'];

    $rondas = (int) $_GET['rondas'];
    if ($rondas < 1) $rondas = 1;
    if ($rondas > 10) $rondas = 10;

    $wins1 = 0;
    $wins2 = 0;
    $ties = 0;

    $tabla = "
    <h2 style='text-align:center;'>Resultados por ronda</h2>
    <table border='1' cellpadding='4' cellspacing='0' style='margin:auto;'>
        <tr>
            <th>Ronda</th>
            <th>$l1</th>
            <th>$l2</th>
            <th>Resultado</th>
        </tr>
    ";

    for ($i = 1; $i <= $rondas; $i++) {

        if ($o1 == "Sartén") $v1 = mt_rand(1,8);
        if ($o1 == "Dorayaki") $v1 = mt_rand(1,4) + mt_rand(1,4);
        if ($o1 == "Palo") $v1 = mt_rand(1,6);

        if ($o2 == "Sartén") $v2 = mt_rand(1,8);
        if ($o2 == "Dorayaki") $v2 = mt_rand(1,4) + mt_rand(1,4);
        if ($o2 == "Palo") $v2 = mt_rand(1,6);

        if ($v1 > $v2){
            $wins1++;
            $resultado = "Ganador: $l1";
        } elseif ($v2 > $v1){
            $wins2++;
            $resultado = "Ganador: $l2";
        } else {
            $ties++;
            $resultado = "Empate";
        }

        
        $tabla .= "
        <tr>
            <td>$i</td>
            <td>$v1</td>
            <td>$v2</td>
            <td>$resultado</td>
        </tr>
        ";
    }

    
    $tabla .= "</table>";

    if ($wins1 > $wins2){
        $winnerFinal = $l1;
        $loserFinal = $l2;
    } elseif ($wins2 > $wins1){
        $winnerFinal = $l2;
        $loserFinal = $l1;
    } else {
        $winnerFinal = "Empate";
        $loserFinal = "";
    }

    if ($winnerFinal == "Doraemon") $imgWinner="doraemon.jpg";
    if ($winnerFinal == "Nobita")   $imgWinner="Nobita.png";
    if ($winnerFinal == "Shizuka")  $imgWinner="Shizuka.jpg";

    if ($loserFinal == "Doraemon") $imgLoser="doraemon.jpg";
    if ($loserFinal == "Nobita")   $imgLoser="Nobita.png";
    if ($loserFinal == "Shizuka")  $imgLoser="Shizuka.jpg";

    if ($winnerFinal == "Empate"){

        $resumen = "<h2 style='text-align:center;'>Empate final</h2>";

      
        $imagenes = "
        <table style='margin:auto;'>
        <tr><td style='text-align:center;'>VS</td></tr>
        </table>
        ";

    } else {

        $resumen  = "<h2 style='text-align:center;'>Ha ganado $winnerFinal</h2>";

        
        $imagenes = "
        <table style='margin:auto;'>
        <tr>
            <td style='text-align:left;'>
                <img src='$imgWinner' width='120'><br>
                Ganador: <strong>$winnerFinal</strong>
            </td>
            <td style='text-align:center; padding:0 20px;'>VS</td>
            <td style='text-align:center;'>
                <img src='$imgLoser' width='120'><br>
                Perdedor: <strong>$loserFinal</strong>
            </td>
        </tr>
        </table>
        ";
    }
}

?>

<form method="get">
<table style="margin:0 auto;">
<tr>
    <td style="padding:10px;">
        <h3>Jugador 1</h3>
        Luchador:<br>
        <select name="luchador1">
            <option>Doraemon</option>
            <option>Nobita</option>
            <option>Shizuka</option>
        </select>

        <br><br>

        Objeto:<br>
        <select name="objeto1">
            <option>Sartén</option>
            <option>Dorayaki</option>
            <option>Palo</option>
        </select>
    </td>

    <td style="padding:10px;">
        <h3>Jugador 2</h3>
        Luchador:<br>
        <select name="luchador2">
            <option>Doraemon</option>
            <option>Nobita</option>
            <option>Shizuka</option>
        </select>

        <br><br>

        Objeto:<br>
        <select name="objeto2">
            <option>Sartén</option>
            <option>Dorayaki</option>
            <option>Palo</option>
        </select>
    </td>
</tr>
</table>

<p style="text-align:center;">
Rondas (1-10): <br>
<input type="number" name="rondas" min="1" max="10" value="5">
</p>

<p style="text-align:center;">
<input type="submit" value="¡Luchar!">
</p>
</form>


<?= $tabla ?>
<?= $resumen ?>
<?= $imagenes ?>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$pesoMax = "";
$erroresHtml = "";
$mensajeOk = "";

if (isset($_POST["enviar"])) {

    $extElegida = strtolower($_POST["tipo"]);
    $pesoMax = intval($_POST["limite"]) * 1024;

    $errores = array();

    if (!isset($_FILES["archivo"]) || !is_uploaded_file($_FILES["archivo"]["tmp_name"])) {
        $errores[] = "No se ha seleccionado ningún archivo.";
    } else {

        $nombre = $_FILES["archivo"]["name"];
        $peso = $_FILES["archivo"]["size"];
        $tmp = $_FILES["archivo"]["tmp_name"];

        $extReal = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

        if ($extReal != $extElegida) {
            $errores[] = "La extensión no coincide.";
        }

        if ($peso > $pesoMax) {
            $errores[] = "El archivo supera el tamaño máximo permitido.";
        }
    }

    if (count($errores) === 0) {

        $carpeta = "upload/";
        if (!file_exists($carpeta)) {
            mkdir($carpeta);
        }

        $destino = $carpeta . basename($nombre);

        if (move_uploaded_file($tmp, $destino)) {
            $mensajeOk = "<p style='color:green;'>Archivo subido correctamente.</p>";
        } else {
            $errores[] = "No se pudo guardar el archivo.";
        }
    }

    if (count($errores) > 0) {
        $erroresHtml = "<ul style='color:red;'>";
        foreach ($errores as $e) {
            $erroresHtml .= "<li>$e</li>";
        }
        $erroresHtml .= "</ul>";
    }
}

?>

<form method="post" enctype="multipart/form-data">

Archivo:<br>
<input type="file" name="archivo"><br><br>

Tipo esperado:<br>
<select name="tipo">
    <option value="jpg">jpg</option>
    <option value="png">png</option>
    <option value="pdf">pdf</option>
</select><br><br>

Tamaño máximo (KB):<br>
<input type="number" name="limite"><br><br>

<input type="submit" name="enviar" value="Subir">

</form>

<?php
if ($erroresHtml != "") echo $erroresHtml;
if ($mensajeOk != "") echo $mensajeOk;
?>

</body>
</html>
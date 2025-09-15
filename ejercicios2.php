<?php
function extractGetParameterOrDefault($param, $defaultValue = "")
{
    return isset($_POST[$param]) && $_POST[$param] != $defaultValue ? $_POST[$param] : $defaultValue;
}
$post = json_encode($_POST);
$nombre = extractGetParameterOrDefault("nombre", " - sin nombre -");
$apellido = extractGetParameterOrDefault("apellido", " - sin apellido -");
$hora = extractGetParameterOrDefault("hora", " - sin hora -");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<?php
require_once "Saludar.php";


$saludo = new Saludar($nombre, $apellido);
echo $saludo->saludoFormal($hora);
?>

</body>
</html>



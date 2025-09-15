<?php include 'header.php'; ?>

<h1>EJERCICIO 2</h1>
<div>
    <h2>Binomio Cuadrado Perfecto</h2>
    <p>El segundo ejercicio nos ayuda a realizar el binomio cuadrado perfecto de dos numeros</p>
</div>
<form action="ejercicio2.php" method="post">
    <label for="valorUno">Valor Uno:</label>
    <input type="number" name="valorUno" id="valorUno" placeholder="valorUno">
    <label for="valorDos">Valor Dos:</label>
    <input type="number" name="valorDos" id="valorDos" placeholder="valorDos">
    <input type="submit" value="Enviar">
</form>
<?php
function binomioCuadradoPerfecto_a($valorA, $valorB)
{
    $resultado = pow($valorA + $valorB, 2);
    return $resultado;
};
if (isset($_POST["valorUno"]) && isset($_POST["valorDos"])){
    $valorUno = $_POST["valorUno"];
    $valorDos = $_POST["valorDos"];
    echo "<h3>" . "El resultado es: " . binomioCuadradoPerfecto_a($valorUno, $valorDos);
}

?>

<?php include 'footer.php'; ?>
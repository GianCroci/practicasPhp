<?php include 'header.php'; ?>
<main>
    <div>
        <h2>Enunciado</h2>
        <iframe src="enunciado.pdf"  height="500px" width="100%"></iframe>
    </div>
</main>

<?php include 'footer.php'; ?>








<?php /* 1ER EJERCICIO
A)
    function semaforo_a($color)
    {
        $estado = "";
        if ($color == "rojo") {
            $estado = "Prohibido avanzar";
        }
        elseif ($color == "amarillo"){
            $estado = "Precaución";
        }
        elseif ($color == "verde"){
            $estado = "Permitido avanzar";
        }
        else {
            $estado = "Estado desconocido";
        }
        return $estado;
    }
    $color = "verde";
    echo semaforo_a($color);

B)

    function semaforo_b($color){
        $estado = $color=="verde" ? "avanzar" : (
                  $color=="amarillo" ? "precacucion" : (
                  $color=="rojo" ? "Detenerse" : "Estado desconocido"
                  ));
        return $estado;
    }

    $color = "amarillo";
    echo semaforo_b($color)

C)
    function semaforo_c($color){
        $estado = "";
        switch($color){
            case "verde": $estado = "Avanzar";
            break;
            case "amarillo": $estado = "Precaucion";
            break;
            case "rojo": $estado = "Detenerse";
            break;
            default: $estado = "Desconocido";
        }
        return $estado;
    }

    $color = "azuo";
    echo semaforo_c($color);

2DO EJERCICIO - BINOMIO CUADRADO PERFECTO

A)


    function binomioCuadradoPerfecto_a($valorA, $valorB)
    {
        $resultado = pow($valorA + $valorB, 2);
        return $resultado;
    };
    $valorA = 8;
    $valorB = 6;
    echo binomioCuadradoPerfecto_a($valorA, $valorB);

B)

    function binomioCuadradoPerfecto_b($valorA, $valorB){
        $resultado = pow($valorA, 2) + 2 * $valorA * $valorB + pow($valorB, 2);
        return $resultado;
    }
    $valorA = 8;
    $valorB = 6;
    echo binomioCuadradoPerfecto_b($valorA, $valorB);

3ER EJERCICIO - CONCATENAR TEXTOS

    function concatenacionDeTextos($textoA, $textoB){
        $resultado = "<h1>" . $textoA . $textoB . "!" . "</h1>";
        return $resultado;
    };

    $textoA = "Bienvenido a las practicas ";
    $textoB = "Gian";

    echo concatenacionDeTextos($textoA, $textoB);

4TO EJERCICIO - INCREMENTAR - PASAJE DE PARAMETROS POR REFERENCIA
    function incrementar(&$valor)
    {
        ++$valor;
    };

    $valor = 10;
    incrementar($valor);
    echo $valor;

5TO EJERCICIO - SUMATORIA

    $numeros = [1,2,3,4,5,6,7,8,9,10];

    function sumatoria_a($numeros)
    {
        $resultado = 0;
        for ($i = 0; $i < count($numeros); $i++) {
            $resultado += $numeros[$i];
        }
        return $resultado;
    };
    //echo sumatoria_a($numeros);

    function sumatoria_b($numeros)
    {
        $resultado = 0;
        foreach ($numeros as $numero) {
            $resultado += $numero;
        }
        return $resultado;
    };
    //echo sumatoria_b($numeros);

    function sumatoria_c($numeros)
    {
        $resultado = 0;
        $i = 0;
        while ($i < count($numeros)){
            $resultado += $numeros[$i];
            $i++;
    }
        return $resultado;
    };
    echo sumatoria_c($numeros);

6TO EJERCICIO - CONCATENACION Y CLASES
require_once "Saludar.php";


$saludo = new Saludar("Gian", "Croci");
echo $saludo->saludoFormal(5);




<form action="ejercicios2.php" method="post">
    <label>Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>
    <label>Apellido:</label>
    <input type="text" name="apellido" id="apellido" required>
    <label>Que hora es?</label>
    <input type="text" name="hora" id="hora" required>
    <input type="submit" value="Enviar">
</form>

7MO EJERCICIO - MEZCLAR PHP, HTML Y CSS

?>
<h1>GIAN CROCI</h1>

<div>
    <div>
        <h2>Ejercicio 1</h2>
        <p>El primer ejercicio nos dice que accion debes realizar
            a partir del color del semaforo indicado</p>
    </div>
    <?php
    function semaforo_a($color)
    {
        $estado = "";
        if ($color == "rojo") {
            $estado = "Prohibido avanzar";
        }
        elseif ($color == "amarillo"){
            $estado = "Precaución";
        }
        elseif ($color == "verde"){
            $estado = "Permitido avanzar";
        }
        else {
            $estado = "Estado desconocido";
        }
        return $estado;
    }
    ?>
    <form action="index.php" method="post">
        <label for="color">Color:</label>
        <input type="text" name="color" id="color" placeholder="color">
        <input type="submit" value="Enviar">
    </form>
    <?php
    if (isset($_POST["color"])){
        $color = $_POST["color"];
        echo semaforo_a($color);
    }
    ?>

    <div>
        <h2>Ejercicio 2</h2>
        <p>El segundo ejercicio nos ayuda a realizar el binomio cuadrado perfecto de dos numeros</p>
    </div>
    <form action="index.php" method="post">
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

    */?>
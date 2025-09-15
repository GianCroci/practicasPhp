<?php include 'header.php'; ?>

<h1>EJERCICIO 1</h1>

<div>
    <div>
        <h2>Semaforo</h2>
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
    <form action="ejercicio1.php" method="post">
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

<?php include 'footer.php'; ?>
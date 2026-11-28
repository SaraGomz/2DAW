<?php 

$mensaje = "";

if (isset($_POST["enviar"])) {
    $size = $_POST["size"];
    $color = $_POST["color"];

    // 1) VALIDACIÓN (nuevo)
    if ($size == "" || $size < 1 || $size > 25 || $size % 2 == 0) {
        $mensaje = "El tamaño debe estar entre 1 y 25 y ser impar";
    } else {
        $size = (int)$size;               // 2) conversión (nuevo)
        $arrayTamano = [];
        $centro = ($size + 1) / 2;        // tu cálculo, tal cual

        for ($i=1; $i <= $size; $i++) { 
            for ($j=1; $j <= $size ; $j++) { 
                $arrayTamano[$i][$j] = $j;
            }
        }
    }
}

?>

<form action="" method="post">
    <input type="number" name="size" placeholder="Tamaño (1 a 25)"><br>
    Color:<input type="color" name="color">
    <button type="submit" name="enviar">Enviar</button>
</form>

<?= $mensaje ?>

<table>
<?php 
if (isset($arrayTamano) && isset($centro)) {
    
    foreach ($arrayTamano as $key => $fila) {
        ?>
        <tr>
        <?php
            foreach ($fila as $key2 => $value) {
                if ($key == $centro || $key2 == $centro) {                
                ?>
                    <td style="background-color: <?= $color ?>;"> </td>
                <?php
                } else {   // 3) el td vacío solo si NO es de la cruz (el cambio clave)
                ?>
                    <td> </td>
                <?php
                }
            } 
        ?> 
        </tr>
    <?php
    }
}
?>
</table>

<style>
    td{
        width: 30px;
        height: 40px;
    }
</style>
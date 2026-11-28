<?php 

$arrayLetras = ["a","b","a","c","a"];
$contar = [];

for ($i=0; $i < count($arrayLetras) ; $i++) { 
    $letra = $arrayLetras[$i];

    if (!isset($contar[$letra])) {
        $contar[$letra] = 1;
    }else{
        $contar[$letra] ++;
    }
}

print_r($contar);



echo "<h1>Ejer 2</h1>";

$dias = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo",
];

if (isset($_POST["diasemana"])) {
    $rand = rand(1,7);

    $diaSemana = $dias[$rand];

}

echo "<h1>Ejer 3</h1>";


function matriz(){
    $matriz = [][];
    for ($i=0; $i < 5 ; $i++) { 
        for ($j=0; $j < 5 ; $j++) { 
            
        }
    }
}


?>
<div>

    <h1>Ejer 2</h1>
    <form action="" method="post">
        <button type="submit" name="diasemana">Generar día de la semana</button>
        <p><?= isset($diaSemana) ? $diaSemana : " " ?></p>
    </form>
</div>
<div>
    <h1>Ejer 3</h1>
    
</div>
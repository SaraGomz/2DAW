<?php 
session_start();


if (isset($_POST["iniciar"])) {
    $entrenador1 = [];
    $entrenador2 = [];
    $_SESSION["partida"] = true;
    for ($i=0; $i < 10 ; $i++) { 
        $entrenador1[$i] = rand(1,99);
        $entrenador2[$i] = rand(1,99);
        
    }

    for ($i = 0; $i < count($entrenador1) - 1; $i++) {
        for ($j = 0; $j < count($entrenador1) - $i - 1; $j++) {
            if ($entrenador1[$j] > $entrenador1[$j + 1]) {
                $almacen = $entrenador1[$j];
                $entrenador1[$j] = $entrenador1[$j + 1];
                $entrenador1[$j + 1] = $almacen;
            }
            if ($entrenador2[$j] > $entrenador2[$j + 1]) {
                $almacen = $entrenador2[$j];
                $entrenador2[$j] = $entrenador2[$j + 1];
                $entrenador2[$j + 1] = $almacen;
            }
        }
    }

    $_SESSION["entrenador1"] = $entrenador1;
    $_SESSION["entrenador2"] = $entrenador2;

    
    print_r($entrenador1);
    print_r($entrenador2);

    
}
    
if (isset($_POST["combate"])) {
    $victoriasE1 = 0;
    $victoriasE2 = 0;
    $ronda = 0;
    if (isset($_SESSION["partida"])) {
        for ($i=count($_SESSION["entrenador1"]) -1; $i >= 0  ; $i--) { 
            $ronda += 1;
            echo "<h2>Ronda {$ronda}</h2>";
            echo "Entrenador 1 saca a: {$_SESSION['entrenador1'][$i]} <br>";
            echo "Entrenador 2 saca a: {$_SESSION['entrenador2'][$i]}";

            if ($_SESSION["entrenador1"][$i] > $_SESSION["entrenador2"][$i] ) {
                echo "<br>Gana el Entrenador 1";
                $victoriasE1 += 1;
                $_SESSION["entrenador1"][$i] = -1;
            }else{
                echo "<br>Gana el Entrenador 2";
                $victoriasE2 += 1;
                $_SESSION["entrenador2"][$i] = -1;
            }
        }
        if ($victoriasE1 > $victoriasE2) {
            echo "<br>Ganador del combate Entrenador 1";
            session_unset();
            session_destroy();
        }else{
            echo "<br>Ganador del combate Entrenador 2";
            session_unset();
            session_destroy();
        }
    }else{
        echo "dale a iniciar";
    }
}



?>

<form action="" method="post">
    <button type="submit" name="iniciar">Iniciar</button> 
    <button type="submit" name="combate">Comabte</button>
</form>

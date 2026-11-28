<?php 
session_start();

if (isset($_POST["correr"])) {
    $caballo = "&#9816";
    if (!isset($_SESSION["partida"])) {
        $_SESSION["partida"] = [];
        $_SESSION["posicion"] = 0;
        echo "<table><tr>";
        for ($i=0; $i <20 ; $i++) { 
            $_SESSION["partida"][$i] = "";
            $_SESSION["partida"][0] = $caballo;
            echo "<td>{$_SESSION['partida'][$i]}</td>";
        }
        echo "</tr></table>";
        
    }else{   
        $correr = rand(1,4);
        $_SESSION["posicion"] += $correr;
        if ($_SESSION["posicion"] >= 19) {
            $_SESSION["partida"][19] = $caballo;
            echo "<h2 style = 'color:green;'>Has ganado</h2>";
            session_unset();
            session_destroy();
        }else{ 
            echo "<h2>Has saltado: {$correr}</h2>";
            echo "<table><tr>";
            for ($i=0; $i < 20 ; $i++) { 
                if ($_SESSION["partida"][$i] == $caballo) {
                    $_SESSION["partida"][$i] = "";
                }
                $_SESSION["partida"][$_SESSION["posicion"]] = $caballo;
                echo "<td>{$_SESSION['partida'][$i]}</td>";
            }
            echo "</tr></table>";
        }
    }


}

if (isset($_POST["reset"])) {
    session_unset();
    session_destroy();
}

?>


<form action="" method="post">
    <button type="submit" name="correr">Correr</button>
    <button type="submit" name="reset">Reset</button>
</form>

<style>

    td{
        border: 1px solid black;
        width: 20px;
        height: 30px;
    }
</style>
<?php 
session_start();
$contenedor = "../EjerExam/eximg";

if (isset($_POST["jugar"])) {
    if (!isset($_SESSION["jugar"])) {
        $_SESSION["jugar"] = 0;
        $
    }
    if () {
        # code...
    }
}

?>

<form action="" method="post">
    <div id="contenedor">
        <div id="img">
            <img src="" alt="">
            <img src="" alt="">
            <img src="" alt="">
        </div>
        <div id="botones">
                <button type="submit" name="moneda">Meter Moneda</button>
                <div id="resultado">
                    <p></p>
                </div>
                <button type="submit" name="jugar"> Jugar</button>

        </div>
    </div>
</form>

<style>
    div{
        border: 1px solid black;
    }

    #contenedor{
        height: 40%;
        width: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #img{
        height: 90%;
        width: 80%;
    }

    #img img {
        width: 60px;   
        height: 60px; 
    }

    #resultado{
        height: 30%;
        width: 40%;
        display: flex;
        justify-content: center;
    }

    #botones{
        width: 20%;
        height: 90%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

</style>
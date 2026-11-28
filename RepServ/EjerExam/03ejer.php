<?php 
$arrayNombres = [];
    if (isset($_POST["enviar"])) {
        $CORREO= "@iesfuentesanluis.org";
        $arrayCorreos = [];
        if (isset($_FILES["fichero"])) {
            $ficheroLeer = fopen($_FILES["fichero"]["tmp_name"],"r");
            while(!feof($ficheroLeer)){
                $line = fgets($ficheroLeer);
                $lineLimpia = trim($line);
                if (!empty($lineLimpia)) {
                    array_push($arrayNombres,$lineLimpia);                    
                }
                
            }
            fclose($ficheroLeer);
        }
        
        foreach ($arrayNombres as $key => $value) {
            $separado = explode(" ",$value);
            if (count($separado) == 3) {
                $nombre = $separado[0];
                $letraNombre = substr($nombre,0,1);
                $apellido1 = $separado[1];
                $apellido2 = $separado[2];
                $correoSinMins = $letraNombre.".".$apellido1.$apellido2.$CORREO;
                $correoConMins = strtolower($correoSinMins);
                array_push($arrayCorreos,$correoConMins);

            }else if (count($separado) == 2) {
                $nombre = $separado[0];
                $letraNombre = substr($nombre,0,1);
                $apellido1 = $separado[1];
                $correoSinMins = $letraNombre.".".$apellido1.$CORREO;
                $correoConMins = strtolower($correoSinMins);
                array_push($arrayCorreos,$correoConMins);

            }elseif (count($separado) == 4) {
                $nombre1 = $separado[0];
                $letraNombre1 = substr($nombre1,0,1);
                $nombre2 = $separado[1];
                $letraNombre2 = substr($nombre2,0,1);
                $apellido1 =$separado[2] ;
                $apellido2 = $separado[3];
                $correoSinMins = $letraNombre1.$letraNombre2.".".$apellido1.$apellido2.$CORREO;
                $correoConMins = strtolower($correoSinMins);
                array_push($arrayCorreos,$correoConMins);

            }
            
        }

        if (!empty($arrayCorreos)) {
            $ficheroEscribir = fopen("emails.jul" , "a");
            foreach ($arrayCorreos as $key => $value) {
                fwrite($ficheroEscribir, $value."\n");
            }
            fclose($ficheroEscribir);
        }
            
    }

?>

<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="fichero">
    <button type="submit" name="enviar">enviar</button>
</form>
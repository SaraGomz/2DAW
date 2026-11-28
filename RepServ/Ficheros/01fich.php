<?php 

if (isset($_POST["enviar"])) {
    $dni = $_POST["dni"];
    $notas = $_POST["notas"];
    $curso = $_POST["curso"];
    
    $media = 0;
    $suma = 0;
    
    foreach ($notas as $key => $value) {
        // SOLUCIÓN: Convertimos explícitamente el valor a número (int o float)
        $suma += (int)$value; 
    }
    
    // Evitamos división por cero por si acaso
    if (count($notas) > 0) {
        $media = $suma / count($notas);
    }

    // Guardar en el CSV (con salto de línea \n)
    $fichero = fopen("01fich.csv","a");
    $texto = "{$dni}, {$media}, {$curso}\n";
    fwrite($fichero, $texto);
    fclose($fichero);

    // Comprobar si se ha subido un fichero correctamente mediante $_FILES
    if (isset($_FILES["fichero"]) && $_FILES["fichero"]["error"] == 0) {
        // $_FILES["fichero"]["tmp_name"] es la ruta temporal donde se ha guardado
        $ficherosubida = fopen($_FILES["fichero"]["tmp_name"], "r");
        
        while(!feof($ficherosubida)){
            $line = fgets($ficherosubida);
            echo htmlspecialchars($line) . "<br>";
        }
        fclose($ficherosubida);
    }
}

?>

<!-- IMPORTANTE: Se añadió enctype="multipart/form-data" para que funcionen los archivos -->
<form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="dni" placeholder="dni"><br>
    <section>
        <input type="number" name="notas[]" placeholder="nota">
        <input type="number" name="notas[]" placeholder="nota">
        <input type="number" name="notas[]" placeholder="nota">
        <input type="number" name="notas[]" placeholder="nota">
        <input type="number" name="notas[]" placeholder="nota">
    </section>
    <select name="curso">
        <option value="DAW">DAW</option>
        <option value="DAM">DAM</option>
        <option value="ASIR">ASIR</option>
    </select><br>
    <input type="file" name="fichero"><br>

    <button type="submit" name="enviar">Enviar</button>
</form>
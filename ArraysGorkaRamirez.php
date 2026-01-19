<!DOCTYPE html>
<html>

<body>

    <?php
    echo "<h1> EJERCICIO 1 </h1><br>";
    $Nombres = array("Nombre" => "Gorka", "Apellido" => "Ramirez", "Edad" => 18, "Ciudad" => "Barcelona");
    $cuenta = 1;
    foreach ($Nombres as $x) {
        echo "Dato" . "º " . $cuenta . ": " . $x . "<br>";
        $cuenta++;
    }

    echo "<h1> EJERCICIO 2 </h1><br>";
    foreach ($Nombres as $x => $y) {
        echo "$x: $y <br>";
    }

    echo "<h1> EJERCICIO 3  </h1><br>";
    $Nombres["Edad"] = 18;
    foreach ($Nombres as $x => $y) {
        echo "$x: $y <br>";
    }

    echo "<h1> EJERCICIO 4 </h1><br>";
    unset($Nombres["Ciudad"]);
    var_dump($Nombres);

    echo "<h1> EJERCICIO 5 </h1><br>";
    $str = "a,b,c,d,e,f";
    $lista = explode(",", $str);

    for ($i = 5; $i >= 0; $i--) {
        echo "Letter " . ($i + 1), "º: " . $lista[$i] . "<br>";
    }

    echo "<h1> EJERCICIO 6 </h1><br>";
    $Notas = array("Gorka" => 5, "Messi" => 10, "Lamine" => 8, "Keyne" => 4, "Ian" => 1, "Ignacio" => 7);
    arsort($Notas);
    foreach ($Notas as $x => $y) {
        echo "$x: $y <br>";
    }

    echo "<h1> EJERCICIO 7 </h1><br>";
    $f = 0;
    $suma = 0;
    foreach ($Notas as $x => $y) {
        $suma = $suma + $Notas[$x];
        $f++;
    }
    $media = $suma / ($f);
    $media = number_format(num: $media, decimals: 2);
    echo "La media de la clase es " . $media . "<br>";
    echo "Alumnos por encima de la media <br>";
    foreach ($Notas as $x => $y) {
        if ($y > $media) {
            echo $x . "<br>";
        }
    }

    echo "<h1> EJERCICIO 8 </h1><br>";
    $alta = 0;
    $estudiante;
    foreach ($Notas as $x => $y) {
        if ($alta < $y) {
            $alta = $y;
            $estudiante = $x;
        }
    }
    echo "La nota alta es $alta y el mejor alumno $estudiante <br>";

    ?>
</body>

</html>

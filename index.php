<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conexion.php';

$sql = "SELECT * FROM cancion ORDER BY numero ASC";
$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <!-- IMPORTANTE PARA CELULAR -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de Canciones</title>

<link rel="stylesheet" href="css/style1.8.css">
    
    <script>
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && e.key === 'I') || (e.ctrlKey && e.key === 'U') || (e.ctrlKey && e.key === 'u')) {
            e.preventDefault();
        }
    });
</script>

</head>

<body>

<div class="overlay">

    <div class="contenedor">

        <!-- CABECERA -->
        <div class="cabecera">

            <!-- EQUIPO A -->
            <div class="equipo equipoA">

                <h1>EQUIPO A</h1>

                <h2>

                    <?php

                    $sqlA = "SELECT puntos FROM puntos WHERE id_puntos = 1";
                    $resA = $conexion->query($sqlA);

                    if($resA && $resA->num_rows > 0){

                        $filaA = $resA->fetch_assoc();

                        echo $filaA["puntos"] . " PUNTOS";

                    }else{

                        echo "0 PUNTOS";
                    }

                    ?>

                </h2>

            </div>

            <!-- LOGO -->
            <div class="logo">

                <img src="imagenes/logo2.png" alt="Logo">

            </div>

            <!-- EQUIPO B -->
            <div class="equipo equipoB">

                <h1>EQUIPO B</h1>

                <h2>

                    <?php

                    $sqlB = "SELECT puntos FROM puntos WHERE id_puntos = 2";
                    $resB = $conexion->query($sqlB);

                    if($resB && $resB->num_rows > 0){

                        $filaB = $resB->fetch_assoc();

                        echo $filaB["puntos"] . " PUNTOS";

                    }else{

                        echo "0 PUNTOS";
                    }

                    ?>

                </h2>

            </div>

        </div>

        <!-- TITULO -->
        <div class="titulo">
            LISTA DE CANCIONES
        </div>

        <!-- GRID -->
        <div class="grid">

            <?php

            if($resultado && $resultado->num_rows > 0){

                $numero = 1;

                while($fila = $resultado->fetch_assoc()){

                    ?>

                    <a href="reproducir.php?id=<?php echo $fila['id_cancion']; ?>">

                        <div class="card">

                            <img src="imagenes/<?php echo $numero; ?>.png">

                        </div>

                    </a>

                    <?php

                    $numero++;
                }

            }else{

                echo "<h2 style='color:white;'>No hay canciones cargadas</h2>";
            }

            ?>

        </div>

    </div>

</div>
    
    
    

</body>

</html>
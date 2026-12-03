<?php

require_once 'conexion.php';

if(!isset($_GET['id'])){
    die("Canción no encontrada");
}

$id = intval($_GET['id']);

// --- PROCESAMIENTO DEL FORMULARIO DE PUNTOS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['equipo'], $_POST['puntos'])) {
    $equipo = intval($_POST['equipo']);
    $puntos = intval($_POST['puntos']);
    
    if ($puntos > 0 && ($equipo === 1 || $equipo === 2)) {
        $sqlPuntos = "UPDATE puntos SET puntos = puntos + ? WHERE id_puntos = ?";
        $stmtPuntos = $conexion->prepare($sqlPuntos);
        $stmtPuntos->bind_param("ii", $puntos, $equipo);
        $stmtPuntos->execute();
        
        header("Location: index.php");
        exit;
    }
}

// --- CONSULTA DE LA CANCION ---
$sql = "SELECT * FROM cancion WHERE id_cancion = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){
    die("Canción no encontrada");
}

$cancion = $resultado->fetch_assoc();

$titulo = $cancion["titulo"];
$autor = $cancion["autor"];
$numero = $cancion["numero"];
$direccion = $cancion["direccion"]; 

$archivoMp3 = "audio/" . $direccion . ".mp3";
$archivoImagenPista = "pistas/" . $direccion . ".jpg"; 

// Generación de la pista oculta de Vocales (Pista 3)
$palabras = explode(" ", $titulo);
$pistaVocales = "";

foreach($palabras as $palabra){
    $nueva = "";
    for($i = 0; $i < mb_strlen($palabra); $i++){
        $letra = mb_substr($palabra, $i, 1);

        if(preg_match('/[AEIOUÁÉÍÓÚÜaeiouáéíóúü]/u', $letra)){
            $nueva .= $letra . "&nbsp;";
        }
        else if($letra == ","){
            $nueva .= ", ";
        }
        else{
            $nueva .= "_&nbsp;";
        }
    }
    $pistaVocales .= "<span class='palabra'>" . trim($nueva) . "</span><span class='espacio-grande'></span>";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reproducir - ¡Esa me la sé!</title>
    <link rel="stylesheet" href="css/style2.css">
    
    <style>
        /* Marco de referencia de la pantalla */
        .overlay {
            position: relative;
        }

        /* Logo flotando en la esquina superior izquierda */
        .logo-esquina {
            position: absolute;
            top: 20px;
            left: 30px;
            z-index: 100;
        }

        .logo-esquina img {
            width: 260px !important; 
            height: auto;
            display: block;
        }

        /* Fila de juego estirada verticalmente para alojar la pista grande */
        .fila-superior-juego {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 340px; /* Altura generosa para que calce la imagen agrandada */
            margin: 0 auto;
            transform: translateY(-20px) !important; 
            transition: all 0.5s ease-in-out;
        }

        /* Recuadro del número adaptado a la nueva escala */
        .portada-izquierda {
            width: 140px;
            height: 195px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 25px rgba(0,0,0,0.6);
            flex-shrink: 0; 
        }

        .portada-izquierda img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Panel Pista 2: Súper grande y nítido */
        .panelImagenPista {
            border-radius: 25px; 
            border: 0px solid #ffffff; 
            box-shadow: none;
            overflow: hidden;
            max-height: 300px; 
            
            max-width: 0px;
            margin-left: 0px;
            opacity: 0;
            visibility: hidden;
            
            transition: max-width 0.6s cubic-bezier(0.25, 1, 0.5, 1), margin-left 0.6s ease, opacity 0.4s ease, border 0.2s ease;
            flex-shrink: 0;
        }
        
        .panelImagenPista img {
            max-height: 300px;
            max-width: 660px; 
            display: block;
            object-fit: contain;
        }

        /* Al revelarse, se expande con todo su tamaño en el centro */
        .panelImagenPista.revelado {
            max-width: 750px; 
            margin-left: 45px; 
            opacity: 1;
            visibility: visible;
            border: 3px solid #ffffff; 
            box-shadow: 0 0 30px rgba(0,0,0,0.6);
        }

        /* AJUSTE CLAVE: Eliminamos el transform none y subimos el contenedor completo */
        .contenedor {
            transform: translateY(-20px) !important; /* Levanta toda la estructura en bloque */
            padding-top: 50px;
            transition: transform 0.4s ease-in-out;
        }

        /* Las vocales acompañan el bloque grande */
        .info-ajustada {
            margin-top: -15px !important; 
        }

        /* Adaptación para pantallas de celulares */
        @media (max-width: 900px) {
            .logo-esquina {
                position: static !important;
                display: flex;
                justify-content: center;
                margin: 10px 0;
            }
            .logo-esquina img {
                width: 220px !important;
            }
            .fila-superior-juego {
                flex-direction: column;
                height: auto;
                gap: 15px;
                transform: translateY(0px) !important;
            }
            .panelImagenPista.revelado {
                margin-left: 0px;
                max-width: 95%;
            }
            .portada-izquierda {
                width: 100px;
                height: 135px;
            }
            .panelImagenPista img {
                max-height: 200px;
            }
            .info-ajustada {
                margin-top: 15px !important;
            }
            .contenedor {
                transform: none !important; /* En móviles vuelve a su flujo natural */
            }
        }
    </style>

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

    <div class="logo-esquina">
        <img src="imagenes/logo2.png">
    </div>

    <div class="contenedor">

        <div class="fila-superior-juego">
            
            <div class="portada-izquierda">
                <img src="imagenes/<?php echo $numero; ?>.png">
            </div>

            <div id="panel-pistas-imagen" class="panelImagenPista">
                <img src="<?php echo $archivoImagenPista; ?>" alt="Pista Gráfica">
            </div>
            
        </div>

        <div class="info info-ajustada">
            <div id="info"></div>
        </div>

        <div class="botones">
            <button type="button" onclick="pista1()">
                <img src="iconos/lamarilla.png" class="icono"> Pista 1
            </button>

            <button type="button" onclick="mostrarPista2_Imagen()">
                <img src="iconos/lazul.png" class="icono"> Pista 2
            </button>

            <button type="button" onclick="mostrarPista3_Vocales()">
                <img src="iconos/lverde.png" class="icono"> Pista 3
            </button>

            <button type="button" onclick="pista4()">
                <img src="iconos/lvioleta.png" class="icono"> Pista 4
            </button>
        </div>

        <form method="POST" action="" id="formPuntos" class="filaInferior">
            <div class="filaBotones">

                <div class="panelPuntos">
                    <h2>Puntos</h2>
                    <div class="radioPuntos">
                        <label><input type="radio" name="puntos" value="20" required> 20</label>
                        <label><input type="radio" name="puntos" value="10"> 10</label>
                        <label><input type="radio" name="puntos" value="5"> 5</label>
                        <label><input type="radio" name="puntos" value="2"> 2</label>
                    </div>
                </div>

                <div class="volver">
                    <button type="button" onclick="window.location='index.php'">
                       <img src="iconos/ivolver.png" class="icono"> Volver
                    </button>
                </div>

                <div class="respuesta">
                    <button type="button" onclick="mostrarRespuesta(this)">
                         <img src="iconos/lpregunta.png" class="icono"> Respuesta
                    </button>
                </div>

                <div class="grupos">
                    <button type="submit" name="equipo" value="1" class="grupoA" onclick="return validarEnvio();">
                        Grupo A
                    </button>
                    <button type="submit" name="equipo" value="2" class="grupoB" onclick="return validarEnvio();">
                        Grupo B
                    </button>
                </div>

            </div>
        </form>
        
    </div>
</div>

<audio id="audio">
    <source src="<?php echo $archivoMp3; ?>" type="audio/mpeg">
</audio>

<script>
    const pistaVocalesHtml = `<?php echo trim($pistaVocales); ?>`;
    window.RESPUESTA = `<?php echo $titulo . ' - ' . $autor; ?>`;

    function mostrarPista2_Imagen() {
        document.getElementById("panel-pistas-imagen").classList.add("revelado");
    }

    function mostrarPista3_Vocales() {
        document.getElementById("info").innerHTML = pistaVocalesHtml;
    }

    function pista4() {
        pista3(); 
    }

    function validarEnvio() {
        const radios = document.getElementsByName('puntos');
        let checked = false;
        for (let i = 0; i < radios.length; i++) {
            if (radios[i].checked) { checked = true; break; }
        }
        if (!checked) {
            alert("Por favor, seleccioná una cantidad de puntos antes de asignar al grupo.");
            return false;
        }
        return true;
    }
</script>

<script src="script/script1.js"></script>
        
</body>
</html>
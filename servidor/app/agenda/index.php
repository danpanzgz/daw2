<?php
session_start();

use Stichoza\GoogleTranslate\GoogleTranslate;


$agenda = $_SESSION['agenda'] ?? [];
$msj = "";

require_once __DIR__ . "/vendor/autoload.php";

$idiomas = ["es", "en", "ru", "ja"];

$idioma = $_GET['lang'] ?? 'en';

// Comprobamos que el idioma esté permitido
if (!in_array($idioma, $idiomas)) {
    $idioma = "en";
}

$traductor = new GoogleTranslate($idioma, "es");
function validar_nombre($nombre) {
    if ($nombre === "") {
        return false;
    }

    if (!preg_match("/^[\p{L} ]+$/u", $nombre)) {
        return false;
    }

    return true;
}


function validar_telefono($telefono) {
    if ($telefono === "") {
        return true;
    }

    if (!preg_match("/^[0-9]+$/", $telefono)) {
        return false;
    }

    return true;
}


function get_data() {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    return [$nombre, $telefono];
}


function validar_datos($nombre, $telefono) {
    if (!validar_nombre($nombre)) {
        return "Error: Nombre incorrecto.";
    }

    if (!validar_telefono($telefono)) {
        return "Error: Solo se permiten números.";
    }

    return "";
}


function realiza_accion($agenda, $nombre, $telefono) {

    if (empty($telefono)) {

        if (isset($agenda[$nombre])) {
            unset($agenda[$nombre]);
            $msj = "El contacto '$nombre' ha sido borrado.";

        } else {
            $msj = "El contacto '$nombre' no existe en la agenda.";
        }

    } else {

        $agenda[$nombre] = $telefono;
        $msj = "El contacto '$nombre' ha sido guardado correctamente.";
    }

    return [$agenda, $msj];
}


// Procesamiento de acciones

$opcion = $_POST["accion"] ?? "";

switch ($opcion) {

    case "anadir":

        list($nombre, $telefono) = get_data();

        $error = validar_datos($nombre, $telefono);

        if ($error !== "") {

            $msj = $error;

        } elseif ($telefono === "") {

            $msj = "Error: El teléfono es obligatorio para añadir.";

        } else {

            list($agenda, $msj) = realiza_accion(
                    $agenda,
                    $nombre,
                    $telefono
            );
        }

        break;


    case "eliminar":

        list($nombre, $telefono) = get_data();

        $error = validar_datos($nombre, $telefono);

        if ($error !== "") {

            $msj = $error;

        } else {

            list($agenda, $msj) = realiza_accion(
                    $agenda,
                    $nombre,
                    ""
            );
        }

        break;


    default:
        break;
}


// Actualizamos la sesión

$_SESSION['agenda'] = $agenda;


// Iniciamos el buffer de salida

ob_start();

?>

<!DOCTYPE HTML>
<html lang="<?php echo htmlspecialchars($idioma); ?>">
<head>

    <meta http-equiv="content-type" content="text/html; charset=UTF-8">

    <link rel="stylesheet" href="css/styles.css" type="text/css">

    <title>Agenda de contactos</title>

</head>

<body>
<header>

    Agenda de contactos:

    <?php
    echo count($agenda) > 0
            ? count($agenda) . " contacto(s)"
            : "Sin contactos";
    ?>

</header>


<div class="listado_contactos">

    <hr/>

    <?php if (!empty($agenda)): ?>

        <h3>Lista Actual:</h3>

        <ul>

            <?php foreach ($agenda as $nom => $tel): ?>

                <li>

                    <strong>
                        <?php echo htmlspecialchars($nom); ?>:
                    </strong>

                    <?php echo htmlspecialchars($tel); ?>

                </li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

</div>


<fieldset>

    <legend>Nuevo Contacto</legend>

    <form action="" method="post">

        <br>

        <label for="nombre">Nombre:</label>

        <input type="text" name="nombre" id="nombre" size="15"/>

        <br/><br/>

        <label for="telefono">Teléfono:</label>

        <input type="text" name="telefono" id="telefono" size="15"/>

        <br/><br/>

        <button type="submit" name="accion" value="anadir">
            Añadir contacto
        </button>

        <button type="submit" name="accion" value="eliminar">
            Eliminar contacto
        </button>

    </form>


    <div class="mensaje">

        <?php
        if ($msj !== "") {
            echo htmlspecialchars($msj);
        }
        ?>

    </div>

</fieldset>


</body>
</html>

<?php

$contenido = ob_get_clean();

try {
    $traductor->preserveParameters('~<[^>]+>~');
    $contenidoTraducido = $traductor->translate($contenido);
    echo $contenidoTraducido;

} catch (\Stichoza\GoogleTranslate\Exceptions\TranslationRequestException $e) {
    echo $contenido;
}

?>
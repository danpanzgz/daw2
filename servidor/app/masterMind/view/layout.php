<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">

    <title>Juega</title>
</head>
<body>

<main class="contenedor">
    <header class="cabecera">
        <h1>Mastermind</h1>
        <p>Descubre la combinación secreta</p>
    </header>

    <div class="tablero">
        <aside class="acciones">
            <div class="opciones">
                <?php require __DIR__ . "/components/opciones.php"; ?>
            </div>
            <div class="jugar">
                <?php require __DIR__ . "/components/jugar.php"; ?>

            </div>

        </aside>
        <section class="jugadas">
            <?php require __DIR__ . "/components/jugadas.php"; ?>
        </section>


    </div>


</main>
<?php if (isset($mensaje_js)): ?>
    <script lang="js">
        Swal.fire({
            title: <?= json_encode($titulo_js) ?>,
            text: <?= json_encode($mensaje_js) ?>,            icon: "question"
        });
    </script>
<?php endif; ?>

<script>
    function cambiarColor(n) {
        let select = document.getElementById("color" + n);

        console.log(select.value);
    }
</script>

</body>
</html>

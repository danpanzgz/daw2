<div>
    <h2>Opciones del juego</h2>

    <div class="flex flex-col gap-3">
        <form action="index.php" method="post">

            <button class="btn btn-primary"
                    type="submit"
                    name="opcion"
                    value="<?= htmlspecialchars($ver_ocultar_clave) ?>">
                <?= htmlspecialchars($ver_ocultar_clave) ?>
            </button>

            <button class="btn btn-outline btn-error"
                    type="submit"
                    name="opcion"
                    value="Resetear Clave">
                Resetear Clave
            </button>

        </form>
    </div>
</div>
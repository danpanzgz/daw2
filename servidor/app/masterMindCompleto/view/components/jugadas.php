
<div>
    <h2>Información</h2>

    <?= $html_clave ?? "" ?>
    <?= $html_historico ?? "" ?>


    <?php if ($html_clave !== ""): ?>
        <div class="resumen-jugada">
            <h2>Combinación secreta</h2>
            <div class="flex justify-center gap-3">
                <?= $html_clave ?>
            </div>
        </div>
    <?php endif; ?>

    <h2>Histórico de jugadas</h2>

    <?php if ($html_historico !== ""): ?>

        <?= $html_historico ?>

    <?php else: ?>

        <div class="text-center py-12 text-base-content/50">
            <p class="text-lg font-medium">Todavía no hay jugadas</p>
            <p class="text-sm mt-2">
                Selecciona cuatro colores y realiza tu primer intento.
            </p>
        </div>

    <?php endif; ?>
</div>

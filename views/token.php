
<?php ob_start(); ?>

<section class="page-heading">
    <span class="eyebrow">SECURITATE ȘI INTEGRARE</span>
    <h1>API Token</h1>
    <p>Gestionează cheia de acces pentru integrarea cu serviciile MeteoClima.</p>
</section>

<div class="panel">
    <div class="panel-head">
        <div>
            <h3>Cheia ta API</h3>
            <p>Folosește această cheie pentru solicitări autorizate către API.</p>
        </div>
    </div>

    <?php if (!empty($token)): ?>
        <div class="form-group">
            <label for="apiToken">Token API</label>
            <div class="inline-form">
                <input type="text" id="apiToken" value="<?= \App\Core\Security::e($token) ?>" readonly>
                <button type="button" class="btn btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('apiToken').value).then(() => this.textContent='Copiat!')">
                    Copiază
                </button>
            </div>
        </div>
    <?php else: ?>
        <p>Nu ai încă un token API generat.</p>
    <?php endif; ?>

    <form method="post" action="/account/token">
        <input type="hidden" name="_csrf" value="<?= \App\Core\Security::csrfToken() ?>">
        <button type="submit" class="btn btn-primary">
            <?= !empty($token) ? 'Regenerează tokenul' : 'Generează token API' ?>
        </button>
    </form>

    <p class="text-muted">
        Atenție: regenerarea tokenului poate invalida cheia utilizată anterior.
        Nu distribui tokenul altor persoane.
    </p>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>

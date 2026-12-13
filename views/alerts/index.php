<?php ob_start(); ?>
<div class="section-head"><div><span class="eyebrow">NOTIFICĂRI PERSONALIZATE</span><h1>Alerte meteo</h1><p>Definește praguri pentru parametrii meteo și urmărește declanșările.</p></div></div>
<div class="two-col alerts-layout">
<section class="panel"><div class="panel-head"><div><h3>Creează o alertă</h3><p>Alertele sunt evaluate la fiecare actualizare meteo.</p></div></div>
<form method="post" action="/alerts" class="stack-form">
<input type="hidden" name="_csrf" value="<?= \App\Core\Security::e($csrf) ?>">
<label>Localitate<select name="location_id" required><?php foreach($locations as $location): ?><option value="<?= (int)$location['id'] ?>"><?= \App\Core\Security::e($location['name']) ?></option><?php endforeach; ?></select></label>
<label>Parametru<select name="metric" required><option value="temperature">Temperatură (°C)</option><option value="humidity">Umiditate (%)</option><option value="wind_speed">Vânt (km/h)</option><option value="precipitation">Precipitații (mm)</option></select></label>
<div class="form-row"><label>Condiție<select name="operator"><option value=">">Mai mare decât</option><option value=">=">Mai mare sau egal</option><option value="<">Mai mic decât</option><option value="<=">Mai mic sau egal</option><option value="=">Egal cu</option></select></label><label>Prag numeric<input type="number" name="threshold" step="0.1" required placeholder="ex. 30"></label></div>
<button class="btn btn-primary">Salvează alerta</button></form></section>
<section class="panel"><div class="panel-head"><div><h3>Alertele mele</h3><p><?= count($alerts) ?> reguli configurate</p></div></div>
<?php if(!$alerts): ?><div class="empty"><div>◉</div><h3>Nicio alertă configurată</h3><p>Adaugă prima regulă pentru a monitoriza condițiile meteo.</p></div>
<?php else: ?><div class="alert-list"><?php foreach($alerts as $alert): ?><article class="alert-item"><div><strong><?= \App\Core\Security::e($alert['location']) ?></strong><span><?= \App\Core\Security::e($alert['metric']) ?> <?= \App\Core\Security::e($alert['operator']) ?> <?= \App\Core\Security::e((string)$alert['threshold']) ?></span><small><?= $alert['is_active']?'Activă':'Inactivă' ?></small></div>
<form method="post" action="/alerts/delete" onsubmit="return confirm('Ștergi această alertă?')"><input type="hidden" name="_csrf" value="<?= \App\Core\Security::e($csrf) ?>"><input type="hidden" name="id" value="<?= (int)$alert['id'] ?>"><button class="btn btn-ghost btn-danger" type="submit">Șterge</button></form></article><?php endforeach; ?></div><?php endif; ?>
</section></div>
<?php $content=ob_get_clean();require dirname(__DIR__).'/layout.php'; ?>

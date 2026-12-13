<?php ob_start(); ?>
<section class="hero"><div><span class="eyebrow light">WEATHER OVERVIEW</span><h1>Vremea, în perspectivă.</h1><p>Date meteorologice actualizate și analiză climatică într-un singur loc.</p></div><div class="hero-orb">☀</div></section>
<div class="section-head"><div><h2>Monitorizare curentă</h2><p>Selectează o localitate pentru a vedea condițiile meteo.</p></div>
<form method="get" action="/" class="inline-form"><select name="location_id"><?php foreach($locations as $l): ?><option value="<?= (int)$l['id'] ?>" <?= $selected&&$selected['id']==$l['id']?'selected':'' ?>><?= \App\Core\Security::e($l['name']) ?></option><?php endforeach; ?></select><button class="btn btn-primary">Afișează</button></form></div>
<?php if($selected): ?><div class="weather-head"><div><span class="eyebrow">LOCALITATE SELECTATĂ</span><h2><?= \App\Core\Security::e($selected['name']) ?>, <?= \App\Core\Security::e($selected['country']) ?></h2><p><?= $selected['latitude'] ?>° N · <?= $selected['longitude'] ?>° E</p></div>
<?php if(!empty($_SESSION['user'])): ?><form method="post" action="/refresh"><input type="hidden" name="_csrf" value="<?= \App\Core\Security::csrfToken() ?>"><input type="hidden" name="location_id" value="<?= (int)$selected['id'] ?>"><button class="btn btn-primary">↻ Actualizează datele</button></form><?php else: ?><a class="btn btn-primary" href="/login">Autentifică-te pentru actualizare</a><?php endif; ?></div><?php endif; ?>
<?php if($selected && !empty($_SESSION['user'])): ?>
<div class="fetch-panel panel" data-fetch-panel data-location-id="<?= (int)$selected['id'] ?>">
  <div><span class="eyebrow">VERIFICARE LIVE</span><h3>Verifică datele prin Fetch</h3><p>Solicită ultima citire salvată folosind sesiunea autentificată.</p></div>
  <div class="fetch-actions"><span class="fetch-status" data-fetch-status role="status">Pregătit pentru verificare</span><button type="button" class="btn btn-primary" data-fetch-button>Verifică datele</button></div>
</div>
<?php endif; ?>
<?php if($reading): ?><div class="metric-grid">
<div class="metric-card featured"><span>Temperatură</span><strong><?= number_format((float)$reading['temperature'],1) ?>°</strong><small>Resimțită <?= number_format((float)$reading['feels_like'],1) ?>°C</small><div class="metric-icon">☀</div></div>
<div class="metric-card"><span>Umiditate</span><strong><?= (int)$reading['humidity'] ?>%</strong><small>Umiditate relativă</small><div class="metric-icon">◌</div></div>
<div class="metric-card"><span>Vânt</span><strong><?= number_format((float)$reading['wind_speed'],1) ?></strong><small>km/h</small><div class="metric-icon">≋</div></div>
<div class="metric-card"><span>Punct de rouă</span><strong><?= number_format((float)$reading['dew_point'],1) ?>°</strong><small>Temperatură de condensare</small><div class="metric-icon">❄</div></div>
<div class="metric-card"><span>Presiune</span><strong><?= number_format((float)$reading['pressure'],0) ?></strong><small>hPa</small><div class="metric-icon">◉</div></div>
<div class="metric-card"><span>Precipitații</span><strong><?= number_format((float)$reading['precipitation'],1) ?></strong><small>mm</small><div class="metric-icon">☂</div></div>
</div><div class="panel chart-panel"><div class="panel-head"><div><h3>Evoluția temperaturii</h3><p>Ultimele citiri arhivate</p></div><a href="/archive?location_id=<?= (int)$selected['id'] ?>">Vezi arhiva ↗</a></div><canvas id="weatherChart" height="95"></canvas><script type="application/json" id="chartData"><?= json_encode(array_reverse($history),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?></script></div>
<?php else: ?><div class="empty panel"><div>☁</div><h3>Nu există încă date arhivate</h3><p>Autentifică-te și apasă „Actualizează datele” pentru a prelua prima citire de la Open-Meteo.</p></div><?php endif; ?>
<div class="section-head"><div><h2>Localități monitorizate</h2><p>Stații virtuale configurate în sistem.</p></div><a class="text-link" href="/locations">Gestionează localitățile ↗</a></div><div class="location-strip"><?php foreach($locations as $l): ?><a class="location-chip" href="/?location_id=<?= (int)$l['id'] ?>"><span>⌖</span><b><?= \App\Core\Security::e($l['name']) ?></b><small><?= (int)$l['readings_count'] ?> citiri</small></a><?php endforeach; ?></div>
<?php $content=ob_get_clean(); require __DIR__.'/layout.php'; ?>

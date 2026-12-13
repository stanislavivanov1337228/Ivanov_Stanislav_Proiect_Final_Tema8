<?php ob_start(); ?>
<div class="section-head">
  <div><span class="eyebrow">DATE ISTORICE</span><h1>Arhivă climatică</h1><p><?= (int)$total ?> agregări zilnice înregistrate pentru localitatea selectată.</p></div>
  <div class="export-actions"><a class="btn btn-ghost" href="/archive/export?location_id=<?= (int)$locationId ?>">Export CSV</a><a class="btn btn-primary" href="/archive/export?location_id=<?= (int)$locationId ?>&format=json">Export JSON</a></div>
</div>
<div class="panel archive-panel">
  <div class="archive-toolbar">
    <form method="get" action="/archive" class="inline-form">
      <select name="location_id"><?php foreach($locations as $location): ?><option value="<?= (int)$location['id'] ?>" <?= (int)$locationId===(int)$location['id']?'selected':'' ?>><?= \App\Core\Security::e($location['name']) ?></option><?php endforeach; ?></select>
      <select name="sort"><option value="day_date" <?= $sort==='day_date'?'selected':'' ?>>Data</option><option value="temp_avg" <?= $sort==='temp_avg'?'selected':'' ?>>Temperatură medie</option><option value="temp_min" <?= $sort==='temp_min'?'selected':'' ?>>Temperatură minimă</option><option value="temp_max" <?= $sort==='temp_max'?'selected':'' ?>>Temperatură maximă</option><option value="precipitation_sum" <?= $sort==='precipitation_sum'?'selected':'' ?>>Precipitații</option></select>
      <button class="btn btn-primary">Aplică</button>
    </form>
    <span class="text-muted">Pagina <?= (int)$page ?> din <?= (int)$pages ?></span>
  </div>
  <div class="table-wrap"><table><thead><tr><th>Data</th><th>Minim</th><th>Maxim</th><th>Medie</th><th>Umiditate medie</th><th>Precipitații</th><th>Citiri</th></tr></thead><tbody>
  <?php foreach($rows as $row): ?><tr><td><?= \App\Core\Security::e($row['day_date']) ?></td><td><?= number_format((float)$row['temp_min'],1) ?>°</td><td><?= number_format((float)$row['temp_max'],1) ?>°</td><td><b><?= number_format((float)$row['temp_avg'],1) ?>°</b></td><td><?= number_format((float)$row['humidity_avg'],0) ?>%</td><td><?= number_format((float)$row['precipitation_sum'],1) ?> mm</td><td><?= (int)$row['readings_count'] ?></td></tr><?php endforeach; ?>
  </tbody></table>
  <?php if(!$rows): ?><div class="empty"><h3>Arhiva este goală</h3><p>Actualizează datele meteo din dashboard pentru a genera agregări.</p></div><?php endif; ?></div>
  <?php if($pages>1): ?><nav class="pagination" aria-label="Paginarea arhivei"><?php if($page>1): ?><a href="?location_id=<?= (int)$locationId ?>&sort=<?= urlencode($sort) ?>&page=<?= $page-1 ?>">← Anterioară</a><?php endif; ?><span><?= (int)$page ?> / <?= (int)$pages ?></span><?php if($page<$pages): ?><a href="?location_id=<?= (int)$locationId ?>&sort=<?= urlencode($sort) ?>&page=<?= $page+1 ?>">Următoarea →</a><?php endif; ?></nav><?php endif; ?>
</div>
<?php $content=ob_get_clean();require __DIR__.'/layout.php'; ?>

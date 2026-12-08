<?php $page='ph-scale'; require __DIR__.'/../src/header.php'; ?>
<h2>pH шкаласы</h2><p class="sub">Жүгірткіні жылжытып, ортаның қышқылдығын және қызыл орамжай индикаторының түсін көріңіз.</p><div class="card"><input type="range" id="pr" min="0" max="14" step="0.5" value="7" style="width:100%;accent-color:var(--ac)"><div id="pbar" class="sw"></div><div id="pt2"></div></div>
<?php require __DIR__.'/../src/footer.php'; ?>

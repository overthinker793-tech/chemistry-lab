<?php $page='periodic-table'; require __DIR__.'/../src/header.php'; ?>
<h2>Интерактивті периодтық кесте</h2><p class="sub">Элементті басып, ақпаратын көріңіз. Іздеу немесе топ бойынша сүзгі қолданыңыз.</p>
<div class="tools"><input type="search" id="q" placeholder="Іздеу: Fe, Темір, 26…"></div>
<div class="leg" id="leg"></div>
<div class="card scroll"><div id="pt"></div></div>
<div class="card" id="info"></div>
<?php require __DIR__.'/../src/footer.php'; ?>

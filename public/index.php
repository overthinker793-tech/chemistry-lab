<?php $page='index'; require __DIR__.'/../src/header.php'; ?>
<h2>Қош келдіңіз!</h2><p class="sub">Периодтық кесте, реакциялар, қауіпсіздік, тәжірибелер, тест және ойындар.</p>
<div class="grid"><?php foreach($pages as $s=>$p): if($s==='index')continue; ?><a class="card" style="text-decoration:none;color:inherit" href="<?= e($s) ?>.php"><h3><?= $p[0].' '.e($p[1]) ?></h3><p style="margin:0;color:var(--mut)"><?= e($p[2]) ?></p></a><?php endforeach; ?></div>
<?php require __DIR__.'/../src/footer.php'; ?>

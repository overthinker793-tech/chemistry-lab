<?php $page='leaderboard'; require __DIR__.'/../src/header.php'; ?>
<h2>🏆 Рейтинг</h2><p class="sub">Тесттің үздік 10 нәтижесі (PHP + JSON).</p>
<div class="card scroll"><table class="cb" style="width:100%"><?php $d=read_json('scores');usort($d,fn($a,$b)=>$b['score']<=>$a['score']);$d=array_slice($d,0,10);
if(!$d): ?><tr><td>Әзірге нәтиже жоқ. <a href="quiz.php">Тестті өтіңіз!</a></td></tr><?php endif; foreach($d as $i=>$r): ?><tr><td><?= $i+1 ?></td><td><b><?= e($r['name']) ?></b></td><td><?= (int)$r['score'] ?> / <?= (int)$r['total'] ?></td><td class="sub"><?= e(substr($r['at'],0,10)) ?></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/../src/footer.php'; ?>

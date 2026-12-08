<?php session_start();require_once __DIR__.'/../src/helpers.php';
$err=[];$ok=false;$v=['name'=>'','email'=>'','msg'=>''];$_SESSION['t']=$_SESSION['t']??bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST'){
 $v=['name'=>clean($_POST['name']??'',60),'email'=>clean($_POST['email']??'',100),'msg'=>clean($_POST['msg']??'',1000)];
 if(!hash_equals($_SESSION['t'],(string)($_POST['t']??'')))$err[]='Сессия жарамсыз, бетті жаңартыңыз.';
 if(!empty($_POST['website']))$err[]='Спам күдігі.';
 if(mb_strlen($v['name'])<2)$err[]='Атыңызды жазыңыз.';
 if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL))$err[]='Email қате.';
 if(mb_strlen($v['msg'])<5)$err[]='Хабарлама тым қысқа.';
 if(!$err){$ok=append_json('messages',$v+['at'=>date('c')]);$v=['name'=>'','email'=>'','msg'=>''];}}
$page='contact'; require __DIR__.'/../src/header.php'; ?>
<h2>✉️ Байланыс</h2><p class="sub">Пікір, ұсыныс немесе қате туралы жазыңыз.</p><div class="card" style="max-width:560px">
<?php if($ok): ?><p><b>✅ Рахмет! Хабарлама сақталды.</b></p><?php endif; foreach($err as $m): ?><p style="color:#e5484d">⚠️ <?= e($m) ?></p><?php endforeach; ?>
<form method="post"><input type="hidden" name="t" value="<?= e($_SESSION['t']) ?>"><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
<p><input class="ci" style="width:100%;text-align:left" name="name" placeholder="Атыңыз" value="<?= e($v['name']) ?>" required></p>
<p><input class="ci" style="width:100%;text-align:left" type="email" name="email" placeholder="Email" value="<?= e($v['email']) ?>" required></p>
<p><textarea class="ci" style="width:100%;text-align:left" name="msg" rows="5" placeholder="Хабарлама" required><?= e($v['msg']) ?></textarea></p>
<button class="btn" type="submit">Жіберу</button></form></div>
<?php require __DIR__.'/../src/footer.php'; ?>

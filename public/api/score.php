<?php
require __DIR__.'/../../src/helpers.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $in=json_decode(file_get_contents('php://input'),true)?:[];
 $total=max(1,min(50,(int)($in['total']??10)));$score=max(0,min($total,(int)($in['score']??0)));
 $name=clean($in['name']??'',30)?:'Қонақ';
 echo json_encode(['ok'=>append_json('scores',['name'=>$name,'score'=>$score,'total'=>$total,'at'=>date('c')])]);exit;}
$d=read_json('scores');usort($d,fn($a,$b)=>$b['score']<=>$a['score']);
echo json_encode(array_slice($d,0,10),JSON_UNESCAPED_UNICODE);

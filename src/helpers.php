<?php
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function clean($s,$n){return mb_substr(trim(strip_tags((string)$s)),0,$n);}
function data_path($n){return dirname(__DIR__).'/data/'.preg_replace('/\W/','',$n).'.json';}
function read_json($n){$f=data_path($n);if(!is_file($f))return [];$d=json_decode((string)file_get_contents($f),true);return is_array($d)?$d:[];}
function append_json($n,$row,$max=500){
 $h=@fopen(data_path($n),'c+');if(!$h)return false;flock($h,LOCK_EX);
 $d=json_decode(stream_get_contents($h),true);if(!is_array($d))$d=[];
 $d[]=$row;$d=array_slice($d,-$max);ftruncate($h,0);rewind($h);
 fwrite($h,json_encode($d,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));fflush($h);flock($h,LOCK_UN);fclose($h);return true;}

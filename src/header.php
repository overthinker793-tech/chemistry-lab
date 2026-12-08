<?php
require_once __DIR__.'/helpers.php';
$pages=require __DIR__.'/pages.php';
$page=$page??'index';
$title=$pages[$page][1];
?><!DOCTYPE html>
<html lang="kk"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?> — Химия LAB</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🧪%3C/text%3E%3C/svg%3E">
<link rel="stylesheet" href="assets/css/style.css"></head>
<body data-page="<?= e($page) ?>">
<header><h1>Химия <span>LAB</span> 🧪</h1><p>Виртуал химия зертханасы</p><button id="theme" title="Тақырып">🌓</button></header>
<nav><?php foreach($pages as $s=>$p): ?><a href="<?= e($s) ?>.php"<?= $s===$page?' class="on"':'' ?>><?= $p[0].' '.e($p[1]) ?></a><?php endforeach; ?></nav>
<main>

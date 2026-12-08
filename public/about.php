<?php $page='about'; require __DIR__.'/../src/header.php'; ?>
<h2>ℹ️ Жоба туралы</h2><p class="sub">Химия LAB: оқу мақсатындағы виртуал зертхана.</p>
<div class="grid">
<div class="card"><h3>HTML + CSS</h3><p>15 бет, ашық/қараңғы тақырып, мобильді дизайн.</p></div>
<div class="card"><h3>JavaScript</h3><p>Интерактивті кесте, виртуал стақан, тест, калькулятор.</p></div>
<div class="card"><h3>PHP <?= e(PHP_VERSION) ?></h3><p>Бет шаблондары, рейтинг API, байланыс формасы (CSRF қорғанысымен).</p></div>
<div class="card"><h3>Docker + YAML</h3><p>Dockerfile, docker-compose.yml, healthcheck.</p></div>
<div class="card"><h3>GitHub</h3><p>GitHub Actions: PHP/JS тексеру, Docker жинау, GHCR-ге жариялау.</p></div></div>
<div class="card" style="margin-top:16px"><h3>Іске қосу</h3><p><code>docker compose up --build</code> → <code>http://localhost:8080</code></p><p><code>php -S localhost:8000 -t public</code> (Docker-сіз)</p></div>
<?php require __DIR__.'/../src/footer.php'; ?>

# Химия LAB

Виртуал химия зертханасы: 15 бет, **HTML + CSS + JavaScript + PHP + Docker + YAML + GitHub Actions**.

## Іске қосу
```bash
docker compose up --build      # http://localhost:8080
# немесе Docker-сіз:
mkdir -p data && php -S localhost:8000 -t public
```

## Құрылым
- `public/` — 15 бет (`*.php`), `api/` (рейтинг, health), `assets/` (CSS, JS)
- `src/` — шаблон (`header.php`, `footer.php`), бет тізімі, көмекші функциялар
- `data/` — JSON сақтау (рейтинг, хабарламалар), git-ке түспейді
- `Dockerfile`, `docker-compose.yml`, `docker/security.conf`
- `.github/workflows/` — CI (PHP/JS тексеру, smoke test, Docker build) және GHCR-ге жариялау

## GitHub-қа жүктеу
```bash
git init && git add . && git commit -m "Химия LAB"
git branch -M main
git remote add origin https://github.com/<user>/chemistry-lab.git
git push -u origin main
```
Нұсқа жариялау: `git tag v1.0.0 && git push --tags`

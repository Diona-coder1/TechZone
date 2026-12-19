# TechZone – dyqan elektronike për testimin e sigurisë me Burp Suite

TechZone është një aplikacion web lokal (dyqan online elektronike) i krijuar për detyrën **"Web Application Security Testing with Burp Suite"** në lëndën *Siguria në Internet*, FIEK, Universiteti i Prishtinës, 2026. Aplikacioni u ndërtua me agjentë AI (Opsioni A).

> **Vetëm për mjedis lokal.** Nuk ka pagesa reale, të dhëna reale të klientëve ose shërbime prodhimi të jashtme. Produktet, çmimet dhe llogaritë janë fiktive.

## Teknologjitë

- PHP 8.3 (Apache, PDO MySQL)
- MariaDB 11
- HTML5, CSS3, JavaScript (vanilla)
- Docker Compose (imazhe me shumë arkitektura: funksionon në macOS Apple Silicon, Windows dhe Linux)

## Instalimi dhe nisja

Kërkohet: **Docker Desktop** (Windows/macOS) ose Docker Engine + Compose (Linux).

1. Klononi ose kopjoni projektin dhe hyni në dosjen e tij.
2. Krijoni skedarin `.env` nga shembulli:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Ngritni shërbimet (ndërtimi i parë zgjat disa minuta):

   ```powershell
   docker compose up -d --build
   ```

4. Hapni aplikacionin te **http://localhost:8080**.

Databaza krijohet automatikisht nga `database/schema.sql` dhe `database/seed.sql` në nisjen e parë. Llogaritë demo krijohen nga `bin/seed-users.php` (idempotent) në çdo nisje të kontejnerit `web`.

Për të ndalur: `docker compose down`. Për të fshirë edhe databazën: `docker compose down -v`.

## Llogaritë për demonstrim

| Roli | Email | Fjalëkalimi (vlera e paracaktuar) |
|---|---|---|
| Administrator | `admin@techzone.test` | `Admin123!` |
| Klient 1 | `lind.krasniqi@example.test` | `Customer123!` |
| Klient 2 | `arta.hoxha@example.test` | `Customer123!` |

Fjalëkalimet vendosen te `.env` (`DEMO_PASSWORD_ADMIN`, `DEMO_PASSWORD_CUSTOMER`). Ato janë vetëm për mjedisin lokal dhe nuk duhet të përdoren kudo tjetër.

## Funksionalitetet

**Klienti:** regjistrim, hyrje/dalje, shfletimi i produkteve, kërkimi dhe filtrimi, detajet e produktit, shporta, ndryshimi i sasisë, kuponët, checkout i simuluar, historia dhe detajet e porosive, profili dhe redaktimi i profilit.

**Administratori:** dashboard me statistika, menaxhimi i produkteve, kategorive, porosive (statusi), përdoruesve (roli) dhe kuponëve.

**API (JSON):** `GET /api/products` (publik), `GET|POST /api/profile` (kërkon hyrje).

## Testet automatike

Me stack-un e ngritur:

```powershell
docker compose exec -e TZ_BASE_URL=http://localhost web php tests/security_tests.php
```

Testet ndajnë dy lloje: **T-D** (kontrolle defensive që duhet të funksionojnë) dhe **G-S** (mangësi të qëllimshme, të raportuara si `CONFIRMED-GAP` derisa të rregullohen). Shih `TESTING.md` dhe `SECURITY.md`.

## Dokumentet e projektit

| Skedari | Përmbajtja |
|---|---|
| `REQUIREMENTS.md` | Lista e kërkesave të detyrës dhe statusi i tyre |
| `SECURITY.md` | 13 mangësitë e qëllimshme (S-01 … S-13) dhe kontrollet defensive |
| `TESTING.md` | Tabela e testeve Burp (me rezultatet e pritshme dhe PENDING) |
| `PROGRESS.md` | Detyrat e kryera, të hapura dhe manuale |
| `docs/prompts/` | Kërkesa origjinale dhe prompt-et e tjera; shpjegimi i përdorimit të AI |
| `docs/screenshots/`, `docs/evidence/`, `docs/retesting/` | Dosjet e dëshmive (të zbrazëta derisa të kryhet testimi) |

## Struktura e projektit

```
TechZone/
├── app/                 Kodi PHP (bootstrap, controllers, views)
├── bin/                 Skripte CLI (seed-users.php)
├── public/              Web root (index.php, .htaccess, assets/)
├── database/            schema.sql dhe seed.sql
├── docker/php/          Dockerfile, konfigurimi Apache, entrypoint
├── tests/               security_tests.php (testet HTTP)
├── docs/                Dokumentacioni, prompt-et, dëshmitë
├── docker-compose.yml
├── .env.example
└── README.md, REQUIREMENTS.md, TESTING.md, SECURITY.md, PROGRESS.md
```

## Kujdes për sigurinë

- Aplikacioni lidhet vetëm me `127.0.0.1` (porti 8080).
- Mangësitë e qëllimshme janë **të dokumentuara** në `SECURITY.md` dhe të shënuara në kod me `SECURITY-GAP`. Mos e vendosni këtë aplikacion në internet.
- Skedari `.env` dhe dosja `docs/evidence/raw/` nuk hyjnë në Git (shih `.gitignore`).

## Statusi i verifikimit

Kodi u shkrua dhe u rishikua me lexim. Në makinën e zhvillimit nuk ishin të instaluara Docker, PHP dhe Git, prandaj **stack-u nuk u ngrit dhe testet nuk u ekzekutuan ende**. Këto duhet të verifikohen me `docker compose up -d --build` dhe komandën e testeve më lart.

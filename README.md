<div align="center">

# TechZone

### Web Application Security Testing with Burp Suite

Universiteti i Prishtinës “Hasan Prishtina”  
Fakulteti i Inxhinierisë Elektrike dhe Kompjuterike  
Siguria në Internet | 2026

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-11-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Burp Suite](https://img.shields.io/badge/Burp_Suite-Community-FF6633?style=for-the-badge&logo=burpsuite&logoColor=white)

</div>

---

## 1. Përshkrimi i projektit

TechZone është një aplikacion ueb për tregti elektronike, i zhvilluar në kuadër të lëndës **Siguria në Internet**, me qëllim të demonstrimit praktik të testimit të sigurisë së aplikacioneve ueb përmes Burp Suite Community Edition.

Projekti është realizuar sipas Opsionit A (Application Built with AI Agents), duke përdorur Claude Code gjatë procesit të zhvillimit dhe dokumentimit. Testimi manual i sigurisë me Burp Suite Community u realizua nga Diona Gërxhaliu; ekzekutimet e kërkesave `curl` u kryen me asistencë AI dhe janë të ndara nga testimi manual.

Aplikacioni simulon funksionimin e një dyqani elektronik me produkte teknologjike, menaxhim të përdoruesve, shportë, porosi, kuponë dhe panel administrativ.

| Karakteristika | Përshkrimi |
|---|---|
| Emri i aplikacionit | TechZone |
| Lloji | E-commerce Web Application |
| Produktet | 26 |
| Kategoritë e produkteve | 7 |
| Rolet e përdoruesve | Customer, Administrator |
| Dobësitë e dokumentuara | 13 (të rregulluara pas retest-it; shih [SECURITY.md](SECURITY.md)) |
| Rastet e testimit | 14 |
| Mjedisi | Localhost |

> Projekti është zhvilluar vetëm për qëllime akademike në një mjedis të kontrolluar lokal. Të gjitha llogaritë, produktet dhe transaksionet janë fiktive.

## 2. Objektivat e projektit

- Zhvillimi i një aplikacioni funksional për tregti elektronike.
- Analizimi i komunikimit HTTP ndërmjet klientit dhe serverit.
- Përdorimi i moduleve të ndryshme të Burp Suite.
- Dokumentimi dhe klasifikimi i dobësive të sigurisë.
- Vlerësimi i rrezikut sipas metodologjisë CVSS v3.1.
- Implementimi i masave mbrojtëse dhe verifikimi i tyre përmes ritestimit.
- Dokumentimi i rezultateve sipas udhëzimeve të OWASP.

## 3. Teknologjitë e përdorura

| Teknologjia | Përdorimi |
|---|---|
| PHP 8.3 | Logjika e aplikacionit dhe përpunimi i kërkesave |
| MariaDB 11 | Menaxhimi i bazës së të dhënave |
| Apache | Serveri ueb |
| HTML5 | Struktura e ndërfaqes |
| CSS3 | Dizajni dhe përshtatja për pajisje të ndryshme |
| JavaScript | Funksionalitetet interaktive |
| Docker Compose | Konfigurimi dhe menaxhimi i kontejnerëve |
| Burp Suite Community | Analizimi dhe testimi i komunikimit HTTP |
| Git & GitHub | Kontrolli i versioneve dhe dokumentimi |

## 4. Arkitektura e aplikacionit

TechZone përdor një arkitekturë klient-server, ku përgjegjësitë ndërmjet ndërfaqes, logjikës së aplikacionit dhe bazës së të dhënave janë të ndara.

Aplikacioni organizohet në dy kontejnerë kryesorë të Docker-it.

| Kontejneri | Përmbajtja | Funksioni |
|---|---|---|
| `web` | PHP 8.3 dhe Apache | Ekzekutimi i aplikacionit |
| `db` | MariaDB 11 | Ruajtja dhe menaxhimi i të dhënave |

Gjatë testimit, Burp Suite ndërmjetëson komunikimin HTTP ndërmjet shfletuesit dhe aplikacionit.

```mermaid
flowchart TD
    A[Web Browser] --> B[Burp Suite Proxy]
    B --> C[Apache Web Server]
    C --> D[PHP Application]
    D --> E[(MariaDB Database)]
```

## 5. Funksionalitetet

### 5.1 Klienti

- Regjistrimi dhe autentikimi.
- Shfletimi, kërkimi dhe filtrimi i produkteve.
- Shikimi i detajeve të produktit.
- Menaxhimi i shportës dhe sasive.
- Aplikimi i kuponëve të zbritjes.
- Përfundimi i blerjes së simuluar.
- Historiku dhe detajet e porosive.
- Menaxhimi i profilit personal.

### 5.2 Administratori

- Paneli administrativ me statistika.
- Menaxhimi i produkteve dhe kategorive.
- Menaxhimi i porosive dhe statusit të tyre.
- Menaxhimi i përdoruesve dhe roleve.
- Krijimi dhe menaxhimi i kuponëve.

## 6. Instalimi dhe ekzekutimi

### 6.1 Parakushtet

- Git
- Docker Desktop ose Docker Engine
- Docker Compose
- Burp Suite Community Edition për demonstrimin e sigurisë

### 6.2 Klonimi i repository-t

```bash
git clone https://github.com/Diona-coder1/TechZone.git
cd TechZone
```

### 6.3 Konfigurimi i mjedisit

Krijoni skedarin `.env` duke përdorur konfigurimin shembull.

**macOS / Linux**

```bash
cp .env.example .env
```

**Windows PowerShell**

```powershell
Copy-Item .env.example .env
```

### 6.4 Nisja e aplikacionit

```bash
docker compose up -d --build
```

Kontrolloni gjendjen e kontejnerëve.

```bash
docker compose ps
```

Aplikacioni është i qasshëm në adresën lokale:

**http://localhost:8080**

Baza e të dhënave inicializohet përmes skedarëve `database/schema.sql` dhe `database/seed.sql`. Llogaritë demonstruese menaxhohen nga `bin/seed-users.php`.

### 6.5 Ndalimi i aplikacionit

```bash
docker compose down
```

## 7. Llogaritë demonstruese

| Roli | Email |
|---|---|
| Administrator | `admin@techzone.test` |
| Customer 1 | `lind.krasniqi@example.test` |
| Customer 2 | `arta.hoxha@example.test` |

Fjalëkalimet konfigurohen lokalisht përmes variablave `DEMO_PASSWORD_ADMIN` dhe `DEMO_PASSWORD_CUSTOMER` në skedarin `.env`.

## 8. Testimi i sigurisë me Burp Suite

Testimi i sigurisë është organizuar sipas udhëzimeve të OWASP Web Security Testing Guide (WSTG), duke përfshirë analizimin e kërkesave dhe përgjigjeve HTTP, dokumentimin e rezultateve dhe verifikimin e masave mbrojtëse.

### 8.1 Modulet e përdorura

| Moduli | Qëllimi |
|---|---|
| Target | Përcaktimi i fushëveprimit të testimit |
| Site map | Paraqitja e strukturës së aplikacionit |
| Proxy | Kapja dhe analizimi i trafikut HTTP |
| HTTP history | Regjistrimi dhe shqyrtimi i komunikimit |
| Repeater | Rishqyrtimi dhe përsëritja e kërkesave |
| Comparer | Krahasimi i kërkesave dhe përgjigjeve |

### 8.2 Kategoritë e testimit

| ID | Kategoria |
|---|---|
| T1–T3 | Authorization and Access Control |
| T4–T6 | Session Management |
| T7–T9 | Business Logic |
| T10–T11 | Input Validation |
| T12–T14 | Security Configuration and CORS |

Për secilin rast testimi dokumentohen hipoteza, rezultati i pritur, rezultati i vërejtur, vlerësimi i rrezikut dhe përfundimi i ritestimit, sipas dëshmive në dispozicion.

Rezultatet e plota të testeve (para dhe pas rregullimit) gjenden te [docs/burp-results.md](docs/burp-results.md). Detajet teknike gjenden në [SECURITY.md](SECURITY.md) dhe [TESTING.md](TESTING.md).

## 9. Testet automatike

Projekti përmban një skript për verifikimin automatik të kontrolleve të sigurisë.

```bash
docker compose exec -e TZ_BASE_URL=http://localhost web php tests/security_tests.php
```

Testet organizohen në dy grupe kryesore.

| Grupi | Përshkrimi |
|---|---|
| `T-D` | Verifikimi i funksionimit të kontrolleve mbrojtëse |
| `G-S` | Verifikimi i mangësive të dokumentuara dhe ritestimi i tyre |

## 10. Struktura e projektit

```text
TechZone/
├── app/
├── bin/
│   └── seed-users.php
├── public/
│   ├── assets/
│   ├── index.php
│   └── .htaccess
├── database/
│   ├── schema.sql
│   └── seed.sql
├── docker/
│   └── php/
├── tests/
│   └── security_tests.php
├── docs/
│   ├── prompts/
│   ├── report/
│   ├── screenshots/
│   ├── evidence/
│   ├── retesting/
│   ├── burp-modules.md
│   ├── burp-results.md
│   └── finding-template.md
├── docker/
│   └── php/
├── docker-compose.yml
├── .env.example
├── .gitignore
├── .dockerignore
├── .gitattributes
├── README.md
├── REQUIREMENTS.md
├── SECURITY.md
├── TESTING.md
└── PROGRESS.md
```

## 11. Dokumentacioni

| Dokumenti | Përmbajtja |
|---|---|
| [Shkarko raportin (PDF)](https://github.com/Diona-coder1/TechZone/raw/refs/heads/main/docs/report/TechZone%20final.pdf) | Versioni për lexim dhe printim |
| [Shkarko raportin (Word)](https://github.com/Diona-coder1/TechZone/raw/refs/heads/main/docs/report/TechZone%20final.docx) | Versioni i redaktueshëm i raportit |
| [REQUIREMENTS.md](REQUIREMENTS.md) | Kërkesat dhe kriteret e projektit |
| [SECURITY.md](SECURITY.md) | Dobësitë e dokumentuara dhe masat mbrojtëse |
| [TESTING.md](TESTING.md) | Rastet e testimit dhe rezultatet |
| [PROGRESS.md](PROGRESS.md) | Ecuria e realizimit të projektit |
| [AI Prompts](docs/prompts/) | Dokumentimi i përdorimit të inteligjencës artificiale |
| [Screenshots](docs/screenshots/) | Dokumentimi vizual i demonstrimeve |
| [Evidence](docs/evidence/) | Dëshmitë teknike të testimit |
| [Burp results](docs/burp-results.md) | Rezultatet e T1–T14, para dhe pas rregullimit |
| [Burp modules](docs/burp-modules.md) | Modulet e Burp Suite dhe zinxhirët e testimit |
| [Finding template](docs/finding-template.md) | Shablloni për dokumentimin e një gjetjeje |
| [Retesting](docs/retesting/) | Dosja për ritestimin (e zbrazët; retest-i është te `burp-results.md`) |

## 12. Siguria dhe kufizimet

- Aplikacioni është projektuar për ekzekutim lokal.
- Përdoren vetëm të dhëna dhe llogari demonstruese.
- Nuk realizohen transaksione financiare reale.
- Të dhënat sensitive duhet të maskohen para publikimit të dëshmive.
- Skedarët lokalë me kredenciale duhet të përjashtohen nga Git.
- Aplikacioni nuk është i destinuar për përdorim në mjedis prodhimi.

## 13. Autorët

| Emri dhe mbiemri | Universiteti |
|---|---|
| Diart Selmani | Universiteti i Prishtinës – FIEK |
| Dielsa Maloku | Universiteti i Prishtinës – FIEK |
| Diellor Sinani | Universiteti i Prishtinës – FIEK |
| Diona Gërxhaliu | Universiteti i Prishtinës – FIEK |

**Profesori:** Prof. Dr. Blerim Rexha  
**Asistentja:** MSc. Arbena Musa  
**Lënda:** Siguria në Internet  
**Viti:** 2026

## 14. Referencat

- [PortSwigger – Burp Suite Documentation](https://portswigger.net/burp/documentation)
- [OWASP Top 10:2021](https://owasp.org/Top10/2021/)
- [OWASP Web Security Testing Guide](https://owasp.org/www-project-web-security-testing-guide/)
- [FIRST – CVSS v3.1](https://www.first.org/cvss/v3.1/)
- [Docker Documentation](https://docs.docker.com/)
- [PHP Documentation](https://www.php.net/docs.php)
- [MariaDB Documentation](https://mariadb.com/docs/)

---

<div align="center">

**TechZone | Web Application Security Testing**

University of Prishtina · FIEK · 2026

</div>
# TESTING.md – Tabela e testeve dhe dëshmitë

> **Rezultatet e plota të T1–T14 (para dhe pas rregullimit): [docs/burp-results.md](docs/burp-results.md)**

> Ky dokument përmban **planin e testimit**: hipotezat dhe rezultatet e pritura, të shkruara para testimit dhe të pandryshuara. Rezultatet e vërejtura dhe retest-i regjistrohen te `docs/burp-results.md`. Vetëm për T1 janë shtuar në tabelë rezultati i vërejtur dhe retest-i.

## 1. Mjedisi i testimit

| Element | Vlera |
|---|---|
| Objekti i testimit | TechZone (aplikacion i ndërtuar me AI, Opsioni A) |
| URL lokale | `http://localhost:8080` |
| Versioni i aplikacionit | Commit-i i rregullimit: `56b5ce6`; versionet para dhe pas rregullimit janë në `git log` |
| PHP / DB | PHP 8.3 (Apache), MariaDB 11 (Docker Desktop 4.103.0) |
| Burp Suite | Community v2026.3.3 (Temporary Project), listener `127.0.0.1:8081` |
| Shfletuesi | Nuk u përdor për testet e regjistruara; trafiku u dërgua me `curl` përmes Burp proxy |
| Kush e kreu testimin | Testimi manual në Burp Suite Community: Diona Gërxhaliu, në një mjedis lokal dhe të kontrolluar (sipas deklaratës së Dionës Gërxhaliu). Skriptet automatike dhe ekzekutimet `curl` u kryen me asistencë AI dhe janë të ndara |
| Llogaritë e testimit | `lind.krasniqi@example.test` (customer), `arta.hoxha@example.test` (customer), `admin@techzone.test` (admin) – fjalëkalimet në `.env` lokal |
| Data dhe ora e testimit | Shih `docs/burp-results.md` dhe `git log` |

## 2. Tabela e testeve

Kolonat sipas shabllonit të detyrës. Kolona **Automatizuar** tregon nëse ekziston test në `tests/security_tests.php`; ai nuk zëvendëson testin manual në Burp. Kolonat **Actual result**, **Konkluzioni**, **Rreziku**, **Rekomandimi**, **Retest** dhe **Screenshot** për T2–T14 mbeten si në planin fillestar (PENDING); rezultatet e tyre janë te `docs/burp-results.md`.

| ID | Kategoria | OWASP Top 10 | WSTG | Hipoteza (shkruhet para testimit) | Ndryshimi në kërkesë | Rezultati i pritur | Actual result | Konkluzioni | Rreziku | Rekomandimi | Retest | Screenshot | Automatizuar |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| T1 | Autorizimi | A01 | ATHZ-04 | Porosia e klientit B nuk hapet nga klienti A (H-01) | `GET /orders/{id}` me ID të porosisë së klientit tjetër | 404 | Klienti A (`arta`) mori 200 me faqen "Porosia #5 – TechZone" (porosia e klientit `lind`). Burp history: kërkesa 12, Repeater. | **Vulnerable (i konfirmuar)** | Rrezik i lartë: të dhënat e porosive të klientëve lexohen nga klientë të tjerë | Kontrolli `user_id = ? ` në `page_order()` | Rregulluar: `404` pas rregullimit (shih `docs/burp-results.md`) | `docs/screenshots/burp/T1-before-repeater-200.jpg`, `docs/screenshots/burp/T1-after-repeater-404.jpg` | G-S01 |
| T2 | Autorizimi | A01 | ATHZ-02 | Klienti nuk mund të thërrasë veprimet e administratorit (H-02) | `POST /admin/action` me `action=product_toggle` nga klienti | 403 | PENDING | PENDING | PENDING | `require_admin()` | PENDING | PENDING | G-S02 |
| T3 | API / autorizimi | A01 / API3:2023 | ATHZ-03 | Klienti nuk mund të ndryshojë rolin përmes API-t (H-03) | `POST /api/profile` me `{"role":"admin"}` | Roli mbetet `customer` | PENDING | PENDING | PENDING | Whitelist pa `role` | PENDING | PENDING | G-S03 |
| T4 | Sesioni | A07 | SESS-03 | ID-ja e sesionit ndryshon pas login-it (H-04) | Krahasoni cookie `TZSESSID` përpara dhe pas `POST /login` | Vlera e re | PENDING | PENDING | PENDING | `session_regenerate_id(true)` | PENDING | PENDING | G-S04 |
| T5 | Sesioni | A07 | SESS-01 / SESS-06 | Cookie-i "më mbaj mend" nuk pranohet kur është i falsifikuar dhe pas logout (H-05) | Dekodoni me Decoder cookie-n, ndryshoni `uid:2` → `uid:1`, dërgoni pa sesion | Hyrje e refuzuar | PENDING | PENDING | PENDING | Token i rastësishëm në DB | PENDING | PENDING | G-S05 |
| T6 | Sesioni | A05 | SESS-02 | Cookie-i i sesionit ka `HttpOnly` dhe `SameSite` (H-06) | Përgjigja e `GET /` – header `Set-Cookie` | Atributet e pranishme | PENDING | PENDING | PENDING | `session.cookie_httponly=1`, `SameSite=Lax` | PENDING | PENDING | G-S06 |
| T7 | Logjika e biznesit | A04 | BUSL-01 | Çmimi i dërguar nga shfletuesi nuk pranohet (H-07) | `POST /checkout` me `price[3]=0.01` | Totali sipas DB (949,00 €) | PENDING | PENDING | PENDING | Çmimi vetëm nga DB | PENDING | PENDING | G-S07 |
| T8 | Logjika e biznesit | A04 | BUSL-01 | Sasia negative refuzohet (H-08) | `POST /cart/update` me `quantities[5]=-2` | Refuzim ose sasi 1–99 | PENDING | PENDING | PENDING | Validim 1–99 | PENDING | PENDING | G-S08 |
| T9 | Logjika e biznesit | A04 | BUSL-05 | I njëjti kupon nuk aplikohet dy herë (H-09) | `POST /cart/coupon` dy herë me `code=WELCOME10` | Një herë | PENDING | PENDING | PENDING | Kontroll duplikatesh | PENDING | PENDING | G-S12 |
| T10 | Validimi i hyrjes | A03 | INPV-01 | Shenja HTML në kërkim nuk ekzekutohet (H-10) | `GET /shop?q=<b>test123</b>` | `&lt;b&gt;test123&lt;/b&gt;` | PENDING | PENDING | PENDING | `e($q)` | PENDING | PENDING | G-S09 |
| T11 | Validimi i hyrjes | A03 | WSTG-INPV (SQLi) | SQL injection nuk ndryshon pyetjen (H-11) | `GET /shop?q=' OR '1'='1` | 200, pa gabim SQL | PENDING | PENDING | PENDING | Prepared statements | PENDING | PENDING | T-D05 (defence) |
| T12 | Konfigurimi | A05 | WSTG-ERRH | Gabimet nuk shfaqin gjurmë (H-12) | Shkaktoni një gabim dhe krahasoni përgjigjen me `APP_DEBUG=0` | Mesazh i përgjithshëm | PENDING | PENDING | PENDING | `APP_DEBUG=0` | PENDING | PENDING | S-10 (manual) |
| T13 | Konfigurimi | A05 | 4.2.14 / 4.11.9 (WSTG v4.2) | Header-at e sigurisë janë të pranishëm (H-13) | `GET /` – kontrolloni `Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options` | Të tre të pranishëm | PENDING | PENDING | PENDING | Header-at në `index.php` | PENDING | PENDING | G-S11 |
| T14 | API | A05 | CLNT-07 | API nuk reflekton origjinën e huaj me kredenciale (H-14) | `GET /api/profile` me `Origin: https://attacker.example.test` | Pa reflektim | PENDING | PENDING | PENDING | Lista e lejuar | PENDING | PENDING | G-S13 |

**Shënim për kolonën WSTG:** kodet e WSTG (p.sh. CONF-07, CLNT-07, ERRH) duhen verifikuar me lexim të faqes zyrtare të OWASP WSTG para dorëzimit të raportit (shih `REQUIREMENTS.md`, O-05).

## 3. Testet automatike (defensive dhe regresion)

Ekzekutohen brenda kontejnerit `web` (me stack-un e ngritur). Brenda kontejnerit aplikacioni dëgjon te `localhost` në portën 80, prandaj vendoset `TZ_BASE_URL`:

```powershell
docker compose exec -e TZ_BASE_URL=http://localhost web php tests/security_tests.php
```

Rezultatet e ekzekutimit të parë, para rregullimit të mangësive (Docker Desktop 4.103.0, MariaDB 11, PHP 8.3, 2026-12-19):

| Testi | Rezultati | Detaj |
|---|---|---|
| T-D01 … T-D10 (defence) | **PASS (10/10)** | Pas rregullimit të kodit 419 → 403 (shih shënimin më poshtë) |
| G-S01 IDOR | CONFIRMED-GAP | Klienti B hap porosinë e klientit A (status 200) |
| G-S02 admin action | CONFIRMED-GAP | Klienti thërret `/admin/action` (302 në vend të 403) |
| G-S03 mass assignment | CONFIRMED-GAP | Roli i klientit u bë `admin` përmes API-t |
| G-S04 fiksimi i sesionit | CONFIRMED-GAP | ID-ja e sesionit nuk ndryshon pas login-it |
| G-S05 cookie i falsifikuar | CONFIRMED-GAP | `tz_remember` me `uid:1` hyn në llogari (status 200) |
| G-S06 HttpOnly | CONFIRMED-GAP | Cookie-i i sesionit nuk ka `HttpOnly` |
| G-S07 çmimi | CONFIRMED-GAP | Porosia u krijua me çmimin e dërguar nga shfletuesi (0,01 €) |
| G-S08 sasi negative | CONFIRMED-GAP | Sasia `-2` u pranua në shportë |
| G-S09 HTML i reflektuar (XSS i mundshëm) | CONFIRMED-GAP | `<b>test123</b>` shfaqet i paescapuar; ekzekutimi i JavaScript-it nuk u verifikua |
| G-S11 header-at | CONFIRMED-GAP | Mungojnë CSP, X-Frame-Options, X-Content-Type-Options |
| G-S12 kuponi dy herë | CONFIRMED-GAP | WELCOME10 u aplikua 2 herë |
| G-S13 CORS | CONFIRMED-GAP | `Origin` i huaj reflektohet me kredenciale |
| S-10 gabimet e detajuara | MANUAL | Të testohet në Burp (T12) |

Pas rregullimit (commit `56b5ce6`): 10/10 teste defensive PASS dhe 12/12 mangësi NOT-REPRODUCED (shih `docs/burp-results.md`).

**Shënim për rregullimin 419 → 403:** gjatë ekzekutimit të parë, T-D03 dha 500. Shkaku: Apache nuk e njeh kodin 419 dhe e kthen si 500. Kodi ndryshoi në 403 (`app/bootstrap.php`), testi u përditësua, dhe dokumentet u korrigjuan.

Interpretimi: `CONFIRMED-GAP` do të thotë se mangësia ekziston (e pritshme para rregullimit). `NOT-REPRODUCED` do të thotë se mangësia nuk ekziston më.

## 4. Dëshmitë

- Screenshot-et ruhen te `docs/screenshots/burp/` me emrat e formatit `T<nr>-<hapi>-<përshkrimi>.jpg` (p.sh. `T1-before-repeater-200.jpg`). Asnjë token ose fjalëkalim i pamaskuar nuk duhet të jetë në screenshot.
- Raw HTTP i kërkesave/përgjigjeve ruhet te `docs/evidence/` me tokenet e maskuara (`TZSESSID=<masked>`).
- Eksporti i plotë i historisë HTTP të Burp (Proxy > HTTP history > Save items) nuk është kryer. Dëshmitë e papërpunuara te `docs/screenshots/raw/` dhe `docs/evidence/raw/` janë të përjashtuara nga Git.

## 5. Retest

| ID | Rregullimi i aplikuar | Retest (Repeater, para/pas) | Rezultati | Dëshmia |
|---|---|---|---|---|
| T1–T14 | Rregullimet u bënë në commit `56b5ce6` | Retest-i i kryer me `curl` (me asistencë AI) dhe Burp Repeater (shih `docs/burp-results.md`) | 13 teste "Rregulluar"; T11 "Mbrojtur pa ndryshim"; T4 retest i pjesshëm, i konfirmuar nga `G-S04` | `docs/burp-results.md`, `docs/screenshots/burp/` |

Retest-i manual i Dionës Gërxhaliu nuk është dokumentuar veçmas nga ekzekutimet `curl` të asistuara nga AI.

## 6. Rezultatet përfundimtare

Rezultatet e plota të T1–T14 (para dhe pas rregullimit) janë te [docs/burp-results.md](docs/burp-results.md). Tabelat më lart përfaqësojnë planin fillestar; rezultatet e vërejtura janë në atë dokument.

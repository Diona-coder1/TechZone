# SECURITY.md – Mangësitë e qëllimshme dhe kontrollet defensive

> **Rëndësia për detyrën:** kjo listë u commit-ua për herë të parë në `adfbf1e`, para commit-it të rregullimit `56b5ce6`. Git dëshmon këtë rend, por jo vetë kohën e çdo testi: dëshmitë "para" të Burp u commit-uan më vonë me mesazhin "pre-fix". Asnjë mangësi nuk duhet shtuar pasi filloi testimi pa e shënuar si "e gjetur gjatë testimit".

Aplikacioni TechZone është i ndërtuar me praktika të sigurta si bazë (prepared statements, password hashing, CSRF token, kontroll i pronësisë te disa rrugë, escaping i daljes). Mbi këtë bazë janë lënë **13 mangësi të qëllimshme**, të shënuara në kod me komentin `SECURITY-GAP S-xx`. Qëllimi është që studentët t'i testojnë me Burp, t'i dokumentojnë, t'i rregullojnë dhe t'i testojnë përsëri.

## 1. Mangësitë e qëllimshme (S-01 … S-13)

Legjenda e statusit: **Rregulluar** = mangësia u rregullua dhe u verifikua me retest (shih `docs/burp-results.md`); kodi aktual nuk e përmban më.

| ID | Kategoria | OWASP Top 10 (2021) | WSTG | Vendndodhja | Mangësia | Sjellja e sigurt e pritur | Testi automatik | Statusi |
|---|---|---|---|---|---|---|---|---|
| S-01 | Autorizimi (IDOR) | A01 Broken Access Control | ATHZ-04 | `app/controllers.php` → `page_order()` | Porosia lexohet vetëm sipas `id`; nuk krahasohet pronari me përdoruesin e kyçur. | `WHERE id = ? AND user_id = ?`; përndryshe 404. | G-S01 | Rregulluar |
| S-02 | Autorizimi (funksion administrativ) | A01 | ATHZ-02 | `app/controllers.php` → `admin_action()` | Endpoint-i i veprimeve të administratorit kërkon vetëm login, jo rolin admin. | `require_admin()`; përndryshe 403. | G-S02 | Rregulluar |
| S-03 | API – mass assignment | A01 / OWASP API3:2023 (BOPLA) | BUSL-01 / ATHZ-03 | `app/controllers.php` → `api_profile()` | Whitelist-i përfshin `role`, kështu një klient mund të bëhet admin. | Përditësohen vetëm `full_name`, `phone`, `address`. | G-S03 | Rregulluar |
| S-04 | Sesioni (fiksimi i sesionit) | A07 Identification and Authentication Failures | SESS-03 | `app/controllers.php` → `login_submit()` | ID-ja e sesionit nuk rigjenerohet pas login-it. | `session_regenerate_id(true)` para ruajtjes së `user_id`. | G-S04 | Rregulluar |
| S-05 | Sesioni (cookie "më mbaj mend") | A07 | SESS-01 / SESS-06 | `app/bootstrap.php` → `current_user()`; `logout_submit()` | Cookie `tz_remember` = base64("uid:<id>"), i pa-nënshkruar, nuk kontrollohet në DB dhe nuk fshihet në logout. | Token i rastësishëm, i ruajtur me hash në DB, i fshirë në logout. | G-S05 | Rregulluar |
| S-06 | Sesioni (atributet e cookie) | A05 Security Misconfiguration | SESS-02 | `app/bootstrap.php` | Cookie i sesionit nuk ka `HttpOnly` dhe `SameSite`. | `HttpOnly=1`, `SameSite=Lax`, `Secure` kur përdoret HTTPS. | G-S06 | Rregulluar |
| S-07 | Logjika e biznesit (çmimi) | A04 Insecure Design | BUSL-01 | `app/views/checkout.php`, `app/controllers.php` → `checkout_place()` | Çmimet e dërguara nga shfletuesi zëvendësojnë çmimet e bazës së të dhënave. | Çmimi merret vetëm nga DB. | G-S07 | Rregulluar |
| S-08 | Logjika e biznesit (sasia) | A04 | BUSL-01 | `app/controllers.php` → `cart_update()`; `database/schema.sql` | Sasia negative dhe zero pranohen; porosia mund të ketë total negativ. | Sasia 1–99 (të validuar); `CHECK (quantity > 0)` dhe `CHECK (total >= 0)`. | G-S08 (shporta) | Rregulluar |
| S-09 | Validimi i hyrjes (HTML i reflektuar; XSS i mundshëm) | A03 Injection | INPV-01 | `app/views/shop.php` | Termi i kërkimit shfaqet pa escaping; ekzekutimi i JavaScript-it nuk është verifikuar. | `e($q)`; HTML nuk shfaqet si markup aktiv. | G-S09 | Rregulluar |
| S-10 | Konfigurimi (gabime të detajuara) | A05 | WSTG-ERRH (kontrollo referencën zyrtare) | `.env.example` (`APP_DEBUG=1`), `public/index.php` | Me `APP_DEBUG=1` shfaqen gjurmët e gabimeve (file, line, trace). | `APP_DEBUG=0`; mesazh i përgjithshëm. | Manual (Burp) | Rregulluar |
| S-11 | Konfigurimi (header-at e sigurisë) | A05 | 4.2.14 / 4.11.9 (WSTG v4.2) | `public/index.php` | Mungojnë CSP, X-Frame-Options, X-Content-Type-Options. | Këto header-a dërgohen për çdo përgjigje. | G-S11 | Rregulluar |
| S-12 | Logjika e biznesit (kuponët) | A04 | BUSL-05 | `app/controllers.php` → `cart_coupon()` | I njëjti kupon mund të shtohet disa herë. | Kupon i njëjtë vetëm një herë; një kupon për porosi. | G-S12 | Rregulluar |
| S-13 | API – CORS | A05 | CLNT-07 (kontrollo referencën) | `app/controllers.php` → `api_profile()` | Çdo `Origin` reflektohet me `Allow-Credentials: true`. | Lista e lejuar e origjinave të besuara. | G-S13 | Rregulluar |

**Kategoritë e mbuluara:** Autorizimi (S-01, S-02), Sesioni (S-04, S-05, S-06), Logjika e biznesit (S-07, S-08, S-12), Validimi i hyrjes (S-09), Konfigurimi (S-10, S-11), API (S-03, S-13). Kërkesa minimale ishte 10 mangësi nga ≥3 kategori: **plotësohet**.

## 2. Kontrollet defensive (që funksionojnë sot)

C-01 … C-10 testohen nga `tests/security_tests.php` me rezultat **PASS** (10/10). C-11 … C-13 verifikohen manualisht ose me leximin e skemës, jo me test automatik.

| ID | Kontrolli | Pse ekziston | Testi |
|---|---|---|---|
| C-01 | Redirect për përdoruesit e paidentifikuar në faqet private | Mbron historinë e porosive dhe profilin nga vizitorët anonimë | T-D01 |
| C-02 | Kontrolli i rolit në faqen e administratorit | Customer nuk sheh dashboard-in admin | T-D02 |
| C-03 | Token CSRF për çdo formular POST | Kërkesat me origjinë të huaj refuzohen (403) | T-D03 |
| C-04 | Metoda HTTP e kontrolluar për rrugët | Rrugët POST nuk ekzekutohen me GET (405) | T-D04 |
| C-05 | Prepared statements (PDO, emulation off) | Input-i nuk bëhet SQL; SQL injection nuk ndryshon kërkesën | T-D05 |
| C-06 | Validim i fjalëkalimit (min. 8 karaktere) dhe emailit | Parandalon llogari të dobëta dhe emaile të pavlefshme | T-D06 |
| C-07 | Verifikimi me `password_verify` dhe hash `password_hash` | Fjalëkalimet nuk ruhen në tekst të qartë | T-D07 |
| C-08 | Gabim 404 për produkte të panjohura | Nuk zbulohet ekzistenca e të dhënave | T-D08 |
| C-09 | API profile kërkon login (401) | Të dhënat e përdoruesit nuk jepen anonimisht | T-D09 |
| C-10 | Kupon i panjohur refuzohen | Kuponët validohen në DB (aktiv, skadimi, limiti i përdorimeve) | T-D10 |
| C-11 | Kontrolli i stokut në checkout | Sasia më e madhe se stoku refuzohet (për sasi pozitive) | Manual |
| C-12 | Transaksion në checkout (`beginTransaction` / `rollBack`) | Porosia, artikujt dhe stoku ruhen ose nuk ruhen të gjitha | Manual |
| C-13 | Constraint-et në DB: `price > 0`, `stock >= 0`, FK, `UNIQUE(email)`, ENUM roli | Integriteti i të dhënave edhe kur app-i gabon | Manual (schema) |

## 3. Lista e hipotezave defensive (checklist)

Hipotezat shkruhen para testimit. Çdo hipotezë lidhet me një test ose me një mangësi.

| Hip. | Kategoria | Hipoteza | Lidhur me |
|---|---|---|---|
| H-01 | Autorizimi | Një klient nuk mund të hapë porosinë e një klienti tjetër | S-01 |
| H-02 | Autorizimi | Një klient nuk mund të thërrasë veprimet e administratorit | S-02 |
| H-03 | Autorizimi | Një klient nuk mund të ndryshojë rolin e vet përmes API-t | S-03 |
| H-04 | Sesioni | ID-ja e sesionit ndryshon pas login-it | S-04 |
| H-05 | Sesioni | Cookie-t e sesionit nuk pranohen pas logout-it | S-05 |
| H-06 | Sesioni | Cookie-t e sesionit kanë `HttpOnly` dhe `SameSite` | S-06 |
| H-07 | Logjika e biznesit | Çmimi i porosisë merret nga serveri, jo nga shfletuesi | S-07 |
| H-08 | Logjika e biznesit | Sasia negative ose zero refuzohet | S-08 |
| H-09 | Logjika e biznesit | I njëjti kupon nuk aplikohet dy herë | S-12 |
| H-10 | Validimi i hyrjes | Termi i kërkimit i reflektuar nuk ekzekuton HTML | S-09 |
| H-11 | Validimi i hyrjes | Input-i SQL nuk ndryshon pyetjen | C-05 |
| H-12 | Konfigurimi | Gabimet nuk shfaqin gjurmë në produksion | S-10 |
| H-13 | Konfigurimi | Header-at e sigurisë janë të pranishëm | S-11 |
| H-14 | API | API nuk reflekton origjina të pa-besuara me kredenciale | S-13 |

Hipotezat H-01 deri H-14 mbulojnë 6 kategoritë e kërkuara: autorizimi, sesioni, logjika e biznesit, validimi i hyrjes, konfigurimi dhe API.

## 4. Ndarja: defensive kundrejt simuluara

- **Kontrollet defensive** (C-01 … C-13) janë pjesë e kodit të sigurt dhe kanë teste automatike.
- **Mangësitë S-01 … S-13** u krijuan qëllimisht për demonstrim në Burp. Pas testimit u rregulluan (commit `56b5ce6`) dhe kodi aktual nuk i përmban më.
- Rregullimi bëhet sipas kolonës "Sjellja e sigurt" dhe testohet përsëri (retest). Rezultatet e retest-it janë te `docs/burp-results.md`.

## 5. Kufizimet e kësaj liste

- Aplikacioni vepron vetëm në mjedis lokal (`127.0.0.1`), me të dhëna fiktive.
- Nuk ka HTTPS lokal; `HSTS` nuk ka kuptim pa TLS dhe nuk kërkohet për S-11.
- Nuk ka rate limiting në login; kjo nuk është mangësi e listuar, por duhet përmendur në raport si kufizim.
- Testimi manual në Burp Suite u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu). Ekzekutimet `curl` u kryen me asistencë AI dhe janë të ndara nga testimi manual.
- Vlerat CVSS (pikët dhe vektorët) nuk janë llogaritur në këtë dokument; shih `docs/finding-template.md`.

# Modulet e Burp Suite – udhëzues për testimin e TechZone

Ky dokument përshkruan katër modulet e kërkuara nga detyra (Target / Site map, Proxy, Repeater, Comparer), marrëdhënien mes tyre dhe zinxhirët e testimit për TechZone. Testimi manual i hapave u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu); ekzekutimet e kërkesave `curl` u kryen me asistencë AI dhe janë të shënuara si të tilla. Shih `docs/burp-results.md`. Rezultatet nuk shkruhen këtu.

## 1. Tabela e moduleve

| Module | Purpose | Input from | Output to |
|---|---|---|---|
| **Target / Site map** | Vendos scope-in (vetëm `localhost:8080`) dhe tregon hartën e aplikacionit: URL-të, metodat dhe parametrat e zbuluar. | Trafiku i kapur nga Proxy; konfigurimi i scope-it nga përdoruesi. | Proxy (filtrimi i trafikut); Repeater (kërkesa të ruajtura nga harta); Comparer (përgjigjet për krahasim, nëpërmjet "Send to Comparer"). |
| **Proxy** | Ndërmjetëson trafikun mes shfletuesit dhe serverit; kap, ndalon dhe ndryshon kërkesat; ruan historinë HTTP. | Shfletuesi (i konfiguruar me proxy `127.0.0.1:8081`; TechZone përdor portin 8080). | Target / Site map (historia); Repeater ("Send to Repeater"); Decoder; Comparer; Logger/HTTP history. |
| **Repeater** | Dërgon përsëri një kërkesë të modifikuar, pa e ripërsëritur veprimin në shfletues; krahason përgjigjet para dhe pas ndryshimit. | Proxy / Target (kërkesa e kopjuar); Decoder (vlerat e kodifikuara). | Comparer (përgjigjet); Decoder (vlera e re për kodim); shfletuesi nuk preket. |
| **Comparer** | Krahason dy kërkesa ose përgjigje byte për byte ose fjalë për fjalë; nxjerr ndryshimet. | Repeater ("Send to Comparer"); Proxy (historia). | Përdoruesi (vendimi i ndryshimit); Decoder nuk përdoret këtu. |

Module shtesë që mund të përdoren sipas detyrës: **Decoder** (dekodimi i cookie-ve base64, p.sh. `tz_remember`) dhe **Intruder** (vetëm për objektin A, në testet e lejuara). Për TechZone, Intruder nuk nevojitet në zinxhirët kryesorë.

## 2. Strukturë e një kërkese dhe përgjigjeje normale

Shembull i një kërkese për të parë porosinë:

```http
GET /orders/1052 HTTP/1.1                       <- metoda, URL-ja, versioni
Host: localhost:8080                             <- header
User-Agent: Mozilla/5.0 ...                      <- header
Accept: text/html                                <- header
Cookie: TZSESSID=<vlera e sesionit, e maskuar>   <- cookie (token sesioni)
                                                 <- rreshti bosh ndan header-at nga body-ja
```

Përgjigja:

```http
HTTP/1.1 200 OK                                  <- versioni dhe kodi i statusit
Content-Type: text/html; charset=UTF-8           <- header
Set-Cookie: TZSESSID=...; path=/                 <- cookie-t e vendosura nga serveri
                                                 <- rresht bosh
<!DOCTYPE html> ...                              <- body (HTML)
```

Elementet që do të shpjegoni në raport:
- **Metoda:** `GET` lexon, `POST` dërgon të dhëna (formularët), `PUT`/`PATCH` përditësojnë (API profile përdor `POST` me JSON).
- **URL dhe parametrat:** `/orders/1052` (parametër në shteg), `/shop?q=...&sort=...` (parametra query), body i formularit (`application/x-www-form-urlencoded`), body JSON (`/api/profile`).
- **Cookie dhe token:** `TZSESSID` identifikon sesionin; `_csrf` është token CSRF që vjen në formulare.
- **Kodet e statusit:** 200 (OK), 302 (redirect, p.sh. te `/login`), 401 (pa autentikim JSON), 403 (ndalim, përfshirë token CSRF të munguar ose të skaduar), 404 (nuk u gjet), 405 (metodë e gabuar).
- **Body-ja:** HTML për faqet, JSON për `/api/*`.

## 3. Zinxhirët e moduleve (kërkesa: të paktën 3–4 module)

Çdo zinxhir ka daljen e një moduli si hyrje të tjetrit.

**Zinxhiri A – Autorizimi me dy llogari (T1, T2, T3):**
Proxy (kap `GET /orders/{id}` me llogarinë A) → Repeater (ndryshon ID-në ose kopjon cookie-n e B) → Comparer (krahason përgjigjen e A dhe B).

**Zinxhiri B – Token i falsifikuar (T5):**
Proxy (kap cookie-n `tz_remember`) → Decoder (base64 decode → `uid:2`, ndrysho në `uid:1`, base64 encode) → Repeater (dërgo kërkesën pa cookie-n e sesionit) → Comparer (krahason me përgjigjen e kërkesës së pastër).

**Zinxhiri C – Logjika e biznesit (T7, T8, T9):**
Proxy (kap `POST /checkout` ose `POST /cart/update`) → Repeater (ndrysho `price[...]` ose `quantities[...]`) → Comparer (krahason faqen e porosisë/shportës para dhe pas).

**Zinxhiri D – Validimi dhe konfigurimi (T10, T13, T14):**
Proxy (kap `GET /shop?q=...`) → Repeater (shto marker-in `<b>test123</b>`) → Comparer (kontrollo nëse shfaqet i paescapuar); paralelisht Proxy → Repeater (`Origin` i huaj) për T14.

**Zinxhiri E – Sesioni (T4, T6):**
Proxy (kap `GET /login` dhe `POST /login`) → Comparer (krahason vlerën e `TZSESSID` përpara dhe pas login-it) dhe Repeater për kontrollin e header-ave `Set-Cookie`.

## 4. Cilësimet e Burp për projektin

1. **Target > Scope:** shtoni `http://localhost:8080` dhe aktivizoni "Use advanced scope control" për të përjashtuar çdo host tjetër.
2. **Proxy > Options:** dëgjimi në `127.0.0.1:8081`. Porti 8080 është i zënë nga TechZone (Docker), kështu që Burp nuk përdor portin e paracaktuar 8080.
3. **Shfletuesi:** konfiguroni proxy-n `127.0.0.1:8081` vetëm për këtë profil.
4. **Proxy > HTTP history:** aktivizoni kolonën "Time" për datën dhe orën.
5. **Mos përdorni** Burp Scanner, Intruder ose Sequencer në live capture për objektin A, përveç nëse instruktori e lejon shprehimisht (shih rregullat në Project_Requirements).
6. **Ruajtja e dëshmive:** Proxy > HTTP history > zgjidhni kërkesat > "Save items" → `docs/evidence/raw/` (e përjashtuar nga Git).

## 5. Checklist i screenshot-eve për laboratorin

Për çdo test (T1–T14) ruani screenshot-et sipas emrit `T<nr>-<modul>-<hap>.png` në `docs/screenshots/`.

| Nr. | Screenshot | Çfarë duhet të duket | Statusi |
|---|---|---|---|
| S1 | Target > Scope | Scope-i `localhost:8080` i aktivizuar | ✔ `B01-target-scope.jpg` |
| S2 | Target > Site map | Harta me `/orders`, `/cart`, `/checkout`, `/api/profile` | ✔ `B02-target-sitemap.jpg` |
| S3 | Proxy > Intercept | Kërkesa e kapur e `GET /orders/{id}` | ☐ (nuk ka screenshot) |
| S4 | Proxy > HTTP history | Lista me kohë (Time) e kërkesave të ruajtura | ✔ `B03-proxy-http-history.jpg` (pa kolonën Time të verifikuar) |
| S5 | Decoder | Dekodimi i cookie-t `tz_remember` | ☐ (nuk ka screenshot) |
| S6 | Repeater (para) | Kërkesa dhe përgjigja origjinale, parametri i theksuar | ✔ `T1-before-repeater-200.jpg` |
| S7 | Repeater (pas) | Kërkesa e modifikuar dhe përgjigja, parametri i theksuar | ✔ `T1-after-repeater-404.jpg` |
| S8 | Comparer | Krahasimi i dy përgjigjeve (llogaria A dhe B) | ✔ `T1-comparer-200-vs-404.jpg` |
| S9 | Përgjigjia e shfletuesit | Pamja e faqes së prekur (p.sh. porosia e tjetrit) | ✔ `T1-owner-lind-200.jpg` |
| S10 | Retest (pas rregullimit) | Repeater – kërkesa e njëjtë, rezultati i ri | ✔ vetëm për T1 (`T1-after-repeater-404.jpg`) |

Për secilin screenshot: kërkesa dhe përgjigja janë të dukshme, parametri i ndryshuar është i theksuar, dhe token-et e sesionit janë të maskuara.

## 6. Rregulla etike dhe të testimit

- Testoni vetëm `localhost` dhe vetëm llogaritë e krijuara për këtë projekt.
- Nuk ka pagesa reale: checkout është i simuluar.
- Mos publikoni dëshmi me token-e të pamaskuara; maskoni `TZSESSID` dhe `tz_remember`.

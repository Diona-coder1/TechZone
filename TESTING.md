# TESTING.md – Tabela e testeve dhe dëshmitë

> Statusi i çdo rezultati **Actual result** dhe **Retest** është **PENDING** derisa studentët ta kryejnë testin në Burp Suite. Asnjë rezultat nuk është shkruar paraprakisht.

## 1. Mjedisi i testimit

| Element | Vlera |
|---|---|
| Objekti i testimit | TechZone (aplikacion i ndërtuar me AI, Opsioni A) |
| URL lokale | `http://localhost:8080` |
| Versioni i aplikacionit | Versioni i commit-it të fundit para testimit (regjistroni `git rev-parse --short HEAD`) |
| PHP / DB | PHP 8.3 (Apache), MariaDB 11 (Docker) |
| Burp Suite | Versioni: `_________` (plotësoni) |
| Shfletuesi | `_________` (plotësoni) |
| Llogaritë e testimit | `lind.krasniqi@example.test` (customer), `arta.hoxha@example.test` (customer), `admin@techzone.test` (admin) – fjalëkalimet në `.env` lokal |
| Data dhe ora e testimit | `_________` |

## 2. Tabela e testeve

Kolonat sipas shabllonit të detyrës. Kolona **Automatizuar** tregon nëse ekziston test në `tests/security_tests.php`; ai nuk zëvendëson testin manual në Burp.

| ID | Kategoria | OWASP Top 10 | WSTG | Hipoteza (shkruhet para testimit) | Ndryshimi në kërkesë | Rezultati i pritur | Actual result | Konkluzioni | Rreziku | Rekomandimi | Retest | Screenshot | Automatizuar |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| T1 | Autorizimi | A01 | ATHZ-04 | Porosia e klientit B nuk hapet nga klienti A (H-01) | `GET /orders/{id}` me ID të porosisë së klientit tjetër | 404 | PENDING | PENDING | PENDING | Kontrolli `user_id = ?` | PENDING | PENDING | G-S01 |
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
| T13 | Konfigurimi | A05 | CONF-07 | Header-at e sigurisë janë të pranishëm (H-13) | `GET /` – kontrolloni `Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options` | Të tre të pranishëm | PENDING | PENDING | PENDING | Header-at në `index.php` | PENDING | PENDING | G-S11 |
| T14 | API | A05 | CLNT-07 | API nuk reflekton origjinën e huaj me kredenciale (H-14) | `GET /api/profile` me `Origin: https://attacker.example.test` | Pa reflektim | PENDING | PENDING | PENDING | Lista e lejuar | PENDING | PENDING | G-S13 |

**Shënim për kolonën WSTG:** kodet e WSTG (p.sh. CONF-07, CLNT-07, ERRH) duhen verifikuar me lexim të faqes zyrtare të OWASP WSTG para dorëzimit të raportit (shih `REQUIREMENTS.md`, O-05).

## 3. Testet automatike (defensive dhe regresion)

Ekzekutohen brenda kontejnerit `web` (me stack-un e ngritur). Brenda kontejnerit aplikacioni dëgjon te `localhost` në portën 80, prandaj vendoset `TZ_BASE_URL`:

```powershell
docker compose exec -e TZ_BASE_URL=http://localhost web php tests/security_tests.php
```

Rezultatet e para ekzekutimit nuk janë regjistruar ende (Docker nuk është instaluar në makinën e zhvillimit). Rezultati do të shtohet këtu pas verifikimit:

| Testi | Rezultati | Data |
|---|---|---|
| T-D01 … T-D10 (defence) | PENDING | — |
| G-S01 … G-S13 (gap) | PENDING | — |

Interpretimi: `CONFIRMED-GAP` do të thotë se mangësia ekziston (e pritshme para rregullimit). `NOT-REPRODUCED` do të thotë se mangësia nuk ekziston më.

## 4. Dëshmitë

- Screenshot-et ruhen te `docs/screenshots/` me emrin `T<nr>-<modul>-<hap>.png` (p.sh. `T1-repeater-before.png`). Asnjë token ose fjalëkalim i pamaskuar nuk duhet të jetë në screenshot.
- Raw HTTP i kërkesave/përgjigjeve ruhet te `docs/evidence/` me tokenet e maskuara (`TZSESSID=***`).
- Historia HTTP eksportohet me datë dhe orë (Proxy > HTTP history > Save items) te `docs/evidence/raw/` (e përjashtuar nga Git).

## 5. Retest

| ID | Rregullimi i aplikuar | Retest (Repeater, para/pas) | Rezultati | Dëshmia |
|---|---|---|---|---|
| — | PENDING (pas testimit manual) | PENDING | PENDING | PENDING |

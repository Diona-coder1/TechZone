# Rezultatet e demonstrimeve në Burp Suite (T1–T14)

> **Atribuimi:** testimi manual në Burp Suite Community u realizua nga **Diona Gërxhaliu** në një mjedis lokal dhe të kontrolluar (sipas deklaratës së Dionës Gërxhaliu). Ekzekutimet e kërkesave me `curl` përmes Burp proxy (`127.0.0.1:8081`) u kryen me **asistencë AI** dhe janë të ndara nga testimi manual; kërkesat u kontrolluan në Burp HTTP history dhe Repeater. Vetëm rezultatet e vërejtura realisht janë shkruar. Asnjë screenshot nuk është krijuar artificialisht.

**Mjedisi:** Burp Suite Community v2026.3.3 (Temporary Project), listener `127.0.0.1:8081`, aplikacioni `http://localhost:8080` (Docker), llogaritë demo: `lind.krasniqi@example.test`, `arta.hoxha@example.test`, `admin@techzone.test`.

**Versioni i testuar:** para dhe pas rregullimit. Rregullimi u commit-ua te `56b5ce6`; dëshmitë e Burp për T1 janë te `cb32210` (screenshot-et) dhe `1290898` (rezultati). Historia e plotë e commit-eve është në `git log`.

| ID | Testi | Para rregullimit (rezultati i vërejtur) | Statusi | Pas rregullimit (retest) | Statusi |
|---|---|---|---|---|---|
| T1 | IDOR – klienti B hap porosinë e klientit A | `200`, "Porosia #5", porosia e `lind` u shfaq te `arta` | **Vulnerable** | `404` | **Rregulluar** |
| T2 | Klienti thërret `POST /admin/action` | `302` (veprimi u pranua) | **Vulnerable** | `403` | **Rregulluar** |
| T3 | Mass assignment – `{"role":"admin"}` te `/api/profile` | Përgjigja: `"role":"admin"` | **Vulnerable** | `"role":"customer"` | **Rregulluar** |
| T4 | Session fixation – ID-ja e sesionit pas login | ID-ja e sesionit nuk ndryshoi | **Vulnerable** (`G-S04`) | Ndryshon (`session_regenerate_id`) | **Rregulluar** |
| T5 | Cookie `tz_remember` i falsifikuar (`uid:1`, base64) | `200` (u hyr si përdorues) | **Vulnerable** | `302` në login | **Rregulluar** |
| T6 | Cookie-t e sesionit: `HttpOnly` | Mungon `HttpOnly` | **Vulnerable** | `HttpOnly; SameSite=Lax` | **Rregulluar** |
| T7 | Çmimi i manipuluar në checkout (`price[3]=0.01`) | Porosia shfaq `0,01 €` | **Vulnerable** | Porosia shfaq çmimin real (949,00 €), `0,01 €` nuk shfaqet | **Rregulluar** |
| T8 | Sasi negative në shportë (`-2`) | Vlera `-2` u ruajt, nëntotali `-1.898,00 €` (−2 × 949,00 €) | **Vulnerable** | `-2` refuzohet, sasia mbetet pozitive | **Rregulluar** |
| T9 | Kuponi `WELCOME10` i aplikuar dy herë | U aplikua 2 herë (zbritje 20%, totali 759,20 €) | **Vulnerable** | U aplikua 1 herë (zbritje 10%, totali 854,10 €) | **Rregulluar** |
| T10 | Reflektim HTML: `q=<b>test123</b>` në `/shop` (XSS i mundshëm; ekzekutimi i JavaScript-it nuk u verifikua) | Shfaqet e papërpunuar: `<b>test123</b>` | **Vulnerable** (HTML i reflektuar) | Shfaqet e koduar, nuk ka HTML aktiv | **Rregulluar** |
| T11 | SQL injection: `q=' OR '1'='1` | `200`, pa gabim SQL, por kërkesa është me parametra (prepared statements) | **Nuk u konfirmua** (mbrojtur) | `200`, e njëjta sjellje | Mbrojtur (pa ndryshim) |
| T12 | Gabimet me detaje (`APP_DEBUG=1`), kërkesa `GET /shop` me bazën e të dhënave të ndalur | Gjurmë e plotë e PDOException-it (`500`) | **Vulnerable** | Mesazh i përgjithshëm, pa gjurmë (`500`) | **Rregulluar** |
| T13 | Header-at e sigurisë (CSP, X-Frame-Options, nosniff) | Asnjë header | **Vulnerable** | 3 header-at janë prezentë | **Rregulluar** |
| T14 | CORS me `Origin: https://attacker.example.test` | Reflektohet me `Allow-Credentials: true` | **Vulnerable** | Nuk kthehet header CORS | **Rregulluar** |

## Shënime të rëndësishme

- **T4:** retest-i në Burp u bë me kërkesën e dytë me CSRF të pavlefshëm, prandaj nuk ishte test i plotë. Rezultati i plotë (login i vlefshëm, ID-ja e sesionit krahasohet) është në testin automatik `G-S04`, i cili kaloi si **NOT-REPRODUCED**.
- **T10 dhe T11:** kërkesat u dërguan me `curl` dhe jo me shfletues; XSS nuk u testua në shfletues të vërtetë. Për T10 rezultati i vërejtur është HTML i reflektuar; ekzekutimi i JavaScript-it nuk u verifikua, prandaj klasifikohet si XSS i mundshëm.
- **T12 (S-10):** u krye. `/orders/abc` nuk prodhon gabim (rruga kërkon numër dhe kthen 404), prandaj gabimi u shkaktua duke ndaluar kontejnerin e `db` përkohësisht. Me `APP_DEBUG=1` u shfaq gjurma e plotë; me `APP_DEBUG=0` mesazhi u kthye i përgjithshëm. Dëshmitë: `docs/evidence/T12-raw-http-debug-trace.txt` dhe `T12-after-raw-http-generic-error.txt`. Screenshot-et e Burp për T12 u kapën më 2026-12-19 me Burp Repeater: `T12-before-debug.png` (500 me gjurmë PDOException, me `APP_DEBUG=1` dhe `db` i ndaluar) dhe `T12-after-debug.png` (200 OK, dyqani normal, me `APP_DEBUG=0` pasi `db` u rikthye). **Kujdes:** `T12-after-debug.png` nuk është krahasim i drejtë, sepse `db` ishte rikthyer. Krahasimi i drejtë (njëjtë gjendje `db`-je, `APP_DEBUG=0`) është dëshmia raw `docs/evidence/T12-after-raw-http-generic-error.txt`: 500 me mesazh të përgjithshëm, pa gjurmë. Të dyja janë te `docs/screenshots/burp/`, me vlerën e cookie-t të maskuar, dhe janë në raport si figurat 43–44.
- **Llogaritë demo:** T3 ndryshoi rolin e `lind` në `admin` dhe u rikthye në `customer` me SQL. Llogaritë `tz-mass-*` u krijuan nga testet automatike dhe kanë `role=customer`.
- **Dëshmitë:** screenshot-et e Burp për T1–T11 dhe T13–T14 janë te `docs/screenshots/burp/` (T12: dy screenshot-et `T12-before-debug.png` dhe `T12-after-debug.png` u shtuan më vonë). Për T1, përgjigjja "para" (200) ekziston vetëm si screenshot (`T1-before-repeater-200.jpg`); te `docs/evidence/raw-http-masked.txt` ruhet vetëm përgjigjja pas rregullimit (404). Në raport, Shtojca A e T1 përmban ekstraktin e dukshëm nga ai screenshot. Dëshmitë e papërpunuara te `docs/screenshots/raw/` janë të gitignoruara. Trafiku i plotë i Burp nuk është eksportuar.

## Testet automatike (pas rregullimit)

`docker compose exec -e TZ_BASE_URL=http://localhost web php tests/security_tests.php`

- 10/10 teste mbrojtëse: **PASS** (`Defence failures: 0`)
- 12/12 mangësi (G-S01…G-S13 pa S-10): **NOT-REPRODUCED**

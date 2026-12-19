# PROGRESS.md – Ecuria e projektit TechZone

Data e përditësimit: 2026-12-19

Legjenda: ✅ = e kryer dhe e dëshmuar (në repository ose në raportin final) · ⏳ = pjesërisht · ⬜ = e hapur.

## Faza 0 – Analiza e kërkesave ✅
- ✅ Leximi i `Project_Requirements.pdf` (dhe `Project_Requirements.docx` si version tjetër) dhe i shablloni `Shablloni_Seminar_Paper_2026_UP.docx`.
- ✅ Krijimi i `REQUIREMENTS.md` (lista e kërkesave, statuset, automatizuar kundrejt manual).
- ✅ Ruajtja e prompt-it origjinal: `docs/prompts/01-initial-prompt.md`.
- ✅ Krijimi i strukturës së dosjeve sipas propozimit të grupit.
- ✅ Vendimet për konfliktet e kërkesave (shih `REQUIREMENTS.md` §7).

## Faza 1 – Mjedisi dhe skeleti i repository ✅
- ✅ Dosjet: `app/`, `public/`, `database/`, `docker/`, `tests/`, `bin/`, `docs/`.
- ✅ Docker Desktop 4.103.0 dhe Git janë në përdorim (dokumentuar te `TESTING.md` §3).
- ✅ `git init` dhe commit-et e para; `origin/main` përmban commit-in më të fundit (`9505b40`), i shtyrë me miratim.
- ✅ `README.md`, `.env.example`, `.gitignore`, `.dockerignore`, `.gitattributes`, `docker-compose.yml`, `docker/php/Dockerfile`.
- ✅ Repository është publike: `https://github.com/Diona-coder1/TechZone` u hap pa autentikim (HTTP 200, verifikuar më 2026-12-19).

## Faza 2 – Aplikacioni ⏳
- ✅ Skema e databazës (`database/schema.sql`): users, categories, products, coupons, orders, order_items; constraint-et CHECK, FK, UNIQUE.
- ✅ Seed (`database/seed.sql`): 26 produkte, 7 kategori, 3 kupona (fiktive).
- ✅ Bërthama PHP: `app/bootstrap.php`, router te `public/index.php`, PDO me prepared statements, CSRF token, helper për escaping.
- ✅ Autentikimi: regjistrim, login/logout.
- ✅ Katalogu: lista, kërkimi, filtrimi, renditja, detajet e produktit, imazhe SVG.
- ✅ Shporta, kuponët, checkout i simuluar, historia dhe detajet e porosive.
- ✅ Profili dhe redaktimi, API JSON (`/api/products`, `/api/profile`).
- ✅ Paneli i administratorit: dashboard, produkte, kategori, porosi, përdorues, kupona.
- ✅ Dizajni: CSS me paletë dark navy / white / electric blue, responsive, hero section.
- ✅ Docker: aplikacioni u ndërtua dhe u ekzekutua në Docker (`docker compose up -d --build`), me `db` dhe `web`.
- ⬜ Verifikimi i plotë i ndërfaqes në shfletues (çdo buton dhe formular) – shih A-12 te `REQUIREMENTS.md`.

## Faza 3 – Testet dhe dokumentimi i sigurisë ⏳
- ✅ Testet automatike HTTP në `tests/security_tests.php`: 10 defensive (T-D01…T-D10) dhe 12 gap (G-S01…G-S13 pa S-10). Ekzekutimi në Docker: 10/10 PASS; gap-et ishin CONFIRMED para rregullimit dhe NOT-REPRODUCED pas tij (`TESTING.md` §3, `docs/burp-results.md`).
- ✅ `TESTING.md` – tabela e 14 testeve me hipotezat dhe rezultatet e pritura (plani), dhe lidhja te rezultatet.
- ✅ `SECURITY.md` – 13 mangësi, 13 kontrolle defensive, 14 hipoteza.
- ✅ `docs/burp-modules.md` – Target/Site map, Proxy, HTTP history, Repeater, Comparer; zinxhirët e moduleve; checklist screenshot-esh.
- ✅ `docs/finding-template.md` – template për gjetjet (CVSS, vektori, ndikimi, rregullimi, verifikimi).
- ✅ Vlerat CVSS v3.1 (vektorët dhe pikët bazë) për T1, T2, T7, T8, T9, T10 dhe T14 u rillogaritën dhe përputhen (`docs/report/work/` dhe raporti, Tabela 6).
- ⏳ Kodet WSTG: CONF-07 u hoq nga T13 dhe S-11 (në WSTG v4.2 është HSTS, §4.2.7); header-at tani referohen te §4.2.14 dhe §4.11.9. ID-të e tjera (CLNT-07, ERRH, etj.) ende për t'u verifikuar në faqen zyrtare.

## Faza 4 – Testimi në Burp Suite ⏳
- ✅ Testimi manual në Burp Suite Community u realizua nga Diona Gërxhaliu në një mjedis lokal dhe të kontrolluar (sipas deklaratës së Dionës Gërxhaliu). Ekzekutimet e kërkesave `curl` përmes Burp proxy (`127.0.0.1:8081`) u kryen me asistencë AI dhe janë të ndara nga testimi manual. Rezultatet: `docs/burp-results.md`.
- ✅ Screenshot-et e Burp për të 14 testet dhe për scope/site map/history (`docs/screenshots/burp/`). Për T12 u kapën dy screenshot-e (`T12-before-debug.png`, `T12-after-debug.png`) dhe janë në raport, Shtojca A, figurat 43–44.
- ✅ Moduli i tabelës së Burp (Target, Site map, Proxy, HTTP history, Repeater, Comparer) është në raport, 3.4.
- ✅ Testimi manual në Burp Suite nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu). Hipoteza e shkruar para testimit nuk verifikohet nga Git; shih `TESTING.md`.
- ⬜ Zinxhirët e moduleve (R-09) dhe krahasimi i dy llogarive në Comparer për të gjitha testet (R-19).
- ⬜ Ruajtja e historisë HTTP me datë dhe orë (R-20); eksporti i plotë nuk është kryer.

## Faza 5 – Rregullimi dhe retest ✅ (me kufizime)
- ✅ Rregullimi i mangësive: commit `56b5ce6` ("Fix documented security gaps and record Burp retest results"); gjendja para tij është `1290898`.
- ✅ Retest i T1–T14 është regjistruar te `docs/burp-results.md`: 13 teste "Rregulluar" (T1–T10, T12, T13, T14), T11 "Mbrojtur pa ndryshim".
- ⏳ T4: retest-i në Burp nuk ishte i plotë (kërkesa e dytë kishte CSRF të pavlefshëm). Testi automatik `G-S04` e konfirmoi rregullimin.
- ⬜ Retest-i manual nga studentët.
- ⬜ `docs/retesting/` është bosh; rezultatet e retest-it janë te `docs/burp-results.md`.

## Faza 6 – Raporti teknik (.docx) ✅ (me kufizime)
- ✅ Raporti final në [Word](docs/report/TechZone%20final.docx) dhe [PDF](docs/report/TechZone%20final.pdf) ka 52 faqe. Shtojca A zë 17 faqe. Secilit student i takojnë 12 faqe.
- ✅ Abstrakti: 235 fjalë (kërkohen 200–250), në faqen 4.
- ✅ Ndarja e punës (Tabela 7, 3.9): Diart 4–11 & 36–39; Diona 12–19 & 40–43; Diellor 20–27 & 44–47; Dielsa 28–34 & 48–52.
- ✅ Ndryshimi i T10: "reflektim HTML pa kodim, XSS i mundshëm, i pakonfirmuar" në të gjithë raportin.
- ✅ Testimi manual në 3.4 atribuohet Dionës Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu); ekzekutimet curl me asistencë AI janë të ndara dhe të shënuara si të tilla.
- ✅ Shtojca A: T1 ka ekstraktin "para" nga screenshot-i Burp dhe "pas" nga HTTP raw; header-at Keep-Alive/Connection janë hequr.
- ⬜ Verifikimi i referencave IEEE me burimet origjinale.
- ✅ Versionet e vjetra të raportit u hoqën nga dega kryesore dhe mbeten në historikun e Git-it.
- ⬜ Pamja e screenshot-it T1 "para" (`T1-before-repeater-200.jpg`) përmban cookie-n e sesionit të pamaskuar; nuk u ndryshua, sepse screenshot-et nuk prekën.

## Faza 7 – Përfundimi ⏳
- ✅ `README.md` i rishikuar: instalimi, llogaritë demo, struktura e projektit, dokumentacioni.
- ✅ Rishikimi i konsistencës së dokumentacionit (2026-12-19): statuset, testet, mangësitë dhe kufizimet.
- ✅ Emailet e studentëve u hoqën nga skriptet e raportit dhe lexohen nga `students.local.json` (i ignoruar nga git); shih O-08 në `REQUIREMENTS.md`. Emailet mbeten në historikun e commit-eve të vjetër.
- ✅ Publikimi i repository-t: publike (verifikuar); push-i i commit-eve `b789a86` dhe `9505b40` u bë me miratim.

---

## Detyrat e hapura (manuale)
- Dëshmitë manuale të Burp (datat, screenshot-et dhe eksporti i historisë) të dorëzohen bashkë me raportin, nëse kërkohen nga instruktorja.

- Verifikimi i shfletuesit për A-12 dhe verifikimi në macOS (A-02).
- Verifikimi i referencave IEEE (lexim i burimeve).
- Konfirmimi i afatit dhe formës së dorëzimit me instruktoren Arbena Musa.
- Konfirmimi nga studentët i kontributit individual (`docs/prompts/README.md`).
- Vendimi nëse historiku i Git me emailet e vjetra duhet rishkruar (kërkon miratim të veçantë).

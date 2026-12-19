# PROGRESS.md – Ecuria e projektit TechZone

Data e përditësimit: 2026-12-19

Legjenda: ✅ = e kryer dhe e dëshmuar në repository · ⏳ = pjesërisht · ⬜ = e hapur.

## Faza 0 – Analiza e kërkesave ✅
- ✅ Leximi i `Project_Requirements.docx` dhe i shablloni `Shablloni_Seminar_Paper_2026_UP.docx`.
- ✅ Krijimi i `REQUIREMENTS.md` (lista e kërkesave, statuset, automatizuar kundrejt manual).
- ✅ Ruajtja e prompt-it origjinal: `docs/prompts/01-initial-prompt.md`.
- ✅ Krijimi i strukturës së dosjeve sipas propozimit të grupit.
- ✅ Vendimet për konfliktet e kërkesave (shih `REQUIREMENTS.md` §7).

## Faza 1 – Mjedisi dhe skeleti i repository ✅
- ✅ Dosjet: `app/`, `public/`, `database/`, `docker/`, `tests/`, `bin/`, `docs/`.
- ✅ Docker Desktop 4.103.0 dhe Git janë në përdorim (dokumentuar te `TESTING.md` §3).
- ✅ `git init` dhe commit-et e para; repository është sinkronizuar me `origin/main` në GitHub.
- ✅ `README.md`, `.env.example`, `.gitignore`, `.dockerignore`, `.gitattributes`, `docker-compose.yml`, `docker/php/Dockerfile`.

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
- ✅ `docs/burp-modules.md` – Target/Site map, Proxy, Repeater, Comparer; tabela e moduleve; strukturë e HTTP; checklist screenshot-esh.
- ✅ `docs/finding-template.md` – template për gjetjet (CVSS, vektori, ndikimi, rregullimi, verifikimi).
- ⬜ Verifikimi i kodeve WSTG (CONF-07, CLNT-07, ERRH, etj.) në faqen zyrtare të OWASP.
- ⬜ Vlerat CVSS (pikët dhe vektorët) për çdo gjetje.

## Faza 4 – Testimi në Burp Suite ⏳
- ✅ Demonstrimet T1–T14 u kryen nga asistenti AI (Claude) me lejen e instruktores, me trafik `curl` përmes Burp proxy (`127.0.0.1:8081`). Rezultatet: `docs/burp-results.md`.
- ✅ Screenshot-et e Burp për 13 nga 14 testet dhe për scope/site map/history (`docs/screenshots/burp/`). Mungon T12.
- ⬜ Testimi manual nga studentët në Burp, me hipotezën e shkruar para testimit.
- ⬜ Zinxhirët e moduleve (R-09) dhe krahasimi i dy llogarive në Comparer për të gjitha testet (R-19).
- ⬜ Ruajtja e historisë HTTP me datë dhe orë (R-20); eksporti i plotë nuk është kryer.

## Faza 5 – Rregullimi dhe retest ✅ (me kufizime)
- ✅ Rregullimi i mangësive: commit `56b5ce6` ("Fix documented security gaps and record Burp retest results").
- ✅ Retest i T1–T14 është regjistruar te `docs/burp-results.md`: 13 teste "Rregulluar", T11 "Mbrojtur pa ndryshim".
- ⏳ T4: retest-i në Burp nuk ishte i plotë (kërkesa e dytë kishte CSRF të pavlefshëm). Testi automatik `G-S04` e konfirmoi rregullimin.
- ⬜ Retest-i manual nga studentët.
- ⬜ `docs/retesting/` është bosh; rezultatet e retest-it janë te `docs/burp-results.md`.

## Faza 6 – Raporti teknik (.docx) ⏳
- ✅ Raporti final u krijua mbi shabllonin zyrtar: `TechZone final version.docx` dhe `TechZone final version.pdf` (në Desktop, jo në repository).
- ✅ Versioni i korrigjuar u ruajt si `TechZone final corrected.docx` dhe `TechZone final corrected.pdf` në Desktop (52 faqe; Shtojca A 17 faqe; 12 faqe për student). Origjinali dhe backup-i nuk u prekën. Nuk u shtyp asgjë në GitHub.
- ✅ Abstrakti: 235 fjalë (kërkohen 200–250), në faqen 4.
- ✅ Vlerësimi CVSS: të gjitha pikët e Tabelës 6 u rillogaritën nga vektorët sipas CVSS v3.1 dhe përputhen.
- ⬜ Verifikimi i numrave të faqeve, TOC dhe listave në Word.
- ⬜ Referencat IEEE: verifikimi manual i burimeve.
- ⬜ Versioni i repository-t të raportit (`docs/report/TechZone-Raporti-AL.docx` dhe versionet e tjera) është i vjetër; vendimi për përditësimin është në pritje.

## Faza 7 – Përfundimi ⏳
- ✅ `README.md` i rishikuar: instalimi, llogaritë demo, struktura e projektit, dokumentacioni.
- ✅ Rishikimi i konsistencës së dokumentacionit (2026-12-19): statuset, testet, mangësitë dhe kufizimet.
- ⬜ Hiqen emailet e studentëve nga skriptet e raportit (O-08 në `REQUIREMENTS.md`).
- ⬜ Vendimi për publikimin e repository-t (vetëm me miratim të qartë).

---

## Detyrat e hapura (manuale)
- Testimi manual në Burp Suite nga studentët dhe kapja e screenshot-eve (T12 mungon).
- Verifikimi i shfletuesit për A-12 dhe verifikimi në macOS (A-02).
- Verifikimi i referencave (lexim i burimeve).
- Zgjerimi i abstraktit në 200–250 fjalë.
- Konfirmimi i afatit dhe formës së dorëzimit me instruktoren Arbena Musa.
- Konfirmimi nga studentët i kontributit individual (`docs/prompts/README.md`).

# REQUIREMENTS.md – Lista e kërkesave (Opsioni A)

Projekti: **Detyra 2 – Web Application Security Testing with Burp Suite**
Grupi:
- Diart Selmani
- Diellor Sinani
- Dielsa Maloku
- Diona Gërxhaliu

(Adresat e emailit dhe numrat e telefonit nuk përfshihen në dokumentet e projektit.)

Aplikacioni: **TechZone** – dyqan online elektronike, i ndërtuar me agjentë AI.

Data e rishikimit: 2026-12-19. Statuset më poshtë janë përditësuar sipas dëshmive që ekzistojnë në repository (kodi, `docs/evidence/`, `docs/screenshots/`, `docs/burp-results.md`, rezultatet e testeve automatike).

## Burimet e analizuara

| Burimi | Përmbajtja |
|---|---|
| `Project_Requirements.docx` | Kërkesat e detyrës: zgjedhja e objektit të testimit, zinxhirët e moduleve Burp, testet specifike, tabela e testeve, rregullat për objektivat C/D. Vërejtje: ekzistojnë edhe `Project_Requirements.pdf` dhe `.docx`; kontrolli i përputhjes me raportin është ende i hapur. |
| `Shablloni_Seminar_Paper_2026_UP.docx` | Shablloni zyrtar i raportit teknik (FIEK, Siguria në Internet). Strukturë: Abstrakti (200–250 fjalë), Hyrje, Qëllimi, Pjesa kryesore, Konkluzione, Referencat (IEEE), plus figura/tabela me titra. |
| `docs/prompts/01-initial-prompt.md` | Kërkesa origjinale e grupit (ruajtur fjalë për fjalë). |

Legjenda e llojit: **[A]** = automatizuar (kryhet nga AI/kod në repository), **[M]** = manuale (kryhet nga studentët dhe duhet dëshmuar me screenshot/evidencë), **[A+M]** = pjesërisht automatizuar.

Legjenda e statusit:
- **DONE** = plotësuar dhe mbështetur nga dëshmi në repository.
- **PARTIAL** = pjesërisht e plotësuar; shënimi tregon çfarë mungon.
- **TODO** = nuk është plotësuar ende.
- **PENDING-MANUAL** = pret veprimin e studentëve; nuk ka dëshmi.
- **PENDING-VERIFIKIM** = kodi ekziston, por nuk është verifikuar në mënyrë të dokumentuar.
- **NOTE** = rregull ose kufizim, jo kërkesë për t'u plotësuar.

Shënim për testimin Burp: testimi manual në Burp Suite Community u realizua nga Diona Gërxhaliu në një mjedis lokal dhe të kontrolluar (sipas deklaratës së Dionës Gërxhaliu). Ekzekutimet e kërkesave `curl` përmes proxy-t u kryen me asistencë AI dhe janë të ndara nga testimi manual (shih `docs/burp-results.md`). Kontributi i anëtarëve të tjerë të grupit në Burp nuk është konfirmuar.

---

## 1. Kërkesat e detyrës (Project_Requirements)

| ID | Kërkesa | Lloji | Statusi | Shënim |
|---|---|---|---|---|
| R-01 | Zgjidhet Opsioni A – aplikacion i ndërtuar me agjentë AI | [M] | DONE | Zgjedhja e grupit sipas kërkesës së përdoruesit. |
| R-02 | Aplikacioni ka login, dy role, databazë dhe një flluks biznesi | [A] | DONE | Login, role `customer`/`admin`, MariaDB dhe flluksi i blerjes (shporta → checkout → porosia). Testohen me `tests/security_tests.php` dhe me T7–T9. |
| R-03 | Para testimit: listë me të paktën 10 cënueshmëri të lëna qëllimisht ose të dyshuara | [A] | PARTIAL | Lista te `SECURITY.md` u commit-ua për herë të parë në `adfbf1e`, para commit-it të rregullimit `56b5ce6`. Git nuk provon vetëm rendin e testimit: dëshmitë "para" u commit-uan më vonë me mesazhin "pre-fix". |
| R-04 | Kodi dhe prompt-et ruhen në repository | [A] | DONE | Git është i instaluar; kodi, dokumentet dhe `docs/prompts/` janë në repository. |
| R-05 | Vendosja e scope-it në Burp (Target > Scope) dhe harta e aplikacionit në Site map | [M] | PARTIAL | Screenshot-et `docs/screenshots/burp/B01-target-scope.jpg` dhe `B02-target-sitemap.jpg` ekzistojnë. Konfigurimi nga anëtarët e grupit nuk është dokumentuar. |
| R-06 | Zgjidhet një flluk biznesi dhe përshkruhet sjellja normale | [A+M] | PARTIAL | Flluksi i blerjes përshkruhet te `TESTING.md` (T7–T9) dhe `docs/burp-modules.md` (zinxhiri C). Verifikimi praktik nga studentët mungon. |
| R-07 | Kapja e kërkesave në Proxy; shpjegimi i metodës, URL-së, headers, cookies/token-ave, parametrave | [M] | PARTIAL | Shpjegimi i strukturës së HTTP është te `docs/burp-modules.md` §2. Kërkesat u kapën me `curl` përmes proxy-t (`docs/evidence/`), jo me shfletues. |
| R-08 | Ekzekutohen testet nga seksioni "Specific requirements", secila me hipotezë të shkruar **paraprakisht** | [A+M] | PARTIAL | Hipotezat H-01…H-14 janë te `SECURITY.md` §3 dhe `TESTING.md`. Ekzekutimi manual u krye nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu); ekzekutimet `curl` me asistencë AI janë T1–T14 (`docs/burp-results.md`). Hipoteza e shkruar para ekzekutimit nuk verifikohet nga git. |
| R-09 | Integrohen të paktën 3–4 module Burp në zinxhirë (dalja e njërit = hyrja e tjetrit) | [M] | PENDING-MANUAL | Zinxhirët e sugjeruar janë te `docs/burp-modules.md` §3. Nuk ka dëshmi që një zinxhir i tillë u ekzekutua. |
| R-10 | Tabela e moduleve me kolonat: Module, Purpose, Input from, Output to | [A] | DONE | Tabela është te `docs/burp-modules.md` §1. |
| R-11 | Klasifikimi sipas OWASP Top 10 dhe severity-ja (CVSS, ose low/medium/high me arsyetim) | [A+M] | PARTIAL | Klasifikimi OWASP dhe niveli i rrezikut (i lartë/i mesëm) janë te `TESTING.md`. Pikët dhe vektorët CVSS nuk janë llogaritur. |
| R-12 | Propozim rregullimi; për Opsionin A: implementim dhe kërkesa e njëjtë në Repeater para/pas | [A+M] | PARTIAL | Rregullimet janë bërë (`56b5ce6`) dhe retest-i është regjistruar në `docs/burp-results.md`. Screenshot-et "para/pas" ekzistojnë për disa teste, jo për të gjitha. |
| R-13 | Testi i autorizimit me dy llogari me role të ndryshme | [M] | PARTIAL | T1 u krye me dy llogari customer (`lind`, `arta`) me `curl` (me asistencë AI) dhe Repeater. Testi manual me dy llogari nuk është i dokumentuar veçmas nga ekzekutimi i asistuar AI. |
| R-14 | Për A: të simulohen ≥10 cënueshmëri nga ≥3 kategori; çdo një e demonstrueshme në Burp dhe me rresht në tabelë | [A+M] | PARTIAL | Kodi dhe dokumentimi: 13 mangësi (S-01…S-13) nga 6 kategori. Demonstrimi në Burp: T1–T14 (ekzekutime `curl` me asistencë AI); testimi manual në Burp nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu). Testimi manual i anëtarëve të tjerë nuk është dokumentuar. |
| R-15 | Çdo test negativ shpjegohet me një fjali (cili mekanizëm e ndaloi) | [A+M] | PARTIAL | Testi negativ T11 shpjegohet (prepared statements). Për testet e tjera negative shpjegimi nuk është shkruar gjithmonë. |
| R-16 | Gjetja kryesore: vektori i plotë CVSS (v3.1 ose v4.0), jo vetëm pikët; skenar sulmi me 2 fjali | [M] | PENDING-MANUAL | Template ekziston te `docs/finding-template.md`, por nuk ka vektor CVSS të plotësuar. |
| R-17 | Screenshot për çdo test (moduli, kërkesa dhe përgjigja, parametri i theksuar) | [M] | DONE | Ka screenshot për të 14 testet (`docs/screenshots/burp/`). T12 u shtua më 2026-12-19 (figurat 43–44 në Shtojcën A, të maskuara). |
| R-18 | Raw HTTP i kërkesave/përgjigjeve në shtojcë, me token-et dhe të dhënat personale të maskuara | [A+M] | PARTIAL | Dëshmitë e maskuara janë te `docs/evidence/` (T4–T14, T7, T12). Sesionet e plota në T12 u maskuan në rishikimin e 2026-12-19. |
| R-19 | Krahasimi i përgjigjeve të dy llogarive në Comparer | [M] | PARTIAL | Ekziston screenshot `T1-comparer-200-vs-404.jpg`. Krahasimi për testet e tjera nuk është kryer. |
| R-20 | Ruajtja e dëshmive të historisë HTTP me datë dhe orë (Proxy > HTTP history > Save items) | [M] | PENDING-MANUAL | Eksporti i plotë i historisë së Burp nuk është kryer (shih `docs/burp-results.md`). |
| R-21 | Raporti teknik në strukturën: përmbledhje, hapa me screenshot, rrezik, rekomandim, retest, kufizime, burime | [A+M] | PARTIAL | Raporti final (`.docx` dhe `.pdf`) u krijua mbi shabllonin. Numërimi i faqeve dhe pamja përfundimtare nuk janë verifikuar të plota në Word. |
| R-22 | Referencat sipas IEEE, nga burime të verifikueshme (PortSwigger, OWASP, FIRST) | [A+M] | PARTIAL | Referencat janë listuar. Leximi dhe verifikimi manual i burimeve nuk është dokumentuar. |
| R-23 | Testet e Burp Scanner/Intruder/Sequencer: për objektin A lejohen; për C/D ndalohen | [M] | NOTE | Rregulli i kufizimit vlen vetëm për C/D. |

---

## 2. Kërkesat e aplikacionit TechZone (nga prompt-i i grupit)

| ID | Kërkesa | Lloji | Statusi | Shënim |
|---|---|---|---|---|
| A-01 | PHP 8+, MySQL/MariaDB, HTML5, CSS3, JavaScript, Docker Compose | [A] | DONE | PHP 8.3, MariaDB 11, Docker Compose (`docker-compose.yml`). Ekzekutuar në Docker Desktop 4.103.0. |
| A-02 | Instalim i thjeshtë me Docker Compose; kompatibël me macOS Apple Silicon (imazhe multi-arch), i lehtë për Windows/Linux | [A] | PARTIAL | Ekzekutuar në Windows me Docker Desktop. Mbështetja për macOS Apple Silicon nuk është verifikuar. |
| A-03 | Dizajn: paletë dark navy / white / electric blue, tipografi moderne, navbar i pastër, product cards, hover efekte, responsive | [A] | PENDING-VERIFIKIM | CSS ekziston; nuk ka verifikim vizual të dokumentuar. |
| A-04 | Hero section në faqen kryesore | [A] | PENDING-VERIFIKIM | Kodi ekziston sipas `PROGRESS.md`; nuk ka verifikim vizual të dokumentuar. |
| A-05 | Të paktën 20 produkte realiste, fiktive, me imazhe dhe çmime në euro | [A] | DONE | 26 produkte në `database/seed.sql`, në 7 kategori, me çmime në euro. Imazhet janë SVG të gjeneruara. |
| A-06 | Role CUSTOMER: regjistrim, login/logout, shfletim, kërkim dhe filtrim, detaje produkti, shportë, ndryshim i sasisë, kupona, checkout i simuluar, historia e porosive, detajet e porosisë, profili dhe redaktimi i profilit | [A] | PARTIAL | Funksionet ekzistojnë. Login, shporta, kuponi, checkout dhe porosia u testuan me Burp. Testi i plotë i të gjitha funksioneve nuk është kryer. |
| A-07 | Role ADMIN: login i sigurt, dashboard me statistika, menaxhim produktesh, kategorish, porosish, përdoruesish dhe kuponësh | [A] | PARTIAL | Funksionet ekzistojnë; u testua vetëm `POST /admin/action` (T2). |
| A-08 | Databazë relacionale me lidhje, constraint-e dhe të dhëna shembull | [A] | DONE | `database/schema.sql` (FK, UNIQUE, CHECK); `database/seed.sql` me të dhëna shembull. |
| A-09 | Të paktën 2 llogari customer dhe 1 admin fiktive për demonstrim | [A] | DONE | `bin/seed-users.php`; `lind.krasniqi@example.test`, `arta.hoxha@example.test`, `admin@techzone.test`. |
| A-10 | Pa pagesa reale, pa të dhëna reale të klientëve, pa shërbime prodhimi të jashtme | [A] | DONE | Verifikuar me leximin e kodit dhe `.env.example`. |
| A-11 | Gjithçka vetëm në mjedis lokal | [A] | DONE | Aplikacioni lidhet me `127.0.0.1:8080`; Burp përdor `127.0.0.1:8081`. |
| A-12 | Të gjitha butonat, formularët dhe lidhjet e navigimit funksionojnë | [A+M] | PENDING-VERIFIKIM | Nuk ka test të plotë të ndërfaqes në shfletues. |

## 3. Kërkesat e sigurisë (nga prompt-i dhe detyra)

| ID | Kërkesa | Lloji | Statusi | Shënim |
|---|---|---|---|---|
| S-01 | ≥10 cënueshmëri/mangësi zhvillimi të simuluara, nga ≥3 kategori (Authorization, Session, Business logic, Input validation, Configuration, API) | [A] | DONE | 13 mangësi (S-01…S-13), të dokumentuara te `SECURITY.md`. Të gjitha u rregulluan pas testimit (shih `docs/burp-results.md`). |
| S-02 | Checklist defensiv me ≥10 hipoteza sigurie, të mbuluara në 6 kategori | [A] | DONE | H-01…H-14 te `SECURITY.md` §3, të mbuluara në 6 kategori. |
| S-03 | Praktika të sigurta kodimi dhe teste automatike defensive (regression) | [A] | DONE | `tests/security_tests.php`: 10/10 teste defensive PASS (shih `TESTING.md` §3). |
| S-04 | Dokumentimi i sjelljes së pritur të sigurt për çdo kontroll dhe qëllimi i tij | [A] | DONE | Kolona "Sjellja e sigurt e pritur" te `SECURITY.md` §1 dhe §2. |
| S-05 | Ndarje e qartë midis kontrolleve defensive dhe demonstrimeve të cënueshmërive të kërkuara nga instruktori | [A] | DONE | `SECURITY.md` §4. |
| S-06 | Asnjë kredencial, token sesion ose të dhënë personale reale në dëshmitë e commit-uara | [A+M] | PARTIAL | Skanimi i dokumenteve Markdown dhe i dëshmive nuk gjeti kredenciale reale. Dy vlera sesioni në dëshmitë T12 u maskuan. Emailet e studentëve u hoqën nga skriptet e raportit dhe tani lexohen nga `students.local.json` (i ignoruar nga git); shih O-08. |

## 4. Dokumentet dhe artefaktet e nevojshme

| ID | Artefakti | Lloji | Statusi | Shënim |
|---|---|---|---|---|
| D-01 | `README.md` (shqip) – instalimi, nisja, URL, llogaritë demo | [A] | DONE | Rishikuar në 2026-12-19. |
| D-02 | `REQUIREMENTS.md` (ky dokument) | [A] | DONE | Përditësuar në 2026-12-19. |
| D-03 | `TESTING.md` – tabela e testeve (plani dhe rezultatet) | [A] | DONE | Plani i testimit dallohet nga rezultatet, që janë te `docs/burp-results.md`. |
| D-04 | `SECURITY.md` – lista e cënueshmërive/mangësive + sjellja e sigurt e pritur | [A] | DONE | Statuset janë përditësuar. |
| D-05 | `PROGRESS.md` – detyrat e kryera, të hapura dhe kërkesat manuale | [A] | DONE | Përditësuar në 2026-12-19. |
| D-06 | `.env.example`, `.gitignore`, `docker-compose.yml` | [A] | DONE | Ekzistojnë; `.env`, `docs/evidence/raw/` dhe `docs/screenshots/raw/` janë të përjashtuara. |
| D-07 | `docs/prompts/` – `01-initial-prompt.md` (origjinal), README i prompt-eve, prompt-e të tjera | [A] | PARTIAL | Origjinali dhe prompt-i i rishikimit (`02-…`) janë ruajtur. Kërkesat e tjera gjatë punës nuk janë ruajtur fjalë për fjalë. |
| D-08 | `docs/burp-modules.md` – Target/Site map, Proxy, Repeater, Comparer; tabela e moduleve; strukturë e HTTP; checklist screenshot-esh | [A] | DONE | Checklist-i përditësohet sipas screenshot-eve ekzistuese. |
| D-09 | `docs/finding-template.md` – CVSS, vektori i plotë, ndikimi, rregullimi, verifikimi | [A] | DONE | Template ekziston; vlerat e gjetjeve nuk janë plotësuar. |
| D-10 | Dosjet `docs/screenshots/`, `docs/evidence/`, `docs/retesting/`, `docs/diagrams/`, `docs/report/` | [A] | PARTIAL | `docs/retesting/` dhe `docs/diagrams/` janë bosh dhe nuk gjurmohen nga Git. Retest-i është te `docs/burp-results.md`. |
| D-11 | Raporti teknik `.docx` i bazuar në shabllonin zyrtar, në shqip, me logon dhe strukturën e ruajtur | [A+M] | PARTIAL | Raporti final u krijua mbi shabllonin. Logoja dhe formatimi nuk janë verifikuar vizualisht në dokument. Versioni final është publikuar në [Word](docs/report/TechZone%20final.docx) dhe [PDF](docs/report/TechZone%20final.pdf). |
| D-12 | Abstrakti 200–250 fjalë | [A+M] | DONE | Abstrakti i raportit korrigjuar ka 235 fjalë (Word count), në faqen 4. Burimi `content3.txt` është i vjetër dhe nuk pasqyron këtë version. |
| D-13 | Git: repository lokal, commit-e të kuptueshme | [A] | DONE | Git është i instaluar; commit-et janë të kuptueshme dhe repository është sinkronizuar me GitHub. |
| D-14 | Asgjë nuk publikohet në GitHub pa miratim | [M] | NOTE | Publikimi bëhet vetëm me miratim të qartë të përdoruesit. |

---

## 5. Ndarja: automatizuar kundrejt manual

**Automatizuar (AI/kod, kryhet në repository):**
- Aplikacioni PHP, skemat SQL, seed-et e produkteve dhe llogaritë demo.
- Docker Compose dhe skedarët e konfigurimit.
- Dizajni, faqet, admin dashboard-i.
- Kontrollet defensive dhe testet automatike (skript PHP).
- Dokumentet Markdown (README, SECURITY, TESTING, burp-modules, finding-template).
- Ekzekutimet `curl` për T1–T14 përmes Burp proxy, me asistencë AI, të ndara nga testimi manual (shih `docs/burp-results.md`).
- Draftet e raportit në `.docx` dhe rregullimet e tij.

**Manuale (studentët duhet të kryejnë dhe dëshmojnë):**
- Instalimi i Burp Suite dhe konfigurimi i proxy-t të shfletuesit nga studentët.
- Testimi manual në Burp Suite, u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu), me hipotezën e shkruar **para** testimit (verifikimi nga Git nuk është i mundur).
- Kapja e screenshot-eve dhe ruajtja e historisë HTTP me datë/orë.
- Krahasimi i dy llogarive në Comparer.
- Plotësimi i rezultateve (CVSS, konkluzionet, retest) nga studentët.
- Verifikimi i referencave (lexim i vërtetë i burimeve).

## 6. Kërkesat e mbetura dhe të hapura

| Nr. | Çështja | Ndikimi | Veprim i propozuar |
|---|---|---|---|
| O-01 | Docker, Git dhe PHP nuk ishin të disponueshme në fillim. | Aplikacioni nuk mund të testohej në atë kohë. | **Zgjidhur pjesërisht:** Docker Desktop 4.103.0 dhe Git janë në përdorim; testet automatike u ekzekutuan në Docker. Verifikimi në macOS nuk është bërë. |
| O-02 | Testimi manual në Burp | Testimi manual u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu); ekzekutimet `curl` u kryen me asistencë AI. Kontributi i anëtarëve të tjerë nuk është konfirmuar. | Dëshmitë manuale (datat, screenshot-et, eksporti i historisë) të plotësohen sipas `docs/burp-modules.md`. |
| O-03 | Emrat e studentëve 2–4 | — | **Zgjidhur:** emrat janë plotësuar. |
| O-04 | Logoja dhe struktura e shabllonit duhet të ruhen | Ndryshimi i shabllonit prish formatimin | Raporti krijohet duke e kopjuar shabllonin dhe duke zëvendësuar vetëm tekstin. Verifikimi vizual është i hapur. |
| O-05 | Referencat IEEE duhet verifikuar | Rrezik i referencave të gabuara | Vetëm burime nga PortSwigger, OWASP, FIRST, dhe të verifikuara manualisht. |
| O-06 | Afati dhe forma e dorëzimit | Nuk dihet | Të konfirmohet me instruktoren Arbena Musa. |
| O-07 | Abstrakti i raportit kishte 169 fjalë (kërkohen 200–250). | Mospërputhje me shabllonin | DONE: abstrakti tani ka 235 fjalë në versionin korrigjuar. |
| O-08 | Emrat dhe emailet e studentëve ishin në skriptet e raportit (`docs/report/work/build*.ps1`). | Informacion personal në repository publik | DONE (në working tree, pa commit): skriptet lexojnë `students.local.json` (i ignoruar nga git); shablloni publik është `students.example.json`. Emailet mbeten në historikun e commit-eve të mëparshëm; heqja nga historiku kërkon rishkrim të Git dhe nuk është bërë. |

## 7. Vendimet e marra për konfliktet në kërkesa

1. **Mangësi të qëllimshme kundrejt "secure coding".** Prompt-i kërkon si secure coding, ashtu edhe 10 cënueshmëri të qëllimshme. Vendimi: aplikacioni ndërtohet me praktika të sigurta si bazë, por përmban 13 mangësi të qëllimshme të **dokumentuara** në `SECURITY.md`. Pas testimit në Burp, mangësitë u rregulluan dhe testet u rikthyen (retest).
2. **Lista para testimit.** Lista e mangësive u commit-ua (`adfbf1e`) para commit-it të rregullimit (`56b5ce6`). Git vetëm e provon këtë rend; nuk provon vetë që çdo test u krye pas listës.
3. **Skedari "PDF".** Kërkesa thotë `Project_Requirements.pdf`; ky skedar tani ekziston në Downloads. Kontrolli i përputhjes me raportin është ende i hapur.

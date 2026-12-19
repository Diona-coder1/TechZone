# REQUIREMENTS.md – Lista e kërkesave (Opsioni A)

Projekti: **Detyra 2 – Web Application Security Testing with Burp Suite**
Grupi:
- Student 1: Diona Gerxhaliu – diona.gerxhaliu@student.uni-pr.edu
- Student 2: Diart Selmani – diart.selmani@student.uni-pr.edu
- Student 3: Diellor Sinani – diellor.sinani@student.uni-pr.edu
- Student 4: Dielsa Maloku – dielsa.maloku@student.uni-pr.edu

(Numrat e telefonit nuk përfshihen në dokumentet e projektit.)
Aplikacioni: **TechZone** – dyqan online elektronike, i ndërtuar me agjentë AI.

## Burimet e analizuara

| Burimi | Përmbajtja |
|---|---|
| `Project_Requirements.docx` | Kërkesat e detyrës: zgjedhja e objektit të testimit, zinxhirët e moduleve Burp, testet specifike, tabela e testeve, rregullat për objektivat C/D. Vërejtje: skedari është `.docx`, jo `.pdf` siç përmendet në kërkesën e grupit. |
| `Shablloni_Seminar_Paper_2026_UP.docx` | Shablloni zyrtar i raportit teknik (FIEK, Siguria në Internet). Strukturë: Abstrakti (200–250 fjalë), Hyrje, Qëllimi, Pjesa kryesore, Konkluzione, Referencat (IEEE), plus figura/tabela me titra. |
| `docs/prompts/01-initial-prompt.md` | Kërkesa origjinale e grupit (ruajtur fjalë për fjalë). |

Legjenda e llojit: **[A]** = automatizuar (kryhet nga AI/kod në repository), **[M]** = manuale (kryhet nga studentët dhe duhet dëshmuar me screenshot/evidencë), **[A+M]** = pjesërisht automatizuar.

Legjenda e statusit: **TODO** = e pa filluar, **PARTIAL** = pjesërisht, **DONE** = e plotësuar dhe e verifikuar, **PENDING-MANUAL** = pret veprimin e studentëve.

---

## 1. Kërkesat e detyrës (Project_Requirements)

| ID | Kërkesa | Lloji | Statusi | Shënim |
|---|---|---|---|---|
| R-01 | Zgjidhet Opsioni A – aplikacion i ndërtuar me agjentë AI | [M] | DONE | Zgjedhja e grupit sipas kërkesës së përdoruesit. |
| R-02 | Aplikacioni ka login, dy role, databazë dhe një flluks biznesi | [A] | TODO | Flluksi kryesor: blerja (shporta → checkout → porosia). |
| R-03 | Para testimit: listë me të paktën 10 cënueshmëri të lëna qëllimisht ose të dyshuara | [A] | TODO | Lista te `SECURITY.md`. Duhet të commit-ohet **para** fillimit të testimit Burp (dëshmi kohore në Git). |
| R-04 | Kodi dhe prompt-et ruhen në repository | [A] | PARTIAL | Struktura u krijua; Git nuk është instaluar në makinë (shih §6). |
| R-05 | Vendosja e scope-it në Burp (Target > Scope) dhe harta e aplikacionit në Site map | [M] | PENDING-MANUAL | Kërkon Burp Suite Community/Pro. |
| R-06 | Zgjidhet një flluk biznesi dhe përshkruhet sjellja normale | [A+M] | TODO | Përshkrimi (A) te `TESTING.md`; verifikimi praktik (M). |
| R-07 | Kapja e kërkesave në Proxy; shpjegimi i metodës, URL-së, headers, cookies/token-ave, parametrave | [M] | PENDING-MANUAL | Shpjegimi teorik është në `docs/` (A). |
| R-08 | Ekzekutohen testet nga seksioni "Specific requirements", secila me hipotezë të shkruar **paraprakisht** | [A+M] | TODO | Hipotezat (A) te `TESTING.md`; ekzekutimi (M). |
| R-09 | Integrohen të paktën 3–4 module Burp në zinxhirë (dalja e njërit = hyrja e tjetrit) | [M] | PENDING-MANUAL | Zinxhirët e sugjeruar te `docs/burp-modules.md` (A). |
| R-10 | Tabela e moduleve me kolonat: Module, Purpose, Input from, Output to | [A] | TODO | Do të vendoset në raport dhe në `docs/burp-modules.md`. |
| R-11 | Klasifikimi sipas OWASP Top 10 dhe severity-ja (CVSS, ose low/medium/high me arsyetim) | [A+M] | TODO | Template te `docs/finding-template.md`. |
| R-12 | Propozim rregullimi; për Opsionin A: implementim dhe kërkesa e njëjtë në Repeater para/pas | [A+M] | TODO | Implementimi (A); screenshot para/pas (M). |
| R-13 | Testi i autorizimit me dy llogari me role të ndryshme | [M] | PENDING-MANUAL | Llogaritë demo janë të përgatitura (A). |
| R-14 | Për A: të simulohen ≥10 cënueshmëri nga ≥3 kategori; çdo një e demonstrueshme në Burp dhe me rresht në tabelë | [A+M] | TODO | Kodi + dokumentimi (A); demonstrimi në Burp (M). |
| R-15 | Çdo test negativ shpjegohet me një fjali (cili mekanizëm e ndaloi) | [A+M] | TODO | Fusha në tabelën e testeve. |
| R-16 | Gjetja kryesore: vektori i plotë CVSS (v3.1 ose v4.0), jo vetëm pikët; skenar sulmi me 2 fjali | [M] | PENDING-MANUAL | Template gati. |
| R-17 | Screenshot për çdo test (moduli, kërkesa dhe përgjigja, parametri i theksuar) | [M] | PENDING-MANUAL | Vendet: `docs/screenshots/`. |
| R-18 | Raw HTTP i kërkesave/përgjigjeve në shtojcë, me token-et dhe të dhënat personale të maskuara | [A+M] | PENDING-MANUAL | Format i përgatitur te `docs/evidence/`. |
| R-19 | Krahasimi i përgjigjeve të dy llogarive në Comparer | [M] | PENDING-MANUAL | |
| R-20 | Ruajtja e dëshmive të historisë HTTP me datë dhe orë (Proxy > HTTP history > Save items) | [M] | PENDING-MANUAL | Dëshmi se u qëndrua brenda rregullave. |
| R-21 | Raporti teknik në strukturën: përmbledhje, hapa me screenshot, rrezik, rekomandim, retest, kufizime, burime | [A+M] | TODO | Shih kërkesat e shabllonit (§4). |
| R-22 | Referencat sipas IEEE, nga burime të verifikueshme (PortSwigger, OWASP, FIRST) | [A+M] | TODO | Vetëm burime të verifikuara; jo të shpikura. |
| R-23 | Testet e Burp Scanner/Intruder/Sequencer: për objektin A lejohen; për C/D ndalohen | [M] | NOTE | Rregulli i kufizimit vlen vetëm për C/D. |

---

## 2. Kërkesat e aplikacionit TechZone (nga prompt-i i grupit)

| ID | Kërkesa | Lloji | Statusi |
|---|---|---|---|
| A-01 | PHP 8+, MySQL/MariaDB, HTML5, CSS3, JavaScript, Docker Compose | [A] | TODO |
| A-02 | Instalim i thjeshtë me Docker Compose; kompatibël me macOS Apple Silicon (imazhe multi-arch), i lehtë për Windows/Linux | [A] | TODO (verifikim M) |
| A-03 | Dizajn: paletë dark navy / white / electric blue, tipografi moderne, navbar i pastër, product cards, hover efekte, responsive | [A] | TODO |
| A-04 | Hero section në faqen kryesore | [A] | TODO |
| A-05 | Të paktën 20 produkte realiste, fiktive, me imazhe dhe çmime në euro | [A] | TODO |
| A-06 | Role CUSTOMER: regjistrim, login/logout, shfletim, kërkim dhe filtrim, detaje produkti, shportë, ndryshim i sasisë, kupona, checkout i simuluar, historia e porosive, detajet e porosisë, profili dhe redaktimi i profilit | [A] | TODO |
| A-07 | Role ADMIN: login i sigurt, dashboard me statistika, menaxhim produktesh, kategorish, porosish, përdoruesish dhe kuponësh | [A] | TODO |
| A-08 | Databazë relacionale me lidhje, constraint-e dhe të dhëna shembull | [A] | TODO |
| A-09 | Të paktën 2 llogari customer dhe 1 admin fiktive për demonstrim | [A] | TODO |
| A-10 | Pa pagesa reale, pa të dhëna reale të klientëve, pa shërbime prodhimi të jashtme | [A] | TODO |
| A-11 | Gjithçka vetëm në mjedis lokal | [A] | TODO |
| A-12 | Të gjitha butonat, formularët dhe lidhjet e navigimit funksionojnë | [A+M] | TODO (verifikim me test/browser) |

## 3. Kërkesat e sigurisë (nga prompt-i dhe detyra)

| ID | Kërkesa | Lloji | Statusi |
|---|---|---|---|
| S-01 | ≥10 cënueshmëri/mangësi zhvillimi të simuluara, nga ≥3 kategori (Authorization, Session, Business logic, Input validation, Configuration, API) | [A] | TODO |
| S-02 | Checklist defensiv me ≥10 hipoteza sigurie, të mbuluara në 6 kategori | [A] | TODO |
| S-03 | Praktika të sigurta kodimi dhe teste automatike defensive (regression) | [A] | TODO |
| S-04 | Dokumentimi i sjelljes së pritur të sigurt për çdo kontroll dhe qëllimi i tij | [A] | TODO |
| S-05 | Ndarje e qartë midis kontrolleve defensive dhe demonstrimeve të cënueshmërive të kërkuara nga instruktori | [A] | TODO |
| S-06 | Asnjë kredencial, token sesion ose të dhënë personale reale në dëshmitë e commit-uara | [A+M] | TODO |

## 4. Dokumentet dhe artefaktet e nevojshme

| ID | Artefakti | Lloji | Statusi |
|---|---|---|---|
| D-01 | `README.md` (shqip) – instalimi, nisja, URL, llogaritë demo | [A] | TODO |
| D-02 | `REQUIREMENTS.md` (ky dokument) | [A] | DONE (draft) |
| D-03 | `TESTING.md` – tabela e testeve (me statusin "pending") | [A] | TODO |
| D-04 | `SECURITY.md` – lista e cënueshmërive/mangësive + sjellja e sigurt e pritur | [A] | TODO |
| D-05 | `PROGRESS.md` – detyrat e kryera, të hapura dhe kërkesat manuale | [A] | PARTIAL |
| D-06 | `.env.example`, `.gitignore`, `docker-compose.yml` | [A] | TODO |
| D-07 | `docs/prompts/` – `01-initial-prompt.md` (DONE), README i prompt-eve, prompt-e të mëvonshme të numëruara | [A] | PARTIAL |
| D-08 | `docs/burp-modules.md` – Target/Site map, Proxy, Repeater, Comparer; tabela e moduleve; strukturë e HTTP; checklist screenshot-esh | [A] | TODO |
| D-09 | `docs/finding-template.md` – CVSS, vektori i plotë, ndikimi, rregullimi, verifikimi | [A] | TODO |
| D-10 | Dosjet `docs/screenshots/`, `docs/evidence/`, `docs/retesting/`, `docs/diagrams/`, `docs/report/` | [A] | PARTIAL |
| D-11 | Raporti teknik `.docx` i bazuar në shabllonin zyrtar, në shqip, me logon dhe strukturën e ruajtur | [A+M] | TODO |
| D-12 | Abstrakti 200–250 fjalë | [A+M] | TODO |
| D-13 | Git: repository lokal, commit-e të kuptueshme | [A] | TODO (Git nuk është i instaluar) |
| D-14 | Asgjë nuk publikohet në GitHub pa miratim | [M] | NOTE |

---

## 5. Ndarja: automatizuar kundrejt manual

**Automatizuar (AI/kod, kryhet në repository):**
- Aplikacioni PHP, skemat SQL, seed-et e produkteve dhe llogaritë demo.
- Docker Compose dhe skedarët e konfigurimit.
- Dizajni, faqet, admin dashboard-i.
- Kontrollet defensive dhe testet automatike (PHPUnit ose skript PHP).
- Dokumentet Markdown (README, SECURITY, TESTING, burp-modules, finding-template).
- Draftet e raportit në `.docx` (me placeholder-a).

**Manuale (studentët duhet të kryejnë dhe dëshmojnë):**
- Instalimi i Burp Suite dhe konfigurimi i proxy-t të shfletuesit.
- Ekzekutimi i çdo testi në Burp, me hipotezën e shkruar **para** testimit.
- Kapja e screenshot-eve dhe ruajtja e historisë HTTP me datë/orë.
- Krahasimi i dy llogarive në Comparer.
- Plotësimi i rezultateve aktuale (Actual result, Conclusion, CVSS, Retest).
- Plotësimi i emrave të studentëve 2–4, logove dhe kontrolli i template-it.
- Verifikimi i referencave (lexim i vërtetë i burimeve).

## 6. Kërkesat e mbetura dhe të hapura

| Nr. | Çështja | Ndikimi | Veprim i propozuar |
|---|---|---|---|
| O-01 | Në këtë kompjuter nuk gjenden **Docker, PHP, MySQL/MariaDB, Git, Composer dhe Java** | Aplikacioni nuk mund të ndërtohet/testohet me Docker këtu; nuk mund të bëhet commit Git | Instalim i Docker Desktop + Git; verifikim me `docker compose up` dhe `phpunit` në makinën e studentëve |
| O-02 | Burp Suite nuk është i instaluar/testuar | Të gjitha testet Burp janë PENDING | Studentët kryejnë testet manuale sipas `docs/burp-modules.md` |
| O-03 | ~~Emrat e studentëve 2–4 mungojnë~~ | ~~Placeholder në raport dhe README~~ | U plotësuan nga grupi (shih krye të dokumentit). |
| O-04 | Logoja dhe struktura e shabllonit duhet të ruhen | Ndryshimi i shabllonit prish formatimin | Raporti krijohet duke e kopjuar shabllonin dhe duke zëvendësuar vetëm tekstin |
| O-05 | Referencat IEEE duhet verifikuar | Rrezik i referencave të gabuara | Vetëm burime nga PortSwigger, OWASP, FIRST, dhe të verifikuara manualisht |
| O-06 | Afati dhe forma e dorëzimit | Nuk dihet | Të konfirmohet me instruktoren |

## 7. Vendimet e marra për konfliktet në kërkesa

1. **Mangësi të qëllimshme kundrejt "secure coding".** Prompt-i kërkon si secure coding, ashtu edhe 10 cënueshmëri të qëllimshme. Vendimi: aplikacioni ndërtohet me praktika të sigurta si bazë, por përmban 10+ mangësi të qëllimshme të **dokumentuara** në `SECURITY.md` (me ID-të S-…). Testet defensive shprehin sjelljen e sigurt të pritur. Pas testimit në Burp, mangësitë rregullohen dhe testet rikthehen (retest), gjë që përputhet me kërkesën "fix and retest".
2. **Lista para testimit.** Lista e mangësive commit-ohet në Git para se studentët të fillojnë testimin Burp, që të dëshmohet se nuk është shkruar pas rezultateve.
3. **Skedari "PDF".** Kërkesa thotë `Project_Requirements.pdf`; skedari i dhënë është `.docx`. Përdoret ai.

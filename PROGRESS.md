# PROGRESS.md – Ecuria e projektit TechZone

Data e përditësimit: 2026-12-19

## Faza 0 – Analiza e kërkesave ✅
- [x] Leximi i plotë i `Project_Requirements.docx` dhe i shablloni `Shablloni_Seminar_Paper_2026_UP.docx`.
- [x] Krijimi i `REQUIREMENTS.md` (lista e kërkesave, statuset, automatizuar kundrejt manual).
- [x] Ruajtja e prompt-it origjinal: `docs/prompts/01-initial-prompt.md`.
- [x] Krijimi i strukturës së dosjeve sipas propozimit të grupit.
- [x] Vendimet për konfliktet e kërkesave (shih `REQUIREMENTS.md` §7).

## Faza 1 – Mjedisi dhe skeleti i repository ⏳
- [x] Dosjet: `app/`, `public/`, `database/`, `docker/`, `tests/`, `docs/{report,screenshots,evidence,retesting,prompts,diagrams}`.
- [ ] Instalimi i Docker Desktop, Git dhe PHP 8.3 (në makinën e studentëve ose këtu) – **pa to nuk mund të verifikohet Docker**.
- [ ] `git init` dhe commit i parë (pas miratimit të grupit për hapin tjetër).
- [ ] `README.md`, `.env.example`, `.gitignore`, `docker-compose.yml`.

## Faza 2 – Aplikacioni ✅ (kodi u shkrua; verifikimi në Docker është PENDING)
- [x] Skema e databazës (`database/schema.sql`): users, categories, products, coupons, orders, order_items; constraint-et CHECK, FK, UNIQUE.
- [x] Seed (`database/seed.sql`): 26 produkte, 7 kategori, 3 kupona (fiktive).
- [x] Bërthama PHP: `app/bootstrap.php`, router te `public/index.php`, PDO me prepared statements, CSRF token, helper për escaping.
- [x] Autentikimi: regjistrim, login/logout; rotacioni i sesionit **nuk** bëhet (S-04, me qëllim).
- [x] Katalogu: lista, kërkimi, filtrimi, renditja, detajet e produktit, imazhe SVG të gjeneruara.
- [x] Shporta, kuponët, checkout i simuluar, historia dhe detajet e porosive.
- [x] Profili dhe redaktimi, API JSON (`/api/products`, `/api/profile`).
- [x] Paneli i administratorit: dashboard me statistika; produkte, kategori, porosi, përdorues, kupona.
- [x] Dizajni: CSS me paletë dark navy / white / electric blue, responsive, hero section, mënyra mobile.
- [x] Mangësitë e qëllimshme S-01 … S-13 të dokumentuara në `SECURITY.md` dhe të shënuara në kod me `SECURITY-GAP`.
- [x] Docker: `docker-compose.yml`, `docker/php/Dockerfile`, konfigurimi Apache, entrypoint, `.env.example`, `.gitignore`, `.dockerignore`, `.gitattributes`.
- [ ] **Verifikimi real:** `docker compose up -d --build` nuk u ekzekutua (Docker nuk është në makinë). Lexuar me kujdes, por jo i testuar.

## Faza 3 – Testet dhe dokumentimi i sigurisë
- [x] Testet automatike HTTP në `tests/security_tests.php`: 10 defensive (T-D01…T-D10) + 12 gap (G-S01…G-S13 pa S-10). **Nuk u ekzekutuan ende.**
- [x] `TESTING.md` – tabela e 14 testeve Burp me hipotezat dhe statusin PENDING.
- [x] `SECURITY.md` – 13 mangësi, 13 kontrolle defensive, 14 hipoteza.
- [ ] `docs/burp-modules.md` – Target/Site map, Proxy, Repeater, Comparer; tabela e moduleve; strukturë e HTTP; checklist screenshot-esh.
- [ ] `docs/finding-template.md` – CVSS, vektor i plotë, ndikim, rregullim, verifikim.
- [ ] Verifikimi i kodeve WSTG (CONF-07, CLNT-07, ERRH, etj.) në faqen zyrtare të OWASP.
- [ ] `docs/burp-modules.md` – Target/Site map, Proxy, Repeater, Comparer; tabela e moduleve; strukturë e HTTP; checklist screenshot-esh.
- [ ] `docs/finding-template.md` – CVSS, vektor i plotë, ndikim, rregullim, verifikim.

## Faza 4 – Testimi manual në Burp (studentët)
- [ ] Scope dhe site map.
- [ ] Zgjedhja e flluksit dhe kapja në Proxy.
- [ ] Testet sipas hipotezave; zinxhirët e moduleve; krahasimi me dy llogari.
- [ ] Ruajtja e dëshmive me datë/orë.

## Faza 5 – Rregullimi dhe retest
- [ ] Rregullimi i mangësive të dokumentuara; retest me të njëjtën kërkesë në Repeater (para/pas).
- [ ] Përditësimi i `docs/retesting/`.

## Faza 6 – Raporti teknik (.docx)
- [ ] Raporti i ndërtuar mbi shabllonin zyrtar (logoja dhe formatimi të ruajtura), në shqip me ë/ç.
- [ ] Abstrakti 200–250 fjalë, referencat IEEE të verifikuara, placeholder-at për screenshot-et.

## Faza 7 – Përfundimi
- [ ] Përmbledhja, udhëzimet e instalimit, llogaritë demo, lista e detyrave manuale, pajtueshmëria me kërkesat, gatishmëria e GitHub (pa publikim pa miratim).

---

## Detyrat e hapura (manuale)
- ✅ Emrat e Studentit 2, 3, 4 u plotësuan (Diart Selmani, Diellor Sinani, Dielsa Maloku).
- Instalimi dhe verifikimi i Docker Compose në makinë.
- Testimi në Burp Suite dhe kapja e screenshot-eve.
- Verifikimi i referencave.
- Konfirmimi i afatit dhe formës së dorëzimit me instruktoren Arbena Musa.

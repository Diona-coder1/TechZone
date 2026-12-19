# Prompt-et dhe përdorimi i AI në projekt

Ky dokument shpjegon si u përdor AI (Claude Code, modeli Claude) gjatë zhvillimit të TechZone, çfarë u bë nga AI dhe çfarë duhet të bëjnë studentët.

## Skedarët e prompt-eve

| Skedari | Përmbajtja |
|---|---|
| `01-initial-prompt.md` | Kërkesa origjinale e grupit, ruajtur fjalë për fjalë siç u dorëzua. Nuk është ndryshuar. |
| `02-documentation-review-prompt.md` | Kërkesa e rishikimit final të dokumentacionit (2026-12-19), ruajtur fjalë për fjalë. |

Kërkesat e tjera që grupi i dha gjatë punës (për kodin, Burp, raportin dhe README) u dhanë në formë bisede dhe nuk janë ruajtur si skedarë të veçantë. Ky dokument nuk i rikonstrukton ato.

## Çfarë bëri AI

Asistenti AI (Claude, modeli Claude Haiku 5.5, Claude Code) bëri këto:

- Analizoi kërkesat e detyrës dhe shabllonin e raportit (`REQUIREMENTS.md`).
- Krijoi strukturën e projektit, skemën e databazës, seed-in me produkte fiktive, Docker Compose, aplikacionin PHP, stilet CSS dhe JavaScript.
- Krijoi mangësitë e qëllimshme (S-01 … S-13), i dokumentoi në `SECURITY.md`, dhe më pas i rregulloi pas testimit (`56b5ce6`).
- Krijoi testet automatike HTTP në `tests/security_tests.php`.
- Ekzekutoi kërkesat `curl` për T1–T14 përmes Burp proxy, me asistencë AI (shih `docs/burp-results.md`). Testimi manual në Burp Suite nuk u krye nga AI: u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu).
- Draftoi dhe rishikoi dokumentet Markdown (`README.md`, `TESTING.md`, `SECURITY.md`, `PROGRESS.md`, `REQUIREMENTS.md`).
- Ndërtoi dhe redaktoi raportin `.docx` mbi shabllonin zyrtar (skriptet në `docs/report/work/`).
- Përgatiti commit-et Git.

## Verifikimi

- Docker Desktop 4.103.0 dhe MariaDB 11 u përdorën për ekzekutimin e aplikacionit dhe të testeve automatike (`TESTING.md` §3).
- Testet automatike: 10/10 defensive PASS; 12 mangësi u konfirmuan para rregullimit dhe u verifikuan si NOT-REPRODUCED pas tij.
- Verifikimi i plotë i ndërfaqes në shfletues dhe verifikimi në macOS **nuk janë kryer ende**.

## Kontributi i studentëve

Testimi manual në Burp Suite u realizua nga Diona Gërxhaliu (sipas deklaratës së Dionës Gërxhaliu). Kontributi individual i anëtarëve të tjerë të grupit në zhvillimin e kodit, testimin dhe dokumentimin **nuk është konfirmuar** dhe nuk shkruhet në këtë dokument. Studentët duhet ta përshkruajnë vetë kontributin e tyre, nëse e dëshirojnë.

## Ndarja e përgjegjësive për raportin

Ndarja e faqeve të raportit (secili student: 12 faqe, 25% e 48 faqeve të numërueshme; faqja 35 "Referencat" nuk numërohet; raporti ka 52 faqe gjithsej):

| Studenti | Faqet e raportit |
|---|---|
| Diart Selmani | 4–11 dhe 36–39 |
| Diona Gërxhaliu | 12–19 dhe 40–43 |
| Diellor Sinani | 20–27 dhe 44–47 |
| Dielsa Maloku | 28–34 dhe 48–52 |

Ndarja është e planifikuar mbi paginimin e versionit korrigjuar; përgjegjësitë sipas përmbajtjes janë përshkruar në seksionin 3.9 të raportit.

## Verifikimi i raportit

Raporti final gjendet në [Word](../report/TechZone%20final.docx) dhe [PDF](../report/TechZone%20final.pdf). Skriptet e përdorura për redaktimin e raportit gjenden në [dosjen e punës](../report/work/).

Skedari `TechZone-Prompts.md` (përmbledhja e kërkesave të punës me AI) është një rikonstruksion i redaktuar mbi përmbledhjen e studentëve, jo një transkript i fjalë për fjalë dhe nuk është provë që veprimet e kërkuara u kryen.

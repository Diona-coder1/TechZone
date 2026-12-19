# Shablloni i gjetjes (Finding)

Përdoreni një kopje për çdo gjetje. Emërtimi: `F<nr>-<kategoria>.md`, p.sh. `F01-idor-orders.md`. Vetëm gjetjet e konfirmuara ose të refuzuara me arsye shkruhen këtu.

---

## F-__: [Titulli i gjetjes]

| Fushë | Vlera |
|---|---|
| ID e testit | T__ (dhe ID-ja e mangësisë, p.sh. S-01) |
| Kategoria | Autorizimi / Sesioni / Logjika e biznesit / Validimi i hyrjes / Konfigurimi / API |
| OWASP Top 10 (2021) | `A__ – emri` (p.sh. A01 Broken Access Control) |
| OWASP API Top 10 (2023) | Opsionale, p.sh. API3 BOPLA |
| WSTG | p.sh. ATHZ-04 (verifikoni kodin në faqen zyrtare) |
| Statusi | Konfirmuar / Refuzuar (negativ) / Pending |
| Versioni i aplikacionit | Commit-i (`git rev-parse --short HEAD`) |
| Data dhe ora e testit | `____` |
| Llogaritë e përdorura | A: `____` (customer), B: `____` (customer) |

### Përshkrimi
Një paragraf: çfarë është dobësia dhe ku ndodhet (URL, parametri, skedari dhe rreshti në kod).

### Skenari i sulmit (2 fjali)
1. ____
2. ____

### Vektori CVSS (v3.1 ose v4.0 – vektori i plotë, jo vetëm pikët)
- Versioni: `CVSS:3.1` / `CVSS:4.0`
- Vektori: `CVSS:3.1/AV:_/AC:_/PR:_/UI:_/S:_/C:_/I:_/A:_`
- Pikët: `__` (`Critical / High / Medium / Low`)
- Arsyetimi për secilin metrik: ____

*Vlerësimi i pikëve duhet bërë nga studentët me kalkulatorin zyrtar të FIRST; nuk shkruhet këtu paraprakisht.*

### Hapat e riprodhimit (me screenshot)
| Hapi | Modul | Veprimi | Screenshot |
|---|---|---|---|
| 1 | Proxy | Kapja e kërkesës origjinale | `T__-proxy-1.png` |
| 2 | Repeater | Ndryshimi i parametrit `____` | `T__-repeater-2.png` |
| 3 | Comparer | Krahasimi i përgjigjeve | `T__-comparer-3.png` |
| 4 | ____ | ____ | ____ |
| 5 | ____ | ____ | ____ |

Për gjetjet B, C, D: të paktën pesë hapa në Burp, secili me screenshot dhe shpjegim.

### Kërkesa dhe përgjigja (raw HTTP, të maskuara)
Vendosni tekstin e plotë në `docs/evidence/` dhe referojuni këtu:
- Kërkesa origjinale: `docs/evidence/T__-original.http`
- Kërkesa e modifikuar: `docs/evidence/T__-modified.http`

### Ndikimi
Çfarë mund të bëjë një sulmues dhe cilat të dhëna/veprime preken. Përfshini edhe kufizimet: çfarë **nuk** u provua.

### Rekomandimi / rregullimi
- Ndryshimi në kod: ____ (file dhe funksioni)
- Sjellja e sigurt e pritur: ____
- Pse funksionon kontrolli: ____

### Verifikimi (retest)
| Kërkesa | Para rregullimit | Pas rregullimit | Rezultati |
|---|---|---|---|
| ____ | ____ | ____ | PENDING |

Shkruani një fjali për secilin test negativ: cili mekanizëm e ndaloi (p.sh. "Kontrolli në server i pronësisë së porosisë e refuzoi kërkesën me 404").

### Shënime
Çdo gjetje jashtë listës së mangësive të parashikuara (SECURITY.md) raportohet veçmas, me shënimin "Gjetje shtesë".

---

## Kontrolli i cilësisë para dorëzimit

- [ ] Gjetja lidhet me një test ID dhe me një mangësi (S-xx) ose shënohet "shtesë".
- [ ] Vektori CVSS është i plotë dhe arsyetimi shkruhet.
- [ ] Të gjitha token-et dhe fjalëkalimet janë të maskuara.
- [ ] Nuk ka të dhëna personale reale.
- [ ] Retest-i është kryer dhe dokumentuar.

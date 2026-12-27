# Lokálna bezpečnostná analýza polascin.net

Dňa 16. 12. 2026 vrátilo GitHub API pre `code-scanning/default-setup` stav
`not-configured` bez plánu. Rozhranie `code-scanning/analyses` hlásilo
`no analysis found`. V histórii dostupných vetiev sme nenašli workflow
CodeQL ani odosielanie SARIF. Neexistoval teda overiteľný spúšťač,
výstup pre pull request ani spotrebiteľ reportov. Nie je známe, či bola
analýza niekedy predtým odstránená.

## Spustenie na Windows 11

Z koreňa projektu, s Gitom, Pythonom 3.11 alebo novším a Node.js na PATH.
Prvý príkaz treba iba pri inštalácii. RemoteSigned platí len pre spustený
proces a jeho potomkov. CodeQL používa pomocné skripty Windows PowerShellu.

```powershell
powershell.exe -NoProfile -ExecutionPolicy RemoteSigned -File scripts/security/install.ps1
powershell.exe -NoProfile -ExecutionPolicy RemoteSigned -Command 'python -B scripts/security/scan.py; exit $LASTEXITCODE'
```

Inštalátor overí SHA-256 nových archívov. Existujúce inštalácie neprepisuje.
Verzie pre tento verejný repozitár sú CodeQL 2.27.7, OpenGrep 2.2.0
a pravidlá opengrep-rules z revízie uvedenej v inštalátore. Pri aktualizácii
overte pôvod archívov a ich súčty, použite nový priečinok a zopakujte audit.

## Kedy a čo kontrolovať

Spúšťa sa ručne pred pushom zmien kódu a ako krok pravidelného auditu
v `.doaudit.md`. Nové súbory najprv pridajte do indexu. Analyzujú sa
aktuálne pracovné kópie súborov evidovaných v Gite. Databázy sa vytvárajú
z oddelenej kópie bez priečinka .git, lokálnych nastavení a nenahraných
súborov. Nespúšťa sa kód webu ani nasadenie. Skener nepotrebuje token
a nepublikuje výsledky. Nie je to kontrola vynútená na serveri, anotácia
pull requestu ani služba bežiaca pri vypnutom počítači.

Každý beh vypíše svoj priečinok v `%USERPROFILE%\.cache\polascin-sast\report-*`.
V ňom skontrolujte `summary.json`, protokoly a štyri súbory SARIF.
CodeQL používa security-extended pre JavaScript, Python a definície Actions.
PHP kontroluje OpenGrep. Zistenia sú aj v `php.json`. Reporty môžu obsahovať
úryvky zdrojového kódu. Nezverejňujte ich. Dočasné databázy sa po behu odstránia.

* 0 znamená dokončenú analýzu bez nových nálezov na posúdenie.
* 1 znamená nález na posúdenie. Skontrolujte miesto a tok údajov v SARIF.
* 2 alebo chýbajúci súhrn znamená neúplný beh. Skontrolujte príslušný log.

Všetky výsledky zostávajú v SARIF. Súbor `reviewed.json` obsahuje len
ručne posúdené upozornenia PHP s odôvodnením. Kľúč obsahuje cestu, pravidlo,
riadok a SHA-256 celého súboru s koncami riadkov LF. Po zmene súboru treba
opätovne preveriť všetky jeho nálezy. Pri zmene volaných funkcií alebo pravidiel
preverte aj ich použitie v nezmenených súboroch. Výnimky neobnovujte automaticky.
Samostatne zostávajú kontroly závislostí npm a tajomstiev ggshield.

## Linux

Inštalátor aj `scan.py` počítajú s Windows: `codeql.exe` a `opengrep.exe`
v `%USERPROFILE%\.cache\polascin-sast`. Linuxový balík tu nie je. Na TEO
sa sken nespúšťa sťahovaním náhrady, ak by počas neho na `/` zostalo menej
ako 32 GiB voľného miesta. Kým lokálne binárky nie sú v tejto cache, výsledok
auditu je neoverený, nie tichý súhlas. Reporty sa na GitHub neposielajú.

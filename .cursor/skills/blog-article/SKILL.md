---
name: blog-article
description: >-
  Publishes a polascin.net blog essay from supplied text: proofreading, all
  site languages, cover image, Google Drive PNG, database seed, deploy, and
  social posts. Use when the user supplies text for a blog article on
  polascin.net, asks to publish or zverejniť článok, or mentions obálku,
  jazykové mutácie, or posts on X, Facebook, LinkedIn, Threads, Substack, or Medium.
---

# Blogový článok na polascin.net

Ak slug už existuje, nedej duplikát článku ani sociálne príspevky. Čisto dokumentačné zmeny nie. Článok na webe nenechávaj čakať na Disk ani sociálne siete.

Poradie: korektúra a seed (1+4) → obálka WebP + JPEG pre OG (2, seeder ju vyžaduje) → PNG na Disk (3, môže ísť súbežne) → testy, commit, push, deploy, overenie produkcie → sociálne siete (5).

Jazyky: `sk` (zdroj), `en`, `cs`, `de`, `fr`, `es`, `pl`, `hu`, `it`, `uk` (`appLanguages()`). Autor: `MUDr. Ľubomír Polaščín`. DB sa plní len cez `setup_db.php` (`seedPublishedArticleFromFile`).

## 1. Korektúra a seed

- Pred korektúrou prečítaj a dodrž `.cursor/skills/humanizacia-neodborneho-textu/SKILL.md`. Platí aj pri úprave už zverejneného článku. Fakty over Tavily (názvy, URL, dátumy). Nevyhlasuj rukopis za uverejnený, kým to text nepovie. PDF alebo kniha je zdroj: článok je esej, nie prepis celku. Plný text v knižnici prepoj cez `library.php?slug=`.
- Ak návrh opisuje stav, ktorý medzitým zmenil vlastný zverejnený katalóg autora, ponechaj datovanú udalosť a uveď neskorší overený stav. Prekonaný stav nepodávaj ako súčasný.
- TextGrain ani obdobné zdrsnenie textu nepoužívaj v žiadnom jazyku, v seed súbore, v alt texte ani v sociálnych príspevkoch. Píš obyčajný text. Platí natrvalo.
- `content/articles/{slug}.php`: 403 guard ako existujúce seed súbory; `slug` `[a-z0-9-]+`; `category` `blog`; `published_at` teraz v Europe/Bratislava (test odmieta budúcnosť); `image` `images/articles/{slug}.webp`.
- Každý jazyk: `title` ≤255, `excerpt`, `image_alt` ≤255, HTML `content`. Žiadny `<script>` a žiadna výzva na kontakt (`contact.php`). Disclaimer pri osobnej alebo medicínskej skúsenosti. Úvod neopakuje titulok.
- `image_alt` opisuje obrázok. Nesmie to byť druhý titulok. Verejný výpis ho dáva do `alt` aj `og:image:alt`.
- CS: slovenské reálie (SOLEN/Via practica, dýchavica → dušnosť, rajón → spád) podľa existujúcich článkov. `skill.md` nechaj ako názov súboru.
- Migrácia `YYYYMMDDNN_short_name` v `setup_db.php` a ten istý kľúč v `scripts/audit_db_check.php` `EXPECTED_MIGRATIONS`. Seeder existujúce `(slug, lang)` nevypisuje; doplní chýbajúce a aktualizuje obálku.

## 2. Obálka

- Použi dostupný nástroj imagegen. Ilustrácia preferenčne 16:10 podľa aktuálneho zadania, bez textu a log, fialová `#3d1a78` a tyrkys `#078d70`. Generátor dáva 16:9. Obálka na web je 1600×1000, stredový orez po zväčšení, rovnako ako posledné obálky. Zachovaj najmenej 1200×675 a bez pridaného zrna, šumu či textúrnych prekrytí.
- Nástroj môže uložiť JPEG s príponou `.png` alebo `.jpg`. Podľa obsahu použi `imagecreatefromjpeg` alebo `imagecreatefrompng`. Výstup: `images/articles/{slug}.webp`, kvalita 82.
- Potom `php scripts/make_og_covers.php`. JPEG dvojička `images/articles/og/{slug}.jpg` ide do commitu. Bez nej test spadne. WebP náhľad LinkedIn nezobrazí.

## 3. PNG na Google Disk

- Z WebP urob skutočné PNG (`imagepng`, signatúra PNG, nie premenovaný JPEG).
- Skopíruj na `G:\Môj disk\polascin.net obálky blogu\` (Windows) alebo `~/Library/CloudStorage/GoogleDrive-polascin@gmail.com/Môj disk/polascin.net obálky blogu/` (Mac); účet polascin@gmail.com, priečinok `1a_g8vTcMH3hIA2rECaV0aRVoPp3xfwFC`. Staršie ID `1MOa4l69tswsLmQB3ZmYAdoZd9gZ5aVas` je v koši. Google Drive MCP `create_file` nevie binárne PNG: po lokálnej kópii over cloud cez `search` (`exactName`, `folderId`). Texty sociálnych príspevkov ulož ako Google Doc do toho istého priečinka.
- PNG necommituj. Lokálne tmp zmaž.

## 4. Test, deploy, produkcia

- `php tests/run.php` musí prejsť. Lokálne `env.ini` s `APP_BASE_URL=http://127.0.0.1:…` a `APP_ENV=local` zhodí kanonické URL testy: spusti s dočasným INI cez `POLASCIN_ENV_PATH` a `APP_BASE_URL=https://polascin.net` (súbor s tajomstvami necommituj).
- Deploy cez `hooks/deploy.sh` robí rsync pracovného stromu: nedokončené `content/articles/*.php` a ich obálky sa môžu dostať na server. Nechávaj v strome len to, čo má ísť live, alebo ich pred deployom odlož mimo `content/articles/`.
- Ak je `main` za `origin/main`, najprv `git pull --ff-only`.
- Commit a push na `main`. Hooky nepreskakuj, force push nie. Nekomituj `private/`, `.env`, `*.ini` okrem `env.ini.example`, ani PNG.
- Ak GitGuardian hlási `ggshield: command not found`, pred commit pridaj do `PATH` adresár s `ggshield.exe` pod `%USERPROFILE%\.cache\pre-commit\`. Git config nemeň.
- Z lokálneho Windows alebo Mac prostredia nasadzuj lokálnymi nástrojmi (`bash hooks/deploy.sh --migrate`) cez SSH alias `websupport` a následne over idempotentný druhý beh `php setup_db.php`. Keď je commit už pushnutý na `websupport`, režim `archive` v `hooks/deploy.sh` rozbalí strom priamo z `~/git/polascin.net.git` na serveri. GitHub Actions „Deploy to polascin.net“ je od Behu #49 len `workflow_dispatch` záloha; push na `main` ho nespúšťa. Pri lokálnych commitoch použi `[skip deploy]`. Na Macu maj `~/.config/polascin/deploy.env` (`POLASCIN_DEPLOY_TARGET=websupport`, `POLASCIN_REMOTE_PATH` = `readlink -f ~/polascin.net/web` na serveri) a pred prácou `git pull --ff-only websupport main`.
- Over produkciu: `/`, articles, contact, newsletter, sitemap, login HTTP 200; `/deploy_info.php` a `/i18n.php` 403; CSP s nonce a bezpečnostné hlavičky. Spot-check SK, EN a jeden ďalší jazyk plus hreflang v sitemape. `og:image` je JPEG. `og:title` kanonickej stránky je slovenský; anglický titulok v náhľade crawlera je jazyk session, nie chyba seedu.

## 5. Sociálne siete

Až po HTTP 200 kanonickej URL `https://polascin.net/article.php?slug=SLUG` (bez `lang=`). Text vždy slovenský, s touto URL a s ilustráciou. Povinné siete sú X, Facebook, LinkedIn a Threads. Substack a Medium patria k úlohe len vtedy, keď o ne používateľ v tej istej úlohe výslovne požiada. Heslo, passkey ani 2FA nehádaj. Dialóg nechaj otvorený, na danej sieti zastav a pokračuj ostatnými. Sieť, ktorá zlyhá, nahlás; web ostane live. Pred ďalším článkom skontroluj, či slug na profile už nie je. Cursor IDE browser často nemá prihlásené session (X/FB/LinkedIn/Threads ukazujú „Prihlásiť sa“): balík textov + PNG na Disk priprav vždy; bez session nepublikuj a v reporte uveď blocker. Slug do zoznamu nižšie pridaj len po overenom permalinku.

Prehliadač: `cursor-ide-browser` (tabs → navigate → lock → interact → unlock). CDP `DOM.setFileInputFiles` je zakázané. Ak súbor inak nenahráš, uverejni text a kanonickú URL (OG JPEG z webu) a v reporte napíš, že lokálna príloha zlyhala.

### X.com @polascin

Účet `https://x.com/polascin`, nie `@LPolascin99873` a nie `@polacin`. Overenie: „Odhlásiť používateľa @polascin“, na profile „Upraviť profil“.

Tweet: hook z SK title/excerpt, URL sa počíta ako 23 znakov, pod 280. Pole „Text príspevku“ → „Uverejniť“ v compose, nie v sidebari. Zober `https://x.com/polascin/status/…`.

Po úspechu doplň slug do zoznamu nižšie a ten doplnok commitni ako `docs(rules): … [skip deploy]`.

Už na X (neopakovať): `oznamenie-unesie-uzsi-titulok`, `policko-ktore-ostalo-prazdne`, `ktora-verzia-sa-dostala-na-papier`, `co-sa-zmesti-na-dierovanu-pasku`, `prve-rano-druhe-rano`, `prompt-nie-je-trezor`, `devs-sa-vyslovuje-deus`, `slub-nie-je-vysledok`, `najprv-priprav-potom-prepni`, `meno-chyba-clovek-zostava`, `minuty-ktore-v-tabulke-nevidno`, `najuzitocnejsia-ai-kreslila-mapu`, `podpis-este-nie-je-vydanie`, `ak-student-potrebuje-ai-na-skusku`, `dve-platne-upravy-jedna-strata`, `neukazany-rozdiel-nie-je-dokaz-rovnosti`, `anomalia-este-nie-je-introspekcia`, `sestnast-tokenov-na-rozmyslanie`, `lekar-ako-pacient-glp1-a-kortikosteroidy`, `ai-agent-bezpecnostny-audit-arenibus`, `hypertenzia-oblicky-algoritmus-pre-vld`, `ai-modely-ako-nastroje-nie-operacny-system`, `ai-recepcna-dvanast-otazok`, `cloudflare-zakaz-ai-trenovania`, `skener-tajomstiev-shell-historia`, `arenibus-v-google-4177-testov`, `ai-book-trailer-ponuka-je-scam`, `atlas-agents-studeny-email-z-icloud`, `awai-dvojstranovy-pribeh-za-1500`, `dobry-skeptik-viac-nez-pochybnost`, `ceresare-z-kyjova`, `ochrana-webu-pred-ai-aj-pred-vlastnou`, `efektivita-sa-doplni`, `inkrementalna-hemodialyza-nie-je-skratka`, `tri-ponuky-za-tyzden-nikto-necital`, `pipeline-ktory-podpisujem`, `co-jestvuje-ked-nic-nezjestvuje`, `prezivanie-je-vychodisko-nie-odpoved`, `aj-clovek-ma-svoj-skill-md`, `pravidlo-zrusenia-po-umrti`, `kup-na-uzke-miesto`, `spravne-cislo-zla-mena`, `menej-hlaseni-nie-menej-prace`, `najvacsia-verzia-nie-je-najuzitocnejsia`, `zvedavost-bez-pozicanej-autority`, `v-norme-chyba-uacr`, `zlyhanie-oblicky-interval-osem-tyzdnov`, `ohrozenie-zivota-samo-suhlas-nenahradi`, `pozna-moje-mena-este-nie-je-citanie`, `ta-ista-smrt-moze-byt-tri-ciny`, `mercury-claude-tri-ulohy-jeden-beh`, `lacnejsi-token-drazsi-ucet`, `mesiac-v-ktorom-sa-overovalo-vsetko`, `kontext-prichadza-po-davkach`, `kto-vlastni-zaznam-o-vydani`, `pred-verdiktom-over-ciel`, `mensia-suma-nie-je-zlava`, `odporucanie-nie-je-povolenie`, `co-po-kongrese-lepsie-pre-pacienta`, `co-drzi-spomienku-pohromade`, `klauzula-nie-je-dokaz`, `biotin-pred-odberom-krvi`, `otaznik-za-machom`, `suhlas-ktory-sa-da-vziat-spat`, `posledna-navsteva-sa-pozna-spatne`, `na-co-sa-neopytal`, `kto-sa-ozve-pacientovi`, `dva-prazdne-ramy`, `druha-kniha-v-kosiku`, `pri-lozku-filozofia-mlci`, `pycha-ktora-sa-tvari-ako-svedomie`, `podrobnejsie-nie-je-spravnejsie`, `povolenie-ktore-prezilo-pokus`, `na-treti-raz-to-preslo`, `cislo-ktore-som-prestal-ukazovat`, `dve-osoby-a-obe-som-ja`, `pacient-ktory-suhlasil-prilis-rychlo`.

### Ostatné siete

| Sieť | Vstup | Ako publikovať |
|------|--------|----------------|
| Facebook | `https://www.facebook.com/lubomir.polascin` | Feed composer, nie skeleton na profile. Text vlož raz, URL naraz zo schránky, nie po znakoch (náhľad sa načítava pri každom znaku a hosting vráti 429). Ak náhľad ukáže 429, Sharing Debugger „Scrape Again“ a nový composer. Ak `innerText` ostane prázdny, nepublikuj a nechaj dialóg používateľovi. Text v tlačidle „What's on your mind?“ po Post nie je dôkaz zverejnenia: over permalink (pfbid/posts) alebo text vo feede mimo composera. |
| LinkedIn | `https://www.linkedin.com/in/lubomirpolascin/` alebo `/sharing/compose` | Post to Anyone. Vložený text stratí prázdne riadky: odseky píš s Enter Enter, URL vlož. Ak je Post disabled, medzera a backspace (alebo `InputEvent` cez Runtime.evaluate). URN ber len z príspevku, ktorého text začína hookom; over aj na `/in/…/recent-activity/all/` (čas „now“/„1m“). |
| Threads | `https://www.threads.com/@lubomirpolascin` | Cookie banner Decline/Allow. Nepíš `slowly`. Pred Post musí byť hook v `innerText` raz. Pri zdvojení nepublikuj. Lexical composer v Cursor IDE browser často neberie `fill`/`type` a Uverejniť dialóg zatvorí bez príspevku; tlačidlo „Vytvoriť“ niekedy neotvorí dialóg vôbec: vtedy nechaj hotový text používateľovi a nevyhlasuj zverejnenie. |
| Substack | `https://polascin.substack.com/publish/post` | Priamy editor, nie sidebar Create. Audience Everyone. Ak vyskočí „Add subscribe buttons“, klikni „Publish without buttons“ a nezaškrtávaj „Don’t ask again“. Verejná URL je v poli na share center (`/p/…`), bez query. |
| Medium | `https://medium.com/new-story` | Cloudflare „Attention Required!“ alebo editor bez textového poľa (iframe) znamená stop. Stránku nechaj otvorenú. |

Ak login, passkey, 2FA alebo Cloudflare zastaví automatizáciu, dialóg nechaj použiteľný a blocker uveď v reporte.

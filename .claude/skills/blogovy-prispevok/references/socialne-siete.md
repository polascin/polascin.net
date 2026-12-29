# Sociálne siete

Spoločné pravidlá:

- Až po HTTP 200 kanonickej URL `https://polascin.net/article.php?slug={slug}` (bez `lang=`) a po tom, čo `og:image` vracia 200.
- Text vždy po slovensky: hook zo slovenského titulku alebo excerptu, jedna až tri vety pointy, kanonická URL. Bez hashtagového spamu (najviac dva), bez emoji, bez pomlčiek, bez textGrainu.
- Vždy s ilustráciou. Použi OG JPEG `images/articles/og/{slug}.jpg` z lokálneho repozitára (alebo PNG z Disku) ako prílohu. Ak sieť po vložení URL ukáže vlastný náhľad s obrázkom z webu, stačí náhľad; inak súbor prilož.
- Pred publikovaním skontroluj profil, či tam slug už nie je (duplikát nerob).
- Heslo, passkey ani 2FA nikdy nehádaj a nezadávaj. Ak sieť žiada prihlásenie, Cloudflare overenie alebo CAPTCHA, zastav na tejto sieti, dialóg nechaj otvorený používateľovi, pokračuj ďalšou sieťou a v reporte uveď blocker. Web ostáva live bez ohľadu na siete.
- Prehliadač: Claude in Chrome (prihlásená relácia používateľa, má nahrávanie súborov) je prvá voľba na publikovanie s prílohou. Vstavaný prehliadač Claude použi len na čítanie a overenie. Ak príloha zlyhá a sieť neurobí náhľad z URL, uverejni text s kanonickou URL a v reporte napíš, že lokálna príloha zlyhala.
- Po každej sieti si zober verejnú URL príspevku do reportu.

## X (@polascin)

- Účet `https://x.com/polascin`. Iný účet v relácii (napr. `@LPolascin99873`) nepoužívaj; over cez „Odhlásiť používateľa @polascin“ alebo „Upraviť profil“ na profile.
- Tweet pod 280 znakov, URL sa počíta ako 23 znakov. Napíš do poľa „Text príspevku“ v composeri, priložiť obrázok, „Uverejniť“ v composeri (nie tlačidlo v bočnom paneli).
- Výsledok `https://x.com/polascin/status/…`.
- Po úspechu doplň slug na koniec zoznamu „Už na X (neopakovať)“ v `.cursor/skills/blog-article/SKILL.md` a commitni `docs(skills): slug {slug} je na X [skip deploy]`, push na `websupport` a `origin`.

## Facebook

- `https://www.facebook.com/lubomir.polascin`, feed composer („Čo máte na mysli?“), nie skeleton na profile.
- Text vlož naraz. URL vlož naraz zo schránky, nie po znakoch (náhľad sa načítava pri každom znaku a hosting vráti 429). Ak náhľad ukáže chybu 429, otvor Sharing Debugger, „Scrape Again“, a nový composer.
- Ak je po vložení `innerText` composeru prázdny, nepublikuj; nechaj dialóg používateľovi.
- Ak composer už drží koncept iného článku (súbežná úloha), neprepisuj ho. Ulož cudzí koncept alebo dialóg nechaj a pokračuj inou sieťou.

## LinkedIn

- `https://www.linkedin.com/in/lubomirpolascin/` alebo `https://www.linkedin.com/sharing/compose`, viditeľnosť „Anyone“.
- Vložený text stratí prázdne riadky: odseky oddeľ dvoma Enter priamo v editore. URL vlož. Ak je „Post“ neaktívny, napíš medzeru a Backspace.
- URN príspevku ber len z príspevku, ktorý začína tvojím hookom.

## Threads

- `https://www.threads.com/@lubomirpolascin`. Cookie banner: odmietni nepovinné.
- Pred „Post“ musí byť hook v `innerText` presne raz. Pri zdvojení textu nepublikuj, vyčisti a napíš znova.
- Lexical composer v Cursor IDE browser často neberie `fill`/`type` a Uverejniť dialóg zatvorí bez príspevku na profile. Vtedy nechaj hotový text používateľovi a nevyhlasuj zverejnenie.

## Substack a Medium (len na výslovnú žiadosť)

| Sieť | Vstup | Poznámky |
|------|-------|----------|
| Substack | `https://polascin.substack.com/publish/post` | Priamy editor, nie sidebar Create. Audience Everyone. Pri „Add subscribe buttons“ klikni „Publish without buttons“, nezaškrtávaj „Don’t ask again“. Verejná URL je `/p/…` bez query. |
| Medium | `https://medium.com/new-story` | Cloudflare „Attention Required!“ alebo editor bez textového poľa znamená stop. Stránku nechaj otvorenú. |


## Overené publikovanie 10. novembra 2026

Slug `co-zostane-ked-ai-stichne`, kanonická URL `https://polascin.net/article.php?slug=co-zostane-ked-ai-stichne`:

- Facebook s náhľadom finálnej ilustrácie: https://www.facebook.com/lubomir.polascin/posts/pfbid0z1z8mvZ3nsEYoDKFhBqyqAFM6jPezMnhE95LJnu93U55WB7nqc464rEUigYAsosBl
- LinkedIn s náhľadom finálnej ilustrácie: https://www.linkedin.com/feed/update/urn:li:activity:7525749398547476480/
- X a Threads: v overenej relácii chýbalo prihlásenie; úspešné publikovanie nebolo potvrdené. Pri pokračovaní najprv over profil a existujúce príspevky.

Facebook ani LinkedIn k tomuto slugu nezakladaj znova.

### Súbežné duplicity z druhého chatu, zistené 10. novembra 2026

K rovnakému slugu vznikol pri súbežnom publikovaní ešte jeden pár príspevkov:

- Duplicitný Facebook: https://www.facebook.com/lubomir.polascin/posts/pfbid027ycjtbpQ1bQ9pyVx2j5reGe8zu3yJWSJEpH8XKyJpf7EMyYNUYUVhKLJ1ht3ptsDl
- Duplicitný LinkedIn: https://www.linkedin.com/feed/update/urn:li:activity:7525749798793256960/

Ich odstránenie bolo navrhnuté používateľovi, zatiaľ nie je potvrdené ani vykonané. Existujúce prvé publikácie uvedené vyššie ostávajú zachované. K tomuto článku už nezakladaj ďalší Facebook ani LinkedIn príspevok. X a Threads ostávajú bez potvrdeného zverejnenia. Pred každým externým odoslaním znovu prever stav súbežných úloh a evidenciu publikovania.

## Overené publikovanie 14. novembra 2026

Slug `rast-ktory-zhorsi-pristup`, kanonická URL `https://polascin.net/article.php?slug=rast-ktory-zhorsi-pristup`:

- LinkedIn (text + OG náhľad): https://www.linkedin.com/feed/update/urn:li:activity:7527308178036826112/
- Facebook: v jednej relácii sa na profile objavil odkaz na `slug=rast-ktory-zhorsi-pristup`; po obnovení timeline príspevky v a11y strome často chýbali. Pred ďalším odoslaním over profil; ak príspevok je, neduplikuj. Permalink ešte nie je v tomto zozname.
- X: Cursor IDE browser na passkey/2FA; nepublikované.
- Threads: relácia @lubomirpolascin OK, ale Lexical composer v Cursor browseri neberie spoľahlivo fill/type; klik Uverejniť dialóg zatvorí bez príspevku na profile. Ručné vloženie textu + URL (a PNG z Disku) ostáva potrebné.

LinkedIn k tomuto slugu nezakladaj znova. X a Threads k tomuto slugu zakladaj len po overení, že na profile ešte nie sú.

## Overené publikovanie 14. novembra 2026 (prenosný zámer)

Slug `prenosny-zamer-miestne-opravnenia`, kanonická URL `https://polascin.net/article.php?slug=prenosny-zamer-miestne-opravnenia`:

- LinkedIn (text + OG náhľad JPEG): https://www.linkedin.com/feed/update/urn:li:activity:7527317547722088449/
- Facebook: v composeri bol koncept iného článku (Heliora); neprepisované. Texty a PNG sú na Disku.
- X: Cursor IDE browser bez prihlásenia (redirect na login/onboarding); nepublikované.
- Threads: relácia @lubomirpolascin OK, dialóg „Nové vlákno“ otvorený, Lexical však neprijal `fill` (pole ostalo prázdne); nepublikované. Texty sú na Disku.

LinkedIn k tomuto slugu nezakladaj znova. X, Facebook a Threads zakladaj len po overení, že na profile ešte nie sú.

## Overené publikovanie 17. novembra 2026

Slug `najuzitocnejsia-ai-kreslila-mapu`, kanonická URL `https://polascin.net/article.php?slug=najuzitocnejsia-ai-kreslila-mapu`, všetko cez Claude in Chrome v prihlásenej relácii:

- X (@polascin, text + priložený OG JPEG): https://x.com/polascin/status/2122577701525410237
- LinkedIn (text + OG náhľad): https://www.linkedin.com/feed/update/urn:li:activity:7527842574972383232/
- Facebook (text + OG náhľad): príspevok overený na profile, permalink nezaznamenaný.
- Threads (text + priložený OG JPEG): https://www.threads.com/@lubomirpolascin/post/Df1S-puiGFa

Poznámky k postupu: na X po prvom kliknutí na Uverejniť vyskočí pripomienka popisu obrázka a príspevok sa medzitým odošle, pred ďalším pokusom over profil. Na Threads sa URL písaná po znakoch zalinkuje len po `/article`; riadok s URL označ a vlož celý naraz (`insertText`), nesprávnu kartu náhľadu zavri a prilož JPEG.

K tomuto slugu už nezakladaj príspevok na žiadnej zo štyroch sietí.

## Overené publikovanie 12. decembra 2026

Všetko cez Claude in Chrome (Browser 1) v prihlásenej relácii, každý príspevok s ilustráciou (X a Threads priložený OG JPEG, Facebook a LinkedIn náhľad z URL):

- `otaznik-za-machom`: X https://x.com/polascin/status/2131824039702442036 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid02jTvDKiftHzin268vMYhFqAqosfZsMAJVuFJwC612fq8YoZKwvQuzJYXH2QvnsNVPl · LinkedIn na profile (URN sa z DOM nedal prečítať) · Threads https://www.threads.com/@lubomirpolascin/post/Dg3AILFCBNJ
- `suhlas-ktory-sa-da-vziat-spat`: X https://x.com/polascin/status/2131852628590268431 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid023tDJpg2YsuPAPS2gohvkSkMQ1hEH86pgj7WLQr94fDiAJjKPGM3qL4wPUQPpBS5gl · LinkedIn na profile · Threads https://www.threads.com/@lubomirpolascin/post/Dg3MgpVCMYO
- `posledna-navsteva-sa-pozna-spatne`: X https://x.com/polascin/status/2131855469429801361 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid0wSVhRuggA8HHCcn5NCVc6mkkFb4wCmFzYyaU33GYHioNCZQSny29Q7w9LxusXPoul · LinkedIn na profile · Threads https://www.threads.com/@lubomirpolascin/post/Dg3OCkkCOFM

K týmto trom slugom už nezakladaj príspevok na žiadnej zo štyroch sietí. Poznámky: Facebook a LinkedIn ukazujú v náhľade anglický `og:title`, lebo web pre kanonickú URL volí jazyk podľa `Accept-Language` crawlera. Na Facebooku vkladanie celého textu cez `insertText` zlúčilo odseky a pri opakovaní zdvojilo text; spoľahlivé je písať odsek, dvakrát Enter a URL vložiť naraz cez `insertText`, čistiť cez Ctrl+A a Delete.

## Overené publikovanie 20. decembra 2026

Slug `pycha-ktora-sa-tvari-ako-svedomie`, všetko cez Claude in Chrome v prihlásenej relácii, každý príspevok s ilustráciou (X priložený OG JPEG s popisom obrázka, Facebook, LinkedIn a Threads náhľad z URL):

- X: https://x.com/polascin/status/2134640666072269185
- Facebook: https://www.facebook.com/lubomir.polascin/posts/pfbid035qU2EjYaipFY6yiQrkaR6onUmmRKBwMsk5J1QHT7tDdbzHqqgauXBW7Zx6G3CmmTl
- LinkedIn: https://www.linkedin.com/feed/update/urn:li:share:7540407076540411904/
- Threads: https://www.threads.com/@lubomirpolascin/post/DhLAuPLCGY3

K tomuto slugu už nezakladaj príspevok na žiadnej zo štyroch sietí. Poznámky: URN čerstvého príspevku na LinkedIne v DOM aktivity chýba (atribúty majú len staršie príspevky); spoľahlivo ho ukáže ponuka príspevku, „Embed this post“, v poli s kódom (`urn:li:share:…`). Pri súbežnej práci dvoch relácií v jednom checkoute: commituj len vlastné hunky (`git update-index --cacheinfo` alebo `git add -p`), testy spusti v čistom `git worktree` na commite a `hooks/deploy.sh` v režime mirror potrebuje čistý strom, preto počkaj na commit druhej relácie alebo nasadzuj z worktree vetvy `main`.

## Overené publikovanie 23. decembra 2026

X a LinkedIn cez konektor Buffer s priloženým OG JPEG a popisom obrázka, Facebook a Threads cez Claude in Chrome s náhľadom z URL:

- `povolenie-ktore-prezilo-pokus`: X https://x.com/polascin/status/2135720270044238063 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid0H2WLMow25pWrzY5rcCiCVec1RdDFCFmHskjcxUdMz1Q16QK4KK5Z4ttnzb4z2mSLl · LinkedIn https://www.linkedin.com/feed/update/urn:li:share:7541486088788422656/ · Threads https://www.threads.com/@lubomirpolascin/post/DhSrOLPiIm4
- `na-treti-raz-to-preslo`: X https://x.com/polascin/status/2135720281624723893 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid02SFxmM2rkcBBY2GnzsT5L2m1ZBBGPjbtqPcEmjCpto1aSBR4rqKHZJkqw5fCHhz7Ul · LinkedIn https://www.linkedin.com/feed/update/urn:li:share:7541486135433170944/ · Threads https://www.threads.com/@lubomirpolascin/post/DhSrTHsiJzf
- `cislo-ktore-som-prestal-ukazovat`: X https://x.com/polascin/status/2135720293792436511 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid06DRQrrc1YhvFz2ccV9dTQajBJLgqzCXBV3THyj5NDqsSUmXaMSdpEN3PESgZiWwUl · LinkedIn https://www.linkedin.com/feed/update/urn:li:share:7541486182757490688/ · Threads https://www.threads.com/@lubomirpolascin/post/DhSrYg-iD0x
- `dve-osoby-a-obe-som-ja`: X https://x.com/polascin/status/2135720303120498999 · Facebook https://www.facebook.com/lubomir.polascin/posts/pfbid02qyMWPRzQVe5Gmvg7rMtre2PGrNq7MfZpQX85y7HZRA5cNTn12QQcY5UpqkVVQ4qal · LinkedIn https://www.linkedin.com/feed/update/urn:li:share:7541486230883102720/ · Threads https://www.threads.com/@lubomirpolascin/post/DhSrb3yCPa6

K týmto štyrom slugom už nezakladaj príspevok na žiadnej zo štyroch sietí. Poznámky:

- Buffer má pripojené X a LinkedIn. `upload_asset` z verejnej URL OG JPEG, `create_post` s `shareNow`, trvalý odkaz vráti `get_post` v poli `externalLink`.
- Threads: `https://www.threads.com/intent/post?text=…&url=…` predvyplní text aj kartu s obrázkom, netreba písať do editora.
- Facebook: `https://www.facebook.com/sharer/sharer.php?u=…` otvorí verejný príspevok s kartou, text sa dopíše. Pri karte „429 Too Many Requests“ použi Sharing Debugger, „Scrape Again“; platí to aj pre kartu na Threads.
- Zoznam na profile Threads býva niekoľko minút neúplný a nový príspevok v ňom môže chýbať. Hlásenie „Uverejnené“ over cez jeho odkaz „Zobraziť“ alebo posunutím profilu a neopakuj odoslanie. Pri `povolenie-ktore-prezilo-pokus` tak vznikol duplikát, ktorý bol so súhlasom používateľa zmazaný.

## Overené publikovanie 29. decembra 2026

Slug `pacient-ktory-suhlasil-prilis-rychlo`, X a LinkedIn cez konektor Buffer s priloženým OG JPEG a popisom obrázka, Facebook a Threads cez Claude in Chrome s náhľadom z URL:

- X: https://x.com/polascin/status/2137864825757749454
- Facebook: https://www.facebook.com/lubomir.polascin/posts/pfbid02XsQqas5ws5aaPzhgzDW9WYe56LRxWMbrpPxbnbPhKssXk6mD29mNG6L7Yo6BgtGHl
- LinkedIn: https://www.linkedin.com/feed/update/urn:li:share:7543630612264386560/
- Threads: https://www.threads.com/@lubomirpolascin/post/Dhh6mXyCHMi

K tomuto slugu už nezakladaj príspevok na žiadnej zo štyroch sietí. Poznámka: crawler Facebooku dostal po kontrole desiatich jazykov odpoveď 429; „Scrape Again“ prešlo až po približne 30 sekundách bez ďalších požiadaviek, potom sa opravila aj karta na Threads.

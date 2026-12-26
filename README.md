# polascin.net

Zdrojový kód osobnej stránky [polascin.net](https://polascin.net): verejný web,
blog, knižnica textov, kontaktný formulár, newsletter a jednoduchá administrácia.
Aplikácia je postavená na PHP a MariaDB bez aplikačného frameworku.

## Požiadavky

- PHP 8.2 alebo novšie s rozšíreniami PDO MySQL, DOM a iconv alebo mbstring
- MariaDB 10.5+ alebo kompatibilný MySQL server
- web server s HTTPS; Apache pravidlá sú v `.htaccess`

## Lokálne spustenie

1. Skopírujte `env.ini.example` do `private/polascin.env.ini` a doplňte lokálne
   databázové údaje. Adresár `private/` aj všetky `*.ini` sú ignorované Gitom.
2. Vytvorte prázdnu databázu a spustite `php setup_db.php`. Skript je dostupný
   iba cez príkazový riadok a bezpečne aplikuje aj verzované migrácie.
3. Spustite lokálny server, napríklad `php -S 127.0.0.1:8080`, a otvorte
   `http://127.0.0.1:8080`.

Pri prvom vytvorení administrátora nastavte premenné
`POLASCIN_ADMIN_EMAIL` a `POLASCIN_ADMIN_PASSWORD`. Bez explicitného hesla
skript v interaktívnom režime vygeneruje silné jednorazové heslo.

Ak aplikácia beží za reverzným proxy, zapnite `TRUST_PROXY_HEADERS=true` iba
spolu s presným allowlistom `TRUSTED_PROXY_IPS`. Bez allowlistu sa preposlaným
hlavičkám zámerne nedôveruje.

## Viacjazyčnosť

Stránka beží v desiatich jazykoch: slovenčina (predvolená), angličtina,
čeština, nemčina, francúzština, španielčina, poľština, maďarčina,
taliančina a ukrajinčina.

Jazyk sa určuje v tomto poradí:

1. parameter `?lang=` v URL (explicitná voľba, uloží sa do cookie `polascin_lang`),
2. uložená voľba v cookie,
3. hlavička `Accept-Language` vrátane váh `q=`,
4. krajina z hlavičky CDN (`CF-IPCountry` a podobné),
5. predvolený jazyk.

Preklady rozhrania sú v `lang/<kód>.php`; kľúče sú vo všetkých súboroch rovnaké
a regresná sada to kontroluje. Chýbajúci preklad spadne na slovenčinu, takže na
stránke nikdy nezostane prázdne miesto.

Redakčný obsah je viacjazyčný v databáze:

- `articles.lang` určuje jazyk článku, `articles.translation_group` spája
  preklady toho istého článku. Slug musí byť jedinečný v rámci jazyka.
- `content_blocks` majú kľúč jedinečný v dvojici s jazykom. Ak blok pre daný
  jazyk neexistuje, použije sa preklad z katalógu.

Kanonické URL a `hreflang` používajú pre slovenčinu čistú adresu bez parametra,
pre ostatné jazyky adresu s `?lang=`. Prepínač jazyka parameter uvádza vždy,
inak by sa nedalo prepnúť späť na predvolený jazyk.

## Kontroly kvality

Základná regresná sada nevyžaduje databázu:

```text
php tests/run.php
```

Pred odovzdaním zmien sa kontroluje aj syntax všetkých PHP a JavaScript
súborov, lokálne pred nasadením cez `hooks/deploy.sh`. Vývoj ani nasadenie
nezávisia od GitHubu (DEPLOY.md).

## Ikony

Stránky načítavajú `css/icons.css` a písma `fonts/icons-*.woff2`, teda
podmnožinu Font Awesome len s ikonami, ktoré šablóny používajú. Po pridaní
novej ikony `fa-*` spusti `scripts/build_fa_subset.py` (návod je v hlavičke
skriptu) a aktualizuj pin `?v=` v `index.html`, `privacy.html` a `terms.html`.
`php tests/run.php` upozorní, ak ikona v podmnožine chýba.

## Nasadenie

Bežná cesta je `hooks/deploy.sh` z vývojového počítača. Push do remotu nič
nenasadzuje. Skript prenesie verejné súbory, chráni privátnu konfiguráciu a
s prepínačom `--migrate` spustí databázové migrácie. GitHub Actions ostávajú
len ručná záloha (`workflow_dispatch`). Postup, tajomstvá a poistky sú v
[DEPLOY.md](DEPLOY.md).

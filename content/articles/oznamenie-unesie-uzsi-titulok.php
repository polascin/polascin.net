<?php

declare(strict_types=1);

$requestedScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
$executedFile = isset($_SERVER['SCRIPT_FILENAME']) ? realpath((string) $_SERVER['SCRIPT_FILENAME']) : false;
if (
    $executedFile === __FILE__
    || preg_match('~(?:^|/)content/articles/.+\.php(?:/|$)~i', $requestedScript) === 1
) {
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Chyba: súbor článku je interný a nemožno ho spúšťať priamo.\n");
        exit(1);
    }
    http_response_code(403);
    exit('Prístup odmietnutý.');
}
unset($requestedScript, $executedFile);

return [
    'slug' => 'oznamenie-unesie-uzsi-titulok',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-05 21:28:03',
    'image' => 'images/articles/oznamenie-unesie-uzsi-titulok.webp',
    'translations' => [
        'sk' => [
            'title' => 'Čo sa zmestí do titulku',
            'image_alt' => 'Lupa nad dvoma listami s rôzne dlhými farebnými pruhmi.',
            'excerpt' => 'Dva zdroje uvádzali pri tej istej nežiaducej udalosti rozličné údaje. Pred vydaním správy som preto zmenil zadanie.',
            'content' => <<<'HTML'
<p>Z návrhu správy o klinickom skúšaní som vynechal jedno číslo. Pri kontrole podkladov ma naň upozornil nástroj s umelou inteligenciou. V dvoch zdrojoch našiel rôzne údaje o výskyte tej istej nežiaducej udalosti. Podľa jeho hlásenia viedla stopa k tlačovej správe výrobcu. Pôvodnú vedeckú prácu s výsledkami sa mu nájsť nepodarilo.</p>
<p>Skúšanie tu označím vymysleným kódom Velnora-47Q. Rozdiel medzi vetami „výrobca oznámil predbežné výsledky“ a „skúšanie preukázalo“ vidno už v podmete. Za prvú vetu sa môžem zaručiť, keď mám pred sebou oznámenie. Pri druhej by som mal vedieť posúdiť, čo výskumníci merali a čo ich údaje umožňujú tvrdiť. Čitateľ má už z titulku vedieť, komu tvrdenie patrí.</p>
<p>Zadanie som zúžil. Napísať, čo výrobca oznámil, vysvetliť, aké podklady sme mali k dispozícii, a sporný údaj vynechať. To, že nástroj prácu nenašiel, ešte neznamená, že neexistovala.</p>
<p>Z celej prípravy si cením práve tú chvíľu, keď sa písanie zastavilo. Dostal som konkrétny dôvod a mohol som rozhodnúť, pod ktorú vetu sa ako autor podpíšem.</p>
HTML,
        ],
        'en' => [
            'title' => 'What fits in the headline',
            'image_alt' => 'A magnifying glass over two sheets with coloured bars of different lengths.',
            'excerpt' => 'Two sources gave different figures for the same adverse event. Before the story ran, I changed the assignment.',
            'content' => <<<'HTML'
<p>I left a number out of a story about a clinical trial. An AI tool flagged it while checking the material. Two sources gave different figures for the frequency of the same adverse event. The tool reported that the trail led back to a press release from the manufacturer. It had been unable to find the original research paper reporting the results.</p>
<p>I’ll call the trial Velnora-47Q, a fictional code. Compare “the manufacturer announced preliminary results” with “the trial showed”. Even the subject of the sentence changes. With the announcement in front of me, I can stand behind the first. To write the second, I need to assess what the researchers measured and what their data support. The headline itself should tell the reader whose claim this is.</p>
<p>I narrowed the assignment. Report what the manufacturer announced, explain what material we had and leave out the disputed figure. The search coming up empty still left open the possibility that the paper existed.</p>
<p>The moment I value most came when the writing stopped. I had a specific reason in front of me and could decide which sentence I was prepared to sign my name to.</p>
HTML,
        ],
        'cs' => [
            'title' => 'Co se vejde do titulku',
            'image_alt' => 'Lupa nad dvěma listy s různě dlouhými barevnými pruhy.',
            'excerpt' => 'Dva zdroje uváděly u téže nežádoucí příhody různé údaje. Před vydáním zprávy jsem proto změnil zadání.',
            'content' => <<<'HTML'
<p>Z návrhu zprávy o klinickém hodnocení jsem vypustil jedno číslo. Při kontrole podkladů mě na něj upozornil nástroj s umělou inteligencí. Ve dvou zdrojích našel různé údaje o četnosti téže nežádoucí příhody. Podle jeho hlášení vedla stopa k tiskové zprávě výrobce. Původní vědeckou práci s výsledky se mu najít nepodařilo.</p>
<p>Studii tu označím smyšleným kódem Velnora-47Q. Rozdíl mezi větami „výrobce oznámil předběžné výsledky“ a „studie prokázala“ je vidět už na podmětu. Za první větu se mohu zaručit, když mám před sebou oznámení. U druhé bych měl umět posoudit, co výzkumníci měřili a jaké závěry jejich data dovolují. Čtenář má už z titulku poznat, kdo za tvrzením stojí.</p>
<p>Zúžil jsem zadání. Popsat, co výrobce oznámil, vysvětlit, jaké podklady jsme měli, a sporný údaj vynechat. Z toho, že nástroj práci nenašel, neplyne, že neexistovala.</p>
<p>Z celé přípravy si nejvíc cením chvíle, kdy se psaní zastavilo. Znal jsem konkrétní důvod a mohl se rozhodnout, pod kterou větu se jako autor podepíšu.</p>
HTML,
        ],
        'de' => [
            'title' => 'Was in die Überschrift passt',
            'image_alt' => 'Eine Lupe über zwei Blättern mit unterschiedlich langen Farbstreifen.',
            'excerpt' => 'Zwei Quellen nannten unterschiedliche Zahlen für dasselbe unerwünschte Ereignis. Vor der Veröffentlichung habe ich den Auftrag enger gefasst.',
            'content' => <<<'HTML'
<p>Eine Zahl habe ich aus dem Entwurf einer Meldung über eine klinische Studie gestrichen. Bei der Prüfung der Unterlagen hatte mich ein KI-Werkzeug darauf aufmerksam gemacht. Zwei Quellen gaben die Häufigkeit desselben unerwünschten Ereignisses unterschiedlich an. Laut dem Prüfbericht führte die Spur zu einer Pressemitteilung des Herstellers. Die Originalpublikation mit den Ergebnissen hatte das Werkzeug nicht finden können.</p>
<p>Ich verwende hier das erfundene Studienkürzel Velnora-47Q. Zwischen „Der Hersteller gab vorläufige Ergebnisse bekannt“ und „Die Studie zeigte“ wechselt schon das Subjekt. Für den ersten Satz kann ich einstehen, wenn mir die Mitteilung vorliegt. Für den zweiten muss ich beurteilen können, was die Forschenden gemessen haben und welche Schlüsse ihre Daten zulassen. Schon in der Überschrift sollte erkennbar sein, von wem die Aussage stammt.</p>
<p>Ich habe den Auftrag eingegrenzt. Berichten, was der Hersteller mitgeteilt hat, die verfügbaren Unterlagen benennen und die strittige Zahl weglassen. Die erfolglose Suche ließ offen, ob die Publikation bereits vorlag.</p>
<p>Am meisten schätze ich im Rückblick den Moment, in dem das Schreiben ins Stocken kam. Ich kannte den konkreten Grund und konnte entscheiden, unter welchen Satz ich meinen Namen setzen wollte.</p>
HTML,
        ],
        'fr' => [
            'title' => 'Ce qui tient dans un titre',
            'image_alt' => 'Une loupe sur deux feuilles portant des bandes de couleur de longueurs différentes.',
            'excerpt' => 'Deux sources donnaient des chiffres différents pour le même événement indésirable. Avant publication, j’ai revu la commande.',
            'content' => <<<'HTML'
<p>J’ai retiré un chiffre du brouillon d’un article sur un essai clinique. Un outil d’intelligence artificielle m’avait signalé un écart en vérifiant les documents. Deux sources donnaient des fréquences différentes pour le même événement indésirable. Selon le compte rendu de l’outil, la piste remontait à un communiqué du fabricant. L’outil n’avait pas trouvé la publication originale présentant les résultats.</p>
<p>Je désignerai l’essai par le code fictif Velnora-47Q. Entre « le fabricant a annoncé des résultats préliminaires » et « l’essai a montré », le sujet même de la phrase change. Je peux signer la première si j’ai le communiqué sous les yeux. Pour écrire la seconde, il me faut pouvoir juger ce que les chercheurs ont mesuré et quelles conclusions leurs données autorisent. Dès le titre, le lecteur devrait savoir à qui attribuer l’affirmation.</p>
<p>J’ai resserré la consigne. Rapporter l’annonce du fabricant, préciser les documents dont nous disposions et laisser de côté le chiffre contesté. La recherche infructueuse ne permettait pas de conclure que la publication n’existait pas.</p>
<p>De toute la préparation de cet article, je retiens le moment où la rédaction s’est arrêtée. J’en connaissais la raison précise et je pouvais décider quelle phrase j’étais prêt à signer.</p>
HTML,
        ],
        'es' => [
            'title' => 'Lo que cabe en un titular',
            'image_alt' => 'Una lupa sobre dos hojas con franjas de color de distinta longitud.',
            'excerpt' => 'Dos fuentes daban cifras distintas para un mismo acontecimiento adverso. Antes de publicar la noticia, acoté el encargo.',
            'content' => <<<'HTML'
<p>Quité una cifra del borrador de una noticia sobre un ensayo clínico. Una herramienta de inteligencia artificial me llamó la atención sobre ella al revisar la documentación. Dos fuentes atribuían frecuencias distintas al mismo acontecimiento adverso. Según la herramienta, el rastro llevaba a un comunicado del fabricante. No había conseguido localizar el artículo original con los resultados.</p>
<p>Usaré para el ensayo el código ficticio Velnora-47Q. Entre «el fabricante anunció resultados preliminares» y «el ensayo demostró» cambia hasta el sujeto. Puedo firmar la primera frase si tengo el comunicado delante. Para escribir la segunda necesito poder valorar qué midieron los investigadores y qué conclusiones permiten sus datos. El lector debería saber ya por el titular de quién procede la afirmación.</p>
<p>Acoté el encargo. Contar qué había anunciado el fabricante, explicar de qué documentos disponíamos y omitir la cifra en disputa. Que la herramienta no hubiera encontrado el artículo dejaba abierta la posibilidad de que existiera.</p>
<p>De todo el trabajo de edición, me quedo con el momento en que se detuvo la redacción. Tenía delante un motivo concreto y podía decidir qué frase estaba dispuesto a firmar.</p>
HTML,
        ],
        'pl' => [
            'title' => 'Co można napisać w tytule',
            'image_alt' => 'Lupa nad dwiema kartkami z kolorowymi paskami różnej długości.',
            'excerpt' => 'Dwa źródła podawały różne liczby dotyczące tego samego zdarzenia niepożądanego. Przed publikacją zmieniłem zakres tekstu.',
            'content' => <<<'HTML'
<p>Z projektu wiadomości o badaniu klinicznym usunąłem jedną liczbę. Zwróciło mi na nią uwagę narzędzie AI podczas sprawdzania materiałów. W dwóch źródłach znalazło różne dane o częstości tego samego zdarzenia niepożądanego. Według jego relacji ślad prowadził do komunikatu prasowego producenta. Narzędziu nie udało się odnaleźć oryginalnej publikacji z wynikami.</p>
<p>Posłużę się tu fikcyjnym oznaczeniem badania Velnora-47Q. Między zdaniami „producent ogłosił wstępne wyniki” a „badanie wykazało” zmienia się już sam podmiot. Pod pierwszym mogę się podpisać, gdy mam przed sobą komunikat. Żeby napisać drugie, muszę móc ocenić, co zmierzyli badacze i na jakie wnioski pozwalają ich dane. Już z tytułu czytelnik powinien się dowiedzieć, kto jest autorem twierdzenia.</p>
<p>Zawęziłem zadanie. Opisać, co ogłosił producent, wskazać dostępne materiały i pominąć sporną liczbę. Bezowocne poszukiwania nie przesądzały o tym, czy publikacja istniała.</p>
<p>Najbardziej cenię chwilę, w której pisanie stanęło. Znałem konkretny powód i mogłem zdecydować, pod którym zdaniem chcę umieścić swoje nazwisko.</p>
HTML,
        ],
        'hu' => [
            'title' => 'Mi fér bele a címbe?',
            'image_alt' => 'Nagyító két papírlap fölött, a lapokon eltérő hosszúságú színes sávok.',
            'excerpt' => 'Két forrás eltérő számot közölt ugyanarról a nemkívánatos eseményről. Megjelenés előtt ezért szűkítettem a cikk témáját.',
            'content' => <<<'HTML'
<p>Egy számot kihagytam a klinikai vizsgálatról szóló hír tervezetéből. Az anyagok ellenőrzésekor egy mesterséges intelligenciát használó eszköz hívta fel rá a figyelmemet. Két forrás eltérő adatot közölt ugyanannak a nemkívánatos eseménynek a gyakoriságáról. Az eszköz beszámolója szerint a szálak a gyártó sajtóközleményéhez vezettek. Az eredményeket ismertető eredeti tudományos közleményt nem sikerült megtalálnia.</p>
<p>A vizsgálatot itt a kitalált Velnora-47Q kóddal jelölöm. Már az alany is megváltozik, ha azt írom, hogy „a gyártó előzetes eredményeket közölt”, vagy azt, hogy „a vizsgálat kimutatta”. Az első mondatért vállalhatom a felelősséget, ha előttem van a bejelentés. A másodikhoz meg kell tudnom ítélni, mit mértek a kutatók, és milyen következtetéseket engednek meg az adataik. Már a címből ki kell derülnie, kitől származik az állítás.</p>
<p>Szűkítettem a feladatot. Írjuk meg, mit közölt a gyártó, jelezzük, milyen anyagok álltak rendelkezésünkre, a vitatott számot pedig hagyjuk ki. A sikertelen keresésből még nem következett, hogy a tanulmány nem létezett.</p>
<p>A szerkesztésből azt a pillanatot tartom a legtöbbre, amikor megállt az írás. Tudtam a pontos okát, és eldönthettem, melyik mondathoz adom a nevemet.</p>
HTML,
        ],
        'it' => [
            'title' => 'Quel che può dire un titolo',
            'image_alt' => 'Una lente d’ingrandimento sopra due fogli con strisce colorate di lunghezza diversa.',
            'excerpt' => 'Due fonti riportavano cifre diverse per lo stesso evento avverso. Prima di pubblicare la notizia ho ristretto il campo.',
            'content' => <<<'HTML'
<p>Ho tolto un numero dalla bozza di una notizia su uno studio clinico. Me lo aveva segnalato uno strumento di intelligenza artificiale durante la verifica dei materiali. Due fonti indicavano frequenze diverse per lo stesso evento avverso. Stando al resoconto dello strumento, la pista portava a un comunicato stampa del produttore. Lo strumento non era riuscito a trovare la pubblicazione originale con i risultati.</p>
<p>Userò per lo studio il codice di fantasia Velnora-47Q. Tra «il produttore ha annunciato risultati preliminari» e «lo studio ha dimostrato» cambia già il soggetto. Posso firmare la prima frase se ho davanti il comunicato. Per la seconda devo poter valutare che cosa abbiano misurato i ricercatori e quali conclusioni consentano i loro dati. Già dal titolo il lettore dovrebbe capire a chi attribuire l’affermazione.</p>
<p>Ho circoscritto l’incarico. Riferire l’annuncio del produttore, spiegare di quali materiali disponevamo e omettere il dato controverso. La ricerca infruttuosa lasciava aperta la possibilità che la pubblicazione esistesse.</p>
<p>Del lavoro di redazione ricordo soprattutto il momento in cui la scrittura si è fermata. Ne conoscevo il motivo preciso e potevo decidere quale frase fossi disposto a firmare.</p>
HTML,
        ],
        'uk' => [
            'title' => 'Що можна винести в заголовок',
            'image_alt' => 'Лупа над двома аркушами з кольоровими смугами різної довжини.',
            'excerpt' => 'Два джерела наводили різні цифри щодо тієї самої небажаної події. Тому перед публікацією я звузив тему матеріалу.',
            'content' => <<<'HTML'
<p>З чернетки новини про клінічне випробування я вилучив одну цифру. На неї під час перевірки матеріалів звернув мою увагу інструмент штучного інтелекту. У двох джерелах він знайшов різні дані про частоту тієї самої небажаної події. За його звітом, слід вів до пресрелізу виробника. Знайти оригінальну наукову публікацію з результатами інструменту не вдалося.</p>
<p>Тут я позначу випробування вигаданим кодом Velnora-47Q. У фразах «виробник оголосив попередні результати» і «випробування засвідчило» різні вже самі підмети. За першу я можу відповідати, коли маю перед собою повідомлення. Щоб написати другу, я маю бути в змозі оцінити, що вимірювали дослідники і які висновки дозволяють зробити їхні дані. Уже із заголовка читач має розуміти, кому належить твердження.</p>
<p>Я звузив завдання. Розповісти, що оголосив виробник, пояснити, які матеріали ми мали, і пропустити спірну цифру. Безрезультатний пошук ще не означав, що публікації не існувало.</p>
<p>Найбільше в цій роботі я ціную мить, коли написання тексту зупинилося. Я знав конкретну причину й міг вирішити, під яким реченням готовий поставити своє ім’я.</p>
HTML,
        ],
    ],
];

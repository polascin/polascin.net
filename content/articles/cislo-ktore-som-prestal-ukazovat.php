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

/**
 * Stiahnutie zjednodušenej kalkulačky rizika pri IgA nefropatii na vlastnom webe autora.
 * Overené 23. 12. 2026: verejné oznámenie o stiahnutí je dostupné a opravené súbory pre tlač a históriu
 * na produkcii sa kontrolným súčtom zhodujú s vetvou main.
 */
return [
    'slug' => 'cislo-ktore-som-prestal-ukazovat',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-23 13:30:00',
    'image' => 'images/articles/cislo-ktore-som-prestal-ukazovat.webp',
    'translations' => [
        'sk' => [
            'title' => 'Číslo, ktoré som prestal ukazovať',
            'image_alt' => 'Prázdny mosadzný stojan po odstránenom meracom prístroji vo fialovej sieni. V troch zrkadlách okolo neho prístroj stále svieti tyrkysovým svetlom.',
            'excerpt' => 'Zo svojho nefrologického webu som stiahol výpočet rizika, ktorého koeficienty sa nedali overiť. Potom sa ukázalo, že staré percento sa vie vrátiť cez výtlačok aj cez porovnanie výsledkov.',
            'content' => <<<'HTML'
<p>Tento týždeň som svoj nefrologický web zlepšil tým, že jedno číslo už neukazuje.</p>
<p>Bol to výsledok zjednodušenej kalkulačky rizika pri IgA nefropatii. Človek zadal údaje a dostal percento. Koeficienty, z ktorých sa počítalo, sa však nepodarilo overiť v primárnej publikácii. Kód výpočtu je preč. Stránka dnes vysvetľuje, prečo je výpočet stiahnutý, a odkazuje na oficiálny validovaný nástroj.</p>
<p>Neoverené neznamená dokázane nesprávne. To percento sa mohlo od správneho líšiť málo alebo veľa. Kto to nevie povedať, nemá ho ukazovať.</p>
<h2>Zrkadlá</h2>
<p>Potom prišla menej nápadná časť: výsledky, ktoré boli uložené ešte pred stiahnutím. Kalkulačka už nepočítala, no staré percento sa vedelo vrátiť. Objavilo sa pri tlači uloženého výsledku aj pri porovnaní dvoch výpočtov. Obe cesty potrebovali vlastnú opravu.</p>
<p>O tri dni neskôr som pridal zmenu, ktorá na oboch miestach ukáže namiesto čísla upozornenie. Uložené záznamy zostali. Neoverené percento sa z nich už neponúka ako použiteľný výsledok.</p>
<p>Výtlačok je z tých dvoch ciest zradnejší. Stránku na webe možno opraviť, papier nie. Môže sa ocitnúť v dokumentácii a o rok z neho niekto prečíta iba percento vedľa mena pacienta.</p>
<h2>Opravené kde?</h2>
<p>Regresné testy prešli. V prvej verzii tohto textu som však mohol napísať iba to, že oprava je v kóde. Či je aj na verejnom webe, som ešte overené nemal. Kontrola 23. decembra 2026 ukázala, že oba opravené súbory na produkčnom serveri sa zhodujú so schválenou verziou. Rozdiel medzi vetami „opravil som to“ a „na webe je to opravené“ je rovnako dôležitý ako oprava sama.</p>
<p>Odstrániť funkciu nemusí byť ústup. Niekedy je to rozhodnutie, ktoré sa dá najlepšie obhájiť. Kto však sťahuje nespoľahlivý výsledok, musí prejsť všetky miesta, kde sa môže znova ukázať: históriu, exporty, výtlačky aj porovnania.</p>
<p>Obrazovka kalkulačky bola iba prvým miestom, kde to číslo získalo autoritu. Vziať mu ju treba všade.</p>
<p><em>Text opisuje vývoj vlastného webu a nenahrádza klinické posúdenie. Staré výsledky stiahnutej kalkulačky nepoužívajte pri rozhodovaní o liečbe.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'The number I stopped showing',
            'image_alt' => 'An empty brass stand in a violet hall where a gauge has been removed. In three mirrors around it, the gauge still glows teal.',
            'excerpt' => 'I withdrew a risk calculation from my nephrology website because its coefficients could not be verified. Then it turned out that the old percentage could come back through a printout and through a comparison of results.',
            'content' => <<<'HTML'
<p>This week I improved my nephrology website by making it stop showing one number.</p>
<p>It was the result of a simplified risk calculator for IgA nephropathy. You entered the data and got a percentage. But the coefficients behind it could not be verified against the primary publication. The calculation code is gone. The page now explains why the calculation was withdrawn and points to the official validated tool.</p>
<p>Unverified does not mean proven wrong. That percentage may have been off by a little or by a lot. Whoever cannot say which should not be showing it.</p>
<h2>Mirrors</h2>
<p>Then came the less conspicuous part: results saved before the withdrawal. The calculator no longer calculated, yet the old percentage could come back. It appeared when a saved result was printed and when two calculations were compared. Each path needed its own correction.</p>
<p>Three days later I added a change that shows a warning instead of the number in both places. The saved records remain. The unverified percentage is no longer offered from them as a usable result.</p>
<p>Of the two paths, the printout is the more treacherous. A web page can be corrected; paper cannot. It may end up in a patient’s records, and a year later someone will read only the percentage next to the patient’s name.</p>
<h2>Fixed where?</h2>
<p>The regression checks passed. In the first version of this text, however, I could write only that the fix was in the code. Whether it was also on the public website I had not yet verified. A check on 23 December 2026 showed that both corrected files on the production server match the approved version. The difference between “I fixed it” and “it is fixed on the website” matters as much as the fix itself.</p>
<p>Removing a feature need not be a retreat. Sometimes it is the decision that is easiest to defend. But whoever withdraws an unreliable result must go through every place where it can reappear: history, exports, printouts and comparisons.</p>
<p>The calculator screen was only the first place where that number gained authority. It has to be taken away everywhere.</p>
<p><em>This text describes the development of my own website and does not replace clinical judgement. Do not use old results from the withdrawn calculator in treatment decisions.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Číslo, které jsem přestal ukazovat',
            'image_alt' => 'Prázdný mosazný stojan po odstraněném měřicím přístroji ve fialovém sále. Ve třech zrcadlech kolem něj přístroj stále svítí tyrkysovým světlem.',
            'excerpt' => 'Ze svého nefrologického webu jsem stáhl výpočet rizika, jehož koeficienty se nedaly ověřit. Pak se ukázalo, že staré procento se umí vrátit přes výtisk i přes porovnání výsledků.',
            'content' => <<<'HTML'
<p>Tento týden jsem svůj nefrologický web zlepšil tím, že jedno číslo už neukazuje.</p>
<p>Byl to výsledek zjednodušené kalkulačky rizika u IgA nefropatie. Člověk zadal údaje a dostal procento. Koeficienty, z nichž se počítalo, se však nepodařilo ověřit v primární publikaci. Kód výpočtu je pryč. Stránka dnes vysvětluje, proč je výpočet stažený, a odkazuje na oficiální validovaný nástroj.</p>
<p>Neověřené neznamená prokazatelně nesprávné. To procento se mohlo od správného lišit málo, nebo hodně. Kdo to neumí říct, nemá ho ukazovat.</p>
<h2>Zrcadla</h2>
<p>Pak přišla méně nápadná část: výsledky, které byly uložené ještě před stažením. Kalkulačka už nepočítala, ale staré procento se umělo vrátit. Objevilo se při tisku uloženého výsledku i při porovnání dvou výpočtů. Obě cesty potřebovaly vlastní opravu.</p>
<p>O tři dny později jsem přidal změnu, která na obou místech ukáže místo čísla upozornění. Uložené záznamy zůstaly. Neověřené procento se z nich už nenabízí jako použitelný výsledek.</p>
<p>Výtisk je z těch dvou cest zrádnější. Stránku na webu lze opravit, papír ne. Může se ocitnout v dokumentaci a za rok z něj někdo přečte jen procento vedle jména pacienta.</p>
<h2>Opraveno kde?</h2>
<p>Regresní testy prošly. V první verzi tohoto textu jsem však mohl napsat jen to, že oprava je v kódu. Jestli je i na veřejném webu, jsem ještě ověřené neměl. Kontrola 23. prosince 2026 ukázala, že oba opravené soubory na produkčním serveru se shodují se schválenou verzí. Rozdíl mezi větami „opravil jsem to“ a „na webu je to opravené“ je stejně důležitý jako oprava sama.</p>
<p>Odstranit funkci nemusí být ústup. Někdy je to rozhodnutí, které se dá nejlépe obhájit. Kdo však stahuje nespolehlivý výsledek, musí projít všechna místa, kde se může znovu ukázat: historii, exporty, výtisky i porovnání.</p>
<p>Obrazovka kalkulačky byla jen prvním místem, kde to číslo získalo autoritu. Vzít mu ji je třeba všude.</p>
<p><em>Text popisuje vývoj vlastního webu a nenahrazuje klinické posouzení. Staré výsledky stažené kalkulačky nepoužívejte při rozhodování o léčbě.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Die Zahl, die ich nicht mehr zeige',
            'image_alt' => 'Ein leerer Messingständer in einem violetten Saal, aus dem ein Messgerät entfernt wurde. In drei Spiegeln ringsum leuchtet das Gerät noch immer türkis.',
            'excerpt' => 'Von meiner nephrologischen Website habe ich eine Risikoberechnung zurückgezogen, deren Koeffizienten sich nicht überprüfen ließen. Dann zeigte sich, dass der alte Prozentwert über den Ausdruck und über den Vergleich von Ergebnissen zurückkehren konnte.',
            'content' => <<<'HTML'
<p>Diese Woche habe ich meine nephrologische Website dadurch verbessert, dass sie eine Zahl nicht mehr zeigt.</p>
<p>Es war das Ergebnis eines vereinfachten Risikorechners für die IgA-Nephropathie. Man gab die Daten ein und erhielt einen Prozentwert. Die Koeffizienten dahinter ließen sich jedoch anhand der Originalpublikation nicht überprüfen. Der Code der Berechnung ist entfernt. Die Seite erklärt heute, warum die Berechnung zurückgezogen wurde, und verweist auf das offizielle validierte Werkzeug.</p>
<p>Nicht überprüft heißt nicht nachweislich falsch. Der Prozentwert kann wenig oder stark vom richtigen abgewichen sein. Wer das nicht sagen kann, sollte ihn nicht zeigen.</p>
<h2>Spiegel</h2>
<p>Dann kam der unauffälligere Teil: Ergebnisse, die noch vor der Rücknahme gespeichert worden waren. Der Rechner rechnete nicht mehr, doch der alte Prozentwert konnte zurückkehren. Er erschien beim Drucken eines gespeicherten Ergebnisses und beim Vergleich zweier Berechnungen. Beide Wege brauchten eine eigene Korrektur.</p>
<p>Drei Tage später fügte ich eine Änderung hinzu, die an beiden Stellen statt der Zahl einen Warnhinweis zeigt. Die gespeicherten Einträge sind geblieben. Der nicht überprüfte Prozentwert wird daraus nicht mehr als brauchbares Ergebnis angeboten.</p>
<p>Der Ausdruck ist der tückischere der beiden Wege. Eine Webseite lässt sich korrigieren, Papier nicht. Es kann in den Unterlagen landen, und ein Jahr später liest jemand daraus nur noch den Prozentwert neben dem Namen des Patienten.</p>
<h2>Wo behoben?</h2>
<p>Die Regressionstests waren erfolgreich. In der ersten Fassung dieses Textes konnte ich jedoch nur schreiben, dass die Korrektur im Code steht. Ob sie auch auf der öffentlichen Website ist, hatte ich noch nicht überprüft. Eine Kontrolle am 23. Dezember 2026 zeigte, dass beide korrigierten Dateien auf dem Produktivserver mit der freigegebenen Version übereinstimmen. Der Unterschied zwischen „Ich habe es behoben“ und „Auf der Website ist es behoben“ ist ebenso wichtig wie die Korrektur selbst.</p>
<p>Eine Funktion zu entfernen muss kein Rückzug sein. Manchmal ist es die Entscheidung, die sich am besten vertreten lässt. Wer aber ein unzuverlässiges Ergebnis zurückzieht, muss alle Stellen durchgehen, an denen es wieder auftauchen kann: Verlauf, Exporte, Ausdrucke und Vergleiche.</p>
<p>Der Bildschirm des Rechners war nur der erste Ort, an dem diese Zahl Autorität gewann. Nehmen muss man sie ihr überall.</p>
<p><em>Der Text beschreibt die Entwicklung meiner eigenen Website und ersetzt keine klinische Beurteilung. Verwenden Sie alte Ergebnisse des zurückgezogenen Rechners nicht für Therapieentscheidungen.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'Le chiffre que j’ai cessé d’afficher',
            'image_alt' => 'Un support en laiton vide dans une salle violette, dont on a retiré un instrument de mesure. Dans trois miroirs autour de lui, l’instrument brille encore d’une lumière turquoise.',
            'excerpt' => 'J’ai retiré de mon site de néphrologie un calcul de risque dont les coefficients n’avaient pas pu être vérifiés. Il est ensuite apparu que l’ancien pourcentage pouvait revenir par l’impression et par la comparaison des résultats.',
            'content' => <<<'HTML'
<p>Cette semaine, j’ai amélioré mon site de néphrologie en faisant en sorte qu’il n’affiche plus un certain chiffre.</p>
<p>C’était le résultat d’un calculateur simplifié du risque dans la néphropathie à IgA. On saisissait les données et on obtenait un pourcentage. Or les coefficients sur lesquels il reposait n’ont pas pu être vérifiés dans la publication d’origine. Le code du calcul a disparu. La page explique aujourd’hui pourquoi le calcul a été retiré et renvoie à l’outil officiel validé.</p>
<p>Non vérifié ne veut pas dire démontré faux. Ce pourcentage pouvait s’écarter un peu ou beaucoup de la bonne valeur. Quand on ne peut pas le dire, on ne doit pas l’afficher.</p>
<h2>Des miroirs</h2>
<p>Vint ensuite la partie moins visible : les résultats enregistrés avant le retrait. Le calculateur ne calculait plus, mais l’ancien pourcentage pouvait revenir. Il apparaissait à l’impression d’un résultat enregistré et lors de la comparaison de deux calculs. Chacun de ces chemins demandait sa propre correction.</p>
<p>Trois jours plus tard, j’ai ajouté une modification qui affiche aux deux endroits un avertissement à la place du chiffre. Les enregistrements sont restés. Le pourcentage non vérifié n’y est plus proposé comme un résultat utilisable.</p>
<p>Des deux chemins, l’impression est le plus traître. Une page web peut être corrigée, le papier non. Il peut se retrouver dans un dossier et, un an plus tard, quelqu’un n’y lira que le pourcentage à côté du nom du patient.</p>
<h2>Corrigé où ?</h2>
<p>Les tests de non-régression ont réussi. Dans la première version de ce texte, je pouvais cependant seulement écrire que la correction était dans le code. Je n’avais pas encore vérifié si elle était aussi sur le site public. Un contrôle effectué le 23 décembre 2026 a montré que les deux fichiers corrigés sur le serveur de production correspondent à la version approuvée. La différence entre « je l’ai corrigé » et « c’est corrigé sur le site » compte autant que la correction elle-même.</p>
<p>Supprimer une fonction n’est pas forcément un recul. C’est parfois la décision la plus facile à défendre. Mais qui retire un résultat peu fiable doit passer en revue tous les endroits où il peut réapparaître : l’historique, les exports, les impressions et les comparaisons.</p>
<p>L’écran du calculateur n’était que le premier endroit où ce chiffre avait acquis de l’autorité. Il faut la lui retirer partout.</p>
<p><em>Ce texte décrit le développement de mon propre site et ne remplace pas une évaluation clinique. N’utilisez pas les anciens résultats du calculateur retiré pour prendre des décisions thérapeutiques.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'El número que dejé de mostrar',
            'image_alt' => 'Un soporte de latón vacío en una sala violeta, del que se ha retirado un instrumento de medida. En tres espejos a su alrededor, el instrumento sigue brillando con luz turquesa.',
            'excerpt' => 'Retiré de mi web de nefrología un cálculo de riesgo cuyos coeficientes no se pudieron verificar. Después resultó que el antiguo porcentaje podía volver a través de la impresión y de la comparación de resultados.',
            'content' => <<<'HTML'
<p>Esta semana he mejorado mi web de nefrología haciendo que deje de mostrar un número.</p>
<p>Era el resultado de una calculadora simplificada de riesgo en la nefropatía IgA. Se introducían los datos y se obtenía un porcentaje. Pero los coeficientes en que se basaba no se pudieron verificar en la publicación original. El código del cálculo ya no está. La página explica ahora por qué se retiró el cálculo y remite a la herramienta oficial validada.</p>
<p>No verificado no significa que se haya demostrado que es incorrecto. Aquel porcentaje podía alejarse poco o mucho del correcto. Quien no puede decir cuánto no debe mostrarlo.</p>
<h2>Espejos</h2>
<p>Después llegó la parte menos visible: los resultados guardados antes de la retirada. La calculadora ya no calculaba, pero el antiguo porcentaje podía volver. Aparecía al imprimir un resultado guardado y al comparar dos cálculos. Cada uno de esos caminos necesitaba su propia corrección.</p>
<p>Tres días más tarde añadí un cambio que en ambos lugares muestra una advertencia en vez del número. Los registros guardados se conservan. El porcentaje no verificado ya no se ofrece en ellos como un resultado utilizable.</p>
<p>De los dos caminos, la hoja impresa es el más traicionero. Una página web se puede corregir; el papel, no. Puede acabar en una historia clínica y, al cabo de un año, alguien leerá en él solo el porcentaje junto al nombre del paciente.</p>
<h2>¿Corregido dónde?</h2>
<p>Las pruebas de regresión salieron bien. En la primera versión de este texto, sin embargo, solo podía escribir que la corrección estaba en el código. Aún no había verificado si estaba también en la web pública. Una comprobación del 23 de diciembre de 2026 mostró que los dos archivos corregidos del servidor de producción coinciden con la versión aprobada. La diferencia entre «lo he corregido» y «en la web está corregido» importa tanto como la propia corrección.</p>
<p>Eliminar una función no tiene por qué ser un retroceso. A veces es la decisión que mejor se puede defender. Pero quien retira un resultado poco fiable debe revisar todos los lugares donde puede reaparecer: el historial, las exportaciones, las hojas impresas y las comparaciones.</p>
<p>La pantalla de la calculadora fue solo el primer lugar donde ese número adquirió autoridad. Hay que quitársela en todas partes.</p>
<p><em>Este texto describe el desarrollo de mi propia web y no sustituye la valoración clínica. No utilice resultados antiguos de la calculadora retirada para tomar decisiones de tratamiento.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Liczba, której przestałem pokazywać',
            'image_alt' => 'Pusty mosiężny stojak w fioletowej sali, z którego usunięto przyrząd pomiarowy. W trzech lustrach wokół przyrząd nadal świeci turkusowym światłem.',
            'excerpt' => 'Z mojej strony nefrologicznej wycofałem obliczenie ryzyka, którego współczynników nie dało się zweryfikować. Potem okazało się, że dawny procent potrafi wrócić przez wydruk i przez porównanie wyników.',
            'content' => <<<'HTML'
<p>W tym tygodniu ulepszyłem swoją stronę nefrologiczną w ten sposób, że jednej liczby już nie pokazuje.</p>
<p>Był to wynik uproszczonego kalkulatora ryzyka w nefropatii IgA. Wprowadzało się dane i otrzymywało procent. Współczynników, na których się opierał, nie udało się jednak zweryfikować w publikacji źródłowej. Kod obliczenia został usunięty. Strona wyjaśnia dziś, dlaczego obliczenie wycofano, i odsyła do oficjalnego zwalidowanego narzędzia.</p>
<p>Niezweryfikowane nie znaczy, że udowodniono błąd. Ten procent mógł się różnić od właściwego mało albo dużo. Kto nie umie tego powiedzieć, nie powinien go pokazywać.</p>
<h2>Lustra</h2>
<p>Potem przyszła mniej widoczna część: wyniki zapisane jeszcze przed wycofaniem. Kalkulator już nie liczył, ale dawny procent potrafił wrócić. Pojawiał się przy drukowaniu zapisanego wyniku i przy porównywaniu dwóch obliczeń. Każda z tych dróg wymagała osobnej poprawki.</p>
<p>Trzy dni później dodałem zmianę, która w obu miejscach pokazuje ostrzeżenie zamiast liczby. Zapisane rekordy pozostały. Niezweryfikowany procent nie jest już w nich podawany jako wynik nadający się do użycia.</p>
<p>Z tych dwóch dróg wydruk jest bardziej zdradliwy. Stronę internetową można poprawić, papieru nie. Może trafić do dokumentacji, a po roku ktoś odczyta z niego tylko procent obok nazwiska pacjenta.</p>
<h2>Poprawione gdzie?</h2>
<p>Testy regresji przeszły pomyślnie. W pierwszej wersji tego tekstu mogłem jednak napisać tylko tyle, że poprawka jest w kodzie. Czy jest także na publicznej stronie, tego wtedy jeszcze nie sprawdziłem. Kontrola z 23 grudnia 2026 roku wykazała, że oba poprawione pliki na serwerze produkcyjnym są zgodne z zatwierdzoną wersją. Różnica między zdaniami „poprawiłem to” i „na stronie jest to poprawione” jest równie ważna jak sama poprawka.</p>
<p>Usunięcie funkcji nie musi być odwrotem. Czasem to decyzja, którą najlepiej da się obronić. Kto jednak wycofuje niewiarygodny wynik, musi przejrzeć wszystkie miejsca, w których może się on znów pojawić: historię, eksporty, wydruki i porównania.</p>
<p>Ekran kalkulatora był tylko pierwszym miejscem, w którym ta liczba zyskała autorytet. Odebrać go trzeba jej wszędzie.</p>
<p><em>Tekst opisuje rozwój mojej własnej strony i nie zastępuje oceny klinicznej. Dawnych wyników wycofanego kalkulatora nie należy używać przy podejmowaniu decyzji o leczeniu.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'A szám, amelyet már nem mutatok',
            'image_alt' => 'Üres sárgaréz állvány egy lila teremben, amelyről levették a mérőműszert. Körülötte három tükörben a műszer még mindig türkiz fénnyel világít.',
            'excerpt' => 'Visszavontam a nefrológiai weboldalamról egy kockázatszámítást, amelynek együtthatóit nem lehetett ellenőrizni. Aztán kiderült, hogy a régi százalék a nyomtatáson és az eredmények összehasonlításán keresztül vissza tud térni.',
            'content' => <<<'HTML'
<p>Ezen a héten azzal javítottam a nefrológiai weboldalamon, hogy egy számot már nem mutat.</p>
<p>Az IgA-nefropátia egyszerűsített kockázatkalkulátorának eredménye volt. Az ember beírta az adatokat, és kapott egy százalékot. A mögötte álló együtthatókat azonban nem sikerült az eredeti közleményben ellenőrizni. A számítás kódját eltávolítottam. Az oldal ma elmagyarázza, miért vontam vissza a számítást, és a hivatalos validált eszközre mutat.</p>
<p>Az ellenőrizetlen nem azt jelenti, hogy bizonyítottan hibás. Az a százalék kicsit is, nagyon is eltérhetett a helyestől. Aki ezt nem tudja megmondani, ne mutassa.</p>
<h2>Tükrök</h2>
<p>Ezután jött a kevésbé látványos rész: a még a visszavonás előtt elmentett eredmények. A kalkulátor már nem számolt, a régi százalék mégis vissza tudott térni. Megjelent az elmentett eredmény nyomtatásakor és két számítás összehasonlításakor is. Mindkét útnak saját javításra volt szüksége.</p>
<p>Három nappal később hozzáadtam egy módosítást, amely mindkét helyen figyelmeztetést mutat a szám helyett. Az elmentett bejegyzések megmaradtak. Az ellenőrizetlen százalék már nem jelenik meg bennük használható eredményként.</p>
<p>A két út közül a nyomtatás az alattomosabb. Egy weboldalt ki lehet javítani, a papírt nem. Bekerülhet a dokumentációba, és egy év múlva valaki már csak a százalékot olvassa ki belőle a beteg neve mellett.</p>
<h2>Hol van kijavítva?</h2>
<p>A regressziós tesztek sikeresek voltak. E szöveg első változatában azonban csak annyit írhattam, hogy a javítás benne van a kódban. Azt, hogy a nyilvános weboldalon is ott van-e, akkor még nem ellenőriztem. A 2026. december 23-i ellenőrzés azt mutatta, hogy az éles szerveren mindkét kijavított fájl megegyezik a jóváhagyott változattal. A „kijavítottam” és a „weboldalon ki van javítva” közötti különbség ugyanolyan fontos, mint maga a javítás.</p>
<p>Egy funkció eltávolítása nem feltétlenül meghátrálás. Néha ez az a döntés, amelyet a legjobban meg lehet védeni. Aki azonban visszavon egy megbízhatatlan eredményt, annak végig kell járnia minden helyet, ahol az újra felbukkanhat: az előzményeket, az exportokat, a nyomatokat és az összehasonlításokat.</p>
<p>A kalkulátor képernyője csak az első hely volt, ahol ez a szám tekintélyre tett szert. Mindenhol el kell venni tőle.</p>
<p><em>A szöveg a saját weboldalam fejlesztéséről szól, és nem helyettesíti a klinikai mérlegelést. A visszavont kalkulátor régi eredményeit ne használja kezelési döntésekhez.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Il numero che ho smesso di mostrare',
            'image_alt' => 'Un supporto d’ottone vuoto in una sala viola, da cui è stato tolto uno strumento di misura. In tre specchi intorno, lo strumento brilla ancora di luce turchese.',
            'excerpt' => 'Ho ritirato dal mio sito di nefrologia un calcolo del rischio i cui coefficienti non si potevano verificare. Poi è emerso che la vecchia percentuale poteva tornare attraverso la stampa e il confronto dei risultati.',
            'content' => <<<'HTML'
<p>Questa settimana ho migliorato il mio sito di nefrologia facendo in modo che non mostri più un numero.</p>
<p>Era il risultato di un calcolatore semplificato del rischio nella nefropatia da IgA. Si inserivano i dati e si otteneva una percentuale. I coefficienti su cui si basava, però, non è stato possibile verificarli nella pubblicazione originale. Il codice del calcolo non c’è più. La pagina oggi spiega perché il calcolo è stato ritirato e rimanda allo strumento ufficiale validato.</p>
<p>Non verificato non significa dimostratamente errato. Quella percentuale poteva discostarsi di poco o di molto da quella giusta. Chi non sa dirlo non dovrebbe mostrarla.</p>
<h2>Specchi</h2>
<p>Poi è venuta la parte meno appariscente: i risultati salvati prima del ritiro. Il calcolatore non calcolava più, ma la vecchia percentuale poteva tornare. Compariva quando si stampava un risultato salvato e quando si confrontavano due calcoli. Ciascuna delle due strade richiedeva una correzione propria.</p>
<p>Tre giorni dopo ho aggiunto una modifica che in entrambi i punti mostra un avviso al posto del numero. Le registrazioni salvate sono rimaste. La percentuale non verificata non vi compare più come risultato utilizzabile.</p>
<p>Delle due strade, la stampa è la più insidiosa. Una pagina web si può correggere, la carta no. Può finire in una cartella clinica, e un anno dopo qualcuno vi leggerà soltanto la percentuale accanto al nome del paziente.</p>
<h2>Corretto dove?</h2>
<p>I test di regressione sono stati superati. Nella prima versione di questo testo, però, potevo scrivere soltanto che la correzione era nel codice. Se fosse anche sul sito pubblico non l’avevo ancora verificato. Un controllo del 23 dicembre 2026 ha mostrato che entrambi i file corretti sul server di produzione coincidono con la versione approvata. La differenza tra «l’ho corretto» e «sul sito è corretto» conta quanto la correzione stessa.</p>
<p>Togliere una funzione non è per forza una ritirata. A volte è la decisione che si difende meglio. Ma chi ritira un risultato inaffidabile deve passare in rassegna tutti i punti in cui può ricomparire: cronologia, esportazioni, stampe e confronti.</p>
<p>La schermata del calcolatore era solo il primo luogo in cui quel numero aveva acquistato autorità. Bisogna togliergliela ovunque.</p>
<p><em>Il testo descrive lo sviluppo del mio sito e non sostituisce la valutazione clinica. Non utilizzi i vecchi risultati del calcolatore ritirato per decisioni terapeutiche.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'Число, яке я перестав показувати',
            'image_alt' => 'Порожня латунна підставка у фіолетовій залі, з якої зняли вимірювальний прилад. У трьох дзеркалах довкола прилад досі світиться бірюзовим світлом.',
            'excerpt' => 'Зі свого нефрологічного сайту я зняв розрахунок ризику, коефіцієнти якого не вдалося перевірити. Потім виявилося, що старий відсоток може повернутися через роздруківку й через порівняння результатів.',
            'content' => <<<'HTML'
<p>Цього тижня я поліпшив свій нефрологічний сайт тим, що одного числа він більше не показує.</p>
<p>Це був результат спрощеного калькулятора ризику при IgA-нефропатії. Людина вводила дані й отримувала відсоток. Однак коефіцієнти, на яких він ґрунтувався, не вдалося перевірити за первинною публікацією. Код розрахунку вилучено. Сторінка тепер пояснює, чому розрахунок знято, і скеровує до офіційного валідованого інструмента.</p>
<p>Неперевірене не означає доведено хибне. Той відсоток міг відрізнятися від правильного мало або багато. Хто не може цього сказати, той не повинен його показувати.</p>
<h2>Дзеркала</h2>
<p>Потім настала менш помітна частина: результати, збережені ще до зняття. Калькулятор уже не рахував, але старий відсоток міг повернутися. Він з’являвся під час друку збереженого результату й під час порівняння двох розрахунків. Кожен із цих шляхів потребував окремого виправлення.</p>
<p>Через три дні я додав зміну, яка в обох місцях замість числа показує попередження. Збережені записи залишилися. Неперевірений відсоток у них більше не подається як придатний для використання результат.</p>
<p>Із цих двох шляхів роздруківка підступніша. Сторінку на сайті можна виправити, папір ні. Він може опинитися в медичній документації, і за рік хтось прочитає з нього лише відсоток поруч з ім’ям пацієнта.</p>
<h2>Виправлено де?</h2>
<p>Регресійні тести пройшли успішно. Проте в першій версії цього тексту я міг написати лише те, що виправлення є в коді. Чи є воно й на публічному сайті, я тоді ще не перевірив. Перевірка 23 грудня 2026 року показала, що обидва виправлені файли на робочому сервері збігаються зі схваленою версією. Різниця між фразами «я це виправив» і «на сайті це виправлено» важлива не менше, ніж саме виправлення.</p>
<p>Вилучити функцію не обов’язково означає відступити. Іноді це рішення, яке найкраще можна обґрунтувати. Але той, хто знімає ненадійний результат, має перевірити всі місця, де він може з’явитися знову: історію, експортовані файли, роздруківки й порівняння.</p>
<p>Екран калькулятора був лише першим місцем, де це число здобуло авторитет. Позбавити його авторитету треба всюди.</p>
<p><em>Текст описує розвиток мого власного сайту й не замінює клінічної оцінки. Не використовуйте старі результати знятого калькулятора для рішень про лікування.</em></p>

HTML,
        ],
    ],
];

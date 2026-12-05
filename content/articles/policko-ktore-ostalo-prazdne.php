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
    'slug' => 'policko-ktore-ostalo-prazdne',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-05 21:28:02',
    'image' => 'images/articles/policko-ktore-ostalo-prazdne.webp',
    'translations' => [
        'sk' => [
            'title' => 'Políčko, ktoré ostalo prázdne',
            'image_alt' => 'Tyrkysový stojan so skúmavkami a jedným voľným miestom v prednom rade.',
            'excerpt' => 'Pri prenose laboratórneho nálezu do formulára sa dá bezchybne prepísať číslo a pritom zmeniť jeho význam. Niekedy má program dosť dôvodov nechať políčko prázdne.',
            'content' => <<<'HTML'
<p>Na laboratórnom náleze môžu byť neutrofily uvedené dvakrát. Raz ako podiel bielych krviniek, druhý raz ako počet v určitom objeme krvi. Keď do políčka pre absolútny počet vložíme percentuálnu hodnotu, môžeme prepísať každú číslicu správne a predsa zapísať nesprávny výsledok.</p>
<p>Keď som do ambulantnej kalkulačky dopĺňal načítanie nálezov, podobná otázka vyvstala pri dátume. Aj starší odber môže mať čerstvo vytlačený výsledok. V náleze preto hľadám dátum odberu. Dátum tlače na to nestačí. Rozpoznané hodnoty môžu prejsť až do zápisu do zdravotnej dokumentácie.</p>
<p>Nástroj, ktorý tu označím vymysleným kódom Lunetra-83K, vie prevziať vložený text aj vyčítať text z PDF priamo v prehliadači. Pri rôznych názvoch vyšetrení, jednotkách a kódovaniach má jeho práca jasnú hranicu. Čo nerozpozná, nechá na ručné doplnenie. Ak som hodnotu vo formulári už opravil, ďalšie načítanie ju potichu neprepíše.</p>
<p>V čase tejto úpravy sme mali automatické testy na pripravených príkladoch. Skúška so skutočným PDF z laboratória bola ešte pred nami. Výsledky týchto testov samy osebe nepotvrdzovali vhodnosť nástroja na klinické použitie. Prázdne políčko mi aspoň ukáže, ku ktorému riadku nálezu sa mám vrátiť. Vierohodné číslo na nesprávnom mieste by mi tú otázku ani nepoložilo.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'en' => [
            'title' => 'The field that stayed empty',
            'image_alt' => 'A teal rack of specimen tubes with one empty slot in the front row.',
            'excerpt' => 'Every digit can survive the transfer from a lab report into a form while the result loses its meaning. Sometimes the software has good reason to leave a field blank.',
            'content' => <<<'HTML'
<p>Neutrophils can appear twice on a lab report. One entry gives their share of all white blood cells. The other gives their count in a given volume of blood. Put the percentage in the field for the absolute count and you can copy every digit correctly yet record the wrong result.</p>
<p>When I added lab imports to an outpatient calculator, the same question came up with dates. A freshly printed report can describe a sample collected some time ago. To date the sample, I need the collection date. The print date alone tells me too little. Recognised values can carry through into the clinical record.</p>
<p>The tool, which I’ll call Lunetra-83K, a fictional code, accepts pasted text and can extract text from a PDF in the browser. Test names, units and character encodings vary. Whatever the tool cannot recognise, it leaves for someone to enter manually. If I have corrected a field myself, another import will preserve my edit.</p>
<p>At the time of that change we had automated tests using prepared examples. Testing with an actual laboratory PDF was still ahead of us. Those tests alone could not establish that the tool was fit for clinical use. An empty field at least tells me which line of the report to revisit. A plausible number in the wrong place might never prompt me to look.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'cs' => [
            'title' => 'Políčko, které zůstalo prázdné',
            'image_alt' => 'Tyrkysový stojánek se zkumavkami a jedním volným místem v přední řadě.',
            'excerpt' => 'Při přenosu laboratorního nálezu do formuláře lze bezchybně opsat číslo a přitom změnit jeho význam. Někdy má program dobrý důvod nechat políčko prázdné.',
            'content' => <<<'HTML'
<p>Neutrofily mohou být v laboratorním nálezu uvedeny dvakrát. Jednou jako podíl bílých krvinek, podruhé jako počet v určitém objemu krve. Když do políčka pro absolutní počet vložíme procentuální hodnotu, můžeme opsat každou číslici správně a přesto zapsat chybný výsledek.</p>
<p>Když jsem do ambulantní kalkulačky přidával načítání nálezů, vyvstala podobná otázka u data. Čerstvě vytištěný výsledek může patřit ke staršímu odběru. Kdy byl vzorek odebrán, musím zjistit z údaje o odběru. Samotné datum tisku nestačí. Rozpoznané hodnoty se mohou přenést až do zápisu do zdravotnické dokumentace.</p>
<p>Nástroj, který zde označím smyšleným kódem Lunetra-83K, umí převzít vložený text i vyčíst text z PDF přímo v prohlížeči. Názvy vyšetření, jednotky i kódování se liší. Co nástroj nerozpozná, nechá k ručnímu doplnění. Pokud jsem hodnotu ve formuláři už opravil, další načtení mou úpravu zachová.</p>
<p>V době této úpravy jsme měli automatické testy s připravenými příklady. Zkouška se skutečným PDF z laboratoře nás ještě čekala. Výsledky těchto testů samy o sobě nepotvrzovaly vhodnost nástroje pro klinické použití. Prázdné políčko mi alespoň ukáže, ke kterému řádku nálezu se mám vrátit. Věrohodné číslo na nesprávném místě by mě k tomu možná vůbec nepřimělo.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'de' => [
            'title' => 'Das Feld, das leer blieb',
            'image_alt' => 'Ein türkisfarbener Ständer mit Probenröhrchen und einem freien Platz in der vorderen Reihe.',
            'excerpt' => 'Beim Übertragen eines Laborbefunds können alle Ziffern stimmen und der Wert trotzdem seine Bedeutung verlieren. Manchmal hat das Programm guten Grund, ein Feld leer zu lassen.',
            'content' => <<<'HTML'
<p>Neutrophile können in einem Laborbefund zweimal auftauchen. Einmal als Anteil an den weißen Blutkörperchen, einmal als Anzahl pro Blutvolumen. Trage ich den Prozentwert in das Feld für die absolute Zahl ein, kann jede Ziffer richtig abgeschrieben sein und der Eintrag trotzdem falsch.</p>
<p>Als ich einen Befundimport in einen Rechner für die ambulante Praxis einbaute, stellte sich beim Datum eine ähnliche Frage. Ein frisch gedruckter Befund kann zu einer älteren Probe gehören. Maßgeblich ist das Datum der Probenentnahme. Das Druckdatum allein reicht dafür nicht. Erkannte Werte können in die Behandlungsdokumentation übernommen werden.</p>
<p>Das Werkzeug trägt hier das erfundene Kürzel Lunetra-83K. Es übernimmt eingefügten Text und kann PDF-Text direkt im Browser auslesen. Untersuchungsbezeichnungen, Einheiten und Zeichenkodierungen unterscheiden sich. Was das Werkzeug nicht erkennt, lässt es zur manuellen Eingabe frei. Habe ich ein Feld von Hand korrigiert, bleibt die Änderung beim nächsten Import erhalten.</p>
<p>Zu diesem Zeitpunkt liefen automatisierte Tests mit vorbereiteten Beispielen. Die Prüfung mit einer echten PDF-Datei aus dem Labor stand noch aus. Diese Tests allein konnten die Eignung für den klinischen Einsatz nicht belegen. Ein leeres Feld zeigt mir wenigstens, welche Zeile im Befund ich noch einmal ansehen muss. Eine plausible Zahl am falschen Platz gäbe mir womöglich keinen Anlass dazu.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'fr' => [
            'title' => 'La case restée vide',
            'image_alt' => 'Un portoir turquoise contenant des tubes, avec un emplacement libre au premier rang.',
            'excerpt' => 'On peut recopier tous les chiffres d’un compte rendu de laboratoire et perdre le sens du résultat en chemin. Il y a de bonnes raisons de laisser une case vide.',
            'content' => <<<'HTML'
<p>Les neutrophiles peuvent figurer deux fois sur un compte rendu. Une ligne indique leur proportion parmi les globules blancs, une autre leur nombre dans un volume de sang donné. Si je reporte le pourcentage dans la case réservée à la numération absolue, je peux recopier chaque chiffre sans erreur et consigner un résultat faux.</p>
<p>En ajoutant l’importation des résultats à un calculateur de consultation, j’ai rencontré une difficulté semblable avec les dates. Un compte rendu tout juste imprimé peut concerner un prélèvement ancien. Pour le situer dans le temps, il faut la date de prélèvement. La date d’impression seule ne suffit pas. Les valeurs reconnues peuvent être reprises dans le dossier médical.</p>
<p>L’outil, que je désignerai par le code fictif Lunetra-83K, accepte du texte collé et peut extraire celui d’un PDF directement dans le navigateur. Les libellés, les unités et les encodages varient. Ce que l’outil ne reconnaît pas reste à saisir à la main. Si j’ai corrigé une case, l’importation suivante conserve ma correction.</p>
<p>À l’époque, nous disposions de tests automatisés sur des exemples préparés. L’essai avec un véritable PDF de laboratoire restait à faire. Ces tests à eux seuls ne permettaient pas de valider l’outil pour un usage clinique. Une case vide m’indique au moins quelle ligne du compte rendu relire. Un chiffre plausible au mauvais endroit risquerait de m’épargner jusqu’au doute.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'es' => [
            'title' => 'La casilla que quedó vacía',
            'image_alt' => 'Una gradilla turquesa con tubos y un hueco libre en la primera fila.',
            'excerpt' => 'Se pueden copiar todas las cifras de un informe de laboratorio y perder por el camino el significado del resultado. A veces el programa tiene buenas razones para dejar una casilla vacía.',
            'content' => <<<'HTML'
<p>Los neutrófilos pueden aparecer dos veces en un informe. Una línea indica qué proporción representan entre los leucocitos. Otra da su número en un volumen determinado de sangre. Si introduzco el porcentaje en la casilla del recuento absoluto, puedo copiar bien todos los dígitos y registrar un resultado erróneo.</p>
<p>Al añadir la importación de resultados a una calculadora para la consulta, me encontré con algo parecido al tratar las fechas. Un informe recién impreso puede corresponder a una muestra antigua. Para saber cuándo se obtuvo, necesito la fecha de extracción. La de impresión por sí sola no basta. Los valores reconocidos pueden pasar a la historia clínica.</p>
<p>La herramienta, a la que daré el código ficticio Lunetra-83K, admite texto pegado y puede extraer el texto de un PDF en el propio navegador. Varían los nombres de las pruebas, las unidades y la codificación de los caracteres. Lo que no reconoce queda pendiente de introducir a mano. Si ya he corregido un campo, la siguiente importación conserva mi cambio.</p>
<p>En aquel momento teníamos pruebas automatizadas con ejemplos preparados. Aún quedaba por probar un PDF real del laboratorio. Por sí solas, esas pruebas no permitían validar la herramienta para su uso clínico. Una casilla vacía al menos me indica qué línea del informe debo releer. Una cifra verosímil en el lugar equivocado quizá nunca me llevaría a consultarlo.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'pl' => [
            'title' => 'Pole, które pozostało puste',
            'image_alt' => 'Turkusowy statyw z probówkami i jednym wolnym miejscem w przednim rzędzie.',
            'excerpt' => 'Przy przenoszeniu wyniku badania do formularza można przepisać bezbłędnie wszystkie cyfry, a zgubić sens wyniku. Czasem program ma dobry powód, by zostawić puste pole.',
            'content' => <<<'HTML'
<p>Neutrofile mogą pojawić się na wyniku badania dwukrotnie. Raz jako odsetek wszystkich krwinek białych, drugi raz jako liczba komórek w określonej objętości krwi. Jeśli w polu na liczbę bezwzględną wpiszę odsetek, mogę poprawnie przepisać każdą cyfrę i mimo to zapisać błędny wynik.</p>
<p>Kiedy dodawałem funkcję importu wyników do kalkulatora używanego w poradni, podobna kwestia pojawiła się przy datach. Świeżo wydrukowany wynik może dotyczyć próbki pobranej dawno temu. Żeby ustalić datę pobrania, muszę odczytać ją z odpowiedniej rubryki. Sama data wydruku nie wystarczy. Rozpoznane wartości mogą trafić do dokumentacji medycznej.</p>
<p>Narzędzie, które oznaczę tu fikcyjnym kodem Lunetra-83K, przyjmuje wklejony tekst i odczytuje tekst z pliku PDF bezpośrednio w przeglądarce. Nazwy badań, jednostki i kodowanie znaków bywają różne. Czego narzędzie nie rozpozna, to zostawia do ręcznego uzupełnienia. Jeśli poprawiłem już dane w polu, kolejny import zachowa moją zmianę.</p>
<p>W tamtym czasie mieliśmy testy automatyczne na przygotowanych przykładach. Próba z rzeczywistym plikiem PDF z laboratorium była jeszcze przed nami. Same te testy nie pozwalały potwierdzić przydatności narzędzia w praktyce klinicznej. Puste pole wskazuje mi przynajmniej, do którego wiersza wyniku wrócić. Wiarygodna liczba w niewłaściwym miejscu mogłaby wcale nie skłonić mnie do sprawdzenia.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'hu' => [
            'title' => 'Az üresen maradt mező',
            'image_alt' => 'Türkizkék kémcsőállvány, az első sorban egy üres hellyel.',
            'excerpt' => 'Egy laborlelet minden számjegyét pontosan átmásolhatjuk egy űrlapra, miközben az eredmény értelme megváltozik. Olykor jó oka van a programnak arra, hogy egy mezőt üresen hagyjon.',
            'content' => <<<'HTML'
<p>A neutrofil granulociták kétszer is szerepelhetnek a laborleleten. Az egyik sor a fehérvérsejteken belüli arányukat adja meg, a másik az egységnyi vértérfogatra jutó számukat. Ha az abszolút sejtszám mezőjébe a százalékos értéket írom be, minden számjegyet helyesen másolhatok, mégis hibás eredményt rögzítek.</p>
<p>Amikor a rendelői kalkulátort leletbeolvasással bővítettem, a dátumnál hasonló kérdés merült fel. Egy frissen nyomtatott lelet régebben levett mintához is tartozhat. A mintavétel idejét a mintavételi adatokból kell kiolvasni. A nyomtatás dátuma önmagában kevés. A felismert értékek átkerülhetnek az orvosi dokumentációba.</p>
<p>Az itt Lunetra-83K kitalált kóddal jelölt eszköz beillesztett szöveget fogad, és a böngészőben közvetlenül PDF-ből is ki tudja olvasni a szöveget. A vizsgálatok neve, a mértékegységek és a karakterkódolás eltérhetnek. Amit az eszköz nem ismer fel, azt kézzel kell beírni. Ha egy mezőt már javítottam, az újabb beolvasás megőrzi a javítást.</p>
<p>A fejlesztésnek ebben a szakaszában előkészített példákon futottak az automatizált tesztek. A kipróbálás valódi laboratóriumi PDF-fel még hátravolt. Ezek a tesztek önmagukban nem igazolták, hogy az eszköz alkalmas a klinikai alkalmazásra. Az üres mező legalább megmutatja, a lelet melyik sorát kell újra megnéznem. Egy hihető szám rossz helyen talán fel sem keltené a gyanúmat.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'it' => [
            'title' => 'La casella rimasta vuota',
            'image_alt' => 'Un portaprovette turchese con un posto libero in prima fila.',
            'excerpt' => 'Si possono copiare tutte le cifre di un referto in un modulo e perdere il significato del risultato. A volte il programma ha buone ragioni per lasciare una casella vuota.',
            'content' => <<<'HTML'
<p>I neutrofili possono comparire due volte in un referto. Una voce indica la loro percentuale tra i globuli bianchi, l’altra il loro numero in un dato volume di sangue. Se inserisco la percentuale nella casella della conta assoluta, posso copiare bene ogni cifra e registrare comunque un risultato sbagliato.</p>
<p>Quando ho aggiunto l’importazione dei referti a un calcolatore ambulatoriale, ho incontrato un problema simile con le date. Un referto appena stampato può riferirsi a un prelievo di tempo prima. Per collocarlo nel tempo mi serve la data del prelievo. Quella di stampa, da sola, non basta. I valori riconosciuti possono confluire nella documentazione clinica.</p>
<p>Lo strumento, che qui indicherò con il codice di fantasia Lunetra-83K, accetta testo incollato e può estrarre il testo di un PDF direttamente nel browser. Le diciture degli esami, le unità e le codifiche dei caratteri variano. Ciò che lo strumento non riconosce resta da inserire a mano. Se ho già corretto un campo, una nuova importazione conserva la modifica.</p>
<p>All’epoca avevamo test automatici su esempi preparati. La prova con un PDF autentico del laboratorio era ancora da fare. Quei test, da soli, non bastavano a convalidare lo strumento per l’uso clinico. Una casella vuota almeno mi dice quale riga del referto tornare a leggere. Un numero plausibile al posto sbagliato potrebbe non farmi venire alcun dubbio.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
        'uk' => [
            'title' => 'Поле, яке залишилося порожнім',
            'image_alt' => 'Бірюзовий штатив із пробірками й одним вільним місцем у передньому ряду.',
            'excerpt' => 'Можна точно перенести всі цифри з лабораторного бланка у форму й водночас змінити зміст результату. Іноді програма має підстави залишити поле порожнім.',
            'content' => <<<'HTML'
<p>Нейтрофіли можуть фігурувати в лабораторному бланку двічі. В одному рядку вказано їхню частку серед лейкоцитів, в іншому їхню кількість у певному об’ємі крові. Якщо вписати відсоток у поле для абсолютної кількості, можна безпомилково переписати кожну цифру й зафіксувати хибний результат.</p>
<p>Коли я додавав до калькулятора для амбулаторного прийому можливість імпортувати результати, схоже питання виникло з датами. Щойно надрукований результат може стосуватися зразка, взятого давно. Щоб визначити час взяття зразка, потрібна дата взяття. Самої дати друку замало. Розпізнані значення можна перенести до медичної документації.</p>
<p>Інструмент, який я тут позначу вигаданим кодом Lunetra-83K, приймає вставлений текст і може зчитувати текст із PDF безпосередньо в браузері. Назви досліджень, одиниці вимірювання та кодування символів різняться. Те, чого інструмент не розпізнав, залишається ввести вручну. Якщо я вже виправив значення в полі, наступний імпорт збереже цю зміну.</p>
<p>На час цієї розробки ми мали автоматизовані тести на підготовлених прикладах. Випробування зі справжнім PDF із лабораторії було ще попереду. Самі ці тести не підтверджували придатності інструмента для клінічного застосування. Порожнє поле принаймні підказує, до якого рядка бланка повернутися. Правдоподібне число не на своєму місці могло б і не спонукати мене до перевірки.</p>
<p><small><em><a href="https://mss.apps.dental.upenn.edu/laboratory-values/absolute-neutrophil-count/">University of Pennsylvania · Absolute Neutrophil Count</a></em></small></p>
HTML,
        ],
    ],
];

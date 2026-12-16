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
    'slug' => 'druha-kniha-v-kosiku',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-16 15:29:01',
    'image' => 'images/articles/druha-kniha-v-kosiku.webp',
    'translations' => [
        'sk' => [
            'title' => 'Ktorú z tých dvoch už mám?',
            'image_alt' => 'Fialová a tyrkysová kniha so zlatým listom ginka na oboch obálkach.',
            'excerpt' => 'Kniha už bola v predaji. V katalógu nám ešte chýbalo číslo vydania.',
            'content' => <<<'HTML'
<p>Predstavme si čitateľa, ktorý má v čítačke knihu Tiravonelka. Názov som si vymyslel. V kníhkupectve nájde dve elektronické knihy s tým istým názvom a s tým istým menom autora. Jednu už má. Ktorú?</p>
<p>Keď mi z vydavateľstva oznámili, že tlačená aj elektronická verzia mojej knihy sú v predaji, ostávalo nám čosi dohodnúť. Staršie elektronické vydanie už existovalo. Má ostať v ponuke aj ono?</p>
<p>Chcel som, aby ostali obe. Dohodli sme sa, že pri novšom bude uvedené „druhé elektronické vydanie“. Neskôr mi z vydavateľstva potvrdili, že údaj na stránke doplnili.</p>
<p>Slovo „nové“ by nám istý čas poslúžilo rovnako dobre. Lenže keď raz vyjde tretie vydanie, dnešné nové už bude staré. Druhé ostane druhým.</p>
<p>Pri písaní knihy človek uvažuje, čo si čitateľ prečíta na prvej strane. V tomto prípade som mu ešte pred ňou dlhoval jednu číslovku.</p>
HTML,
        ],
        'en' => [
            'title' => 'Which one do I already own?',
            'image_alt' => 'A violet book and a teal book each bear a golden ginkgo leaf.',
            'excerpt' => 'The book was on sale. The catalogue still needed an edition number.',
            'content' => <<<'HTML'
<p>Imagine a reader with a book called Tiravonelka on her e-reader. I made up the title. In the shop she finds two ebooks with the same title by the same author. She already owns one. Which one?</p>
<p>When my publisher told me the print and digital versions of my book were on sale, we still had something to settle. An earlier ebook edition existed. Should it stay on sale too?</p>
<p>I wanted to keep both. We agreed to label the later one “second electronic edition.” The publisher later confirmed the wording was on the site.</p>
<p>“New” would have served us just as well for a while. But if a third edition comes out, today’s new one will be old. The second will still be the second.</p>
<p>When you write a book, you think about what the reader will find on the first page. In this case I owed the reader a number before she even got there.</p>
HTML,
        ],
        'cs' => [
            'title' => 'Kterou z těch dvou už mám?',
            'image_alt' => 'Fialová a tyrkysová kniha se zlatým listem jinanu na obou obálkách.',
            'excerpt' => 'Kniha už byla v prodeji. V katalogu ještě chybělo číslo vydání.',
            'content' => <<<'HTML'
<p>Představme si čtenáře, který má ve čtečce knihu Tiravonelka. Název jsem si vymyslel. V knihkupectví najde dvě elektronické knihy stejného názvu od téhož autora. Jednu už má. Kterou?</p>
<p>Když mi z nakladatelství oznámili, že tištěná i elektronická verze mé knihy jsou v prodeji, zbývalo nám něco dohodnout. Starší elektronické vydání už existovalo. Má i ono zůstat v nabídce?</p>
<p>Chtěl jsem zachovat obě. Dohodli jsme se, že u novějšího uvedeme „druhé elektronické vydání“. Později mi z nakladatelství potvrdili, že údaj na web doplnili.</p>
<p>Slovo „nové“ by nám nějakou dobu posloužilo stejně dobře. Jenže pokud jednou vyjde třetí vydání, dnešní nové už bude staré. Druhé zůstane druhým.</p>
<p>Při psaní knihy člověk přemýšlí, co si čtenář přečte na první stránce. V tomto případě jsem mu ještě před ní dlužil jednu číslovku.</p>
HTML,
        ],
        'de' => [
            'title' => 'Welches der beiden Bücher habe ich schon?',
            'image_alt' => 'Ein violettes und ein türkisfarbenes Buch tragen je ein goldenes Ginkgoblatt.',
            'excerpt' => 'Das Buch war schon im Handel. Im Katalog fehlte noch die Nummer der Ausgabe.',
            'content' => <<<'HTML'
<p>Stellen wir uns vor, jemand hat auf seinem Lesegerät ein Buch namens Tiravonelka. Den Titel habe ich erfunden. Im Buchhandel findet er zwei E-Books mit demselben Titel vom selben Autor. Eines hat er schon. Welches?</p>
<p>Als mir der Verlag mitteilte, dass mein Buch gedruckt und elektronisch erhältlich sei, gab es noch etwas zu klären. Es gab bereits eine frühere elektronische Ausgabe. Sollte sie im Angebot bleiben?</p>
<p>Ich wollte beide behalten. Für die neuere vereinbarten wir die Angabe „zweite elektronische Ausgabe“. Später bestätigte mir der Verlag, dass der Zusatz auf der Website stand.</p>
<p>„Neu“ hätte eine Zeit lang ebenso gute Dienste geleistet. Aber wenn eine dritte Ausgabe erscheint, ist die heute neue schon alt. Die zweite bleibt die zweite.</p>
<p>Beim Schreiben denkt man darüber nach, was der Leser auf der ersten Seite lesen wird. In diesem Fall schuldete ich ihm schon vorher eine Zahl.</p>
HTML,
        ],
        'fr' => [
            'title' => 'Lequel des deux ai-je déjà ?',
            'image_alt' => 'Un livre violet et un livre turquoise portent chacun une feuille de ginkgo dorée.',
            'excerpt' => 'Le livre était déjà en vente. Il manquait encore le numéro de l’édition au catalogue.',
            'content' => <<<'HTML'
<p>Imaginons une lectrice qui a sur sa liseuse un livre intitulé Tiravonelka. J’ai inventé ce titre. En librairie, elle trouve deux livres numériques du même auteur portant ce titre. Elle en a déjà un. Lequel ?</p>
<p>Quand la maison d’édition m’a annoncé la mise en vente de mon livre sur papier et en version numérique, il restait un point à régler. Une première édition numérique existait déjà. Fallait-il la laisser en vente ?</p>
<p>Je tenais à garder les deux. Nous avons convenu d’ajouter la mention « deuxième édition numérique » à la plus récente. La maison d’édition m’a ensuite confirmé que la mention figurait sur le site.</p>
<p>Le mot « nouvelle » aurait fait l’affaire pendant un temps. Mais si une troisième édition paraît, celle qui est nouvelle aujourd’hui sera ancienne. La deuxième restera la deuxième.</p>
<p>Quand on écrit un livre, on pense à ce que le lecteur lira sur la première page. Cette fois, je lui devais un chiffre avant même qu’il y arrive.</p>
HTML,
        ],
        'es' => [
            'title' => '¿Cuál de los dos tengo ya?',
            'image_alt' => 'Un libro violeta y otro turquesa llevan una hoja dorada de ginkgo en la cubierta.',
            'excerpt' => 'El libro ya estaba a la venta. En el catálogo faltaba el número de la edición.',
            'content' => <<<'HTML'
<p>Imaginemos a una lectora que tiene en su dispositivo un libro llamado Tiravonelka. Me he inventado el título. En la librería encuentra dos libros electrónicos con ese título y del mismo autor. Ya tiene uno. ¿Cuál?</p>
<p>Cuando la editorial me avisó de que mi libro ya se vendía en papel y en formato digital, aún quedaba algo por decidir. Ya existía una edición electrónica anterior. ¿La mantendríamos a la venta?</p>
<p>Quise conservar ambas. Acordamos añadir «segunda edición electrónica» a la más reciente. Después la editorial me confirmó que la indicación ya figuraba en la web.</p>
<p>La palabra «nueva» nos habría servido igual de bien durante un tiempo. Pero si sale una tercera edición, la que hoy es nueva será antigua. La segunda seguirá siendo la segunda.</p>
<p>Al escribir un libro uno piensa en lo que leerá el lector en la primera página. Esta vez le debía un número antes de que llegara a ella.</p>
HTML,
        ],
        'pl' => [
            'title' => 'Którą z tych dwóch książek już mam?',
            'image_alt' => 'Na okładkach dwóch książek, fioletowej i turkusowej, widnieje złoty liść miłorzębu.',
            'excerpt' => 'Książka była już w sprzedaży. W katalogu brakowało jeszcze numeru wydania.',
            'content' => <<<'HTML'
<p>Wyobraźmy sobie czytelnika, który ma na czytniku książkę pod tytułem Tiravonelka. Tytuł wymyśliłem. W księgarni znajduje dwa e-booki tego samego autora o tym samym tytule. Jeden już ma. Który?</p>
<p>Kiedy wydawnictwo poinformowało mnie, że moja książka jest w sprzedaży w wersji drukowanej i elektronicznej, pozostała nam jedna sprawa do uzgodnienia. Istniało już wcześniejsze wydanie elektroniczne. Czy zostawić je w ofercie?</p>
<p>Chciałem zachować oba. Uzgodniliśmy, że przy nowszym pojawi się dopisek „drugie wydanie elektroniczne”. Później wydawnictwo potwierdziło, że dopisek trafił na stronę.</p>
<p>Słowo „nowe” przez pewien czas służyłoby równie dobrze. Jeśli jednak ukaże się trzecie wydanie, dzisiejsze nowe będzie już stare. Drugie pozostanie drugim.</p>
<p>Pisząc książkę, człowiek myśli o tym, co czytelnik przeczyta na pierwszej stronie. Tym razem byłem mu winien jeden liczebnik, zanim jeszcze do niej dotarł.</p>
HTML,
        ],
        'hu' => [
            'title' => 'A kettő közül melyik van már meg?',
            'image_alt' => 'Egy lila és egy türkizkék könyv borítóján egy-egy aranyszínű páfrányfenyőlevél látható.',
            'excerpt' => 'A könyv már kapható volt. A katalógusból még hiányzott a kiadás sorszáma.',
            'content' => <<<'HTML'
<p>Képzeljünk el egy olvasót, akinek az e-könyv-olvasóján ott van a Tiravonelka című könyv. A címet én találtam ki. A könyvesboltban ugyanattól a szerzőtől két e-könyvet talál ugyanezzel a címmel. Az egyik már megvan neki. Melyik?</p>
<p>Amikor a kiadó jelezte, hogy a könyvem nyomtatásban és elektronikusan is kapható, egy dolgot még el kellett döntenünk. Már létezett egy korábbi elektronikus kiadás. Az is maradjon a kínálatban?</p>
<p>Mindkettőt meg akartam tartani. Megállapodtunk, hogy az újabb mellé odaírjuk, hogy „második elektronikus kiadás”. Később a kiadó megerősítette, hogy a szöveg felkerült a honlapra.</p>
<p>Az „új” szó egy ideig ugyanilyen jól megfelelt volna. Ha azonban megjelenik egy harmadik kiadás, a mai új már régi lesz. A második akkor is a második marad.</p>
<p>Könyvírás közben az ember azon gondolkodik, mit fog olvasni az olvasó az első oldalon. Ezúttal már előtte tartoztam neki egy sorszámnévvel.</p>
HTML,
        ],
        'it' => [
            'title' => 'Quale dei due ho già?',
            'image_alt' => 'Un libro viola e uno turchese hanno entrambi una foglia di ginkgo dorata in copertina.',
            'excerpt' => 'Il libro era già in vendita. Nel catalogo mancava ancora il numero dell’edizione.',
            'content' => <<<'HTML'
<p>Immaginiamo una lettrice che sul suo lettore digitale abbia un libro intitolato Tiravonelka. Il titolo l’ho inventato. In libreria trova due ebook dello stesso autore con quel titolo. Uno ce l’ha già. Quale?</p>
<p>Quando la casa editrice mi ha comunicato che il mio libro era in vendita in formato cartaceo e digitale, ci restava un punto da chiarire. Esisteva già un’edizione elettronica precedente. Dovevamo lasciarla in vendita?</p>
<p>Volevo tenerle entrambe. Abbiamo concordato di aggiungere «seconda edizione elettronica» a quella più recente. In seguito la casa editrice mi ha confermato che la dicitura era sul sito.</p>
<p>La parola «nuova» sarebbe andata altrettanto bene per un po’. Ma se uscirà una terza edizione, quella che oggi è nuova sarà vecchia. La seconda resterà la seconda.</p>
<p>Quando si scrive un libro si pensa a cosa leggerà il lettore sulla prima pagina. Questa volta gli dovevo un numero prima ancora che ci arrivasse.</p>
HTML,
        ],
        'uk' => [
            'title' => 'Яку з цих двох книжок я вже маю?',
            'image_alt' => 'На обкладинках двох книжок, фіолетової та бірюзової, по золотому листку гінкго.',
            'excerpt' => 'Книжка вже надійшла у продаж. У каталозі ще бракувало номера видання.',
            'content' => <<<'HTML'
<p>Уявімо читача, який має на своєму пристрої книжку під назвою Tiravonelka. Назву я вигадав. У книгарні він знаходить дві електронні книжки того самого автора з такою самою назвою. Одну вже має. Яку?</p>
<p>Коли у видавництві мені повідомили, що друкована й електронна версії моєї книжки вже у продажу, нам залишалося дещо узгодити. Існувало попереднє електронне видання. Чи залишити його у продажу?</p>
<p>Я хотів зберегти обидва. Ми домовилися додати до новішого позначку «друге електронне видання». Згодом у видавництві підтвердили, що позначка вже є на сайті.</p>
<p>Слово «нове» певний час слугувало б так само добре. Але якщо вийде третє видання, сьогоднішнє нове вже буде старим. Друге залишиться другим.</p>
<p>Коли пишеш книжку, думаєш про те, що читач прочитає на першій сторінці. Цього разу я заборгував йому один числівник ще до того, як він до неї дійшов.</p>
HTML,
        ],
    ],
];

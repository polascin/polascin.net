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
    'slug' => 'predtym-nez-vieme-ako-to-dopadne',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-11-29 01:21:12',
    'image' => 'images/articles/predtym-nez-vieme-ako-to-dopadne.webp',
    'translations' => [
        'sk' => [
            'title' => 'Skôr než vieme, ako to dopadne',
            'image_alt' => 'Postava vo dverách hľadí na druhú postavu na ceste k zahmlenému pobrežiu.',
            'excerpt' => 'Sharon Krishek číta Kierkegaardovu Chorobu na smrť ako knihu o tom, čo nám neistota môže ukázať o zmysle života.',
            'content' => <<<'HTML'
<p>Predstavme si človeka, ktorý sa chce niekomu ozvať po dlhom mlčaní. Vie, čo by chcel povedať. Nevie, ako to druhý prijme. Ak bude čakať na istotu, možno sa už nikdy neozve.</p>
<p>Sharon Krishek v štúdii o Kierkegaardovej <em>Chorobe na smrť</em> skúma, čo nám takéto chvíle odhaľujú. Podľa jej výkladu k zúfalstvu patrí aj snaha vystačiť si sám. Človek si môže zariadiť vnútorný svet tak, aby ho nik nevyrušil. Za pokoj však platí tým, že k nemu čoraz ťažšie prenikne aj ten, na kom mu záleží.</p>
<p>Neistota môže ukázať, kde sa končí naša sebestačnosť. Pre Krishek je tento poznatok súčasťou toho, ako sa človek stáva sebou samým. V jej čítaní patrí k prekonávaniu zúfalstva vzťah s Bohom, ktorý sa prejavuje aj v láske k blížnemu. K láske patrí aj ochota ponechať druhému slobodu odpovedať.</p>
<p>Štúdiu odporúčam aj čitateľom, ktorí Kierkegaarda ešte nečítali. Anglický text je voľne dostupný, má 11 strán a na čítanie by som si vyhradil 25 až 35 minút. Autorka vysvetľuje pojmy, od ktorých sa jej výklad odvíja.</p>
<p>Človek z úvodu má pred sebou malé rozhodnutie. Urobiť môže svoj krok. Odpoveď patrí druhému.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17. novembra 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Plný text u vydavateľa</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'en' => [
            'title' => 'Before we know how it will turn out',
            'image_alt' => 'A figure in a doorway looks toward another figure on a path to a misty coast.',
            'excerpt' => 'Sharon Krishek reads Kierkegaard’s The Sickness unto Death as a book about what uncertainty can teach us about a meaningful life.',
            'content' => <<<'HTML'
<p>Imagine someone reaching out after a long silence. They know what they want to say. They cannot know how the other person will take it. If they wait until they are sure, they may never get in touch.</p>
<p>In her study of Kierkegaard’s <em>The Sickness unto Death</em>, Sharon Krishek examines what such moments reveal. In her reading, trying to be entirely self-sufficient can be part of despair. A person can arrange their inner world so that no one disturbs it. The price of that peace is that even someone they care about finds it harder and harder to reach them.</p>
<p>Uncertainty can show us where our self-sufficiency ends. For Krishek, seeing that limit is part of becoming oneself. In her reading, overcoming despair involves a relationship with God that also finds expression in love of one’s neighbour. To love another person is to accept that their response is theirs to give.</p>
<p>I recommend the study even to readers who have yet to read Kierkegaard. The English text is freely available and runs to 11 pages. I would set aside 25 to 35 minutes. Krishek explains the concepts on which her reading rests.</p>
<p>The person in the opening paragraph has a small decision to make. They can take their own step. The answer is up to the other person.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 November 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Full text at the publisher</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'cs' => [
            'title' => 'Dřív než víme, jak to dopadne',
            'image_alt' => 'Postava ve dveřích hledí na druhou postavu na cestě k pobřeží v mlze.',
            'excerpt' => 'Sharon Krishek čte Kierkegaardovu Nemoc k smrti jako knihu o tom, co nám nejistota může ukázat o smyslu života.',
            'content' => <<<'HTML'
<p>Představme si člověka, který se chce někomu ozvat po dlouhém mlčení. Ví, co by chtěl říct. Neví, jak to druhý přijme. Pokud bude čekat na jistotu, možná se už nikdy neozve.</p>
<p>Sharon Krishek ve studii o Kierkegaardově <em>Nemoci k smrti</em> zkoumá, co nám takové chvíle odhalují. Podle jejího výkladu k zoufalství patří i snaha vystačit si sám. Člověk si může zařídit vnitřní svět tak, aby ho nikdo nerušil. Za klid však platí tím, že je pro něj čím dál těžší nechat k sobě proniknout i člověka, na kterém mu záleží.</p>
<p>Nejistota může ukázat, kde končí naše soběstačnost. Pro Krishek je toto poznání součástí toho, jak se člověk stává sám sebou. V jejím čtení patří k překonávání zoufalství vztah s Bohem, který se projevuje i v lásce k bližnímu. Milovat druhého znamená připustit, že odpověď je v jeho rukou.</p>
<p>Studii doporučuji i čtenářům, kteří Kierkegaarda dosud nečetli. Anglický text je volně dostupný, má 11 stran a na čtení bych si vyhradil 25 až 35 minut. Autorka vysvětluje pojmy, o které se její výklad opírá.</p>
<p>Člověk z úvodu stojí před drobným rozhodnutím. Svůj krok udělat může. Odpověď je na druhém.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17. listopadu 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Plný text u vydavatele</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'de' => [
            'title' => 'Bevor wir wissen, wie es ausgeht',
            'image_alt' => 'Eine Gestalt in einer Tür blickt zu einer zweiten Gestalt auf dem Weg zur nebligen Küste.',
            'excerpt' => 'Sharon Krishek liest Kierkegaards Die Krankheit zum Tode als Buch darüber, was uns Ungewissheit über ein sinnvolles Leben zeigen kann.',
            'content' => <<<'HTML'
<p>Stellen wir uns jemanden vor, der sich nach langem Schweigen bei einem anderen Menschen melden möchte. Er weiß, was er sagen will. Wie es aufgenommen wird, weiß er nicht. Wartet er auf Gewissheit, meldet er sich womöglich nie.</p>
<p>Sharon Krishek untersucht in ihrer Studie über Kierkegaards <em>Die Krankheit zum Tode</em>, was uns solche Augenblicke zeigen. Nach ihrer Lesart kann auch der Versuch, ganz aus eigener Kraft auszukommen, zur Verzweiflung gehören. Man kann seine innere Welt so einrichten, dass niemand darin stört. Der Preis für diese Ruhe ist, dass selbst Menschen, die einem wichtig sind, immer schwerer Zugang finden.</p>
<p>Ungewissheit kann zeigen, wo unsere Selbstgenügsamkeit endet. Diese Grenze zu erkennen gehört für Krishek dazu, man selbst zu werden. Zur Überwindung der Verzweiflung gehört in ihrer Lesart eine Beziehung zu Gott, die sich auch in der Nächstenliebe zeigt. Einen anderen Menschen zu lieben bedeutet, ihm seine Antwort zu überlassen.</p>
<p>Ich empfehle die Studie auch Menschen, die Kierkegaard noch nicht gelesen haben. Der englische Text ist frei zugänglich und umfasst 11 Seiten. Für die Lektüre würde ich 25 bis 35 Minuten einplanen. Die Autorin erläutert die Begriffe, auf denen ihre Deutung beruht.</p>
<p>Der Mensch vom Anfang steht vor einer kleinen Entscheidung. Seinen Schritt kann er tun. Die Antwort liegt beim anderen.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17. November 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Volltext beim Verlag</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'fr' => [
            'title' => 'Avant de savoir comment cela finira',
            'image_alt' => 'Une silhouette sur le seuil regarde une autre silhouette sur un chemin qui mène vers la côte embrumée.',
            'excerpt' => 'Sharon Krishek lit La Maladie à la mort de Kierkegaard comme un livre sur ce que l’incertitude peut nous apprendre du sens de la vie.',
            'content' => <<<'HTML'
<p>Imaginons une personne qui voudrait reprendre contact après un long silence. Elle sait ce qu’elle voudrait dire. Elle ignore comment l’autre le prendra. Si elle attend d’en être sûre, elle risque de ne jamais donner signe de vie.</p>
<p>Dans son étude sur <em>La Maladie à la mort</em> de Kierkegaard, Sharon Krishek examine ce que de tels moments nous révèlent. Selon sa lecture, vouloir se suffire à soi-même peut aussi relever du désespoir. On peut aménager son monde intérieur de façon que personne ne vienne le troubler. Cette tranquillité se paie. Même ceux qui nous sont chers ont de plus en plus de mal à nous atteindre.</p>
<p>L’incertitude peut nous montrer où s’arrête notre capacité à nous suffire. Pour Krishek, reconnaître cette limite fait partie du chemin qui mène à devenir soi-même. Dans sa lecture, surmonter le désespoir suppose une relation avec Dieu qui s’exprime aussi dans l’amour du prochain. Aimer quelqu’un, c’est accepter que la réponse lui appartienne.</p>
<p>Je recommande cette étude même aux lecteurs qui n’ont jamais lu Kierkegaard. Le texte anglais est en libre accès et compte 11 pages. Je prévoirais 25 à 35 minutes pour le lire. L’autrice explique les notions sur lesquelles repose sa lecture.</p>
<p>La personne du début a une petite décision à prendre. Elle peut faire sa part en prenant contact. La réponse appartient à l’autre.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 novembre 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Texte intégral chez l’éditeur</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'es' => [
            'title' => 'Antes de saber cómo saldrá',
            'image_alt' => 'Una figura en el umbral mira a otra que se encuentra en un sendero hacia la costa cubierta de niebla.',
            'excerpt' => 'Sharon Krishek lee La enfermedad mortal de Kierkegaard como un libro sobre lo que la incertidumbre puede enseñarnos acerca del sentido de la vida.',
            'content' => <<<'HTML'
<p>Imaginemos a alguien que quiere ponerse en contacto con otra persona después de un largo silencio. Sabe lo que quiere decirle. Ignora cómo se lo tomará. Si espera a estar seguro, quizá no se ponga nunca en contacto.</p>
<p>En su estudio sobre <em>La enfermedad mortal</em> de Kierkegaard, Sharon Krishek examina lo que revelan esos momentos. En su lectura, el empeño por bastarse a uno mismo puede formar parte de la desesperación. Uno puede ordenar su mundo interior de modo que nadie lo perturbe. Esa calma tiene un precio. Hasta quienes nos importan encuentran cada vez más difícil llegar a nosotros.</p>
<p>La incertidumbre puede mostrarnos dónde acaba nuestra autosuficiencia. Para Krishek, reconocer ese límite forma parte de llegar a ser uno mismo. En su lectura, superar la desesperación entraña una relación con Dios que se expresa también en el amor al prójimo. Amar a otra persona implica aceptar que la respuesta le corresponde a ella.</p>
<p>Recomiendo el estudio también a quienes aún no han leído a Kierkegaard. El texto en inglés es de libre acceso y tiene 11 páginas. Yo reservaría entre 25 y 35 minutos para leerlo. La autora explica los conceptos en los que se apoya su interpretación.</p>
<p>La persona del comienzo tiene que tomar una pequeña decisión. Puede dar su paso. La respuesta queda en manos de la otra persona.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 de noviembre de 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Texto completo en la editorial</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'pl' => [
            'title' => 'Zanim dowiemy się, jak to się skończy',
            'image_alt' => 'Postać stojąca w drzwiach spogląda na drugą postać na ścieżce ku zamglonemu wybrzeżu.',
            'excerpt' => 'Sharon Krishek odczytuje Chorobę na śmierć Kierkegaarda jako książkę o tym, co niepewność może nam pokazać w poszukiwaniu sensu życia.',
            'content' => <<<'HTML'
<p>Wyobraźmy sobie kogoś, kto po długim milczeniu chce się do kogoś odezwać. Wie, co chciałby powiedzieć. Nie wie, jak druga osoba to przyjmie. Jeśli będzie czekać na pewność, może się już nigdy nie odezwać.</p>
<p>Sharon Krishek w studium o <em>Chorobie na śmierć</em> Kierkegaarda przygląda się temu, co odsłaniają takie chwile. W jej odczytaniu częścią rozpaczy może być próba polegania wyłącznie na sobie. Człowiek może urządzić swój wewnętrzny świat tak, by nikt nie zakłócał jego spokoju. Ceną tego spokoju jest to, że coraz trudniej dotrzeć do niego nawet komuś, na kim mu zależy.</p>
<p>Niepewność może pokazać, gdzie kończy się nasza samowystarczalność. Dla Krishek dostrzeżenie tej granicy jest częścią stawania się sobą. W jej ujęciu przezwyciężanie rozpaczy wiąże się z relacją z Bogiem, która wyraża się także w miłości bliźniego. Kochać drugiego człowieka to uznać, że odpowiedź należy do niego.</p>
<p>Polecam to studium również czytelnikom, którzy dotąd nie czytali Kierkegaarda. Angielski tekst jest ogólnodostępny i liczy 11 stron. Na lekturę zarezerwowałbym od 25 do 35 minut. Autorka wyjaśnia pojęcia, na których opiera się jej interpretacja.</p>
<p>Człowiek z początku tekstu stoi przed drobną decyzją. Może zrobić swój krok. Odpowiedź należy do drugiej osoby.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 listopada 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Pełny tekst u wydawcy</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'hu' => [
            'title' => 'Mielőtt megtudnánk, mi lesz belőle',
            'image_alt' => 'Egy alak az ajtóban állva egy másik alakra néz, aki a ködös part felé vezető ösvényen áll.',
            'excerpt' => 'Sharon Krishek úgy olvassa Kierkegaard A halálos betegség című művét, mint amely megmutatja, mit tanulhatunk a bizonytalanságból az élet értelméről.',
            'content' => <<<'HTML'
<p>Képzeljünk el valakit, aki hosszú hallgatás után szeretne megszólítani valakit. Tudja, mit szeretne mondani. Azt nem tudja, hogyan fogadja majd a másik. Ha addig vár, amíg biztos lehet a válaszban, talán sohasem szólal meg.</p>
<p>Sharon Krishek Kierkegaard <em>A halálos betegség</em> című művéről írt tanulmányában azt vizsgálja, mit tárnak fel az ilyen pillanatok. Értelmezése szerint a kétségbeeséshez az is hozzátartozhat, ha az ember csak önmagára akar támaszkodni. Úgy rendezheti be belső világát, hogy senki ne zavarja meg. Ennek a nyugalomnak az az ára, hogy idővel még azok is egyre nehezebben találnak utat hozzá, akik fontosak neki.</p>
<p>A bizonytalanság megmutathatja, meddig boldogulunk egyedül. Krishek szerint e határ felismerése része annak, ahogyan önmagunkká válunk. Olvasatában a kétségbeesés legyőzéséhez hozzátartozik az Istennel való kapcsolat, amely a felebaráti szeretetben is megmutatkozik. Szeretni valakit annyi, mint elfogadni, hogy a válasz rajta múlik.</p>
<p>A tanulmányt azoknak is ajánlom, akik még nem olvastak Kierkegaardtól. Az angol szöveg szabadon hozzáférhető, 11 oldalas, és az olvasására 25 és 35 perc közötti időt szánnék. A szerző elmagyarázza az értelmezéséhez szükséges fogalmakat.</p>
<p>A szöveg elején elképzelt ember előtt apró döntés áll. A maga lépését megteheti. A válasz a másikon múlik.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 2026. november 17.</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Teljes szöveg a kiadónál</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'it' => [
            'title' => 'Prima di sapere come andrà',
            'image_alt' => 'Una figura sulla soglia guarda un’altra figura sul sentiero verso la costa avvolta dalla nebbia.',
            'excerpt' => 'Sharon Krishek legge La malattia mortale di Kierkegaard come un libro su ciò che l’incertezza può rivelarci del senso della vita.',
            'content' => <<<'HTML'
<p>Immaginiamo una persona che voglia farsi sentire dopo un lungo silenzio. Sa che cosa vorrebbe dire. Non sa come reagirà l’altra persona. Se aspetta di esserne sicura, forse non si farà mai sentire.</p>
<p>Nel suo studio su <em>La malattia mortale</em> di Kierkegaard, Sharon Krishek esamina ciò che ci rivelano momenti come questi. Secondo la sua lettura, anche il tentativo di bastare a se stessi può far parte della disperazione. Si può organizzare il proprio mondo interiore in modo che nessuno lo turbi. Il prezzo di quella tranquillità è che anche chi ci sta a cuore fa sempre più fatica a raggiungerci.</p>
<p>L’incertezza può mostrarci dove finisce la nostra autosufficienza. Per Krishek, riconoscere quel limite fa parte del diventare se stessi. Nella sua lettura, superare la disperazione implica un rapporto con Dio che si esprime anche nell’amore per il prossimo. Amare qualcuno significa accettare che la risposta spetti a lui.</p>
<p>Consiglio lo studio anche a chi non ha ancora letto Kierkegaard. Il testo inglese è liberamente accessibile e consta di 11 pagine. Per leggerlo mi ritaglierei dai 25 ai 35 minuti. L’autrice spiega i concetti su cui si fonda la sua interpretazione.</p>
<p>La persona dell’inizio ha una piccola decisione da prendere. Può fare il suo passo. La risposta spetta all’altra persona.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 novembre 2026</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Testo integrale sul sito dell’editore</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
        'uk' => [
            'title' => 'Поки ми ще не знаємо, чим це закінчиться',
            'image_alt' => 'Постать у дверях дивиться на іншу постать на стежці до узбережжя в тумані.',
            'excerpt' => 'Шерон Крішек читає «Хворобу до смерті» К’єркеґора як книжку про те, що невизначеність може відкрити нам про сенс життя.',
            'content' => <<<'HTML'
<p>Уявімо людину, яка після довгого мовчання хоче з кимось зв’язатися. Вона знає, що хотіла б сказати. Не знає, як це сприйме інша людина. Якщо чекатиме певності, можливо, так і не наважиться озватися.</p>
<p>У дослідженні <em>«Хвороби до смерті»</em> К’єркеґора Шерон Крішек розглядає, що відкривають нам такі миті. За її прочитанням, відчай може виявлятися й у прагненні обходитися власними силами. Людина може влаштувати свій внутрішній світ так, щоб ніхто не порушував її спокою. Ціна цього спокою в тому, що достукатися до неї дедалі важче навіть близьким.</p>
<p>Невизначеність може показати, де закінчується наша самодостатність. Для Крішек усвідомити цю межу означає зробити крок до того, щоб стати собою. У її прочитанні подолання відчаю передбачає стосунок із Богом, який виявляється і в любові до ближнього. Любити іншу людину означає прийняти, що відповідь залежить від неї.</p>
<p>Раджу це дослідження і тим, хто ще не читав К’єркеґора. Англійський текст у відкритому доступі й має 11 сторінок. На читання я відвів би від 25 до 35 хвилин. Авторка пояснює поняття, на яких ґрунтується її тлумачення.</p>
<p>Людина на початку тексту стоїть перед невеликим рішенням. Вона може зробити свій крок. Відповідь за іншою людиною.</p>
<p><small><em>Sharon Krishek. The Role of Uncertainty in Becoming Oneself. Philosophies, 11(6), 223. 17 листопада 2026 року</em> <a href="https://www.mdpi.com/2409-9287/11/6/223">Повний текст на сайті видавця</a> · <a href="https://doi.org/10.3390/philosophies11060223">DOI</a></small></p>
HTML,
        ],
    ],
];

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
 * Odporúčanie eseje Jeffreyho P. Bishopa „The Advent of the Riveted Body and the Failure
 * of Philosophy“ (Church Life Journal, 17. 12. 2026). Klinická spomienka z roku 1996,
 * Jóbovi priatelia, obraz prikovaného tela podľa Emmanuela Falqueho a záver o starostlivosti
 * overené priamo v plnom texte 20. 12. 2026. Údaje o pacientke sú iba tie, ktoré uvádza autor.
 */
return [
    'slug' => 'pri-lozku-filozofia-mlci',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-20 13:10:00',
    'image' => 'images/articles/pri-lozku-filozofia-mlci.webp',
    'translations' => [
        'sk' => [
            'title' => 'Keď filozofia pri lôžku zmĺkne',
            'image_alt' => 'Prázdna stolička pri nemocničnom lôžku vo večernom svetle, na nočnom stolíku horí sviečka.',
            'excerpt' => 'V roku 1996 internista Jeffrey P. Bishop nedokázal prekonať bolesť mladej pacientky s HIV. V adventnej eseji z roku 2026 tvrdí, že pri krajnom telesnom utrpení filozofické vysvetľovanie zlyháva. Zostáva starostlivosť a ochota neodísť.',
            'content' => <<<'HTML'
<p>Rok 1996, interné oddelenie, ranná vizita lekárov a študentov. Žena okolo tridsiatky má HIV a oportúnnu infekciu, váži asi 40 kilogramov, preležaniny jej siahajú až na kosť a od bolesti blúzni. Treba ju otočiť, aby lekár videl rany. Obväzy sú prilepené k telu aj k plachte a ona kričí. Jeden zo študentov vyššieho ročníka povie, že práve preto by sme mali smieť vykonávať eutanáziu.</p>
<p>Lekárom, ktorý ju v to ráno vyšetroval, bol Jeffrey P. Bishop, vtedy čerstvý odborný asistent internej medicíny. Dnes je profesorom filozofie a teologických štúdií na Saint Louis University. Spomienku zapísal do eseje, ktorú Church Life Journal uverejnil 17. decembra 2026. Priznáva v nej, že lekár bolesť tej ženy prekonať nedokázal a filozof má v takej chvíli zmĺknuť.</p>
<p>Bishop pripomína Jóbových priateľov. Prišli s vysvetleniami o Božej spravodlivosti a jeho utrpenie nimi ešte zhoršili. Rovnako číta aj poznámku študenta: ako pokus telo poprieť namiesto toho, aby sa mu človek postavil zoči-voči.</p>
<p>Obraz prikovaného tela preberá od francúzskeho filozofa Emmanuela Falqueho. Človek je prikovaný k vlastnému telu, Kristus k drevu kríža, chorý k nemocničnému lôžku. Nádej, o ktorej Bishop píše, preto nevychádza z dobrého argumentu. Vychádza z vtelenia: o telá sa môžu starať iba telá. Advent podľa neho žiada vieru v nádej, ktorá siaha za rozpad tela.</p>
<p>Pri lôžku, kde bolesť nevieme odstrániť, sa ponúkajú dva spôsoby, ako odísť. Jedným je vysvetlenie, druhým dvere. Bishop myslenie nezavrhuje. Pripomína však, že pri takom lôžku má prednosť starostlivosť a filozofické slovo len občas.</p>
<p>Esej sa číta približne trinásť minút a plný text je voľne dostupný. Vysvetlenie bolesti v nej nenájdete. Nájdete v nej dôvod zostať pri chorom aj vtedy, keď mu bolesť vziať nevieme.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17. 12. 2026.</em></small></p>

HTML,
        ],
        'en' => [
            'title' => 'When philosophy falls silent at the bedside',
            'image_alt' => 'An empty chair beside a hospital bed in evening light, with a candle burning on the bedside table.',
            'excerpt' => 'In 1996 the internist Jeffrey P. Bishop could not overcome the pain of a young patient with HIV. In an Advent essay from 2026 he argues that in extreme bodily suffering philosophical explanation fails. What remains is care and the willingness not to leave.',
            'content' => <<<'HTML'
<p>1996, an internal medicine ward, the morning round with physicians and students. A woman of about thirty has HIV and an opportunistic infection. She weighs about 90 pounds, her pressure sores reach the bone and she is delirious with pain. She has to be turned so the physician can see the wounds. The dressings are stuck to her body and to the sheet, and she cries out. One of the senior medical students says that this is exactly why we should be allowed to perform euthanasia.</p>
<p>The physician examining her that morning was Jeffrey P. Bishop, then a newly appointed assistant professor of internal medicine. Today he is Professor of Philosophy and Professor of Theological Studies at Saint Louis University. He set down the memory in an essay that Church Life Journal published on 17 December 2026. In it he admits that the physician could not overcome that woman's pain and that at such a moment the philosopher must fall silent.</p>
<p>Bishop recalls Job's friends. They came with explanations of God's justice and only made his suffering worse. He reads the student's remark the same way: as an attempt to negate the body instead of facing it.</p>
<p>He takes the image of the riveted body from the French philosopher Emmanuel Falque. A person is riveted to their own body, Christ to the wood of the cross, the sick to the hospital bed. The hope Bishop writes about therefore does not come from a good argument. It comes from the incarnation: only bodies can care for bodies. Advent, in his view, asks for faith in a hope that reaches beyond the collapse of the body.</p>
<p>At a bedside where pain cannot be taken away, there are two ways to leave. One is an explanation, the other is the door. Bishop does not reject thinking. He reminds us, though, that at such a bedside care comes first and the philosophical word only now and then.</p>
<p>The essay takes about thirteen minutes to read and the full text is freely available. You will not find an explanation of pain in it. You will find a reason to stay with the sick even when we cannot take their pain away.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17 December 2026.</em></small></p>

HTML,
        ],
        'cs' => [
            'title' => 'Když filozofie u lůžka zmlkne',
            'image_alt' => 'Prázdná židle u nemocničního lůžka ve večerním světle, na nočním stolku hoří svíčka.',
            'excerpt' => 'V roce 1996 internista Jeffrey P. Bishop nedokázal překonat bolest mladé pacientky s HIV. V adventní eseji z roku 2026 tvrdí, že při krajním tělesném utrpení filozofické vysvětlování selhává. Zůstává péče a ochota neodejít.',
            'content' => <<<'HTML'
<p>Rok 1996, interní oddělení, ranní vizita lékařů a studentů. Žena kolem třiceti let má HIV a oportunní infekci, váží asi 40 kilogramů, proleženiny jí sahají až na kost a bolestí blouzní. Je třeba ji otočit, aby lékař viděl rány. Obvazy jsou přilepené k tělu i k prostěradlu a ona křičí. Jeden ze studentů vyššího ročníku řekne, že právě proto bychom měli smět provádět eutanazii.</p>
<p>Lékařem, který ji toho rána vyšetřoval, byl Jeffrey P. Bishop, tehdy čerstvý odborný asistent interního lékařství. Dnes je profesorem filozofie a teologických studií na Saint Louis University. Vzpomínku zapsal do eseje, kterou Church Life Journal zveřejnil 17. prosince 2026. Přiznává v ní, že lékař bolest té ženy překonat nedokázal a filozof má v takové chvíli zmlknout.</p>
<p>Bishop připomíná Jobovy přátele. Přišli s vysvětleními o Boží spravedlnosti a jeho utrpení jimi ještě zhoršili. Stejně čte i poznámku studenta: jako pokus tělo popřít, místo aby se mu člověk postavil tváří v tvář.</p>
<p>Obraz přikovaného těla přebírá od francouzského filozofa Emmanuela Falquea. Člověk je přikovaný k vlastnímu tělu, Kristus ke dřevu kříže, nemocný k nemocničnímu lůžku. Naděje, o které Bishop píše, proto nevychází z dobrého argumentu. Vychází z vtělení: o těla se mohou starat jen těla. Advent podle něj žádá víru v naději, která sahá za rozpad těla.</p>
<p>U lůžka, kde bolest neumíme odstranit, se nabízejí dva způsoby, jak odejít. Jedním je vysvětlení, druhým dveře. Bishop myšlení nezavrhuje. Připomíná však, že u takového lůžka má přednost péče a filozofické slovo jen občas.</p>
<p>Esej se čte zhruba třináct minut a plný text je volně dostupný. Vysvětlení bolesti v ní nenajdete. Najdete v ní důvod zůstat u nemocného i tehdy, když mu bolest vzít neumíme.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17. 12. 2026.</em></small></p>

HTML,
        ],
        'de' => [
            'title' => 'Wenn die Philosophie am Krankenbett verstummt',
            'image_alt' => 'Ein leerer Stuhl neben einem Krankenhausbett im Abendlicht, auf dem Nachttisch brennt eine Kerze.',
            'excerpt' => '1996 konnte der Internist Jeffrey P. Bishop die Schmerzen einer jungen Patientin mit HIV nicht überwinden. In einem Adventsessay von 2026 legt er dar, dass philosophisches Erklären bei äußerstem körperlichem Leiden versagt. Was bleibt, sind Fürsorge und die Bereitschaft, nicht zu gehen.',
            'content' => <<<'HTML'
<p>1996, eine internistische Station, Morgenvisite mit Ärzten und Studierenden. Eine Frau um die dreißig hat HIV und eine opportunistische Infektion. Sie wiegt etwa 40 Kilogramm, ihre Druckgeschwüre reichen bis auf den Knochen, vor Schmerzen ist sie im Delir. Man muss sie umdrehen, damit der Arzt die Wunden sehen kann. Die Verbände kleben am Körper und am Laken, und sie schreit. Einer der Studierenden aus einem höheren Semester sagt, genau deshalb sollten wir Euthanasie durchführen dürfen.</p>
<p>Der Arzt, der sie an jenem Morgen untersuchte, war Jeffrey P. Bishop, damals frisch ernannter Assistant Professor für Innere Medizin. Heute ist er Professor für Philosophie und für Theologische Studien an der Saint Louis University. Die Erinnerung hat er in einem Essay festgehalten, den das Church Life Journal am 17. Dezember 2026 veröffentlichte. Darin räumt er ein, dass der Arzt die Schmerzen dieser Frau nicht überwinden konnte und der Philosoph in einem solchen Moment verstummen muss.</p>
<p>Bishop erinnert an die Freunde Hiobs. Sie kamen mit Erklärungen über Gottes Gerechtigkeit und machten sein Leiden damit nur schlimmer. Ebenso liest er die Bemerkung des Studenten: als Versuch, den Körper zu verneinen, statt sich ihm zu stellen.</p>
<p>Das Bild vom festgenagelten Leib übernimmt er von dem französischen Philosophen Emmanuel Falque. Der Mensch ist an den eigenen Leib genagelt, Christus an das Holz des Kreuzes, der Kranke an das Krankenhausbett. Die Hoffnung, von der Bishop schreibt, entspringt deshalb keinem guten Argument. Sie entspringt der Menschwerdung: Nur Körper können für Körper sorgen. Der Advent verlangt nach seiner Auffassung den Glauben an eine Hoffnung, die über den Zerfall des Körpers hinausreicht.</p>
<p>An einem Bett, an dem sich der Schmerz nicht nehmen lässt, gibt es zwei Arten zu gehen. Die eine ist eine Erklärung, die andere die Tür. Bishop verwirft das Denken nicht. Er erinnert aber daran, dass an einem solchen Bett die Fürsorge Vorrang hat und das philosophische Wort nur gelegentlich.</p>
<p>Der Essay lässt sich in etwa dreizehn Minuten lesen, der volle Text ist frei zugänglich. Eine Erklärung des Schmerzes findet man darin nicht. Man findet einen Grund, bei den Kranken zu bleiben, auch wenn wir ihnen den Schmerz nicht nehmen können.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17.12.2026.</em></small></p>

HTML,
        ],
        'fr' => [
            'title' => 'Quand la philosophie se tait au chevet du malade',
            'image_alt' => 'Une chaise vide près d\'un lit d\'hôpital dans la lumière du soir, une bougie allumée sur la table de chevet.',
            'excerpt' => 'En 1996, l\'interniste Jeffrey P. Bishop n\'a pas pu vaincre la douleur d\'une jeune patiente atteinte du VIH. Dans un essai de l\'Avent 2026, il soutient que face à l\'extrême souffrance du corps, l\'explication philosophique échoue. Restent le soin et la volonté de ne pas partir.',
            'content' => <<<'HTML'
<p>1996, un service de médecine interne, la visite du matin avec médecins et étudiants. Une femme d'une trentaine d'années vit avec le VIH et souffre d'une infection opportuniste. Elle pèse environ 40 kilogrammes, ses escarres atteignent l'os et la douleur la fait délirer. Il faut la retourner pour que le médecin puisse voir les plaies. Les pansements collent à son corps et au drap, et elle hurle. Un étudiant en fin de cursus lance que c'est précisément pour cela qu'on devrait nous autoriser à pratiquer l'euthanasie.</p>
<p>Le médecin qui l'examinait ce matin-là était Jeffrey P. Bishop, alors tout juste nommé professeur assistant de médecine interne. Il est aujourd'hui professeur de philosophie et d'études théologiques à la Saint Louis University. Il a consigné ce souvenir dans un essai publié par le Church Life Journal le 17 décembre 2026. Il y reconnaît que le médecin n'a pas pu vaincre la douleur de cette femme et qu'à un tel moment, le philosophe doit se taire.</p>
<p>Bishop rappelle les amis de Job. Ils sont venus avec des explications sur la justice de Dieu et n'ont fait qu'aggraver sa souffrance. Il lit de la même manière la remarque de l'étudiant : comme une tentative de nier le corps au lieu de lui faire face.</p>
<p>Il emprunte l'image du corps rivé au philosophe français Emmanuel Falque. L'homme est rivé à son propre corps, le Christ au bois de la croix, le malade à son lit d'hôpital. L'espérance dont parle Bishop ne naît donc pas d'un bon argument. Elle naît de l'incarnation : seuls des corps peuvent prendre soin des corps. L'Avent, selon lui, demande de croire en une espérance qui va au-delà de l'effondrement du corps.</p>
<p>Au chevet d'un malade dont on ne peut ôter la douleur, il existe deux façons de partir. L'une est l'explication, l'autre la porte. Bishop ne rejette pas la pensée. Il rappelle cependant qu'à un tel chevet, le soin passe en premier et la parole philosophique ne vient que de temps à autre.</p>
<p>L'essai se lit en treize minutes environ et le texte intégral est en accès libre. On n'y trouve pas d'explication de la douleur. On y trouve une raison de rester auprès du malade, même quand nous ne pouvons pas lui ôter sa douleur.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17 décembre 2026.</em></small></p>

HTML,
        ],
        'es' => [
            'title' => 'Cuando la filosofía calla junto a la cama del enfermo',
            'image_alt' => 'Una silla vacía junto a una cama de hospital con luz de atardecer; en la mesilla arde una vela.',
            'excerpt' => 'En 1996, el internista Jeffrey P. Bishop no logró vencer el dolor de una joven paciente con VIH. En un ensayo de Adviento de 2026 sostiene que, ante el sufrimiento corporal extremo, la explicación filosófica fracasa. Quedan el cuidado y la disposición a no marcharse.',
            'content' => <<<'HTML'
<p>1996, una planta de medicina interna, el pase de visita matinal con médicos y estudiantes. Una mujer de unos treinta años tiene VIH y una infección oportunista. Pesa unos 40 kilos, las úlceras por presión le llegan hasta el hueso y el dolor la hace delirar. Hay que darle la vuelta para que el médico vea las heridas. Los vendajes están pegados al cuerpo y a la sábana, y ella grita. Uno de los estudiantes de los últimos cursos dice que precisamente por eso deberían permitirnos practicar la eutanasia.</p>
<p>El médico que la examinó aquella mañana era Jeffrey P. Bishop, entonces profesor asistente de medicina interna recién nombrado. Hoy es profesor de Filosofía y de Estudios Teológicos en la Saint Louis University. Recogió el recuerdo en un ensayo que Church Life Journal publicó el 17 de diciembre de 2026. En él admite que el médico no pudo vencer el dolor de aquella mujer y que, en un momento así, el filósofo debe callar.</p>
<p>Bishop recuerda a los amigos de Job. Llegaron con explicaciones sobre la justicia de Dios y no hicieron más que agravar su sufrimiento. Del mismo modo lee el comentario del estudiante: como un intento de negar el cuerpo en lugar de enfrentarse a él.</p>
<p>Toma la imagen del cuerpo clavado del filósofo francés Emmanuel Falque. El ser humano está clavado a su propio cuerpo, Cristo al madero de la cruz, el enfermo a la cama del hospital. La esperanza de la que escribe Bishop no nace, por tanto, de un buen argumento. Nace de la encarnación: solo los cuerpos pueden cuidar de los cuerpos. El Adviento, a su juicio, pide creer en una esperanza que va más allá del derrumbe del cuerpo.</p>
<p>Junto a una cama donde el dolor no se puede quitar, hay dos maneras de marcharse. Una es la explicación; la otra, la puerta. Bishop no rechaza el pensamiento. Recuerda, sin embargo, que junto a esa cama el cuidado va primero y la palabra filosófica solo de vez en cuando.</p>
<p>El ensayo se lee en unos trece minutos y el texto completo es de acceso libre. No encontrará en él una explicación del dolor. Encontrará una razón para quedarse junto al enfermo incluso cuando no podemos quitarle el dolor.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17 de diciembre de 2026.</em></small></p>

HTML,
        ],
        'pl' => [
            'title' => 'Gdy filozofia milknie przy łóżku chorego',
            'image_alt' => 'Puste krzesło przy szpitalnym łóżku w wieczornym świetle, na stoliku nocnym pali się świeca.',
            'excerpt' => 'W 1996 roku internista Jeffrey P. Bishop nie zdołał przezwyciężyć bólu młodej pacjentki z HIV. W adwentowym eseju z 2026 roku dowodzi, że wobec skrajnego cierpienia ciała filozoficzne wyjaśnianie zawodzi. Pozostaje opieka i gotowość, by nie odejść.',
            'content' => <<<'HTML'
<p>Rok 1996, oddział chorób wewnętrznych, poranny obchód lekarzy i studentów. Kobieta około trzydziestki ma HIV i zakażenie oportunistyczne. Waży około 40 kilogramów, odleżyny sięgają jej do kości, z bólu majaczy. Trzeba ją obrócić, żeby lekarz zobaczył rany. Opatrunki przywarły do ciała i do prześcieradła, a ona krzyczy. Jeden ze studentów starszego roku mówi, że właśnie dlatego powinno się nam pozwolić na eutanazję.</p>
<p>Lekarzem, który badał ją tamtego ranka, był Jeffrey P. Bishop, wówczas świeżo mianowany adiunkt chorób wewnętrznych. Dziś jest profesorem filozofii i studiów teologicznych na Saint Louis University. Wspomnienie zapisał w eseju, który Church Life Journal opublikował 17 grudnia 2026 roku. Przyznaje w nim, że lekarz nie zdołał przezwyciężyć bólu tej kobiety, a filozof musi w takiej chwili zamilknąć.</p>
<p>Bishop przypomina przyjaciół Hioba. Przyszli z wyjaśnieniami o Bożej sprawiedliwości i tylko pogłębili jego cierpienie. Tak samo odczytuje uwagę studenta: jako próbę zaprzeczenia ciału zamiast stanięcia z nim twarzą w twarz.</p>
<p>Obraz przykutego ciała przejmuje od francuskiego filozofa Emmanuela Falque’a. Człowiek jest przykuty do własnego ciała, Chrystus do drzewa krzyża, chory do szpitalnego łóżka. Nadzieja, o której pisze Bishop, nie wyrasta więc z dobrego argumentu. Wyrasta z wcielenia: o ciała mogą troszczyć się tylko ciała. Adwent według niego wymaga wiary w nadzieję, która sięga poza rozpad ciała.</p>
<p>Przy łóżku, gdzie bólu nie potrafimy usunąć, są dwa sposoby, by odejść. Jednym jest wyjaśnienie, drugim drzwi. Bishop nie odrzuca myślenia. Przypomina jednak, że przy takim łóżku pierwszeństwo ma opieka, a słowo filozoficzne tylko od czasu do czasu.</p>
<p>Esej czyta się około trzynastu minut, a pełny tekst jest dostępny bezpłatnie. Nie znajdziesz w nim wyjaśnienia bólu. Znajdziesz powód, by zostać przy chorym, nawet gdy nie potrafimy odebrać mu bólu.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17.12.2026.</em></small></p>

HTML,
        ],
        'hu' => [
            'title' => 'Amikor a filozófia elhallgat a betegágy mellett',
            'image_alt' => 'Üres szék egy kórházi ágy mellett esti fényben, az éjjeliszekrényen gyertya ég.',
            'excerpt' => '1996-ban Jeffrey P. Bishop belgyógyász nem tudta legyőzni egy fiatal, HIV-fertőzött betege fájdalmát. 2026-os adventi esszéjében amellett érvel, hogy a szélsőséges testi szenvedéssel szemben a filozófiai magyarázat kudarcot vall. Ami marad, az a gondoskodás és a hajlandóság, hogy ne menjünk el.',
            'content' => <<<'HTML'
<p>1996, belgyógyászati osztály, reggeli vizit orvosokkal és hallgatókkal. Egy harminc év körüli nő HIV-fertőzött, és opportunista fertőzése van. Körülbelül 40 kilogrammot nyom, felfekvései a csontig érnek, a fájdalomtól félrebeszél. Meg kell fordítani, hogy az orvos lássa a sebeket. A kötések a testéhez és a lepedőhöz tapadtak, ő pedig kiabál. Az egyik felsőbb éves orvostanhallgató megjegyzi, hogy éppen ezért kellene engedélyezni nekünk az eutanáziát.</p>
<p>Az orvos, aki aznap reggel megvizsgálta, Jeffrey P. Bishop volt, akkor frissen kinevezett belgyógyász adjunktus. Ma a filozófia és a teológiai tanulmányok professzora a Saint Louis Universityn. Az emléket egy esszében írta le, amelyet a Church Life Journal 2026. december 17-én közölt. Elismeri benne, hogy az orvos nem tudta legyőzni ennek a nőnek a fájdalmát, és hogy ilyenkor a filozófusnak el kell hallgatnia.</p>
<p>Bishop Jób barátaira emlékeztet. Isten igazságosságáról szóló magyarázatokkal érkeztek, és ezzel csak súlyosbították a szenvedését. Ugyanígy olvassa a hallgató megjegyzését is: kísérletként arra, hogy tagadjuk a testet ahelyett, hogy szembenéznénk vele.</p>
<p>Az odaszegezett test képét Emmanuel Falque francia filozófustól veszi át. Az ember saját testéhez van szegezve, Krisztus a kereszt fájához, a beteg a kórházi ágyhoz. A remény, amelyről Bishop ír, ezért nem egy jó érvből fakad. A megtestesülésből fakad: testekről csak testek gondoskodhatnak. Az advent szerinte annak a reménynek a hitét kéri, amely túlmutat a test összeomlásán.</p>
<p>Annál az ágynál, ahol a fájdalmat nem tudjuk elvenni, kétféleképpen lehet elmenni. Az egyik a magyarázat, a másik az ajtó. Bishop nem veti el a gondolkodást. Arra azonban emlékeztet, hogy egy ilyen ágy mellett a gondoskodás az első, a filozófiai szó pedig csak időnként jöhet.</p>
<p>Az esszé elolvasása nagyjából tizenhárom perc, a teljes szöveg szabadon hozzáférhető. A fájdalom magyarázatát nem találja meg benne. Okot talál viszont arra, hogy a beteg mellett maradjon akkor is, amikor a fájdalmát nem tudjuk elvenni.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 2026. 12. 17.</em></small></p>

HTML,
        ],
        'it' => [
            'title' => 'Quando la filosofia tace accanto al letto del malato',
            'image_alt' => 'Una sedia vuota accanto a un letto d\'ospedale nella luce della sera; sul comodino arde una candela.',
            'excerpt' => 'Nel 1996 l\'internista Jeffrey P. Bishop non riuscì a vincere il dolore di una giovane paziente con HIV. In un saggio d\'Avvento del 2026 sostiene che davanti alla sofferenza estrema del corpo la spiegazione filosofica fallisce. Restano la cura e la disponibilità a non andarsene.',
            'content' => <<<'HTML'
<p>1996, un reparto di medicina interna, il giro visite del mattino con medici e studenti. Una donna sulla trentina ha l'HIV e un'infezione opportunistica. Pesa circa 40 chili, le piaghe da decubito arrivano fino all'osso e il dolore la fa delirare. Bisogna girarla perché il medico possa vedere le ferite. Le medicazioni sono incollate al corpo e al lenzuolo, e lei urla. Uno degli studenti degli ultimi anni dice che proprio per questo dovremmo poter praticare l'eutanasia.</p>
<p>Il medico che la visitava quella mattina era Jeffrey P. Bishop, allora appena nominato professore assistente di medicina interna. Oggi è professore di filosofia e di studi teologici alla Saint Louis University. Ha fissato il ricordo in un saggio pubblicato dal Church Life Journal il 17 dicembre 2026. Vi ammette che il medico non riuscì a vincere il dolore di quella donna e che in un momento simile il filosofo deve tacere.</p>
<p>Bishop ricorda gli amici di Giobbe. Arrivarono con spiegazioni sulla giustizia di Dio e non fecero che aggravare la sua sofferenza. Allo stesso modo legge l'osservazione dello studente: come un tentativo di negare il corpo invece di affrontarlo.</p>
<p>L'immagine del corpo inchiodato la riprende dal filosofo francese Emmanuel Falque. L'essere umano è inchiodato al proprio corpo, Cristo al legno della croce, il malato al letto d'ospedale. La speranza di cui scrive Bishop non nasce quindi da un buon argomento. Nasce dall'incarnazione: solo i corpi possono prendersi cura dei corpi. L'Avvento, secondo lui, chiede di credere in una speranza che va oltre il crollo del corpo.</p>
<p>Accanto a un letto dove il dolore non si può togliere, ci sono due modi per andarsene. Uno è la spiegazione, l'altro la porta. Bishop non rifiuta il pensiero. Ricorda però che accanto a quel letto viene prima la cura e la parola filosofica solo di tanto in tanto.</p>
<p>Il saggio si legge in circa tredici minuti e il testo integrale è liberamente accessibile. Non vi troverete una spiegazione del dolore. Vi troverete una ragione per restare accanto al malato anche quando non possiamo togliergli il dolore.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17 dicembre 2026.</em></small></p>

HTML,
        ],
        'uk' => [
            'title' => 'Коли філософія замовкає біля ліжка хворого',
            'image_alt' => 'Порожній стілець біля лікарняного ліжка у вечірньому світлі, на тумбочці горить свічка.',
            'excerpt' => 'У 1996 році терапевт Джеффрі П. Бішоп не зміг подолати біль молодої пацієнтки з ВІЛ. В адвентовому есеї 2026 року він доводить, що перед крайнім тілесним стражданням філософське пояснення зазнає поразки. Залишаються турбота і готовність не піти.',
            'content' => <<<'HTML'
<p>1996 рік, відділення внутрішньої медицини, ранковий обхід лікарів і студентів. Жінка років тридцяти має ВІЛ та опортуністичну інфекцію. Вона важить близько 40 кілограмів, пролежні сягають кістки, від болю вона марить. Її треба перевернути, щоб лікар побачив рани. Пов’язки прилипли до тіла й до простирадла, і вона кричить. Один зі студентів старших курсів каже, що саме тому нам слід дозволити евтаназію.</p>
<p>Лікарем, який оглядав її того ранку, був Джеффрі П. Бішоп (Jeffrey P. Bishop), тоді щойно призначений асистент-професор внутрішньої медицини. Нині він професор філософії та теологічних студій у Saint Louis University. Спогад він записав в есеї, який Church Life Journal опублікував 17 грудня 2026 року. У ньому він визнає, що лікар не зміг подолати біль тієї жінки, а філософ у таку мить має замовкнути.</p>
<p>Бішоп нагадує про друзів Йова. Вони прийшли з поясненнями про Божу справедливість і лише поглибили його страждання. Так само він читає і слова студента: як спробу заперечити тіло замість того, щоб подивитися йому в обличчя.</p>
<p>Образ прикутого тіла він запозичує у французького філософа Емманюеля Фалька (Emmanuel Falque). Людина прикута до власного тіла, Христос до дерева хреста, хворий до лікарняного ліжка. Тож надія, про яку пише Бішоп, не народжується з доброго аргументу. Вона народжується з втілення: лише тіла можуть дбати про тіла. Адвент, на його думку, вимагає віри в надію, що сягає за межі розпаду тіла.</p>
<p>Біля ліжка, де біль ми не можемо зняти, є два способи піти. Перший спосіб: пояснення. Другий: двері. Бішоп не відкидає мислення. Проте він нагадує, що біля такого ліжка першою йде турбота, а філософське слово лише час від часу.</p>
<p>Есей читається приблизно тринадцять хвилин, повний текст у вільному доступі. Пояснення болю ви в ньому не знайдете. Знайдете причину залишатися біля хворого навіть тоді, коли ми не можемо зняти його біль.</p>
<p><small><em>Jeffrey P. Bishop. <a href="https://churchlifejournal.nd.edu/articles/the-advent-of-the-riveted-body-and-the-failure-of-philosophy/">The Advent of the Riveted Body and the Failure of Philosophy</a>. Church Life Journal, University of Notre Dame, 17.12.2026.</em></small></p>

HTML,
        ],
    ],
];

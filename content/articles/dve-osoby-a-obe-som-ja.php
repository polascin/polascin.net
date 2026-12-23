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
 * Úvaha nadväzujúca na esej pycha-ktora-sa-tvari-ako-svedomie (John Lippitt, Philosophies 2026;11(6):244).
 * Neopisuje konkrétny klinický prípad.
 */
return [
    'slug' => 'dve-osoby-a-obe-som-ja',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-23 13:35:00',
    'image' => 'images/articles/dve-osoby-a-obe-som-ja.webp',
    'translations' => [
        'sk' => [
            'title' => 'Dve osoby v jednej vete, a obe som ja',
            'image_alt' => 'Rozbitá tyrkysová misa leží na fialovom stole neopravená. Štetec a zlaté lepidlo čakajú vedľa nej, kým zrkadlo za ňou odráža iba prázdne kreslo.',
            'excerpt' => 'Veta „nikdy si to neodpustím“ znie ako zodpovednosť. Človek, ktorému sa ublížilo, v nej však chýba. O rozdiele medzi ľútosťou a nápravou z pohľadu lekára.',
            'content' => <<<'HTML'
<p>„Nikdy si to neodpustím.“ V tej vete sú dve osoby: tá, ktorá odmieta odpustiť, a tá, ktorej sa neodpúšťa. Obe som ja. Človek, ktorému sa ublížilo, v nej chýba.</p>
<p>V nedeľu som o tejto vete písal v <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">eseji o článku Johna Lippitta</a>, ktorý ju číta s Kierkegaardom. Jeho argument ma užitočne znepokojil. Odmietnuté odpustenie sa môže zmeniť na pýchu. Vina zostáva moja a dokazuje, ako vážne sa beriem, kým náprava čaká. Čítal som to ako lekár, nie ako znalec politického sporu, ktorý Lippitt skúma.</p>
<h2>Štyri otázky bez „ja“</h2>
<p>V medicíne má ten rozdiel praktickú váhu. Hanba môže po chybe viesť k mlčaniu a k obrannej opatrnosti. Zodpovednosť kladie iné otázky:</p>
<ul>
<li>Čo sa stalo?</li>
<li>Kto to musí vedieť?</li>
<li>Čo sa dá napraviť?</li>
<li>Čo sa musí zmeniť, kým príde ďalší pacient?</li>
</ul>
<p>Slovo „ja“ v nich nie je, hoci odpovedať na ne možno musím práve ja.</p>
<p>Prijaté odpustenie tie otázky za nás nevyrieši. Nezruší následky ani profesijné povinnosti a nevezme druhému právo hnevať sa ďalej. Nevyrieši ich však ani trvalé sebatrestanie. Len obsadí miesto, na ktorom mala byť odpoveď.</p>
<p>Ľútosť preto nie je zbytočná. Záleží na tom, kam ukazuje. Môže z mojej viny urobiť hlavnú udalosť, alebo ma priviesť k tomu, komu sa ublížilo. Ten potrebuje viac než dôkaz, že sa cítime hrozne.</p>
<p>Ľútosť sa nedá zmerať tým, ako dlho ju vieme opisovať. Viac o nej povie to, čo sme pripravení urobiť.</p>
<p>Aj lepšia veta má dve osoby, no iba jedna z nich som ja: „Čo pre vás teraz môžem urobiť?“</p>
<p><em>Úvaha vychádza z čítania odborného článku. Neopisuje konkrétny klinický prípad ani konkrétne pochybenie.</em></p>
<p><small><em>Zdroj: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Vydavateľ: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'en' => [
            'title' => 'Two people in one sentence, and both of them are me',
            'image_alt' => 'A broken teal bowl lies unrepaired on a violet table. A brush and golden glue wait beside it, while the mirror behind it reflects only an empty armchair.',
            'excerpt' => '“I will never forgive myself” sounds like accountability. Yet the person who was harmed is missing from it. A physician’s view of the difference between remorse and repair.',
            'content' => <<<'HTML'
<p>“I will never forgive myself.” There are two people in that sentence: the one who refuses to forgive and the one who is not forgiven. Both of them are me. The person who was harmed is missing.</p>
<p>On Sunday I wrote about this sentence in an <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">essay on a paper by John Lippitt</a>, who reads it with Kierkegaard. His argument unsettled me in a useful way. Refused forgiveness can turn into pride. The guilt remains mine and proves how seriously I take myself, while the repair waits. I read it as a physician, not as an expert on the political controversy Lippitt examines.</p>
<h2>Four questions without an “I”</h2>
<p>In medicine the difference has practical weight. After an error, shame can lead to silence and defensive caution. Accountability asks different questions:</p>
<ul>
<li>What happened?</li>
<li>Who needs to know?</li>
<li>What can be repaired?</li>
<li>What must change before the next patient comes?</li>
</ul>
<p>The word “I” does not appear in them, although I may be the very person who has to answer.</p>
<p>Accepting forgiveness does not settle those questions for us. It does not cancel consequences or professional duties, and it does not take away another person’s right to remain angry. But permanent self-punishment does not settle them either. It only occupies the place where the answer should have been.</p>
<p>Remorse is therefore not useless. What matters is where it points. It can make my guilt the main event, or it can lead me to the person who was harmed. That person needs more than evidence that we feel terrible.</p>
<p>Remorse cannot be measured by how long we can describe it. What we are prepared to do says more about it.</p>
<p>The better sentence also has two people in it, but only one of them is me: “What can I do for you now?”</p>
<p><em>This reflection comes from reading a scholarly paper. It does not describe a specific clinical case or a specific error.</em></p>
<p><small><em>Source: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Publisher: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'cs' => [
            'title' => 'Dvě osoby v jedné větě, a obě jsem já',
            'image_alt' => 'Rozbitá tyrkysová mísa leží na fialovém stole neopravená. Štětec a zlaté lepidlo čekají vedle ní, zatímco zrcadlo za ní odráží jen prázdné křeslo.',
            'excerpt' => 'Věta „nikdy si to neodpustím“ zní jako odpovědnost. Člověk, kterému se ublížilo, v ní však chybí. O rozdílu mezi lítostí a nápravou z pohledu lékaře.',
            'content' => <<<'HTML'
<p>„Nikdy si to neodpustím.“ V té větě jsou dvě osoby: ta, která odmítá odpustit, a ta, které se neodpouští. Obě jsem já. Člověk, kterému se ublížilo, v ní chybí.</p>
<p>V neděli jsem o této větě psal v <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">eseji o článku Johna Lippitta</a>, který ji čte s Kierkegaardem. Jeho argument mě užitečně zneklidnil. Odmítnuté odpuštění se může změnit v pýchu. Vina zůstává moje a dokazuje, jak vážně se beru, zatímco náprava čeká. Četl jsem to jako lékař, ne jako znalec politického sporu, který Lippitt zkoumá.</p>
<h2>Čtyři otázky bez „já“</h2>
<p>V medicíně má ten rozdíl praktickou váhu. Stud může po chybě vést k mlčení a k obranné opatrnosti. Odpovědnost klade jiné otázky:</p>
<ul>
<li>Co se stalo?</li>
<li>Kdo to musí vědět?</li>
<li>Co se dá napravit?</li>
<li>Co se musí změnit, než přijde další pacient?</li>
</ul>
<p>Slovo „já“ v nich není, i když odpovědět na ně možná musím právě já.</p>
<p>Přijaté odpuštění ty otázky za nás nevyřeší. Nezruší následky ani profesní povinnosti a nevezme druhému právo hněvat se dál. Nevyřeší je však ani trvalé sebetrestání. Jen obsadí místo, na kterém měla být odpověď.</p>
<p>Lítost proto není zbytečná. Záleží na tom, kam ukazuje. Může z mé viny udělat hlavní událost, nebo mě přivést k tomu, komu se ublížilo. Ten potřebuje víc než důkaz, že se cítíme hrozně.</p>
<p>Lítost se nedá změřit tím, jak dlouho ji umíme popisovat. Víc o ní řekne to, co jsme připraveni udělat.</p>
<p>I lepší věta má dvě osoby, ale jen jedna z nich jsem já: „Co pro vás teď můžu udělat?“</p>
<p><em>Úvaha vychází z četby odborného článku. Nepopisuje konkrétní klinický případ ani konkrétní pochybení.</em></p>
<p><small><em>Zdroj: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Vydavatel: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'de' => [
            'title' => 'Zwei Personen in einem Satz, und beide bin ich',
            'image_alt' => 'Eine zerbrochene türkise Schale liegt unrepariert auf einem violetten Tisch. Pinsel und goldener Kleber warten daneben, während der Spiegel dahinter nur einen leeren Sessel zeigt.',
            'excerpt' => 'Der Satz „Das werde ich mir nie verzeihen“ klingt nach Verantwortung. Der Mensch, dem Schaden zugefügt wurde, fehlt darin jedoch. Über den Unterschied zwischen Reue und Wiedergutmachung aus der Sicht eines Arztes.',
            'content' => <<<'HTML'
<p>„Das werde ich mir nie verzeihen.“ In diesem Satz gibt es zwei Personen: die, die das Verzeihen verweigert, und die, der nicht verziehen wird. Beide bin ich. Der Mensch, dem Schaden zugefügt wurde, fehlt.</p>
<p>Am Sonntag schrieb ich über diesen Satz in einem <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">Essay über einen Aufsatz von John Lippitt</a>, der ihn mit Kierkegaard liest. Sein Argument hat mich auf nützliche Weise beunruhigt. Verweigertes Verzeihen kann zu Hochmut werden. Die Schuld bleibt meine und beweist, wie ernst ich mich nehme, während die Wiedergutmachung wartet. Ich las das als Arzt, nicht als Kenner der politischen Kontroverse, die Lippitt untersucht.</p>
<h2>Vier Fragen ohne „ich“</h2>
<p>In der Medizin hat dieser Unterschied praktisches Gewicht. Scham kann nach einem Fehler zu Schweigen und defensiver Vorsicht führen. Verantwortung stellt andere Fragen:</p>
<ul>
<li>Was ist passiert?</li>
<li>Wer muss davon wissen?</li>
<li>Was lässt sich wiedergutmachen?</li>
<li>Was muss sich ändern, bevor der nächste Patient kommt?</li>
</ul>
<p>Das Wort „ich“ kommt darin nicht vor, obwohl vielleicht gerade ich sie beantworten muss.</p>
<p>Verzeihung anzunehmen klärt diese Fragen nicht für uns. Es hebt weder Folgen noch berufliche Pflichten auf und nimmt dem anderen nicht das Recht, weiter zornig zu sein. Dauernde Selbstbestrafung klärt sie aber ebenso wenig. Sie besetzt nur den Platz, an dem die Antwort hätte stehen sollen.</p>
<p>Reue ist deshalb nicht nutzlos. Es kommt darauf an, wohin sie zeigt. Sie kann meine Schuld zur Hauptsache machen oder mich zu dem Menschen führen, dem Schaden zugefügt wurde. Dieser braucht mehr als den Beweis, dass wir uns schrecklich fühlen.</p>
<p>Reue lässt sich nicht daran messen, wie lange wir sie beschreiben können. Mehr verrät, was wir zu tun bereit sind.</p>
<p>Auch der bessere Satz hat zwei Personen, aber nur eine davon bin ich: „Was kann ich jetzt für Sie tun?“</p>
<p><em>Diese Betrachtung geht auf die Lektüre eines Fachaufsatzes zurück. Sie beschreibt keinen konkreten klinischen Fall und keinen konkreten Fehler.</em></p>
<p><small><em>Quelle: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Verlag: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'fr' => [
            'title' => 'Deux personnes dans une phrase, et toutes deux, c’est moi',
            'image_alt' => 'Un bol turquoise brisé repose, non réparé, sur une table violette. Un pinceau et une colle dorée attendent à côté, tandis que le miroir derrière ne reflète qu’un fauteuil vide.',
            'excerpt' => '« Je ne me le pardonnerai jamais » a des accents de responsabilité. La personne qui a subi le tort en est pourtant absente. Le regard d’un médecin sur la différence entre remords et réparation.',
            'content' => <<<'HTML'
<p>« Je ne me le pardonnerai jamais. » Il y a deux personnes dans cette phrase : celle qui refuse de pardonner et celle à qui l’on ne pardonne pas. Toutes deux, c’est moi. La personne qui a subi le tort est absente.</p>
<p>Dimanche, j’ai écrit sur cette phrase dans un <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">essai consacré à un article de John Lippitt</a>, qui la lit avec Kierkegaard. Son argument m’a utilement troublé. Le pardon refusé peut se muer en orgueil. La faute reste mienne et prouve combien je me prends au sérieux, pendant que la réparation attend. Je l’ai lu en médecin, non en spécialiste de la controverse politique que Lippitt examine.</p>
<h2>Quatre questions sans « je »</h2>
<p>En médecine, cette différence a un poids pratique. Après une erreur, la honte peut conduire au silence et à une prudence défensive. La responsabilité pose d’autres questions :</p>
<ul>
<li>Que s’est-il passé ?</li>
<li>Qui doit le savoir ?</li>
<li>Qu’est-ce qui peut être réparé ?</li>
<li>Qu’est-ce qui doit changer avant l’arrivée du prochain patient ?</li>
</ul>
<p>Le mot « je » n’y figure pas, même si c’est peut-être justement à moi d’y répondre.</p>
<p>Accepter le pardon ne règle pas ces questions à notre place. Cela n’annule ni les conséquences ni les devoirs professionnels, et n’ôte pas à l’autre le droit de rester en colère. Mais l’autopunition permanente ne les règle pas non plus. Elle occupe seulement la place où aurait dû se trouver la réponse.</p>
<p>Le remords n’est donc pas inutile. Ce qui compte, c’est la direction qu’il indique. Il peut faire de ma faute l’événement principal, ou me conduire vers la personne qui a subi le tort. Celle-ci a besoin de plus que de la preuve que nous nous sentons très mal.</p>
<p>Le remords ne se mesure pas au temps pendant lequel nous savons le décrire. Ce que nous sommes prêts à faire en dit davantage.</p>
<p>La meilleure phrase comporte elle aussi deux personnes, mais une seule des deux est moi : « Que puis-je faire pour vous maintenant ? »</p>
<p><em>Cette réflexion est née de la lecture d’un article universitaire. Elle ne décrit ni un cas clinique précis ni une erreur précise.</em></p>
<p><small><em>Source : John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI : <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Éditeur : <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'es' => [
            'title' => 'Dos personas en una frase, y las dos soy yo',
            'image_alt' => 'Un cuenco turquesa roto yace sin reparar sobre una mesa violeta. Un pincel y un pegamento dorado esperan al lado, mientras el espejo de detrás solo refleja un sillón vacío.',
            'excerpt' => '«Nunca me lo perdonaré» suena a responsabilidad. Sin embargo, la persona que sufrió el daño no aparece. La mirada de un médico sobre la diferencia entre el remordimiento y la reparación.',
            'content' => <<<'HTML'
<p>«Nunca me lo perdonaré». En esa frase hay dos personas: la que se niega a perdonar y la que no es perdonada. Las dos soy yo. Falta la persona que sufrió el daño.</p>
<p>El domingo escribí sobre esta frase en un <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">ensayo acerca de un artículo de John Lippitt</a>, que la lee con Kierkegaard. Su argumento me inquietó de una manera útil. El perdón rechazado puede convertirse en orgullo. La culpa sigue siendo mía y demuestra lo en serio que me tomo, mientras la reparación espera. Lo leí como médico, no como experto en la controversia política que Lippitt examina.</p>
<h2>Cuatro preguntas sin «yo»</h2>
<p>En medicina, esa diferencia tiene un peso práctico. Tras un error, la vergüenza puede llevar al silencio y a la cautela defensiva. La responsabilidad plantea otras preguntas:</p>
<ul>
<li>¿Qué ha pasado?</li>
<li>¿Quién tiene que saberlo?</li>
<li>¿Qué se puede reparar?</li>
<li>¿Qué debe cambiar antes de que llegue el próximo paciente?</li>
</ul>
<p>La palabra «yo» no aparece en ellas, aunque quizá sea justamente yo quien deba responder.</p>
<p>Aceptar el perdón no resuelve esas preguntas por nosotros. No anula las consecuencias ni los deberes profesionales, y no le quita al otro el derecho a seguir enfadado. Pero el autocastigo permanente tampoco las resuelve. Solo ocupa el lugar donde debía estar la respuesta.</p>
<p>Por eso el remordimiento no es inútil. Lo que importa es hacia dónde apunta. Puede convertir mi culpa en el acontecimiento principal o llevarme hasta la persona que sufrió el daño. Esa persona necesita más que la prueba de que nos sentimos fatal.</p>
<p>El remordimiento no se mide por cuánto tiempo sabemos describirlo. Dice más de él lo que estamos dispuestos a hacer.</p>
<p>La frase mejor también tiene dos personas, pero solo una de ellas soy yo: «¿Qué puedo hacer ahora por usted?».</p>
<p><em>Esta reflexión nace de la lectura de un artículo académico. No describe un caso clínico ni un error concretos.</em></p>
<p><small><em>Fuente: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Editorial: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'pl' => [
            'title' => 'Dwie osoby w jednym zdaniu, a obie to ja',
            'image_alt' => 'Rozbita turkusowa misa leży nienaprawiona na fioletowym stole. Obok czekają pędzel i złoty klej, a lustro za nią odbija tylko pusty fotel.',
            'excerpt' => 'Zdanie „nigdy sobie tego nie wybaczę” brzmi jak odpowiedzialność. Brakuje w nim jednak człowieka, którego skrzywdzono. O różnicy między skruchą a naprawą z punktu widzenia lekarza.',
            'content' => <<<'HTML'
<p>„Nigdy sobie tego nie wybaczę”. W tym zdaniu są dwie osoby: ta, która odmawia wybaczenia, i ta, której się nie wybacza. Obie to ja. Brakuje człowieka, którego skrzywdzono.</p>
<p>W niedzielę pisałem o tym zdaniu w <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">eseju o artykule Johna Lippitta</a>, który czyta je z Kierkegaardem. Jego argument pożytecznie mnie zaniepokoił. Odrzucone przebaczenie może zmienić się w pychę. Wina pozostaje moja i dowodzi, jak poważnie siebie traktuję, a naprawa czeka. Czytałem to jako lekarz, a nie jako znawca sporu politycznego, który Lippitt bada.</p>
<h2>Cztery pytania bez „ja”</h2>
<p>W medycynie ta różnica ma praktyczną wagę. Po błędzie wstyd może prowadzić do milczenia i obronnej ostrożności. Odpowiedzialność stawia inne pytania:</p>
<ul>
<li>Co się stało?</li>
<li>Kto musi o tym wiedzieć?</li>
<li>Co da się naprawić?</li>
<li>Co musi się zmienić, zanim przyjdzie następny pacjent?</li>
</ul>
<p>Słowa „ja” w nich nie ma, choć odpowiedzieć na nie być może muszę właśnie ja.</p>
<p>Przyjęcie przebaczenia nie rozstrzygnie tych pytań za nas. Nie znosi skutków ani obowiązków zawodowych i nie odbiera drugiemu człowiekowi prawa do dalszego gniewu. Ale trwałe karanie siebie też ich nie rozstrzygnie. Zajmie tylko miejsce, w którym powinna być odpowiedź.</p>
<p>Skrucha nie jest więc bezużyteczna. Ważne, dokąd wskazuje. Może uczynić z mojej winy główne wydarzenie albo doprowadzić mnie do tego, kogo skrzywdzono. On potrzebuje czegoś więcej niż dowodu, że czujemy się okropnie.</p>
<p>Skruchy nie da się zmierzyć tym, jak długo potrafimy ją opisywać. Więcej mówi o niej to, co jesteśmy gotowi zrobić.</p>
<p>Lepsze zdanie też ma dwie osoby, ale tylko jedna z nich to ja: „Co mogę teraz dla pana zrobić?”</p>
<p><em>Refleksja wyrosła z lektury artykułu naukowego. Nie opisuje konkretnego przypadku klinicznego ani konkretnego błędu.</em></p>
<p><small><em>Źródło: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Wydawca: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'hu' => [
            'title' => 'Két személy egy mondatban, és mindkettő én vagyok',
            'image_alt' => 'Törött türkiz tál hever javítatlanul egy lila asztalon. Mellette ecset és arany ragasztó vár, a mögötte álló tükör pedig csak egy üres fotelt mutat.',
            'excerpt' => 'Az „ezt soha nem bocsátom meg magamnak” mondat felelősségvállalásnak hangzik. Hiányzik azonban belőle az, akinek ártottak. Egy orvos szemével a bűnbánat és a jóvátétel különbségéről.',
            'content' => <<<'HTML'
<p>„Ezt soha nem bocsátom meg magamnak.” Ebben a mondatban két személy van: az, aki nem hajlandó megbocsátani, és az, akinek nem bocsátanak meg. Mindkettő én vagyok. Hiányzik belőle az, akinek ártottak.</p>
<p>Vasárnap erről a mondatról írtam egy <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">esszében John Lippitt tanulmányáról</a>, aki Kierkegaard nyomán olvassa. Az érve hasznosan nyugtalanított. A visszautasított megbocsátás gőggé válhat. A bűn az enyém marad, és azt bizonyítja, milyen komolyan veszem magam, miközben a jóvátétel várat magára. Orvosként olvastam, nem pedig a Lippitt által vizsgált politikai vita szakértőjeként.</p>
<h2>Négy kérdés „én” nélkül</h2>
<p>Az orvoslásban ennek a különbségnek gyakorlati súlya van. Hiba után a szégyen hallgatáshoz és védekező óvatossághoz vezethet. A felelősség más kérdéseket tesz fel:</p>
<ul>
<li>Mi történt?</li>
<li>Kinek kell tudnia róla?</li>
<li>Mit lehet helyrehozni?</li>
<li>Minek kell megváltoznia, mielőtt a következő beteg megérkezik?</li>
</ul>
<p>Az „én” szó nincs bennük, noha talán éppen nekem kell válaszolnom rájuk.</p>
<p>A megbocsátás elfogadása nem oldja meg helyettünk ezeket a kérdéseket. Nem törli el a következményeket és a szakmai kötelességeket, és nem veszi el a másiktól a jogot, hogy továbbra is haragudjon. A tartós önbüntetés azonban szintén nem oldja meg őket. Csak elfoglalja azt a helyet, ahol a válasznak kellene állnia.</p>
<p>A bűnbánat tehát nem haszontalan. Az számít, merre mutat. A bűnömet főeseménnyé teheti, vagy elvezethet ahhoz, akinek ártottak. Neki többre van szüksége, mint annak bizonyítékára, hogy szörnyen érezzük magunkat.</p>
<p>A bűnbánatot nem lehet azzal mérni, milyen sokáig tudjuk leírni. Többet elárul róla, mit vagyunk készek megtenni.</p>
<p>A jobb mondatban is két személy van, de csak az egyik vagyok én: „Mit tehetek most Önért?”</p>
<p><em>Ez a gondolatmenet egy tudományos cikk olvasásából született. Nem konkrét klinikai esetet és nem konkrét hibát ír le.</em></p>
<p><small><em>Forrás: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Kiadó: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'it' => [
            'title' => 'Due persone in una frase, e tutte e due sono io',
            'image_alt' => 'Una ciotola turchese rotta giace non riparata su un tavolo viola. Accanto aspettano un pennello e una colla dorata, mentre lo specchio alle sue spalle riflette solo una poltrona vuota.',
            'excerpt' => '«Non me lo perdonerò mai» suona come un’assunzione di responsabilità. Eppure vi manca la persona che ha subito il danno. Lo sguardo di un medico sulla differenza tra rimorso e riparazione.',
            'content' => <<<'HTML'
<p>«Non me lo perdonerò mai». In questa frase ci sono due persone: quella che rifiuta di perdonare e quella che non viene perdonata. Tutte e due sono io. Manca la persona che ha subito il danno.</p>
<p>Domenica ho scritto di questa frase in un <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">saggio su un articolo di John Lippitt</a>, che la legge con Kierkegaard. Il suo argomento mi ha turbato in modo utile. Il perdono rifiutato può trasformarsi in orgoglio. La colpa resta mia e dimostra quanto mi prendo sul serio, mentre la riparazione aspetta. L’ho letto da medico, non da esperto della controversia politica che Lippitt esamina.</p>
<h2>Quattro domande senza «io»</h2>
<p>In medicina questa differenza ha un peso pratico. Dopo un errore la vergogna può portare al silenzio e a una cautela difensiva. La responsabilità pone altre domande:</p>
<ul>
<li>Che cosa è successo?</li>
<li>Chi deve saperlo?</li>
<li>Che cosa si può riparare?</li>
<li>Che cosa deve cambiare prima che arrivi il prossimo paziente?</li>
</ul>
<p>La parola «io» non vi compare, anche se forse tocca proprio a me rispondere.</p>
<p>Accettare il perdono non risolve quelle domande al posto nostro. Non annulla le conseguenze né i doveri professionali, e non toglie all’altro il diritto di restare arrabbiato. Ma nemmeno l’autopunizione permanente le risolve. Occupa soltanto il posto in cui doveva esserci la risposta.</p>
<p>Il rimorso quindi non è inutile. Conta la direzione in cui punta. Può fare della mia colpa l’evento principale, oppure condurmi alla persona che ha subito il danno. A lei serve qualcosa di più della prova che ci sentiamo malissimo.</p>
<p>Il rimorso non si misura da quanto a lungo sappiamo descriverlo. Dice di più ciò che siamo pronti a fare.</p>
<p>Anche la frase migliore ha due persone, ma solo una delle due sono io: «Che cosa posso fare per lei adesso?»</p>
<p><em>Questa riflessione nasce dalla lettura di un articolo accademico. Non descrive un caso clinico specifico né un errore specifico.</em></p>
<p><small><em>Fonte: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Editore: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
        'uk' => [
            'title' => 'Дві особи в одному реченні, і обидві я',
            'image_alt' => 'Розбита бірюзова миска лежить несклеєна на фіолетовому столі. Поруч чекають пензель і золотий клей, а дзеркало позаду відбиває лише порожнє крісло.',
            'excerpt' => 'Речення «я ніколи собі цього не пробачу» звучить як відповідальність. Проте в ньому бракує людини, якій завдали шкоди. Погляд лікаря на різницю між каяттям і виправленням.',
            'content' => <<<'HTML'
<p>«Я ніколи собі цього не пробачу». У цьому реченні дві особи: та, що відмовляється пробачити, і та, якій не пробачають. Обидві я. Людини, якій завдали шкоди, у ньому немає.</p>
<p>У неділю я писав про це речення в <a href="https://polascin.net/article.php?slug=pycha-ktora-sa-tvari-ako-svedomie">есеї про статтю Джона Ліппітта</a>, який читає його разом із Кіркегором. Його аргумент корисно мене стривожив. Відкинуте прощення може перетворитися на гординю. Провина залишається моєю і доводить, як серйозно я себе сприймаю, а виправлення тим часом чекає. Я читав це як лікар, а не як знавець політичної суперечки, яку досліджує Ліппітт.</p>
<h2>Чотири запитання без «я»</h2>
<p>У медицині ця різниця має практичну вагу. Після помилки сором може вести до мовчання й оборонної обережності. Відповідальність ставить інші запитання:</p>
<ul>
<li>Що сталося?</li>
<li>Хто має про це знати?</li>
<li>Що можна виправити?</li>
<li>Що має змінитися, перш ніж прийде наступний пацієнт?</li>
</ul>
<p>Слова «я» в них немає, хоча відповідати на них, можливо, маю саме я.</p>
<p>Прийняти прощення не означає розв’язати ці питання. Воно не скасовує наслідків і професійних обов’язків, не забирає в іншого права гніватися далі. Але й постійне самопокарання їх не розв’язує. Воно лише займає місце, де мала бути відповідь.</p>
<p>Тож каяття не є марним. Важливо, куди воно вказує. Воно може зробити мою провину головною подією або привести мене до того, кому завдали шкоди. Цій людині потрібно більше, ніж доказ, що нам жахливо на душі.</p>
<p>Каяття не можна виміряти тим, як довго ми вміємо його описувати. Більше про нього скаже те, що ми готові зробити.</p>
<p>Краще речення теж має дві особи, але тільки одна з них я: «Що я можу зараз для вас зробити?»</p>
<p><em>Цей роздум постав із читання наукової статті. Він не описує конкретного клінічного випадку чи конкретної помилки.</em></p>
<p><small><em>Джерело: John Lippitt. The Temptations of Moral Certainty: White Fragility Through a Kierkegaardian Lens. Philosophies. 2026;11(6):244. DOI: <a href="https://doi.org/10.3390/philosophies11060244">10.3390/philosophies11060244</a>. Видавець: <a href="https://www.mdpi.com/2409-9287/11/6/244">MDPI</a>.</em></small></p>

HTML,
        ],
    ],
];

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
    'slug' => 'prve-rano-druhe-rano',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-05 20:53:54',
    'image' => 'images/articles/prve-rano-druhe-rano.webp',
    'translations' => [
        'sk' => [
            'title' => 'Prvé ráno, druhé ráno',
            'image_alt' => 'Na stole stojí zberná nádoba s tyrkysovým uzáverom a fialové hodiny.',
            'excerpt' => 'V pokyne na celodenný zber moču rozhoduje o správnom postupe pár slov. Podľa nich sa dá posúdiť aj to, ako píšeme pre pacientov.',
            'content' => <<<'HTML'
<p>„Zbierajte moč 24 hodín.“ Človek má pred sebou nádobu a hneď pri prvom rannom močení musí rozhodnúť, či ju už použiť. Veta je presná v tom, ako dlho zber trvá. O začiatku mlčí.</p>
<p>Prvé ráno sa vymočte do toalety a zapíšte si čas. Od tej chvíle zbierajte všetok moč cez deň aj v noci. Nasledujúce ráno sa v rovnakom čase vymočte poslednýkrát do zberu. Dve rána, na hodinách rovnaký čas, zakaždým iný pokyn.</p>
<p>Pri dialyzačnej fistule záleží na inom slove. Kto si na ramene nahmatá zvyčajné chvenie, vie, čo má sledovať. Ak sa chvenie zmení alebo vymizne, má ihneď zavolať do dialyzačného strediska. Práve slovo „ihneď“ rozhoduje o tom, či bude čakať na ďalšiu dialýzu.</p>
<p>Zverejnený návod si môžem prečítať a skontrolovať. Či mu pacienti lepšie porozumeli alebo či predišiel komplikácii, zo samotného textu nezistím. Pri redigovaní však môžem urobiť jedno: predstaviť si človeka s nádobou v ruke a nájsť vetu, podľa ktorej sa má rozhodnúť.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'en' => [
            'title' => 'The first morning and the next',
            'image_alt' => 'A collection jug with a teal lid stands beside a purple clock.',
            'excerpt' => 'A few words make all the difference in a 24-hour urine collection. They also tell us something about how we write for patients.',
            'content' => <<<'HTML'
<p>“Collect your urine for 24 hours.” With the container in front of you, the first decision comes as soon as you wake up. Should you use it now? The sentence gives the duration precisely. It leaves out the starting point.</p>
<p>On the first morning, pass urine into the toilet and write down the time. From then on, collect all your urine, day and night. At the same time the next morning, empty your bladder and include that final sample. Two mornings, the same time on the clock, a different instruction each time.</p>
<p>With a dialysis fistula, a different word matters. Once you know the familiar vibration under your fingertips, you know what to check for. If it changes or disappears, call your dialysis centre immediately. “Immediately” settles the question of waiting for the next session.</p>
<p>I can read a published guide and check its wording. The text alone cannot tell me whether patients understood it better or whether it prevented a complication. When I edit, though, I can picture someone holding the container and look for the sentence that helps them decide.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'cs' => [
            'title' => 'První ráno a to následující',
            'image_alt' => 'Na stole stojí sběrná nádoba s tyrkysovým víčkem a fialové hodiny.',
            'excerpt' => 'Při celodenním sběru moči záleží na několika slovech. Ukazují také, jak píšeme pro pacienty.',
            'content' => <<<'HTML'
<p>„Sbírejte moč 24 hodin.“ Člověk má před sebou nádobu a už při prvním ranním močení se musí rozhodnout, zda ji použít. Věta přesně udává délku sběru. O začátku mlčí.</p>
<p>První ráno se vymočte do toalety a zapište si čas. Od té chvíle sbírejte veškerou moč ve dne i v noci. Následující ráno se ve stejnou dobu vymočte naposledy do sběru. Dvě rána, stejný čas na hodinách, pokaždé jiný pokyn.</p>
<p>U dialyzační píštěle záleží na jiném slově. Kdo na paži nahmatá známé chvění, ví, co sledovat. Pokud se chvění změní nebo vymizí, má ihned zavolat do dialyzačního střediska. Právě slovo „ihned“ rozhoduje o tom, zda bude čekat na další dialýzu.</p>
<p>Zveřejněný návod si mohu přečíst a zkontrolovat. Ze samotného textu nepoznám, zda mu pacienti lépe porozuměli nebo zda předešel komplikaci. Při redigování si ale mohu představit člověka s nádobou v ruce a najít větu, podle které se má rozhodnout.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'de' => [
            'title' => 'Am ersten Morgen und am Morgen danach',
            'image_alt' => 'Neben einem Sammelgefäß mit türkisfarbenem Deckel steht eine violette Uhr.',
            'excerpt' => 'Bei der Urinsammlung über 24 Stunden kommt es auf wenige Wörter an. An ihnen zeigt sich auch, wie wir für Patienten schreiben.',
            'content' => <<<'HTML'
<p>„Sammeln Sie Ihren Urin über 24 Stunden.“ Das Gefäß steht bereit. Schon beim ersten Wasserlassen am Morgen stellt sich die Frage, ob man es jetzt benutzen soll. Der Satz nennt die Dauer genau. Wann die Sammlung beginnt, lässt er offen.</p>
<p>Gehen Sie am ersten Morgen zum Wasserlassen auf die Toilette und notieren Sie die Uhrzeit. Sammeln Sie von da an tagsüber und nachts den gesamten Urin. Entleeren Sie am nächsten Morgen zur gleichen Zeit die Blase und geben Sie diesen letzten Urin zur Sammlung. Zwei Morgen, dieselbe Uhrzeit, zwei verschiedene Handgriffe.</p>
<p>Bei einer Dialysefistel kommt es auf ein anderes Wort an. Wer das vertraute Schwirren am Arm ertastet, weiß, worauf zu achten ist. Verändert es sich oder ist es nicht mehr zu spüren, rufen Sie sofort im Dialysezentrum an. Das Wort „sofort“ beantwortet die Frage, ob man bis zur nächsten Dialyse warten soll.</p>
<p>Eine veröffentlichte Anleitung kann ich lesen und prüfen. Ob Patienten sie besser verstanden haben oder ob sie eine Komplikation verhindert hat, verrät mir der Text allein nicht. Beim Überarbeiten kann ich mir aber jemanden mit dem Gefäß in der Hand vorstellen und den Satz suchen, der die Entscheidung ermöglicht.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'fr' => [
            'title' => 'Le premier matin et le lendemain',
            'image_alt' => 'Un récipient de recueil à couvercle turquoise est posé près d’une horloge violette.',
            'excerpt' => 'Pour recueillir les urines sur 24 heures, quelques mots font la différence. Ils disent aussi quelque chose de notre manière d’écrire pour les patients.',
            'content' => <<<'HTML'
<p>« Recueillez vos urines pendant 24 heures. » Le récipient est là. Dès le premier passage aux toilettes, il faut décider si on doit déjà s’en servir. La phrase indique précisément la durée du recueil. Elle laisse son début dans le flou.</p>
<p>Le premier matin, urinez dans les toilettes et notez l’heure. À partir de ce moment, recueillez toutes vos urines, de jour comme de nuit. Le lendemain matin, à la même heure, videz votre vessie et ajoutez ces dernières urines au recueil. Deux matins, la même heure, deux gestes différents.</p>
<p>Pour une fistule de dialyse, c’est un autre mot qui compte. Quand on connaît le frémissement habituel sous les doigts, on sait quoi surveiller. S’il change ou disparaît, appelez immédiatement votre centre de dialyse. Le mot « immédiatement » répond à la question de savoir si l’on peut attendre la prochaine séance.</p>
<p>Je peux relire une fiche publiée et en vérifier le contenu. Le texte seul ne me dit pas si les patients l’ont mieux compris ou s’il a permis d’éviter une complication. En le retravaillant, je peux toutefois imaginer quelqu’un qui tient le récipient et chercher la phrase qui guidera son geste.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'es' => [
            'title' => 'La primera mañana y la siguiente',
            'image_alt' => 'Un recipiente de recogida con tapa turquesa junto a un reloj morado.',
            'excerpt' => 'En una recogida de orina de 24 horas, unas pocas palabras marcan la diferencia. También revelan cómo escribimos para los pacientes.',
            'content' => <<<'HTML'
<p>«Recoja la orina durante 24 horas». El recipiente está listo. Ya al orinar por primera vez esa mañana hay que decidir si se usa. La frase indica con precisión cuánto dura la recogida. Deja en el aire cuándo empieza.</p>
<p>La primera mañana, orine en el inodoro y anote la hora. A partir de entonces, recoja toda la orina, de día y de noche. A la misma hora de la mañana siguiente, vacíe la vejiga e incluya esa última orina en la recogida. Dos mañanas, la misma hora, dos indicaciones distintas.</p>
<p>En una fístula de diálisis, la palabra decisiva es otra. Quien reconoce la vibración habitual bajo los dedos sabe qué debe comprobar. Si cambia o desaparece, llame inmediatamente al centro de diálisis. «Inmediatamente» resuelve la duda de si se puede esperar hasta la próxima sesión.</p>
<p>Puedo releer una guía publicada y comprobar lo que dice. El texto por sí solo no me permite saber si los pacientes la entendieron mejor o si evitó una complicación. Al revisarla, sí puedo imaginar a alguien con el recipiente en la mano y buscar la frase que le permita decidir.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'pl' => [
            'title' => 'Pierwszego ranka i nazajutrz',
            'image_alt' => 'Obok pojemnika z turkusową zakrętką stoi fioletowy zegar.',
            'excerpt' => 'Przy dobowej zbiórce moczu kilka słów decyduje o tym, co zrobić. Widać po nich także, jak piszemy dla pacjentów.',
            'content' => <<<'HTML'
<p>„Proszę zbierać mocz przez 24 godziny”. Pojemnik jest pod ręką. Już przy pierwszym porannym oddawaniu moczu trzeba zdecydować, czy go użyć. Zdanie dokładnie określa czas trwania zbiórki. Nie wyjaśnia, od czego zacząć.</p>
<p>Pierwszego ranka oddaj mocz do toalety i zapisz godzinę. Od tej chwili zbieraj cały mocz, w dzień i w nocy. Następnego ranka o tej samej godzinie opróżnij pęcherz i dołącz tę ostatnią porcję do zbiórki. Dwa poranki, ta sama godzina, za każdym razem inna czynność.</p>
<p>Przy przetoce dializacyjnej liczy się inne słowo. Kto zna zwykłe drżenie wyczuwalne pod palcami, wie, co sprawdzać. Jeśli drżenie się zmieni lub zaniknie, natychmiast zadzwoń do stacji dializ. Słowo „natychmiast” rozstrzyga, czy można poczekać do kolejnej dializy.</p>
<p>Mogę przeczytać opublikowaną instrukcję i sprawdzić jej treść. Z samego tekstu nie dowiem się, czy pacjenci lepiej go zrozumieli ani czy pomógł uniknąć powikłania. Podczas redakcji mogę jednak wyobrazić sobie osobę z pojemnikiem w ręku i poszukać zdania, które pomoże jej zdecydować.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'hu' => [
            'title' => 'Az első reggel és a következő',
            'image_alt' => 'Türkiz fedelű gyűjtőedény mellett lila óra áll.',
            'excerpt' => 'A huszonnégy órás vizeletgyűjtésnél néhány szón múlik, mit tesz az ember. Ezekből az is kiderül, hogyan írunk a betegeknek.',
            'content' => <<<'HTML'
<p>„Gyűjtse a vizeletét 24 órán át.” Ott az edény, és már az első reggeli vizeléskor dönteni kell, hogy használjuk-e. A mondat pontosan megadja a gyűjtés időtartamát. Azt viszont nyitva hagyja, hogyan kezdjük.</p>
<p>Az első reggel a vécébe vizeljen, és jegyezze fel az időpontot. Ettől kezdve éjjel és nappal minden vizeletét gyűjtse össze. Másnap reggel ugyanabban az időpontban ürítse ki a hólyagját, és ezt az utolsó adagot is tegye a többihez. Két reggel, ugyanaz az időpont, két különböző teendő.</p>
<p>A dialízishez használt fisztulánál egy másik szón van a hangsúly. Aki ismeri a karján tapintható jellegzetes rezgést, tudja, mire figyeljen. Ha a rezgés megváltozik vagy megszűnik, azonnal hívja a dialízisközpontot. Az „azonnal” szó eldönti, várhat-e a következő kezelésig.</p>
<p>Egy közzétett útmutatót elolvashatok, ellenőrizhetem a szövegét. Pusztán ebből nem derül ki, hogy a betegek jobban megértették-e, vagy sikerült-e elkerülni egy szövődményt. Szerkesztéskor viszont magam elé képzelhetem azt, aki kezében tartja az edényt, és megkereshetem a döntését segítő mondatot.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'it' => [
            'title' => 'La prima mattina e quella dopo',
            'image_alt' => 'Un contenitore con il tappo turchese accanto a un orologio viola.',
            'excerpt' => 'Nella raccolta delle urine delle 24 ore contano poche parole. Dicono molto anche del nostro modo di scrivere per i pazienti.',
            'content' => <<<'HTML'
<p>«Raccolga le urine per 24 ore». Il contenitore è pronto. Già alla prima minzione del mattino bisogna decidere se usarlo. La frase indica con precisione la durata della raccolta. Lascia in sospeso il momento in cui cominciare.</p>
<p>La prima mattina urini nel water e annoti l’ora. Da quel momento raccolga tutte le urine, di giorno e di notte. La mattina seguente, alla stessa ora, svuoti la vescica e includa nella raccolta anche queste ultime urine. Due mattine, la stessa ora, due gesti diversi.</p>
<p>Per la fistola da dialisi conta un’altra parola. Chi conosce la vibrazione che sente di solito sotto le dita sa che cosa controllare. Se cambia o scompare, chiami subito il centro dialisi. La parola «subito» chiarisce se si possa aspettare la seduta successiva.</p>
<p>Posso rileggere una guida pubblicata e verificarne il contenuto. Dal solo testo non posso sapere se i pazienti l’abbiano capita meglio o se abbia evitato una complicanza. Quando la rivedo, però, posso immaginare una persona con il contenitore in mano e cercare la frase che le permetta di decidere.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
        'uk' => [
            'title' => 'Першого ранку й наступного',
            'image_alt' => 'Поруч із посудиною для збору сечі з бірюзовою кришкою стоїть фіолетовий годинник.',
            'excerpt' => 'У вказівках щодо добового збору сечі кілька слів визначають, як саме діяти. За ними видно й те, як ми пишемо для пацієнтів.',
            'content' => <<<'HTML'
<p>«Збирайте сечу протягом 24 годин». Посудина напоготові. Уже під час першого ранкового сечовипускання треба вирішити, чи пора нею скористатися. У реченні точно вказано тривалість збору. А з чого почати, не сказано.</p>
<p>Першого ранку помочіться в унітаз і запишіть час. Відтоді збирайте всю сечу вдень і вночі. Наступного ранку о тій самій годині спорожніть сечовий міхур і додайте цю останню порцію до зібраної сечі. Два ранки, та сама година, а дії різні.</p>
<p>Коли йдеться про діалізну фістулу, вирішальним стає інше слово. Хто знає звичне тремтіння під пальцями, той розуміє, що перевіряти. Якщо тремтіння зміниться або зникне, негайно зателефонуйте до діалізного центру. Слово «негайно» дає відповідь, чи можна чекати до наступного сеансу.</p>
<p>Я можу перечитати опубліковану пам’ятку й перевірити її зміст. Із самого тексту не дізнаюся, чи пацієнти краще його зрозуміли і чи вдалося запобігти ускладненню. Редагуючи, я можу уявити людину з посудиною в руці й знайти речення, яке допоможе їй вирішити, що робити.</p>
<p><small><em><a href="https://www.cuh.nhs.uk/patient-information/how-to-collect-a-24-hour-urine-sample/">Cambridge University Hospitals</a> · <a href="https://www.guysandstthomas.nhs.uk/health-information/having-arteriovenous-fistula-formed/looking-after-your-arteriovenous-fistula-or">Guy’s and St Thomas’ NHS Foundation Trust</a></em></small></p>
HTML,
        ],
    ],
];

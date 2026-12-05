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
    'slug' => 'ktora-verzia-sa-dostala-na-papier',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-05 21:28:01',
    'image' => 'images/articles/ktora-verzia-sa-dostala-na-papier.webp',
    'translations' => [
        'sk' => [
            'title' => 'Ktorá verzia sa dostala na papier?',
            'image_alt' => 'Otvorená kniha s fialovým obrázkom vedľa voľného listu s tyrkysovým motívom.',
            'excerpt' => 'V skúšobnom výtlačku som našiel staršie znenie rukopisu. Až pri čítaní knihy sa dalo overiť, ktorá verzia sa dostala na papier.',
            'content' => <<<'HTML'
<p>Otvoril som skúšobný výtlačok svojej knihy a našiel v ňom text, ktorý som už raz opravil. V počítači som mal novšie znenie. Na papier sa dostalo staršie. Rukopis tu označím vymysleným kódom Orveta-62M.</p>
<p>Požiadal som o nový skúšobný výtlačok a znova poslal správne súbory. Správa sa vrátila. Príloha prekročila veľkostný limit príjemcu. Súbory som teda sprístupnil cez odkazy. Prečo prvý výtlačok obsahoval starší text, neviem. Priveľká príloha vysvetľuje až ťažkosť pri náprave.</p>
<p>Na vlastnom disku si môžem skontrolovať, čo som pripravil. Dátum v názve súboru mi pomôže nájsť správnu verziu. O doručení sa dozviem niečo iné, v tomto prípade z vrátenej správy. Až keď držím knihu v ruke, môžem porovnať vytlačenú stranu s rukopisom, ktorý som chcel odovzdať čitateľovi.</p>
<p>Pri žiadosti o ďalší výtlačok by mi preto nestačilo potvrdenie, že súbory prišli. Chcel by som otvoriť tú istú stranu a prečítať si tú opravenú vetu.</p>
HTML,
        ],
        'en' => [
            'title' => 'Which version made it onto paper?',
            'image_alt' => 'An open book with a purple illustration beside a loose sheet with a teal design.',
            'excerpt' => 'I found an earlier version of my manuscript in the print proof. Only by reading the book could I check which version had made it onto paper.',
            'content' => <<<'HTML'
<p>I opened the proof of my book and found text I had already revised. The newer version was on my computer. The older one was in print. I’ll use the fictional code Orveta-62M for the manuscript here.</p>
<p>I asked for a new proof and sent the correct files again. The email bounced. The attachment was too large for the recipient’s mail system, so I shared the files by link. I still don’t know how the older text got into the first proof. The attachment limit explains only what went wrong when I tried to put things right.</p>
<p>On my own drive I can check what I prepared. A date in the filename helps me find the intended version. Delivery is a separate question, one the bounced email happened to answer for that attempt. With the book in my hands I can finally compare the printed page with the manuscript I meant the reader to see.</p>
<p>An acknowledgement that the files had arrived would only take me so far. In the next proof I would want to open that same page and read the revised sentence.</p>
HTML,
        ],
        'cs' => [
            'title' => 'Která verze se dostala na papír?',
            'image_alt' => 'Otevřená kniha s fialovým obrázkem vedle volného listu s tyrkysovým motivem.',
            'excerpt' => 'Ve zkušebním výtisku jsem našel starší znění rukopisu. Teprve při čtení knihy se dalo ověřit, která verze se dostala na papír.',
            'content' => <<<'HTML'
<p>Otevřel jsem zkušební výtisk své knihy a našel v něm text, který jsem už jednou opravil. V počítači jsem měl novější znění. Na papír se dostalo starší. Rukopis tu označím smyšleným kódem Orveta-62M.</p>
<p>Požádal jsem o nový zkušební výtisk a znovu poslal správné soubory. Zpráva se vrátila. Příloha překročila velikostní limit příjemce, a tak jsem soubory zpřístupnil pomocí odkazů. Proč první výtisk obsahoval starší text, nevím. Příliš velká příloha vysvětluje až potíž při nápravě.</p>
<p>Na vlastním disku si mohu zkontrolovat, co jsem připravil. Datum v názvu souboru mi pomůže najít správnou verzi. O doručení se dozvím něco jiného, v tomto případě z vrácené zprávy. Teprve s knihou v ruce mohu porovnat vytištěnou stránku s rukopisem, který jsem chtěl předložit čtenáři.</p>
<p>U dalšího výtisku by mi proto nestačilo potvrzení, že soubory došly. Chtěl bych otevřít stejnou stránku a přečíst si tu opravenou větu.</p>
HTML,
        ],
        'de' => [
            'title' => 'Welche Fassung kam aufs Papier?',
            'image_alt' => 'Ein offenes Buch mit violetter Illustration neben einem losen Blatt mit türkisfarbenem Motiv.',
            'excerpt' => 'Im Probeexemplar fand ich eine ältere Fassung meines Manuskripts. Erst beim Lesen des Buchs konnte ich prüfen, welche Fassung gedruckt worden war.',
            'content' => <<<'HTML'
<p>Ich schlug das Probeexemplar meines Buchs auf und fand Text, den ich schon einmal überarbeitet hatte. Auf meinem Rechner lag die neuere Fassung. Auf dem Papier stand die ältere. Für das Manuskript verwende ich hier das erfundene Kürzel Orveta-62M.</p>
<p>Ich bat um ein neues Probeexemplar und schickte die richtigen Dateien noch einmal. Die E-Mail kam zurück. Der Anhang war für das Postfach des Empfängers zu groß, also verschickte ich Links zu den Dateien. Wie die ältere Fassung in das erste Exemplar geraten war, weiß ich bis heute nicht. Der zu große Anhang erklärt nur die Panne beim Versuch, die Sache zu korrigieren.</p>
<p>Auf meiner Festplatte kann ich prüfen, was ich vorbereitet habe. Ein Datum im Dateinamen hilft mir, die richtige Fassung zu finden. Ob es angekommen ist, erfahre ich auf anderem Weg, in diesem Fall aus der zurückgekommenen Nachricht. Erst mit dem Buch in der Hand kann ich die gedruckte Seite mit dem Manuskript vergleichen, das ich den Lesern zugedacht hatte.</p>
<p>Beim nächsten Probeexemplar würde mir eine Empfangsbestätigung deshalb nicht genügen. Ich möchte dieselbe Seite aufschlagen und den überarbeiteten Satz lesen.</p>
HTML,
        ],
        'fr' => [
            'title' => 'Quelle version est passée sur le papier ?',
            'image_alt' => 'Un livre ouvert sur une illustration violette, à côté d’une feuille volante au motif turquoise.',
            'excerpt' => 'J’ai retrouvé une ancienne version de mon manuscrit dans l’exemplaire d’épreuve. Il a fallu lire le livre pour vérifier quelle version avait été imprimée.',
            'content' => <<<'HTML'
<p>J’ai ouvert l’exemplaire d’épreuve de mon livre et retrouvé un passage que j’avais déjà corrigé. La nouvelle version était sur mon ordinateur. Sur le papier, c’était l’ancienne. Je désignerai ici le manuscrit par le code fictif Orveta-62M.</p>
<p>J’ai demandé une nouvelle épreuve et renvoyé les bons fichiers. Le courriel m’est revenu. La pièce jointe dépassait la taille acceptée par le destinataire. J’ai donc envoyé des liens vers les fichiers. J’ignore comment l’ancien texte s’est retrouvé dans la première épreuve. La taille de la pièce jointe explique seulement l’incident survenu au moment de la correction.</p>
<p>Sur mon disque, je peux vérifier ce que j’ai préparé. Une date dans le nom du fichier m’aide à retrouver la bonne version. Pour savoir si l’envoi est arrivé, il me faut un autre indice, en l’occurrence le message de non-remise. C’est le livre en main que je peux enfin comparer la page imprimée au manuscrit que je destinais au lecteur.</p>
<p>Pour la prochaine épreuve, un accusé de réception des fichiers me laisserait donc sur ma faim. Je voudrais ouvrir le livre à la même page et y lire la phrase corrigée.</p>
HTML,
        ],
        'es' => [
            'title' => '¿Qué versión llegó al papel?',
            'image_alt' => 'Un libro abierto por una ilustración violeta junto a una hoja suelta con un motivo turquesa.',
            'excerpt' => 'En el ejemplar de prueba encontré una versión anterior de mi manuscrito. Tuve que leer el libro para comprobar qué versión había llegado al papel.',
            'content' => <<<'HTML'
<p>Abrí el ejemplar de prueba de mi libro y encontré un pasaje que ya había corregido. En el ordenador tenía la versión más reciente. Al papel había llegado la anterior. Para referirme al manuscrito usaré el código ficticio Orveta-62M.</p>
<p>Pedí otro ejemplar de prueba y volví a enviar los archivos correctos. El correo me vino devuelto. El archivo adjunto superaba el límite de tamaño del destinatario, así que envié enlaces a los archivos. Desconozco cómo llegó el texto anterior al primer ejemplar. El tamaño del adjunto solo explica el tropiezo al intentar corregirlo.</p>
<p>En mi disco puedo comprobar qué preparé. La fecha en el nombre del archivo me ayuda a localizar la versión correcta. Saber si se entregó exige otro dato, en este caso el aviso de que no había llegado. Solo con el libro en la mano puedo comparar la página impresa con el manuscrito que quería poner en manos del lector.</p>
<p>Por eso, para la siguiente prueba no me bastaría una confirmación de que los archivos llegaron. Querría abrir el libro por la misma página y leer la frase corregida.</p>
HTML,
        ],
        'pl' => [
            'title' => 'Która wersja trafiła na papier?',
            'image_alt' => 'Otwarta książka z fioletową ilustracją obok luźnej kartki z turkusowym wzorem.',
            'excerpt' => 'W egzemplarzu próbnym znalazłem wcześniejszą wersję rękopisu. Dopiero podczas lektury książki mogłem sprawdzić, która wersja trafiła na papier.',
            'content' => <<<'HTML'
<p>Otworzyłem próbny egzemplarz swojej książki i znalazłem w nim tekst, który już raz poprawiłem. Na komputerze miałem nowszą wersję. Na papier trafiła starsza. Rękopis oznaczę tutaj fikcyjnym kodem Orveta-62M.</p>
<p>Poprosiłem o nowy egzemplarz próbny i jeszcze raz wysłałem właściwe pliki. Wiadomość wróciła. Załącznik przekraczał limit rozmiaru u odbiorcy, więc wysłałem odsyłacze do plików. Nie wiem, jak starsza wersja trafiła do pierwszego egzemplarza. Zbyt duży załącznik wyjaśnia tylko trudność, na którą natrafiłem przy próbie naprawienia błędu.</p>
<p>Na swoim dysku mogę sprawdzić, co przygotowałem. Data w nazwie pliku pomaga mi znaleźć właściwą wersję. O tym, czy przesyłka dotarła, dowiaduję się w inny sposób, w tym wypadku ze zwróconej wiadomości. Dopiero z książką w ręku mogę porównać wydrukowaną stronę z rękopisem, który chciałem oddać czytelnikowi.</p>
<p>Przy kolejnym egzemplarzu próbnym samo potwierdzenie odbioru plików już by mi nie wystarczyło. Chciałbym otworzyć książkę na tej samej stronie i przeczytać poprawione zdanie.</p>
HTML,
        ],
        'hu' => [
            'title' => 'Melyik változat került papírra?',
            'image_alt' => 'Nyitott könyv lila illusztrációval, mellette különálló lap türkiz mintával.',
            'excerpt' => 'A próbapéldányban a kéziratom egy korábbi változatát találtam. A könyvet olvasva tudtam ellenőrizni, melyik változat került papírra.',
            'content' => <<<'HTML'
<p>Kinyitottam a könyvem próbapéldányát, és egy olyan szövegrészt találtam benne, amelyet egyszer már kijavítottam. A gépemen az újabb változat volt. Papírra a régebbi került. A kéziratot itt a kitalált Orveta-62M kóddal jelölöm.</p>
<p>Új próbapéldányt kértem, és ismét elküldtem a megfelelő fájlokat. A levél visszapattant. A melléklet túl nagy volt a címzett levelezőrendszeréhez, így végül a fájlokra mutató hivatkozásokat küldtem el. Hogy az első példányba hogyan került a régebbi szöveg, azt nem tudom. A túl nagy melléklet csak azt magyarázza meg, miért akadt el az első javítási kísérlet.</p>
<p>A saját gépemen ellenőrizhetem, mit készítettem elő. A fájlnévben szereplő dátum segít megtalálni a megfelelő változatot. Arról, hogy megérkezett-e, máshonnan szerzek tudomást, ebben az esetben a kézbesítési hibáról szóló értesítésből. Csak a könyvvel a kezemben tudom összehasonlítani a nyomtatott oldalt az olvasónak szánt kézirattal.</p>
<p>A következő próbapéldánynál ezért nem érném be azzal, hogy visszaigazolják a fájlok átvételét. Ugyanott szeretném kinyitni a könyvet, és elolvasni benne a javított mondatot.</p>
HTML,
        ],
        'it' => [
            'title' => 'Quale versione è finita sulla carta?',
            'image_alt' => 'Un libro aperto su un’illustrazione viola accanto a un foglio sciolto con un motivo turchese.',
            'excerpt' => 'Nella copia di prova ho trovato una versione precedente del manoscritto. Solo leggendo il libro ho potuto verificare quale versione fosse finita sulla carta.',
            'content' => <<<'HTML'
<p>Ho aperto la copia di prova del mio libro e ho trovato un passaggio che avevo già corretto. Sul computer avevo la versione più recente. Sulla carta era finita quella precedente. Per il manoscritto userò qui il codice di fantasia Orveta-62M.</p>
<p>Ho chiesto una nuova copia di prova e ho rimandato i file corretti. Il messaggio è tornato indietro. L’allegato superava il limite di dimensione consentito dal destinatario, così ho inviato dei collegamenti ai file. Non so come il testo precedente sia arrivato nella prima copia. Le dimensioni dell’allegato spiegano solo l’intoppo incontrato nel tentativo di rimediare.</p>
<p>Sul mio disco posso controllare che cosa ho preparato. La data nel nome del file mi aiuta a ritrovare la versione giusta. Per sapere se è arrivato serve un altro riscontro, in questo caso il messaggio di mancata consegna. Soltanto con il libro in mano posso confrontare la pagina stampata con il manoscritto che volevo consegnare al lettore.</p>
<p>Per la prossima copia di prova, dunque, una conferma di ricezione dei file mi lascerebbe ancora qualcosa da verificare. Vorrei aprire il libro alla stessa pagina e leggere la frase corretta.</p>
HTML,
        ],
        'uk' => [
            'title' => 'Яка версія потрапила на папір?',
            'image_alt' => 'Розгорнута книжка з фіолетовою ілюстрацією, поруч окремий аркуш із бірюзовим малюнком.',
            'excerpt' => 'У пробному примірнику я знайшов давнішу версію рукопису. Лише читаючи книжку, зміг перевірити, яка версія потрапила на папір.',
            'content' => <<<'HTML'
<p>Я розгорнув пробний примірник своєї книжки й побачив уривок, який уже колись виправив. На комп’ютері була новіша версія. На папір потрапила давніша. Тут я позначу рукопис вигаданим кодом Orveta-62M.</p>
<p>Я попросив новий пробний примірник і знову надіслав потрібні файли. Лист повернувся. Розмір вкладення перевищував обмеження поштової системи одержувача, тож я надіслав посилання на файли. Як давніший текст потрапив до першого примірника, я не знаю. Завелике вкладення пояснює лише збій, що стався вже під час виправлення.</p>
<p>На своєму диску я можу перевірити, що підготував. Дата в назві файлу допомагає мені знайти потрібну версію. Про те, чи дійшли файли, свідчить інше джерело, у цьому разі повідомлення про недоставлений лист. Лише тримаючи книжку в руках, я можу звірити надруковану сторінку з рукописом, який призначав читачеві.</p>
<p>Для наступного пробного примірника підтвердження про отримання файлів мені б не вистачило. Я хотів би розгорнути книжку на тій самій сторінці й прочитати виправлене речення.</p>
HTML,
        ],
    ],
];

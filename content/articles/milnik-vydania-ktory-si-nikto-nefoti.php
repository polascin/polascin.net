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
    'slug' => 'milnik-vydania-ktory-si-nikto-nefoti',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-10 12:08:03',
    'image' => 'images/articles/milnik-vydania-ktory-si-nikto-nefoti.webp',
    'translations' => [
        'sk' => [
            'title' => 'Míľnik vydania, ktorý si nikto nefotí',
            'image_alt' => 'Zatvorená fialová kniha v plátennej väzbe so stužkou vedľa piatich tyrkysových sklenených dlaždíc a prázdnej plátennej škatule.',
            'excerpt' => 'Kniha už mala pridelené kódy ISBN, no ústredná knižnica jej elektronické súbory stále nemala. Po potvrdení odovzdania piatich súborov ostal rozdiel medzi prijatím zásielky a formálnou registráciou povinného výtlačku.',
            'content' => <<<'HTML'
<p>Moja kniha už mala pridelené identifikátory ISBN, no ústredná depozitná knižnica Zelmorna jej súbory stále nemala. Keď som sa na elektronické povinné výtlačky diela Orvelia-19R spýtal, oddelenie akvizícií na druhý deň ráno potvrdilo, že vydania, na ktoré som sa pýtal, ešte nedorazili.</p>
<p>Poslal som teda súbory aj odkazy na stiahnutie: formáty PDF, EPUB a AZW3 pre vlastné vydanie Dravimex a formáty PDF a EPUB pre partnerské vydanie Plavirex, spolu päť elektronických súborov. Knižnica na ďalší deň potvrdila ich doručenie a priložila adresu na zaslanie tlačených exemplárov.</p>
<p>Drobný krok, ktorý však jasne ukázal, ako ľahko sa pri vydávaní knihy zlejú rôzne veci do jediného slova „hotovo“. Pridelené ISBN označuje vydanie. Súbor existuje na disku autora. Kópiu má distribútor. Súbory prevzala knižnica. Povinný výtlačok je úradne zaevidovaný.</p>
<p>Každý z týchto riadkov je iný fakt s iným dôkazom. V tejto chvíli mám písomné potvrdenie o doručení piatich elektronických súborov. Nepokladám ho za dôkaz formálnej registrácie povinného výtlačku a tlačené exempláre ešte musia nasledovať.</p>
<p>Praktická zásada pre nezávislých vydavateľov je jednoduchá: spýtajte sa prijímajúcej inštitúcie, čo má skutočne na stole, a odložte si jej odpoveď, nielen vlastný odoslaný e-mail.</p>
<p><em>Osobná skúsenosť zo správy knižných vydaní, nie právna rada. Označenia Orvelia-19R, Zelmorna, Dravimex a Plavirex sú fiktívne náhrady skutočných názvov diela, inštitúcie a edícií.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'The publishing milestone nobody photographs',
            'image_alt' => 'A closed cloth-bound violet hardcover book with a ribbon beside five teal glass tiles and an empty linen archival box.',
            'excerpt' => 'My book already had assigned ISBNs, yet the central library still did not have the files. Once five electronic files were acknowledged, a clear line remained between delivery receipt and formal legal-deposit registration.',
            'content' => <<<'HTML'
<p>My book already had assigned ISBNs, yet the central deposit library Zelmorna still did not hold the files. When I asked about the electronic legal deposits for Orvelia-19R, its acquisitions department confirmed the next morning that the editions I had asked about had not yet arrived.</p>
<p>So I sent the files and download links: PDF, EPUB and AZW3 for my own Dravimex edition, plus PDF and EPUB for the partner Plavirex edition, five electronic files in total. The following day the library acknowledged delivery and supplied the postal address for the printed copies.</p>
<p>A modest step, yet it showed how easily publishing progress gets compressed into a single word: “done.” An assigned ISBN identifies an edition. A file sits on my drive. A distributor holds a copy. A library has received the files. A legal deposit is formally recorded.</p>
<p>Each line states a different fact with different evidence behind it. For now I hold a written acknowledgement that the five electronic files arrived. I do not treat that as proof of formal deposit registration, and the printed copies still have to follow.</p>
<p>The practical rule for independent publishers is plain: ask the receiving institution what it actually has on file, and keep its reply rather than only your sent email.</p>
<p><em>A personal experience from managing book editions, not legal advice. The designations Orvelia-19R, Zelmorna, Dravimex and Plavirex are fictional substitutes for the real work, institution and editions.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Milník vydání, který si nikdo nefotí',
            'image_alt' => 'Zavřená fialová kniha v plátěné vazbě se stužkou vedle pěti tyrkysových skleněných dlaždic a prázdné plátěné krabice.',
            'excerpt' => 'Kniha už měla přidělené kódy ISBN, ale ústřední knihovna její elektronické soubory stále neměla. Po potvrzení odevzdání pěti souborů zůstal rozdíl mezi přijetím zásilky a úřední registrací povinného výtisku.',
            'content' => <<<'HTML'
<p>Moje kniha už měla přidělené identifikátory ISBN, ale ústřední depozitní knihovna Zelmorna její soubory stále neměla. Když jsem se na elektronické povinné výtisky díla Orvelia-19R zeptal, akviziční oddělení druhý den ráno potvrdilo, že vydání, na která jsem se ptal, dosud nedorazila.</p>
<p>Poslal jsem tedy soubory i odkazy ke stažení: formáty PDF, EPUB a AZW3 pro vlastní vydání Dravimex a formáty PDF a EPUB pro partnerské vydání Plavirex, celkem pět elektronických souborů. Knihovna následující den potvrdila jejich doručení a přiložila adresu pro zaslání tištěných výtisků.</p>
<p>Drobný krok, který však jasně ukázal, jak snadno se při vydávání knihy slévají různé věci do jediného slova „hotovo“. Přidělené ISBN označuje vydání. Soubor existuje na disku autora. Kopii má distributor. Soubory převzala knihovna. Povinný výtisk je úředně zaevidován.</p>
<p>Každý z těchto řádků je jiný fakt s jiným důkazem. V tuto chvíli mám písemné potvrzení o doručení pěti elektronických souborů. Nepovažuji ho za důkaz formální registrace povinného výtisku a tištěné exempláře ještě musejí následovat.</p>
<p>Praktická zásada pro nezávislé vydavatele je prostá: zeptejte se přijímající instituce, co má skutečně na stole, a uschovejte si její odpověď, nejen vlastní odeslaný e-mail.</p>
<p><em>Osobní zkušenost ze správy knižních vydání, nikoli právní rada. Označení Orvelia-19R, Zelmorna, Dravimex a Plavirex jsou smyšlené náhrady skutečných názvů díla, instituce a edic.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Der Meilenstein beim Verlegen, den niemand fotografiert',
            'image_alt' => 'Ein geschlossenes violettes Buch in Leineneinband mit Lesebändchen neben fünf türkisen Glasplättchen und einer leeren Leinenkassette.',
            'excerpt' => 'Mein Buch hatte bereits zugeteilte ISBNs, doch die zentrale Bibliothek besaß die Dateien noch immer nicht. Nach der Eingangsbestätigung für fünf Dateien blieb der Unterschied zwischen Zustellung und formeller Pflichtexemplar-Registrierung bestehen.',
            'content' => <<<'HTML'
<p>Mein Buch hatte bereits zugeteilte ISBNs, doch der zentralen Depotbibliothek Zelmorna lagen die Dateien noch immer nicht vor. Als ich nach den elektronischen Pflichtexemplaren von Orvelia-19R fragte, bestätigte die Erwerbungsabteilung am nächsten Morgen, dass die angefragten Ausgaben noch nicht eingegangen waren.</p>
<p>Also schickte ich die Dateien samt Download-Links: PDF, EPUB und AZW3 für meine eigene Ausgabe Dravimex sowie PDF und EPUB für die Partnerausgabe Plavirex, insgesamt fünf elektronische Dateien. Am folgenden Tag bestätigte die Bibliothek den Eingang und nannte die Postanschrift für die gedruckten Exemplare.</p>
<p>Ein kleiner Schritt, der jedoch deutlich machte, wie leicht verschiedene Zustände beim Publizieren in ein einziges „erledigt“ zusammengezogen werden. Eine vergebene ISBN bezeichnet eine Ausgabe. Eine Datei liegt auf meiner Festplatte. Ein Vertrieb hat eine Kopie. Eine Bibliothek hat die Dateien erhalten. Ein Pflichtexemplar ist formell erfasst.</p>
<p>Jede Zeile steht für eine eigene Tatsache mit eigenem Beleg. Derzeit habe ich eine schriftliche Eingangsbestätigung für die fünf elektronischen Dateien. Ich betrachte sie nicht als Nachweis der formellen Registrierung, und die gedruckten Exemplare müssen noch folgen.</p>
<p>Die praktische Regel für unabhängige Verlage ist einfach: Fragen Sie die empfangende Einrichtung, was ihr tatsächlich vorliegt, und bewahren Sie deren Antwort auf, nicht nur Ihre gesendete E-Mail.</p>
<p><em>Eine persönliche Erfahrung aus der Verwaltung von Buchausgaben, keine Rechtsberatung. Die Bezeichnungen Orvelia-19R, Zelmorna, Dravimex und Plavirex sind fiktive Ersatzangaben für das reale Werk, die Einrichtung und die Ausgaben.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'L’étape d’édition que personne ne photographie',
            'image_alt' => 'Un livre relié en toile violette fermé avec son ruban marque-page à côté de cinq carreaux de verre turquoise et d’un coffret en lin vide.',
            'excerpt' => 'Mon livre disposait déjà de ses numéros ISBN, mais la bibliothèque centrale n’avait toujours pas les fichiers. Une fois la réception de cinq fichiers confirmée, la frontière demeurait entre livraison et enregistrement officiel du dépôt légal.',
            'content' => <<<'HTML'
<p>Mon livre possédait déjà ses numéros ISBN attribués, mais la bibliothèque centrale de dépôt Zelmorna ne détenait toujours pas les fichiers. Lorsque j’ai demandé des nouvelles du dépôt légal numérique pour Orvelia-19R, son service des acquisitions a confirmé dès le lendemain matin que les éditions visées n’étaient pas encore parvenues.</p>
<p>J’ai donc transmis les fichiers et les liens de téléchargement : PDF, EPUB et AZW3 pour mon édition Dravimex, ainsi que PDF et EPUB pour l’édition partenaire Plavirex, soit cinq fichiers numériques au total. Le jour suivant, la bibliothèque en a accusé réception et a communiqué l’adresse postale pour les exemplaires imprimés.</p>
<p>Un jalon modeste, qui montre toutefois combien l’avancement éditorial se résume vite en un seul mot : « fait ». Un ISBN identifie une édition. Un fichier existe sur mon disque. Un distributeur détient un exemplaire. Une bibliothèque a reçu les fichiers. Un dépôt légal est officiellement enregistré.</p>
<p>Chaque ligne énonce un fait distinct appuyé sur une preuve distincte. À ce stade, je dispose d’un accusé de réception écrit pour les cinq fichiers numériques. Je ne le prends pas pour la preuve d’un enregistrement officiel, et les volumes imprimés doivent encore suivre.</p>
<p>La règle pratique pour les éditeurs indépendants est simple : demandez à l’institution destinataire ce qu’elle a réellement reçu, et conservez sa réponse plutôt que votre seul message envoyé.</p>
<p><em>Expérience personnelle de gestion éditoriale, et non conseil juridique. Les noms Orvelia-19R, Zelmorna, Dravimex et Plavirex sont des substituts fictifs de l’ouvrage, de l’institution et des éditions réels.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'El hito editorial que nadie fotografía',
            'image_alt' => 'Un libro cerrado encuadernado en tela violeta con cinta marcapáginas junto a cinco piezas de vidrio turquesa y una caja de lino vacía.',
            'excerpt' => 'Mi libro ya tenía códigos ISBN asignados, pero la biblioteca central seguía sin recibir los archivos. Tras confirmar la entrega de cinco archivos electrónicos, seguía abierta la distancia entre el acuse de recibo y el registro formal del depósito legal.',
            'content' => <<<'HTML'
<p>Mi libro ya contaba con códigos ISBN asignados, pero la biblioteca central de depósito Zelmorna seguía sin tener los archivos. Cuando consulté por los depósitos legales electrónicos de Orvelia-19R, su departamento de adquisiciones confirmó a la mañana siguiente que las ediciones por las que preguntaba aún no habían llegado.</p>
<p>Envié entonces los archivos y los enlaces de descarga: PDF, EPUB y AZW3 para mi edición Dravimex, además de PDF y EPUB para la edición asociada Plavirex, cinco archivos electrónicos en total. Al día siguiente la biblioteca acusó recibo y facilitó la dirección postal para los ejemplares impresos.</p>
<p>Un paso discreto que deja ver con cuánta facilidad se comprime el avance editorial en una sola palabra: «hecho». Un ISBN identifica una edición. Un archivo está en mi disco. Un distribuidor tiene una copia. Una biblioteca ha recibido los archivos. Un depósito queda inscrito formalmente.</p>
<p>Cada frase describe un hecho distinto con una prueba distinta detrás. Por ahora tengo un acuse de recibo por escrito de los cinco archivos electrónicos. No lo tomo por prueba de inscripción formal, y los ejemplares impresos aún deben enviarse.</p>
<p>La regla práctica para editores independientes es sencilla: pregunte a la institución receptora qué tiene realmente en su poder y guarde su respuesta, no solo el correo que usted envió.</p>
<p><em>Experiencia personal en la gestión de ediciones de libros, no asesoramiento jurídico. Las denominaciones Orvelia-19R, Zelmorna, Dravimex y Plavirex son sustitutos ficticios de la obra, la institución y las ediciones reales.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Kamień milowy wydania, którego nikt nie fotografuje',
            'image_alt' => 'Zamknięta fioletowa książka w płóciennej oprawie ze wstążką obok pięciu turkusowych szklanych płytek i pustego lnianego pudełka.',
            'excerpt' => 'Książka miała już nadane numery ISBN, lecz centralna biblioteka nadal nie miała plików. Po potwierdzeniu odbioru pięciu plików pozostała wyraźna granica między dostarczeniem przesyłki a formalną rejestracją egzemplarza obowiązkowego.',
            'content' => <<<'HTML'
<p>Moja książka miała już przydzielone numery ISBN, lecz centralna biblioteka depozytowa Zelmorna wciąż nie miała plików. Gdy zapytałem o elektroniczne egzemplarze obowiązkowe tytułu Orvelia-19R, dział gromadzenia potwierdził następnego ranka, że wskazane wydania jeszcze nie dotarły.</p>
<p>Wysłałem więc pliki wraz z odsyłaczami do pobrania: PDF, EPUB i AZW3 dla własnego wydania Dravimex oraz PDF i EPUB dla wydania partnerskiego Plavirex, łącznie pięć plików elektronicznych. Kolejnego dnia biblioteka potwierdziła ich dostarczenie i podała adres do wysyłki egzemplarzy drukowanych.</p>
<p>Niewielki krok, który dobrze pokazał, jak łatwo przy wydawaniu książki zlać różne etapy w jedno słowo „gotowe”. Przydzielony ISBN oznacza wydanie. Plik istnieje na moim dysku. Kopię ma dystrybutor. Biblioteka odebrała pliki. Egzemplarz obowiązkowy został formalnie zarejestrowany.</p>
<p>Każde z tych zdań opisuje inny fakt i opiera się na innym dowodzie. Na ten moment mam pisemne potwierdzenie odbioru pięciu plików elektronicznych. Nie traktuję go jako dowodu formalnej rejestracji, a egzemplarze drukowane muszą jeszcze zostać wysłane.</p>
<p>Praktyczna zasada dla niezależnych wydawców jest prosta: zapytajcie instytucję przyjmującą, co naprawdę ma u siebie, i zachowajcie jej odpowiedź, nie tylko własną wysłaną wiadomość.</p>
<p><em>Osobiste doświadczenie z zarządzania wydaniami książek, a nie porada prawna. Nazwy Orvelia-19R, Zelmorna, Dravimex i Plavirex są fikcyjnymi zamiennikami rzeczywistego tytułu, instytucji i edycji.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'A kiadás mérföldköve, amelyet senki nem fényképez le',
            'image_alt' => 'Zárt, lila vászonkötésű könyv könyvjelző szalaggal, mellette öt türkiz üveglapocska és egy üres lenvászon doboz.',
            'excerpt' => 'A könyvnek már voltak kijelölt ISBN-számai, a központi könyvtárnál azonban mégsem voltak meg a fájlok. Öt elektronikus fájl átvételének igazolása után is különbség maradt a kézbesítés és a hivatalos kötelespéldány-nyilvántartás között.',
            'content' => <<<'HTML'
<p>A könyvemnek már voltak kiadott ISBN-azonosítói, a Zelmorna központi letéti könyvtár azonban még mindig nem kapta meg a fájlokat. Amikor az Orvelia-19R elektronikus kötelespéldányairól érdeklődtem, a gyarapítási osztály másnap reggel megerősítette, hogy a kérdezett kiadások még nem érkeztek be.</p>
<p>Elküldtem hát a fájlokat és a letöltési hivatkozásokat: PDF, EPUB és AZW3 formátumot a saját Dravimex kiadáshoz, valamint PDF és EPUB formátumot a partneri Plavirex kiadáshoz, összesen öt elektronikus fájlt. A könyvtár a következő napon visszaigazolta az átvételt, és megadta a nyomtatott példányok postacímét.</p>
<p>Apró lépés, mégis jól megmutatta, milyen könnyen sűrűsödik össze a könyvkiadás folyamata egyetlen szóba: „kész”. A kiadott ISBN egy kiadást azonosít. A fájl ott van a gépemen. A terjesztőnél van egy példány. A könyvtár átvette a fájlokat. A kötelespéldány hivatalosan be van jegyezve.</p>
<p>Mindegyik mondat külön tény, külön bizonyítékkal. Jelenleg írásos visszaigazolásom van az öt elektronikus fájl beérkezéséről. Ezt nem tekintem a hivatalos nyilvántartásba vétel bizonyítékának, és a nyomtatott példányoknak még követniük kell.</p>
<p>A gyakorlati tanács független kiadóknak egyszerű: kérdezzék meg a fogadó intézménytől, mi van nála ténylegesen, és őrizzék meg a válaszát, ne csak a saját elküldött levelüket.</p>
<p><em>Személyes tapasztalat könyvkiadások kezeléséből, nem jogi tanács. Az Orvelia-19R, Zelmorna, Dravimex és Plavirex megnevezések a valódi mű, intézmény és kiadások fiktív helyettesítői.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Il traguardo editoriale che nessuno fotografa',
            'image_alt' => 'Un libro chiuso rilegato in tela viola con nastrino segnalibro accanto a cinque tessere di vetro turchese e a una scatola di lino vuota.',
            'excerpt' => 'Il mio libro aveva già i codici ISBN assegnati, eppure la biblioteca centrale non disponeva ancora dei file. Dopo la conferma di consegna per cinque file elettronici, resta distinta la ricezione dalla registrazione formale del deposito legale.',
            'content' => <<<'HTML'
<p>Il mio libro aveva già codici ISBN assegnati, ma la biblioteca centrale di deposito Zelmorna non aveva ancora i file. Quando ho chiesto notizia dei depositi legali elettronici di Orvelia-19R, l’ufficio acquisizioni ha confermato la mattina dopo che le edizioni indicate non erano ancora arrivate.</p>
<p>Ho quindi inviato i file e i collegamenti per scaricarli: PDF, EPUB e AZW3 per la mia edizione Dravimex, più PDF ed EPUB per l’edizione partner Plavirex, cinque file elettronici in tutto. Il giorno seguente la biblioteca ne ha confermato la consegna e ha fornito l’indirizzo postale per le copie stampate.</p>
<p>Un piccolo passo, che però mostra con chiarezza quanto facilmente l’avanzamento editoriale venga compresso in un’unica parola: «fatto». Un ISBN identifica un’edizione. Un file esiste sul mio disco. Un distributore ne ha una copia. Una biblioteca ha ricevuto i file. Un deposito è formalmente registrato.</p>
<p>Ciascuna riga esprime un fatto diverso, sostenuto da prove diverse. Per ora ho una conferma scritta dell’arrivo dei cinque file elettronici. Non la considero prova di registrazione formale, e le copie stampate devono ancora seguire.</p>
<p>La regola pratica per gli editori indipendenti è lineare: chiedete all’ente ricevente che cosa abbia davvero in archivio e conservate la sua risposta, non soltanto il vostro messaggio inviato.</p>
<p><em>Esperienza personale nella gestione di edizioni librarie, non consulenza legale. Le sigle Orvelia-19R, Zelmorna, Dravimex e Plavirex sono sostituti fittizi dell’opera, dell’istituzione e delle edizioni reali.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'Видавнича віха, яку ніхто не фотографує',
            'image_alt' => 'Закрита фіолетова книжка в полотняній палітурці зі стрічкою поруч із п’ятьма бірюзовими скляними плитками та порожньою лляною коробкою.',
            'excerpt' => 'Книжка вже мала присвоєні коди ISBN, але центральна бібліотека досі не мала файлів. Після підтвердження передачі п’яти електронних файлів лишалася різниця між одержанням посилки та офіційною реєстрацією обов’язкового примірника.',
            'content' => <<<'HTML'
<p>Моя книжка вже мала присвоєні номери ISBN, проте центральна депозитна бібліотека Zelmorna досі не мала її файлів. Коли я поцікавився електронними обов’язковими примірниками видання Orvelia-19R, відділ комплектування наступного ранку підтвердив, що запитані видання ще не надійшли.</p>
<p>Тоді я надіслав файли й посилання для завантаження: PDF, EPUB і AZW3 для власного видання Dravimex, а також PDF і EPUB для партнерського видання Plavirex, загалом п’ять електронних файлів. Наступного дня бібліотека підтвердила доставку й надала поштову адресу для друкованих примірників.</p>
<p>Невеликий крок, який наочно показав, як легко у видавничій справі різні стани зливаються в одне слово «готово». Присвоєний ISBN позначає видання. Файл лежить на моєму диску. Копію має дистриб’ютор. Бібліотека отримала файли. Обов’язковий примірник офіційно взято на облік.</p>
<p>Кожен рядок описує окремий факт з окремим підтвердженням. Наразі я маю письмове підтвердження доставки п’яти електронних файлів. Я не вважаю його доказом формальної реєстрації обов’язкового примірника, а друковані примірники ще мають бути надіслані.</p>
<p>Практична порада для незалежних видавців проста: запитайте в установи, що приймає матеріали, що вона справді має в наявності, і збережіть її відповідь, а не лише власний надісланий лист.</p>
<p><em>Особистий досвід керування книжковими виданнями, а не юридична консультація. Назви Orvelia-19R, Zelmorna, Dravimex і Plavirex є вигаданими замінниками справжньої праці, установи та видань.</em></p>

HTML,
        ],
    ],
];

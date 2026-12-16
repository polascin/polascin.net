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
    'slug' => 'dva-prazdne-ramy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-16 15:29:02',
    'image' => 'images/articles/dva-prazdne-ramy.webp',
    'translations' => [
        'sk' => [
            'title' => 'Dva prázdne rámy',
            'image_alt' => 'V prvom z troch sklenených rámov svieti slnko nad horami. Ďalšie dva sú prázdne.',
            'excerpt' => 'Pri príprave odborného článku sa podarilo overiť jednu verziu ilustrácie. Čo by sa stalo, keby som celý postup spustil znova?',
            'content' => <<<'HTML'
<p>Najviac mi pomohla správa, že práca ostala nedokončená. Pri ukladaní ilustrácie sme prekročili limit požiadaviek na úložisko. Nazvem ho fiktívnym názvom Velmoriqel.</p>
<p>Dodatočná kontrola potvrdila obrázok pre jednu dvojicu sociálnych sietí. Samostatný súbor PNG ani obrázok pre druhú dvojicu sa overiť nepodarilo. Chýbal aj overený identifikátor ilustrácie.</p>
<p>Je rozdiel medzi vetami „Súbor sa neuložil“ a „Neviem, či sa súbor uložil“. Po prvej by som ho uložil. Po druhej by som ho najprv hľadal.</p>
<p>Nevedel som ani to, či sa celý postup bezpečne zastavil. Ak už niektorý príspevok vyšiel, pri opakovaní by mohol vyjsť druhý raz.</p>
<p>Od umelej inteligencie preto chcem osobitne vedieť, čo napísala, čo uložila, čo zverejnila a čo si na verejnej stránke aj otvorila. Zoznam odkazov, ktoré treba skontrolovať, si viem napísať aj sám.</p>
HTML,
        ],
        'en' => [
            'title' => 'Two empty frames',
            'image_alt' => 'The first of three glass frames shows the sun over mountains. The other two are empty.',
            'excerpt' => 'Only one version of an illustration for a medical article could be verified. What if I had run the whole job again?',
            'content' => <<<'HTML'
<p>The most useful message told me the job was incomplete. While saving an illustration we had hit the storage service’s request limit. I’ll give the service a fictional name, Velmoriqel.</p>
<p>A second check confirmed the image for one pair of social networks. It could verify neither the standalone PNG nor the image for the other pair. There was no verified image ID either.</p>
<p>There’s a difference between “The file wasn’t saved” and “I don’t know whether the file was saved.” In the first case I’d save it. In the second I’d look for it first.</p>
<p>I didn’t even know whether the whole process had stopped safely. If a post had already gone out, running it all again could publish it twice.</p>
<p>So I want an AI assistant to tell me separately what it wrote, what it saved, what it published and what it actually opened on the public site. I can make my own list of links that still need checking.</p>
HTML,
        ],
        'cs' => [
            'title' => 'Dva prázdné rámečky',
            'image_alt' => 'V prvním ze tří skleněných rámečků svítí slunce nad horami. Další dva jsou prázdné.',
            'excerpt' => 'Při přípravě odborného článku se podařilo ověřit jednu verzi ilustrace. Co kdybych nechal celý postup zopakovat?',
            'content' => <<<'HTML'
<p>Nejvíc mi pomohla zpráva, že práce zůstala nedokončená. Při ukládání ilustrace jsme překročili limit požadavků na úložiště. Dám mu smyšlený název Velmoriqel.</p>
<p>Dodatečná kontrola potvrdila obrázek pro jednu dvojici sociálních sítí. Samostatný soubor PNG ani obrázek pro druhou dvojici se ověřit nepodařilo. Chyběl i ověřený identifikátor ilustrace.</p>
<p>Je rozdíl mezi větami „Soubor se neuložil“ a „Nevím, zda se soubor uložil“. Po první bych ho uložil. Po druhé bych ho nejdřív hledal.</p>
<p>Nevěděl jsem ani to, zda se celý postup bezpečně zastavil. Pokud už některý příspěvek vyšel, mohl by při opakování vyjít podruhé.</p>
<p>Od umělé inteligence proto chci zvlášť vědět, co napsala, co uložila, co zveřejnila a co si také otevřela na veřejném webu. Seznam odkazů, které je třeba zkontrolovat, si umím napsat sám.</p>
HTML,
        ],
        'de' => [
            'title' => 'Zwei leere Rahmen',
            'image_alt' => 'Im ersten von drei Glasrahmen scheint die Sonne über den Bergen. Die anderen beiden sind leer.',
            'excerpt' => 'Für einen Fachartikel ließ sich nur eine Bildversion bestätigen. Was wäre passiert, wenn ich alles noch einmal gestartet hätte?',
            'content' => <<<'HTML'
<p>Am meisten half mir die Meldung, dass die Arbeit unvollständig war. Beim Speichern hatten wir zu viele Anfragen an den Speicherdienst geschickt. Ich gebe ihm den erfundenen Namen Velmoriqel.</p>
<p>Die Nachprüfung bestätigte das Bild für zwei soziale Netzwerke. Weder die separate PNG-Datei noch das Bild für die beiden anderen Netzwerke ließen sich bestätigen. Auch eine geprüfte Bildkennung fehlte.</p>
<p>„Die Datei wurde nicht gespeichert“ und „Ich weiß nicht, ob die Datei gespeichert wurde“ haben für mich unterschiedliche Folgen. Im ersten Fall würde ich sie speichern. Im zweiten würde ich sie erst einmal suchen.</p>
<p>Ich wusste nicht einmal, ob der gesamte Vorgang sicher angehalten worden war. Ein bereits veröffentlichter Beitrag könnte bei einem zweiten Durchlauf doppelt erscheinen.</p>
<p>Deshalb soll mir die KI einzeln sagen, was sie geschrieben, gespeichert, veröffentlicht und auf der öffentlichen Seite tatsächlich aufgerufen hat. Eine Liste der noch zu prüfenden Links kann ich selbst schreiben.</p>
HTML,
        ],
        'fr' => [
            'title' => 'Deux cadres vides',
            'image_alt' => 'Dans le premier des trois cadres en verre, le soleil brille sur les montagnes. Les deux autres sont vides.',
            'excerpt' => 'Pour un article médical, je n’ai pu vérifier qu’une version de l’illustration. Que se serait-il passé si j’avais tout relancé ?',
            'content' => <<<'HTML'
<p>Le message le plus utile m’annonçait que le travail restait inachevé. En enregistrant l’illustration, nous avions dépassé le nombre de requêtes autorisé par le service de stockage. Je lui donnerai le nom fictif de Velmoriqel.</p>
<p>Une seconde vérification a confirmé la présence de l’image destinée à deux réseaux sociaux. Impossible de confirmer celle du fichier PNG distinct ou de l’image prévue pour les deux autres réseaux. Il manquait aussi un identifiant vérifié de l’illustration.</p>
<p>Entre « Le fichier n’a pas été enregistré » et « J’ignore si le fichier a été enregistré », il y a une différence. Dans le premier cas, je l’enregistrerais. Dans le second, je commencerais par le chercher.</p>
<p>J’ignorais même si le processus s’était arrêté sans risque. En relançant le tout, je risquais de publier deux fois un message déjà paru.</p>
<p>Voilà pourquoi je demande à l’IA de préciser ce qu’elle a rédigé, enregistré, publié et effectivement consulté sur le site public. La liste des liens qui restent à vérifier, je peux la faire moi-même.</p>
HTML,
        ],
        'es' => [
            'title' => 'Dos marcos vacíos',
            'image_alt' => 'En el primero de tres marcos de cristal brilla el sol sobre las montañas. Los otros dos están vacíos.',
            'excerpt' => 'Solo se pudo verificar una versión de la ilustración de un artículo médico. ¿Qué habría pasado si hubiera repetido todo el proceso?',
            'content' => <<<'HTML'
<p>El mensaje más útil me avisó de que el trabajo seguía a medias. Al guardar la ilustración habíamos superado el límite de solicitudes del servicio de almacenamiento. Le daré el nombre ficticio de Velmoriqel.</p>
<p>Una segunda comprobación confirmó la imagen para dos redes sociales. No se pudo verificar ni el archivo PNG independiente ni la imagen para las otras dos redes. También faltaba un identificador verificado de la ilustración.</p>
<p>Hay una diferencia entre «El archivo no se guardó» y «No sé si se guardó el archivo». En el primer caso lo guardaría. En el segundo, empezaría por buscarlo.</p>
<p>Ni siquiera sabía si el proceso se había detenido de forma segura. Al repetirlo, una entrada ya publicada podría aparecer dos veces.</p>
<p>Por eso le pido a la IA que detalle qué escribió, qué guardó, qué publicó y qué llegó a abrir en la web pública. La lista de enlaces pendientes de revisión puedo hacerla yo mismo.</p>
HTML,
        ],
        'pl' => [
            'title' => 'Dwie puste ramki',
            'image_alt' => 'W pierwszej z trzech szklanych ramek nad górami świeci słońce. Pozostałe dwie są puste.',
            'excerpt' => 'Udało się potwierdzić istnienie jednej wersji ilustracji do artykułu medycznego. Co by się stało, gdybym uruchomił wszystko od początku?',
            'content' => <<<'HTML'
<p>Najbardziej przydała mi się wiadomość, że praca nie została ukończona. Przy zapisywaniu ilustracji przekroczyliśmy limit zapytań do usługi przechowywania plików. Nadam jej fikcyjną nazwę Velmoriqel.</p>
<p>Ponowna kontrola potwierdziła obecność obrazu dla dwóch serwisów społecznościowych. Nie udało się potwierdzić ani osobnego pliku PNG, ani obrazu dla pozostałych dwóch serwisów. Zabrakło też zweryfikowanego identyfikatora ilustracji.</p>
<p>Jest różnica między „Plik się nie zapisał” a „Nie wiem, czy plik się zapisał”. W pierwszym przypadku zapisałbym plik. W drugim najpierw bym go poszukał.</p>
<p>Nie wiedziałem nawet, czy cały proces bezpiecznie się zatrzymał. Po ponownym uruchomieniu opublikowany już wpis mógłby się pojawić po raz drugi.</p>
<p>Dlatego chcę wiedzieć od sztucznej inteligencji z osobna, co napisała, co zapisała, co opublikowała i co rzeczywiście otworzyła na publicznej stronie. Listę linków do sprawdzenia potrafię sporządzić sam.</p>
HTML,
        ],
        'hu' => [
            'title' => 'Két üres keret',
            'image_alt' => 'A három üvegkeret közül az elsőben a hegyek fölött ragyog a nap. A másik kettő üres.',
            'excerpt' => 'Egy orvosi cikk illusztrációjának csak egy változatát sikerült ellenőrizni. Mi történt volna, ha mindent újraindítok?',
            'content' => <<<'HTML'
<p>Az az üzenet segített a legtöbbet, amelyből megtudtam, hogy a munka félbemaradt. A kép mentésekor túlléptük a tárhelyszolgáltató által engedélyezett kérések számát. A szolgáltatásnak a kitalált Velmoriqel nevet adom.</p>
<p>Az újabb ellenőrzés megtalálta a két közösségi oldalra szánt képet. Sem a külön PNG-fájl, sem a másik két oldalra szánt kép meglétét nem sikerült igazolni. A kép ellenőrzött azonosítója is hiányzott.</p>
<p>Másként reagálok arra, hogy „Nem sikerült elmenteni a fájlt”, mint arra, hogy „Nem tudom, sikerült-e elmenteni a fájlt”. Az első esetben elmenteném. A másodikban előbb megkeresném.</p>
<p>Azt sem tudtam, hogy az egész folyamat biztonságosan leállt-e. Ha újraindítom, egy már közzétett bejegyzés kétszer is megjelenhet.</p>
<p>Ezért azt kérem a mesterséges intelligenciától, hogy külön mondja el, mit írt meg, mit mentett el, mit tett közzé, és mit nyitott meg ténylegesen a nyilvános oldalon. Az ellenőrizendő hivatkozásokat magam is össze tudom írni.</p>
HTML,
        ],
        'it' => [
            'title' => 'Due cornici vuote',
            'image_alt' => 'Nella prima di tre cornici di vetro il sole splende sulle montagne. Le altre due sono vuote.',
            'excerpt' => 'È stato possibile verificare una sola versione dell’illustrazione per un articolo medico. Che cosa sarebbe successo se avessi riavviato tutto?',
            'content' => <<<'HTML'
<p>Il messaggio più utile mi avvertiva che il lavoro era rimasto a metà. Salvando l’immagine avevamo superato il limite di richieste del servizio di archiviazione. Gli darò il nome di fantasia Velmoriqel.</p>
<p>Un secondo controllo ha confermato la presenza dell’immagine per due reti sociali. Non è stato possibile verificare né il file PNG separato né l’immagine per le altre due reti. Mancava anche un identificativo verificato dell’illustrazione.</p>
<p>C’è differenza tra «Il file non è stato salvato» e «Non so se il file sia stato salvato». Nel primo caso lo salverei. Nel secondo comincerei col cercarlo.</p>
<p>Non sapevo nemmeno se l’intero processo si fosse fermato in sicurezza. Riavviandolo, avrei rischiato di pubblicare due volte lo stesso post.</p>
<p>Perciò chiedo all’IA di specificare che cosa ha scritto, che cosa ha salvato, che cosa ha pubblicato e che cosa ha effettivamente aperto sul sito pubblico. L’elenco dei collegamenti ancora da verificare so prepararlo da solo.</p>
HTML,
        ],
        'uk' => [
            'title' => 'Дві порожні рамки',
            'image_alt' => 'У першій із трьох скляних рамок над горами сяє сонце. Дві інші порожні.',
            'excerpt' => 'Вдалося перевірити лише одну версію ілюстрації до медичної статті. Що було б, якби я запустив усе спочатку?',
            'content' => <<<'HTML'
<p>Найбільше мені допомогло повідомлення про те, що роботу не завершено. Під час збереження ілюстрації ми перевищили ліміт запитів до сховища. Дам йому вигадану назву Velmoriqel.</p>
<p>Повторна перевірка підтвердила наявність зображення для двох соціальних мереж. Не вдалося перевірити ні окремий файл PNG, ні зображення для двох інших мереж. Бракувало й перевіреного ідентифікатора ілюстрації.</p>
<p>Є різниця між «Файл не збережено» і «Я не знаю, чи збережено файл». У першому випадку я зберіг би його. У другому спершу пошукав би.</p>
<p>Я навіть не знав, чи безпечно зупинився весь процес. Після повторного запуску вже опублікований допис міг з’явитися вдруге.</p>
<p>Тому я прошу штучний інтелект окремо вказати, що він написав, що зберіг, що опублікував і що справді відкрив на загальнодоступній сторінці. Список посилань, які ще треба перевірити, я й сам можу скласти.</p>
HTML,
        ],
    ],
];

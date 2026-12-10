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
    'slug' => 'nasadzuj-commit-nie-notebook',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-10 12:08:02',
    'image' => 'images/articles/nasadzuj-commit-nie-notebook.webp',
    'translations' => [
        'sk' => [
            'title' => 'Nasadzuj commit, nie svoj notebook',
            'image_alt' => 'Otvorená fialová zložka s voľnými listami papiera a mosadzným perom vedľa priehľadnej sklenenej kocky s tyrkysovým mnohostenom.',
            'excerpt' => 'Nasadenie sa môže do posledného súboru zhodovať s tým, čo máte práve na disku, a predsa poslať na server nesprávnu vec. Úpravou skriptu pre projekt Solmera-34K som od seba oddelil pracovný adresár a balík z konkrétneho commitu.',
            'content' => <<<'HTML'
<p>V skripte nasadenia pre webový katalóg Solmera-34K som uložil jednu zmenu: prestať na server baliť živý pracovný adresár a nasadzovať výlučne snímku konkrétneho commitu v systéme Git.</p>
<p>Ten rozdiel vyznieva malicherne iba dovtedy, kým do hry nevstúpia konce riadkov v systéme Windows. Pri automatickom prepínaní koncov riadkov môžu mať súbory v pracovnom adresári iné bajty než tie isté súbory uložené v repozitári. Porovnávanie kontrolných súčtov potom hlási zmeny aj tam, kde ide len o spôsob zápisu na disku. A keď skript číta priamo pracovný adresár, do balíka sa ľahko dostanú aj rozpracované úpravy, ktoré nikto nechcel vydať.</p>
<p>Upravený skript preloží zadaný odkaz v Gite na konkrétny commit, príkazom <code>git archive</code> z neho vytvorí dočasnú snímku a až z nej počíta kontrolné súčty a balí súbory. Predvolene berie <code>HEAD</code>. Ak sú v pracovnom adresári neuložené zmeny, skript vypíše upozornenie, no do balíka na nasadenie ich nezahrnie.</p>
<p>Jedna hranica však zostáva: overovacie kontroly pred balením stále čítajú pracovný adresár. Zmena teda robí opakovateľným samotné balenie, nie celý proces vydania. Tento záznam opisuje zmenu uloženú v repozitári, nie potvrdené nasadenie na živý server.</p>
<p>Práve v tom rozlíšení je pointa. Keď poviete „nasadili sme commit X“, viete doložiť, že nahrané bajty prišli skutočne z commitu X, a nie z toho, čo vám náhodou zostalo ležať na počítači?</p>
<p><em>Osobná skúsenosť z vývoja softvéru, nie návod na klinickú prax. Označenie Solmera-34K je fiktívna náhrada názvu webového projektu.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'Deploy the commit, not your laptop',
            'image_alt' => 'An open violet folder holding loose sheets of paper and a brass pen beside a clear glass cube enclosing a teal polyhedron.',
            'excerpt' => 'A deployment can match what is sitting on your disk down to the last file and still ship the wrong thing. By updating the deployment script for the Solmera-34K project, I separated the working directory from the package built from a specific commit.',
            'content' => <<<'HTML'
<p>I committed a single change to the deployment script for the Solmera-34K web catalogue: stop packaging the live working tree for the server and deploy a snapshot of a specific Git commit instead.</p>
<p>The distinction sounds pedantic until Windows line endings enter the picture. With automatic line-ending conversion enabled, checked-out files in the working directory can hold different bytes from the committed versions in the repository. A checksum comparison can then report changes that are merely checkout differences on disk. Worse, when a script reads straight from the working directory, uncommitted edits can slip into the release package unnoticed.</p>
<p>The revised script resolves the requested Git reference to a commit, creates a temporary snapshot with <code>git archive</code> and computes checksums and packages files solely from that snapshot. Its default reference is <code>HEAD</code>. A dirty working tree triggers a warning, while uncommitted edits stay out of the deployment package.</p>
<p>One boundary still matters: pre-packaging validation checks continue to read the working tree. The change therefore makes packaging reproducible without proving the entire release pipeline reproducible. This note records a committed repository fix, not a confirmed live production deployment.</p>
<p>That boundary is the lesson. When you say “we deployed commit X”, can you show that the uploaded bytes came from commit X rather than whatever happened to be sitting on your machine?</p>
<p><em>A personal account from software development, not clinical guidance. The label Solmera-34K is a fictional substitute for the web project name.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Nasazuj commit, ne svůj notebook',
            'image_alt' => 'Otevřená fialová složka s volnými listy papíru a mosazným perem vedle průhledné skleněné krychle s tyrkysovým mnohostěnem.',
            'excerpt' => 'Nasazení se může do posledního souboru shodovat s tím, co máte právě na disku, a přesto poslat na server nesprávnou věc. Úpravou skriptu pro projekt Solmera-34K jsem oddělil pracovní adresář od balíčku z konkrétního commitu.',
            'content' => <<<'HTML'
<p>Ve skriptu nasazení pro webový katalog Solmera-34K jsem uložil jednu změnu: přestat na server balit živý pracovní adresář a nasazovat výhradně snímek konkrétního commitu v systému Git.</p>
<p>Tento rozdíl zní malicherně jen do chvíle, kdy do hry vstoupí konce řádků v systému Windows. Při automatickém převodu konců řádků mohou mít soubory v pracovním adresáři jiné bajty než tytéž soubory uložené v repozitáři. Porovnávání kontrolních součtů pak hlásí změny i tam, kde jde pouze o způsob zápisu na disku. A když skript čte přímo pracovní adresář, snadno se do balíčku dostanou i rozpracované úpravy, které nikdo nechtěl vydat.</p>
<p>Upravený skript převede zadaný odkaz v Gitu na konkrétní commit, příkazem <code>git archive</code> z něj vytvoří dočasný snímek a teprve z něj počítá kontrolní součty a balí soubory. Výchozím bodem je <code>HEAD</code>. Pokud jsou v pracovním adresáři neuložené změny, skript vypíše varování, ale do balíčku k nasazení je nezahrne.</p>
<p>Jedna hranice však zůstává: ověřovací kontroly před balením nadále čtou pracovní adresář. Změna tedy činí opakovatelným samotné balení, nikoli celý proces vydání. Tento záznam popisuje změnu uloženou v repozitáři, nikoli potvrzené nasazení na živý server.</p>
<p>Právě v tomto rozlišení je pointa. Když řeknete „nasadili jsme commit X“, umíte doložit, že nahrané bajty skutečně pocházejí z commitu X, a ne z toho, co vám náhodou zůstalo ležet na počítači?</p>
<p><em>Osobní zkušenost z vývoje softwaru, nikoli návod pro klinickou praxi. Označení Solmera-34K je smyšlená náhrada názvu webového projektu.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Deploye den Commit, nicht deinen Laptop',
            'image_alt' => 'Eine geöffnete violette Mappe mit losen Papierblättern und einem Messingstift neben einem klaren Glaswürfel mit einem türkisfarbenen Polyeder.',
            'excerpt' => 'Ein Deployment kann bis zur letzten Datei mit dem übereinstimmen, was auf der Festplatte liegt, und trotzdem das Falsche ausliefern. Im Skript für das Projekt Solmera-34K habe ich Arbeitsverzeichnis und Commit-Paket getrennt.',
            'content' => <<<'HTML'
<p>Im Deployment-Skript für den Webkatalog Solmera-34K habe ich eine Änderung festgeschrieben: künftig kein Paket mehr aus dem laufenden Arbeitsverzeichnis schnüren, sondern ausschließlich einen Schnappschuss eines bestimmten Git-Commits ausliefern.</p>
<p>Dieser Unterschied klingt spitzfindig, bis Zeilenenden unter Windows ins Spiel kommen. Bei automatischer Umwandlung der Zeilenenden können ausgecheckte Dateien im Arbeitsverzeichnis andere Bytes tragen als die im Repository gespeicherten Fassungen. Ein Prüfsummenvergleich meldet dann Änderungen, die bloß aus dem Checkout auf der Platte stammen. Liest das Skript zudem direkt das Arbeitsverzeichnis, rutschen ungesicherte Entwürfe leicht mit ins Paket.</p>
<p>Das überarbeitete Skript löst die angegebene Git-Referenz auf einen Commit auf, erzeugt mit <code>git archive</code> einen temporären Schnappschuss und berechnet Prüfsummen sowie Paketinhalt allein daraus. Standard ist <code>HEAD</code>. Bei ungesicherten Änderungen im Arbeitsverzeichnis erscheint eine Warnung, doch diese Entwürfe gelangen nicht ins Deployment-Paket.</p>
<p>Eine Grenze bleibt allerdings bestehen: Die Prüfungen vor dem Verpacken lesen weiterhin das Arbeitsverzeichnis. Die Änderung macht also das Verpacken reproduzierbar, noch nicht den gesamten Freigabeprozess. Dieser Eintrag beschreibt eine im Repository gespeicherte Korrektur, keinen bestätigten Live-Lauf auf dem Produktionsserver.</p>
<p>Genau darin liegt die Lehre. Wenn Sie sagen „wir haben Commit X ausgerollt“, können Sie belegen, dass die hochgeladenen Bytes wirklich aus Commit X stammen und nicht von dem, was zufällig auf dem Rechner lag?</p>
<p><em>Ein persönlicher Bericht aus der Softwareentwicklung, keine klinische Anleitung. Die Bezeichnung Solmera-34K ist ein fiktiver Ersatz für den Namen des Webprojekts.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'Déployez le commit, pas votre ordinateur',
            'image_alt' => 'Une chemise violette ouverte contenant des feuilles volantes et un stylo en laiton à côté d’un cube de verre renfermant un polyèdre turquoise.',
            'excerpt' => 'Un déploiement peut correspondre au dernier fichier près à votre disque et pourtant envoyer le mauvais contenu. En modifiant le script du projet Solmera-34K, j’ai séparé le répertoire de travail du paquet issu d’un commit précis.',
            'content' => <<<'HTML'
<p>J’ai enregistré une modification dans le script de déploiement du catalogue web Solmera-34K : ne plus empaqueter le répertoire de travail en direct, mais déployer uniquement l’instantané d’un commit Git précis.</p>
<p>La nuance paraît tatillonne tant que les fins de ligne sous Windows n’entrent pas en jeu. Avec la conversion automatique activée, des fichiers extraits dans le répertoire de travail peuvent contenir d’autres octets que ceux enregistrés dans le dépôt. Une comparaison d’empreintes signale alors des écarts qui ne viennent que de l’extraction locale. Et si le script lit directement ce dossier, des brouillons non validés peuvent s’inviter dans le paquet.</p>
<p>Le script révisé résout la référence Git demandée vers un commit, crée un instantané temporaire via <code>git archive</code>, puis calcule les sommes de contrôle et compose l’archive à partir de cet instantané. La référence par défaut est <code>HEAD</code>. Un arbre de travail modifié déclenche un avertissement, sans inclure ces retouches dans l’envoi.</p>
<p>Une limite demeure toutefois : les contrôles préalables lisent encore le répertoire de travail. Le changement rend donc l’empaquetage reproductible, pas encore l’ensemble du processus de mise en ligne. Cette note décrit une correction consignée dans le dépôt, non un déploiement confirmé en production.</p>
<p>C’est là toute la leçon. Lorsque vous dites « nous avons déployé le commit X », pouvez-vous montrer que les octets envoyés proviennent bien du commit X plutôt que de ce qui traînait sur la machine ?</p>
<p><em>Récit personnel issu du développement logiciel, et non guide clinique. La désignation Solmera-34K est un substitut fictif du nom du projet web.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'Despliega el commit, no tu portátil',
            'image_alt' => 'Una carpeta violeta abierta con hojas sueltas y un bolígrafo de latón junto a un cubo de cristal transparente con un poliedro turquesa.',
            'excerpt' => 'Un despliegue puede coincidir hasta el último archivo con lo que hay en tu disco y aun así subir lo incorrecto. Al ajustar el script del proyecto Solmera-34K, separé el directorio de trabajo del paquete generado desde un commit concreto.',
            'content' => <<<'HTML'
<p>Guardé un cambio en el script de despliegue del catálogo web Solmera-34K: dejar de empaquetar el árbol de trabajo vivo y desplegar únicamente la instantánea de un commit específico de Git.</p>
<p>La distinción suena quisquillosa hasta que entran en juego los saltos de línea en Windows. Con la conversión automática activada, los archivos descargados en el directorio de trabajo pueden tener bytes distintos de los guardados en el repositorio. Una comparación de sumas de comprobación detecta entonces cambios que solo proceden de la copia local. Además, si el script lee directo del directorio de trabajo, pueden colarse borradores sin confirmar.</p>
<p>El script revisado resuelve la referencia de Git indicada a un commit, crea una instantánea temporal con <code>git archive</code> y calcula las sumas y el paquete solo desde ella. Por defecto toma <code>HEAD</code>. Si el árbol de trabajo tiene cambios sin guardar, emite un aviso y los deja fuera del paquete.</p>
<p>Una frontera sigue abierta: las validaciones previas aún leen el directorio de trabajo. El cambio hace reproducible el empaquetado, no todavía todo el proceso de publicación. Esta nota recoge una mejora guardada en el repositorio, no un despliegue confirmado en producción.</p>
<p>Ahí está la enseñanza. Cuando dices «desplegamos el commit X», ¿puedes demostrar que los bytes subidos salieron de X y no de lo que quedaba por casualidad en el ordenador?</p>
<p><em>Relato personal de desarrollo de software, no orientación clínica. La denominación Solmera-34K es un sustituto ficticio del nombre del proyecto web.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Wdrażaj commit, nie swój laptop',
            'image_alt' => 'Otwarta fioletowa teczka z luźnymi kartkami papieru i mosiężnym piórem obok przezroczystego szklanego sześcianu z turkusowym wielościanem.',
            'excerpt' => 'Wdrożenie może co do pliku zgadzać się z tym, co leży na dysku, a mimo to wysłać na serwer niewłaściwą wersję. Zmieniając skrypt dla projektu Solmera-34K, oddzieliłem katalog roboczy od paczki z konkretnego commita.',
            'content' => <<<'HTML'
<p>W skrypcie wdrożeniowym dla katalogu internetowego Solmera-34K zapisałem jedną zmianę: przestać pakować żywy katalog roboczy i wysyłać wyłącznie migawkę konkretnego commita w systemie Git.</p>
<p>Ta różnica brzmi drobiazgowo tylko do chwili, gdy pojawiają się końce wierszy w systemie Windows. Przy automatycznej konwersji końców linii pliki w katalogu roboczym mogą mieć inne bajty niż te same pliki zapisane w repozytorium. Porównanie sum kontrolnych zgłasza wtedy zmiany wynikające wyłącznie ze sposobu zapisu na dysku. A gdy skrypt czyta wprost katalog roboczy, do paczki łatwo trafiają też niezatwierdzone poprawki.</p>
<p>Poprawiony skrypt rozwiązuje wskazaną referencję w Gicie na konkretny commit, tworzy z niego tymczasową migawkę poleceniem <code>git archive</code> i dopiero z niej liczy sumy kontrolne oraz buduje paczkę. Domyślnie wybiera <code>HEAD</code>. Niezapisane zmiany w drzewie roboczym wywołują ostrzeżenie, ale nie wchodzą do paczki wdrożeniowej.</p>
<p>Jedna granica nadal obowiązuje: kontrole poprawności przed pakowaniem wciąż czytają katalog roboczy. Zmiana czyni więc powtarzalnym samo pakowanie, a nie jeszcze cały proces wydania. Ten wpis opisuje zmianę zapisaną w repozytorium, a nie potwierdzone wdrożenie produkcyjne.</p>
<p>Właśnie w tym rozróżnieniu kryje się sedno. Gdy mówisz „wdrożyliśmy commit X”, czy potrafisz wykazać, że przesłane bajty pochodziły naprawdę z X, a nie z tego, co akurat leżało na komputerze?</p>
<p><em>Osobiste doświadczenie z tworzenia oprogramowania, a nie wskazówka kliniczna. Oznaczenie Solmera-34K jest fikcyjnym zamiennikiem nazwy projektu internetowego.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'A commitot telepítsd, ne a laptopodat',
            'image_alt' => 'Nyitott lila mappa laza papírlapokkal és sárgaréz tollal egy átlátszó üvegkocka mellett, amelyben türkiz poliéder látható.',
            'excerpt' => 'A telepítés fájlra pontosan egyezhet azzal, ami épp a lemezen van, mégis rossz dolgot küldhet a szerverre. A Solmera-34K projekt szkriptjének módosításával elválasztottam a munkakönyvtárat a konkrét commitból készült csomagtól.',
            'content' => <<<'HTML'
<p>A Solmera-34K webes katalógus telepítő szkriptjében egyetlen változtatást rögzítettem: ne az élő munkakönyvtárat csomagolja a szerverre, hanem kizárólag egy meghatározott Git-commit pillanatfelvételét telepítse.</p>
<p>Ez a különbség csak addig tűnik szőrszálhasogatásnak, amíg képbe nem kerülnek a Windows sorvégei. Automatikus sorvég-átalakításnál a munkakönyvtár fájljai más bájtokat tartalmazhatnak, mint a tárolóba elmentett változatok. Az ellenőrző összegek összehasonlítása ilyenkor akkor is változást jelez, ha csak a lemezre írt alak tér el. Ráadásul ha a szkript közvetlenül a munkakönyvtárból olvas, könnyen bekerülhetnek nem véglegesített módosítások is.</p>
<p>Az átalakított szkript feloldja a megadott Git-hivatkozást egy commitra, a <code>git archive</code> paranccsal ideiglenes pillanatfelvételt készít belőle, és kizárólag ebből számítja az ellenőrző összegeket és állítja össze a csomagot. Alapértelmezésben a <code>HEAD</code>-et használja. A nem mentett módosításokra figyelmeztetést ad, de nem teszi őket a csomagba.</p>
<p>Egy határ azonban megmarad: a csomagolás előtti ellenőrzések továbbra is a munkakönyvtárat olvassák. A módosítás így magát a csomagolást teszi megismételhetővé, még nem a teljes kiadási folyamatot. Ez a feljegyzés a tárolóba elmentett javítást írja le, nem megerősített éles telepítést.</p>
<p>Éppen ebben a különbségtételben rejlik a tanulság. Amikor azt mondod, „telepítettük az X commitot”, tudod-e igazolni, hogy a feltöltött bájtok valóban az X commitból származnak, és nem abból, ami véletlenül a gépen maradt?</p>
<p><em>Személyes szoftverfejlesztési tapasztalat, nem klinikai útmutatás. A Solmera-34K megnevezés a webprojekt nevének fiktív helyettesítője.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Distribuisci il commit, non il tuo portatile',
            'image_alt' => 'Una cartella viola aperta con fogli sciolti e una penna d’ottone accanto a un cubo di vetro trasparente con un poliedro turchese.',
            'excerpt' => 'Un rilascio può coincidere fino all’ultimo file con ciò che hai sul disco e mandare comunque sul server la cosa sbagliata. Aggiornando lo script per il progetto Solmera-34K ho separato la directory di lavoro dal pacchetto tratto da un commit preciso.',
            'content' => <<<'HTML'
<p>Nello script di distribuzione per il catalogo web Solmera-34K ho salvato una modifica precisa: smettere di impacchettare la cartella di lavoro dal vivo e inviare al server soltanto l’istantanea di un commit Git determinato.</p>
<p>La differenza sembra pignoleria finché non entrano in gioco i fine riga su Windows. Con la conversione automatica attiva, i file estratti nella directory di lavoro possono avere byte diversi rispetto alle versioni registrate nel repository. Un confronto dei checksum segnala allora differenze dovute soltanto al salvataggio su disco. E se lo script legge direttamente la cartella di lavoro, modifiche non confermate possono finire nel pacchetto.</p>
<p>Lo script rivisto risolve il riferimento Git indicato verso un commit, crea un’istantanea temporanea con <code>git archive</code> e calcola impronte e pacchetto soltanto da quella copia. Il riferimento predefinito è <code>HEAD</code>. Se la cartella di lavoro contiene modifiche non salvate, compare un avviso ma quei file restano fuori dal pacchetto.</p>
<p>Resta però un confine chiaro: i controlli preliminari leggono ancora la directory di lavoro. La modifica rende quindi riproducibile la fase di impacchettamento, non ancora l’intero processo di rilascio. Questa nota descrive un intervento salvato nel repository, non una messa in produzione confermata.</p>
<p>Sta proprio lì la lezione. Quando dici «abbiamo distribuito il commit X», puoi dimostrare che i byte caricati arrivavano da X e non da quel che era rimasto sul computer?</p>
<p><em>Esperienza personale nello sviluppo software, non indicazione clinica. La sigla Solmera-34K è un sostituto fittizio del nome del progetto web.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'Розгортай коміт, а не свій ноутбук',
            'image_alt' => 'Відкрита фіолетова тека з вільними аркушами паперу та латунною ручкою поруч із прозорим скляним кубом, у якому замкнений бірюзовий багатогранник.',
            'excerpt' => 'Розгортання може до останнього файлу збігатися з тим, що лежить на диску, і все одно відправити на сервер не те. Змінивши скрипт для проєкту Solmera-34K, я відокремив робочий каталог від пакунка з конкретного коміту.',
            'content' => <<<'HTML'
<p>У скрипті розгортання для вебкаталогу Solmera-34K я зафіксував одну зміну: припинити пакувати живий робочий каталог і розгортати виключно знімок конкретного коміту в системі Git.</p>
<p>Ця різниця здається прискіпливою лише доти, доки в гру не вступають кінці рядків у Windows. За автоматичного перетворення кінців рядків файли в робочому каталозі можуть містити інші байти, ніж ті самі файли, збережені в репозиторії. Порівняння контрольних сум тоді повідомляє про зміни там, де йдеться лише про запис на диску. А коли скрипт читає прямо з робочої теки, до пакунка легко потрапляють і незафіксовані правки.</p>
<p>Оновлений скрипт зводить задане посилання Git до конкретного коміту, створює з нього тимчасовий знімок командою <code>git archive</code> і лише з цього знімка обчислює контрольні суми та збирає пакунок. Типово береться <code>HEAD</code>. Незбережені зміни в робочому дереві викликають попередження, але до пакунка не потрапляють.</p>
<p>Проте одна межа залишається: попередні перевірки досі читають робочий каталог. Тож зміна робить відтворюваним саме пакування, а не ще весь процес випуску. Цей запис описує виправлення, збережене в репозиторії, а не підтверджене бойове розгортання.</p>
<p>Саме в цьому розмежуванні й полягає урок. Коли ви кажете «ми розгорнули коміт X», чи можете показати, що завантажені байти прийшли саме з X, а не з того, що випадково лишилося на комп’ютері?</p>
<p><em>Особистий досвід із розробки програмного забезпечення, не клінічна порада. Назва Solmera-34K є вигаданим замінником назви вебпроєкту.</em></p>

HTML,
        ],
    ],
];

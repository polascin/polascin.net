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
 * Osobná skúsenosť s bezpečnostným oznámením služby, ktorú autor už nepoužíval.
 * Názov služby je fiktívny (overené 23. 12. 2026: web, domény, register právnických osôb).
 * Zistenia o účte sú tvrdenia poskytovateľa, nie nezávislý audit.
 */
return [
    'slug' => 'povolenie-ktore-prezilo-pokus',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-23 13:20:00',
    'image' => 'images/articles/povolenie-ktore-prezilo-pokus.webp',
    'translations' => [
        'sk' => [
            'title' => 'Povolenie, ktoré prežilo pokus',
            'image_alt' => 'Kľúč zabudnutý v zámke fialových dverí svieti tyrkysovým svetlom v tmavej opustenej dielni, vedľa stojí pracovný stôl prikrytý plachtou.',
            'excerpt' => 'Integráciu som prestal používať. To ešte nebol dôkaz, že jej povolenie vypršalo. Bezpečnostné oznámenie mi pripomenulo rozdiel medzi posledným použitím, uloženými prihlasovacími údajmi a platným prístupom.',
            'content' => <<<'HTML'
<p>Od služby, ktorú som už mesiace nepoužíval, mi prišlo bezpečnostné oznámenie. Kedysi som si cez ňu skúšal prepojiť umelú inteligenciu s ďalšími nástrojmi. Nazvem ju fiktívnym menom Morvaleq. Únik sa týkal staršej časti jej platformy a medzi odhalenými údajmi bola aj moja e-mailová adresa.</p>
<p>Všeobecné oznámenie hovorí, čo sa stalo firme. Nehovorí, čo sa stalo mne. Preto som sa spýtal na svoj účet. Čo naozaj uniklo? K čomu sa dalo iba dostať? Boli tam uložené prihlasovacie údaje k pripojeným službám? Kedy som bol naposledy aktívny? Zrušila firma zvyšné relácie?</p>
<p>Odpoveď tieto otázky nezliala do jednej. E-mailová adresa unikla. Meno a interné identifikátory boli prístupné, no že ich niekto aj skopíroval, firma nepotvrdila. Kľúče API tretích strán ani tokeny pripojených služieb na mojom účte podľa nej uložené neboli.</p>
<p>Najviac mi v pamäti ostal iný údaj. Moja posledná zaznamenaná aktivita bola asi o tri mesiace staršia než oznámenie. Povolenie však ešte mohlo platiť.</p>
<p>Firma potvrdila aj to, že odhlásila všetkých používateľov a zneplatnila obnovovacie tokeny. Už vydané prístupové tokeny mali vlastný čas platnosti. To všetko sú zistenia poskytovateľa, nie výsledok nezávislého forenzného auditu.</p>
<h2>Kľúč, ktorý si remeselník nechal</h2>
<p>Predstavte si, že ste remeselníkovi požičali kľúč od domu. Kedy bol u vás naposledy, je jedna otázka. Či ste mu nechali aj kľúče od iných dverí, druhá. Či jeho kľúč ešte odomyká, tretia. Na prvé dve môžete dostať upokojujúcu odpoveď, a dvere sa aj tak otvoria.</p>
<p>Pri integráciách s umelou inteligenciou je to rovnaké. Posledné použitie, uložené prihlasovacie údaje a platné povolenie sú tri rôzne veci. Ľahko sa zamenia, lebo začiatok pokusu si človek všimne: niečo pripojí a odsúhlasí. Koniec sa neohlási. Záujem vyprchá sám, povolenie nemusí.</p>
<p>Do zoznamu integrácií preto nepatrí iba to, čo som pripojil a načo. Patrí tam aj to, ako sa prístup končí: kde ho odvolám, čo sa stane s už vydanými tokenmi a kto mi to potvrdí.</p>
<p>Pokus sa skončil, keď ma prestal zaujímať. Povolenie sa končí, až keď vyprší alebo ho niekto odvolá.</p>
<p><em>Osobná skúsenosť, nie bezpečnostný posudok. Názov Morvaleq je fiktívny a podrobnosti, podľa ktorých by sa dala služba spoznať, sú zovšeobecnené alebo vynechané.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'The permission that outlived the experiment',
            'image_alt' => 'A key forgotten in the lock of a violet door glows teal in a dark, abandoned workshop, next to a workbench covered with a dust sheet.',
            'excerpt' => 'I had stopped using an integration. That did not prove its authorisation had expired. A security notice reminded me of the difference between last use, stored credentials and live access.',
            'content' => <<<'HTML'
<p>A security notice arrived from a service I had not used for months. I had once tried it out to connect artificial intelligence with other tools. I will call it by a fictional name, Morvaleq. The breach concerned an older part of its platform, and my email address was among the exposed data.</p>
<p>A general announcement says what happened to the company. It does not say what happened to me. So I asked about my own account. What was actually exposed? What was merely accessible? Were credentials for connected services stored there? When was I last active? Had the company ended the remaining sessions?</p>
<p>The reply did not blur these questions into one. My email address was exposed. My name and internal identifiers were accessible, but the company did not confirm that anyone had copied them. According to the company, my account held no third-party API keys and no tokens for connected services.</p>
<p>Another detail stayed with me the most. My last recorded activity was about three months older than the notice. Yet the authorisation might still have been valid.</p>
<p>The company also confirmed that it had signed out all users and invalidated refresh tokens. Access tokens already issued had an expiry time of their own. All of these are the provider’s findings, not the result of an independent forensic audit.</p>
<h2>The key the tradesman kept</h2>
<p>Imagine you lent a tradesman the key to your house. When he was last there is one question. Whether you also left him the keys to other doors is a second. Whether his key still opens the lock is a third. The first two answers may be reassuring, and the door will open all the same.</p>
<p>AI integrations work the same way. Last use, stored credentials and active authorisation are three different things. They are easy to confuse because we notice the start of an experiment: we connect something and approve it. The end does not announce itself. Interest fades on its own; a permission may not.</p>
<p>That is why an inventory of integrations should hold more than what I connected and what for. It should also say how access ends: where I revoke it, what happens to tokens already issued, and who will confirm it.</p>
<p>The experiment ended when I lost interest in it. The permission ends only when it expires or someone revokes it.</p>
<p><em>A personal experience, not a security assessment. The name Morvaleq is fictional, and details that could identify the service have been generalised or left out.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Oprávnění, které přežilo pokus',
            'image_alt' => 'Klíč zapomenutý v zámku fialových dveří svítí tyrkysovým světlem v tmavé opuštěné dílně, vedle stojí pracovní stůl přikrytý plachtou.',
            'excerpt' => 'Integraci jsem přestal používat. To ještě nebyl důkaz, že její oprávnění vypršelo. Bezpečnostní oznámení mi připomnělo rozdíl mezi posledním použitím, uloženými přihlašovacími údaji a platným přístupem.',
            'content' => <<<'HTML'
<p>Od služby, kterou jsem už měsíce nepoužíval, mi přišlo bezpečnostní oznámení. Kdysi jsem si přes ni zkoušel propojit umělou inteligenci s dalšími nástroji. Budu jí říkat fiktivním jménem Morvaleq. Únik se týkal starší části její platformy a mezi odhalenými údaji byla i moje e-mailová adresa.</p>
<p>Obecné oznámení říká, co se stalo firmě. Neříká, co se stalo mně. Proto jsem se zeptal na svůj účet. Co skutečně uniklo? K čemu se dalo jen dostat? Byly tam uložené přihlašovací údaje k připojeným službám? Kdy jsem byl naposledy aktivní? Zrušila firma zbývající relace?</p>
<p>Odpověď tyto otázky neslila do jedné. E-mailová adresa unikla. Jméno a interní identifikátory byly přístupné, ale že je někdo také zkopíroval, firma nepotvrdila. Klíče API třetích stran ani tokeny připojených služeb na mém účtu podle ní uložené nebyly.</p>
<p>Nejvíc mi v paměti utkvěl jiný údaj. Moje poslední zaznamenaná aktivita byla asi o tři měsíce starší než oznámení. Oprávnění však ještě mohlo platit.</p>
<p>Firma potvrdila i to, že odhlásila všechny uživatele a zneplatnila obnovovací tokeny. Už vydané přístupové tokeny měly vlastní dobu platnosti. To všechno jsou zjištění poskytovatele, ne výsledek nezávislého forenzního auditu.</p>
<h2>Klíč, který si řemeslník nechal</h2>
<p>Představte si, že jste řemeslníkovi půjčili klíč od domu. Kdy u vás byl naposledy, je jedna otázka. Jestli jste mu nechali i klíče od jiných dveří, druhá. Jestli jeho klíč ještě odemyká, třetí. Na první dvě můžete dostat uklidňující odpověď, a dveře se stejně otevřou.</p>
<p>U integrací s umělou inteligencí je to stejné. Poslední použití, uložené přihlašovací údaje a platné oprávnění jsou tři různé věci. Snadno se zamění, protože začátku pokusu si člověk všimne: něco připojí a odsouhlasí. Konec se neohlásí. Zájem vyprchá sám, oprávnění nemusí.</p>
<p>Do seznamu integrací proto nepatří jen to, co jsem připojil a k čemu. Patří tam i to, jak přístup končí: kde ho odvolám, co se stane s už vydanými tokeny a kdo mi to potvrdí.</p>
<p>Pokus skončil, když mě přestal zajímat. Oprávnění končí, až když vyprší nebo ho někdo odvolá.</p>
<p><em>Osobní zkušenost, ne bezpečnostní posudek. Název Morvaleq je fiktivní a podrobnosti, podle nichž by se dala služba poznat, jsou zobecněné nebo vynechané.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Die Berechtigung, die das Experiment überlebte',
            'image_alt' => 'Ein im Schloss einer violetten Tür vergessener Schlüssel leuchtet türkis in einer dunklen, verlassenen Werkstatt, daneben steht eine mit einem Tuch abgedeckte Werkbank.',
            'excerpt' => 'Ich hatte aufgehört, eine Integration zu nutzen. Das bewies nicht, dass ihre Berechtigung abgelaufen war. Eine Sicherheitsmitteilung erinnerte mich an den Unterschied zwischen letzter Nutzung, gespeicherten Zugangsdaten und gültigem Zugriff.',
            'content' => <<<'HTML'
<p>Von einem Dienst, den ich seit Monaten nicht mehr nutzte, kam eine Sicherheitsmitteilung. Ich hatte damit einmal ausprobiert, künstliche Intelligenz mit anderen Werkzeugen zu verbinden. Ich gebe ihm den fiktiven Namen Morvaleq. Das Datenleck betraf einen älteren Teil der Plattform, und zu den offengelegten Daten gehörte auch meine E-Mail-Adresse.</p>
<p>Eine allgemeine Mitteilung sagt, was dem Unternehmen passiert ist. Sie sagt nicht, was mir passiert ist. Deshalb fragte ich nach meinem eigenen Konto. Was wurde tatsächlich offengelegt? Was war lediglich zugänglich? Waren dort Zugangsdaten für verbundene Dienste gespeichert? Wann war ich zuletzt aktiv? Hatte das Unternehmen die übrigen Sitzungen beendet?</p>
<p>Die Antwort warf diese Fragen nicht in einen Topf. Die E-Mail-Adresse wurde offengelegt. Name und interne Kennungen waren zugänglich; dass sie jemand auch kopiert hat, bestätigte das Unternehmen jedoch nicht. API-Schlüssel von Drittanbietern oder Tokens verbundener Dienste waren in meinem Konto nach seinen Angaben nicht gespeichert.</p>
<p>Am stärksten blieb mir eine andere Angabe im Gedächtnis. Meine letzte aufgezeichnete Aktivität lag etwa drei Monate vor der Mitteilung. Die Berechtigung konnte trotzdem noch gültig sein.</p>
<p>Das Unternehmen bestätigte außerdem, dass es alle Nutzer abgemeldet und die Refresh-Tokens ungültig gemacht hatte. Bereits ausgestellte Zugriffstokens hatten eine eigene Gültigkeitsdauer. All das sind Feststellungen des Anbieters, nicht das Ergebnis einer unabhängigen forensischen Prüfung.</p>
<h2>Der Schlüssel, den der Handwerker behielt</h2>
<p>Stellen Sie sich vor, Sie haben einem Handwerker den Hausschlüssel geliehen. Wann er zuletzt bei Ihnen war, ist die eine Frage. Ob Sie ihm auch die Schlüssel zu anderen Türen überlassen haben, die zweite. Ob sein Schlüssel noch schließt, die dritte. Auf die ersten beiden bekommen Sie vielleicht eine beruhigende Antwort, und die Tür geht trotzdem auf.</p>
<p>Bei KI-Integrationen ist es genauso. Letzte Nutzung, gespeicherte Zugangsdaten und gültige Berechtigung sind drei verschiedene Dinge. Man verwechselt sie leicht, weil man den Anfang eines Experiments bemerkt: Man verbindet etwas und stimmt zu. Das Ende meldet sich nicht. Das Interesse verfliegt von selbst, die Berechtigung nicht unbedingt.</p>
<p>In ein Verzeichnis der Integrationen gehört deshalb nicht nur, was ich verbunden habe und wozu. Es gehört auch hinein, wie der Zugriff endet: wo ich ihn widerrufe, was mit bereits ausgestellten Tokens geschieht und wer mir das bestätigt.</p>
<p>Das Experiment endete, als es mich nicht mehr interessierte. Die Berechtigung endet erst, wenn sie abläuft oder jemand sie widerruft.</p>
<p><em>Eine persönliche Erfahrung, kein Sicherheitsgutachten. Der Name Morvaleq ist fiktiv, und Einzelheiten, an denen der Dienst zu erkennen wäre, sind verallgemeinert oder weggelassen.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'L’autorisation qui a survécu à l’essai',
            'image_alt' => 'Une clé oubliée dans la serrure d’une porte violette brille d’une lumière turquoise dans un atelier sombre et abandonné, près d’un établi recouvert d’un drap.',
            'excerpt' => 'J’avais cessé d’utiliser une intégration. Cela ne prouvait pas que son autorisation avait expiré. Un avis de sécurité m’a rappelé la différence entre dernière utilisation, identifiants enregistrés et accès encore valide.',
            'content' => <<<'HTML'
<p>Un service que je n’utilisais plus depuis des mois m’a envoyé un avis de sécurité. Je l’avais essayé autrefois pour relier l’intelligence artificielle à d’autres outils. Je l’appellerai d’un nom fictif, Morvaleq. La fuite concernait une partie ancienne de sa plateforme, et mon adresse e-mail figurait parmi les données exposées.</p>
<p>Une annonce générale dit ce qui est arrivé à l’entreprise. Elle ne dit pas ce qui m’est arrivé à moi. J’ai donc posé des questions sur mon propre compte. Qu’est-ce qui a réellement été exposé ? Qu’est-ce qui était seulement accessible ? Des identifiants de services connectés y étaient-ils enregistrés ? De quand datait ma dernière activité ? L’entreprise avait-elle fermé les sessions restantes ?</p>
<p>La réponse n’a pas fondu ces questions en une seule. Mon adresse e-mail a été exposée. Mon nom et des identifiants internes étaient accessibles, mais l’entreprise n’a pas confirmé que quelqu’un les ait copiés. Selon elle, mon compte ne contenait ni clés d’API de tiers ni jetons de services connectés.</p>
<p>C’est surtout un autre détail qui m’est resté en mémoire. Ma dernière activité enregistrée remontait à environ trois mois avant l’avis. L’autorisation pouvait pourtant être encore valide.</p>
<p>L’entreprise a également confirmé avoir déconnecté tous les utilisateurs et invalidé les jetons d’actualisation. Les jetons d’accès déjà émis avaient leur propre durée de validité. Ce sont là les constatations du fournisseur, non le résultat d’un audit forensique indépendant.</p>
<h2>La clé que l’artisan a gardée</h2>
<p>Imaginez que vous ayez prêté la clé de votre maison à un artisan. Quand est-il venu pour la dernière fois ? C’est une première question. Lui avez-vous aussi laissé les clés d’autres portes ? C’en est une deuxième. Sa clé ouvre-t-elle encore ? C’est la troisième. Les deux premières réponses peuvent être rassurantes, et la porte s’ouvrira quand même.</p>
<p>Il en va de même pour les intégrations d’intelligence artificielle. La dernière utilisation, les identifiants enregistrés et l’autorisation active sont trois choses différentes. On les confond facilement, car on remarque le début d’un essai : on connecte quelque chose et on donne son accord. La fin, elle, ne s’annonce pas. L’intérêt se dissipe tout seul, l’autorisation pas forcément.</p>
<p>Un inventaire des intégrations ne doit donc pas seulement indiquer ce que j’ai connecté et pourquoi. Il doit aussi préciser comment l’accès prend fin : où je le révoque, ce que deviennent les jetons déjà émis et qui me le confirmera.</p>
<p>L’essai s’est terminé quand il a cessé de m’intéresser. L’autorisation ne prend fin que lorsqu’elle expire ou que quelqu’un la révoque.</p>
<p><em>Une expérience personnelle, non une expertise de sécurité. Le nom Morvaleq est fictif, et les détails qui permettraient de reconnaître le service ont été généralisés ou omis.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'El permiso que sobrevivió al experimento',
            'image_alt' => 'Una llave olvidada en la cerradura de una puerta violeta brilla con luz turquesa en un taller oscuro y abandonado, junto a un banco de trabajo cubierto con una sábana.',
            'excerpt' => 'Había dejado de usar una integración. Eso no demostraba que su autorización hubiera caducado. Un aviso de seguridad me recordó la diferencia entre último uso, credenciales guardadas y acceso vigente.',
            'content' => <<<'HTML'
<p>Me llegó un aviso de seguridad de un servicio que llevaba meses sin usar. En su día lo había probado para conectar la inteligencia artificial con otras herramientas. Lo llamaré con un nombre ficticio, Morvaleq. La filtración afectaba a una parte antigua de su plataforma, y entre los datos expuestos estaba mi dirección de correo electrónico.</p>
<p>Un comunicado general dice qué le ha pasado a la empresa. No dice qué me ha pasado a mí. Por eso pregunté por mi propia cuenta. ¿Qué quedó realmente expuesto? ¿Qué era solo accesible? ¿Había allí credenciales guardadas de servicios conectados? ¿Cuándo tuve actividad por última vez? ¿Había cerrado la empresa las sesiones restantes?</p>
<p>La respuesta no fundió esas preguntas en una sola. Mi dirección de correo quedó expuesta. Mi nombre y algunos identificadores internos eran accesibles, pero la empresa no confirmó que alguien los hubiera copiado. Según ella, en mi cuenta no había claves de API de terceros ni tokens de servicios conectados.</p>
<p>Lo que más se me quedó grabado fue otro dato. Mi última actividad registrada era unos tres meses anterior al aviso. Aun así, la autorización podía seguir siendo válida.</p>
<p>La empresa confirmó también que había cerrado la sesión de todos los usuarios e invalidado los tokens de actualización. Los tokens de acceso ya emitidos tenían su propio plazo de validez. Todo esto son hallazgos del proveedor, no el resultado de una auditoría forense independiente.</p>
<h2>La llave que se quedó el operario</h2>
<p>Imagine que le prestó a un operario la llave de su casa. Cuándo estuvo allí por última vez es una pregunta. Si le dejó además las llaves de otras puertas, la segunda. Si su llave todavía abre, la tercera. Las dos primeras respuestas pueden ser tranquilizadoras, y la puerta se abrirá igualmente.</p>
<p>Con las integraciones de inteligencia artificial ocurre lo mismo. El último uso, las credenciales guardadas y la autorización vigente son tres cosas distintas. Es fácil confundirlas, porque el comienzo de un experimento se nota: conectamos algo y damos el visto bueno. El final no avisa. El interés se apaga solo; el permiso, no necesariamente.</p>
<p>Por eso, en un inventario de integraciones no basta con anotar qué conecté y para qué. También debe constar cómo termina el acceso: dónde lo revoco, qué pasa con los tokens ya emitidos y quién me lo confirma.</p>
<p>El experimento terminó cuando dejó de interesarme. El permiso no termina hasta que caduca o alguien lo revoca.</p>
<p><em>Una experiencia personal, no un dictamen de seguridad. El nombre Morvaleq es ficticio, y los detalles que permitirían reconocer el servicio se han generalizado u omitido.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Uprawnienie, które przeżyło eksperyment',
            'image_alt' => 'Klucz zapomniany w zamku fioletowych drzwi świeci turkusowym światłem w ciemnym, opuszczonym warsztacie, obok stoi stół roboczy przykryty płachtą.',
            'excerpt' => 'Przestałem korzystać z integracji. To jeszcze nie dowodziło, że jej uprawnienie wygasło. Powiadomienie o bezpieczeństwie przypomniało mi o różnicy między ostatnim użyciem, zapisanymi danymi logowania a ważnym dostępem.',
            'content' => <<<'HTML'
<p>Od usługi, z której nie korzystałem od miesięcy, przyszło powiadomienie o naruszeniu bezpieczeństwa. Kiedyś próbowałem za jej pomocą połączyć sztuczną inteligencję z innymi narzędziami. Określę ją fikcyjną nazwą Morvaleq. Wyciek dotyczył starszej części jej platformy, a wśród ujawnionych danych był także mój adres e-mail.</p>
<p>Ogólny komunikat mówi, co się stało firmie. Nie mówi, co się stało mnie. Zapytałem więc o własne konto. Co naprawdę wyciekło? Do czego można było jedynie uzyskać dostęp? Czy były tam zapisane dane logowania do połączonych usług? Kiedy byłem ostatnio aktywny? Czy firma zakończyła pozostałe sesje?</p>
<p>Odpowiedź nie zlała tych pytań w jedno. Adres e-mail wyciekł. Imię i nazwisko oraz wewnętrzne identyfikatory były dostępne, ale firma nie potwierdziła, że ktoś je skopiował. Według niej na moim koncie nie było zapisanych kluczy API innych firm ani tokenów połączonych usług.</p>
<p>Najbardziej zapadła mi w pamięć inna informacja. Moja ostatnia odnotowana aktywność była o jakieś trzy miesiące wcześniejsza niż powiadomienie. Uprawnienie mogło jednak nadal być ważne.</p>
<p>Firma potwierdziła też, że wylogowała wszystkich użytkowników i unieważniła tokeny odświeżania. Wydane już tokeny dostępu miały własny okres ważności. Wszystko to są ustalenia dostawcy, a nie wynik niezależnego audytu śledczego.</p>
<h2>Klucz, który fachowiec zatrzymał</h2>
<p>Proszę sobie wyobrazić, że pożyczyli Państwo fachowcowi klucz do domu. Kiedy był tam ostatnio, to jedno pytanie. Czy zostawili mu Państwo także klucze do innych drzwi, to drugie. Czy jego klucz nadal otwiera zamek, to trzecie. Na dwa pierwsze można usłyszeć uspokajającą odpowiedź, a drzwi i tak się otworzą.</p>
<p>Z integracjami sztucznej inteligencji jest tak samo. Ostatnie użycie, zapisane dane logowania i ważne uprawnienie to trzy różne rzeczy. Łatwo je pomylić, bo początek eksperymentu się zauważa: coś się podłącza i zatwierdza. Koniec się nie zapowiada. Zainteresowanie gaśnie samo, uprawnienie niekoniecznie.</p>
<p>Dlatego w spisie integracji powinno się znaleźć nie tylko to, co podłączyłem i po co. Powinno tam być także to, jak dostęp się kończy: gdzie go odwołam, co się stanie z wydanymi już tokenami i kto mi to potwierdzi.</p>
<p>Eksperyment się skończył, gdy przestał mnie interesować. Uprawnienie kończy się dopiero wtedy, gdy wygaśnie albo ktoś je odwoła.</p>
<p><em>Osobiste doświadczenie, a nie ekspertyza bezpieczeństwa. Nazwa Morvaleq jest fikcyjna, a szczegóły, po których można by rozpoznać usługę, zostały uogólnione lub pominięte.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'Az engedély, amely túlélte a kísérletet',
            'image_alt' => 'Egy lila ajtó zárjában felejtett kulcs türkiz fénnyel világít egy sötét, elhagyott műhelyben, mellette letakart munkaasztal áll.',
            'excerpt' => 'Egy integrációt már nem használtam. Ez még nem bizonyította, hogy az engedélye lejárt. Egy biztonsági értesítés emlékeztetett arra, hogy más az utolsó használat, más a tárolt hitelesítő adat, és megint más az érvényes hozzáférés.',
            'content' => <<<'HTML'
<p>Biztonsági értesítés érkezett egy olyan szolgáltatástól, amelyet hónapok óta nem használtam. Valamikor azt próbáltam ki vele, hogyan lehet a mesterséges intelligenciát más eszközökkel összekapcsolni. A fiktív Morvaleq néven fogom emlegetni. Az adatszivárgás a platform egy régebbi részét érintette, és a kiszivárgott adatok között ott volt az e-mail-címem is.</p>
<p>Az általános közlemény elmondja, mi történt a céggel. Azt nem mondja el, mi történt velem. Ezért a saját fiókomról kérdeztem. Mi szivárgott ki valóban? Mihez lehetett csupán hozzáférni? Tároltak-e ott hitelesítő adatokat az összekapcsolt szolgáltatásokhoz? Mikor voltam utoljára aktív? Lezárta-e a cég a megmaradt munkameneteket?</p>
<p>A válasz nem mosta össze ezeket a kérdéseket. Az e-mail-címem kiszivárgott. A nevem és a belső azonosítók hozzáférhetők voltak, de azt, hogy valaki le is másolta őket, a cég nem erősítette meg. Közlése szerint a fiókomban nem voltak tárolva sem külső szolgáltatások API-kulcsai, sem összekapcsolt szolgáltatások tokenjei.</p>
<p>Leginkább egy másik adat maradt meg bennem. Az utolsó rögzített aktivitásom nagyjából három hónappal volt régebbi az értesítésnél. Az engedély azonban még érvényes lehetett.</p>
<p>A cég azt is megerősítette, hogy minden felhasználót kijelentkeztetett, és érvénytelenítette a frissítési tokeneket. A már kiadott hozzáférési tokeneknek saját érvényességi idejük volt. Mindez a szolgáltató megállapítása, nem pedig független igazságügyi informatikai vizsgálat eredménye.</p>
<h2>A kulcs, amely a mesterembernél maradt</h2>
<p>Képzelje el, hogy kölcsönadta a háza kulcsát egy mesterembernek. Az egyik kérdés az, mikor járt ott utoljára. A második, hogy más ajtók kulcsát is nála hagyta-e. A harmadik, hogy a kulcsa nyitja-e még a zárat. Az első kettőre megnyugtató választ kaphat, az ajtó mégis kinyílik.</p>
<p>A mesterséges intelligenciát használó integrációkkal ugyanez a helyzet. Az utolsó használat, a tárolt hitelesítő adatok és az érvényes engedély három különböző dolog. Könnyű összekeverni őket, mert a kísérlet kezdetét észrevesszük: összekapcsolunk valamit, és jóváhagyjuk. A végét semmi sem jelzi. Az érdeklődés magától elmúlik, az engedély nem feltétlenül.</p>
<p>Az integrációk jegyzékébe ezért nem csak az való, hogy mit kapcsoltam össze és miért. Az is odatartozik, hogyan ér véget a hozzáférés: hol vonom vissza, mi lesz a már kiadott tokenekkel, és ki erősíti ezt meg nekem.</p>
<p>A kísérlet akkor ért véget, amikor már nem érdekelt. Az engedély csak akkor ér véget, ha lejár, vagy valaki visszavonja.</p>
<p><em>Személyes tapasztalat, nem biztonsági szakvélemény. A Morvaleq név fiktív, és azokat a részleteket, amelyekből a szolgáltatás felismerhető lenne, általánosítottam vagy kihagytam.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Il permesso sopravvissuto all’esperimento',
            'image_alt' => 'Una chiave dimenticata nella serratura di una porta viola brilla di luce turchese in un’officina buia e abbandonata, accanto a un banco da lavoro coperto da un telo.',
            'excerpt' => 'Avevo smesso di usare un’integrazione. Questo non dimostrava che la sua autorizzazione fosse scaduta. Un avviso di sicurezza mi ha ricordato la differenza tra ultimo utilizzo, credenziali salvate e accesso ancora valido.',
            'content' => <<<'HTML'
<p>Mi è arrivato un avviso di sicurezza da un servizio che non usavo da mesi. Un tempo l’avevo provato per collegare l’intelligenza artificiale ad altri strumenti. Lo chiamerò con un nome fittizio, Morvaleq. La violazione riguardava una parte più vecchia della sua piattaforma, e tra i dati esposti c’era anche il mio indirizzo e-mail.</p>
<p>Un comunicato generale dice che cosa è successo all’azienda. Non dice che cosa è successo a me. Perciò ho chiesto informazioni sul mio account. Che cosa è stato davvero esposto? Che cosa era soltanto accessibile? Vi erano salvate credenziali di servizi collegati? Quando ero stato attivo l’ultima volta? L’azienda aveva chiuso le sessioni rimaste?</p>
<p>La risposta non ha fuso queste domande in una sola. Il mio indirizzo e-mail è stato esposto. Il nome e alcuni identificativi interni erano accessibili, ma l’azienda non ha confermato che qualcuno li avesse copiati. A suo dire, nel mio account non erano salvate né chiavi API di terze parti né token di servizi collegati.</p>
<p>A restarmi più impresso è stato un altro dato. La mia ultima attività registrata risaliva a circa tre mesi prima dell’avviso. Eppure l’autorizzazione poteva essere ancora valida.</p>
<p>L’azienda ha confermato anche di aver disconnesso tutti gli utenti e invalidato i token di aggiornamento. I token di accesso già emessi avevano una propria scadenza. Sono tutte constatazioni del fornitore, non il risultato di un’analisi forense indipendente.</p>
<h2>La chiave rimasta all’artigiano</h2>
<p>Immagini di aver prestato a un artigiano la chiave di casa. Quando è venuto l’ultima volta è una domanda. Se gli ha lasciato anche le chiavi di altre porte è la seconda. Se la sua chiave apre ancora è la terza. Le prime due risposte possono essere rassicuranti, e la porta si aprirà lo stesso.</p>
<p>Con le integrazioni di intelligenza artificiale succede la stessa cosa. L’ultimo utilizzo, le credenziali salvate e l’autorizzazione attiva sono tre cose diverse. È facile confonderle, perché l’inizio di un esperimento si nota: si collega qualcosa e si dà il consenso. La fine non si annuncia. L’interesse svanisce da solo, il permesso non necessariamente.</p>
<p>Per questo in un inventario delle integrazioni non basta scrivere che cosa ho collegato e perché. Bisogna scrivere anche come finisce l’accesso: dove lo revoco, che cosa succede ai token già emessi e chi me lo conferma.</p>
<p>L’esperimento è finito quando ha smesso di interessarmi. Il permesso finisce soltanto quando scade o qualcuno lo revoca.</p>
<p><em>Un’esperienza personale, non una perizia di sicurezza. Il nome Morvaleq è fittizio, e i dettagli che permetterebbero di riconoscere il servizio sono stati generalizzati o omessi.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'Дозвіл, який пережив експеримент',
            'image_alt' => 'Ключ, забутий у замку фіолетових дверей, світиться бірюзовим світлом у темній покинутій майстерні, поруч стоїть накритий полотном робочий стіл.',
            'excerpt' => 'Я перестав користуватися інтеграцією. Це ще не доводило, що її дозвіл втратив чинність. Повідомлення про порушення безпеки нагадало мені різницю між останнім використанням, збереженими обліковими даними й чинним доступом.',
            'content' => <<<'HTML'
<p>Від сервісу, яким я не користувався вже кілька місяців, надійшло повідомлення про порушення безпеки. Колись я пробував з його допомогою з’єднати штучний інтелект з іншими інструментами. Позначу його вигаданою назвою Morvaleq. Витік стосувався старішої частини платформи, і серед розкритих даних була й моя електронна адреса.</p>
<p>Загальне повідомлення говорить, що сталося з компанією. Воно не говорить, що сталося зі мною. Тому я запитав про власний обліковий запис. Що справді витекло? До чого лише можна було дістатися? Чи зберігалися там облікові дані підключених сервісів? Коли я був активний востаннє? Чи завершила компанія решту сеансів?</p>
<p>Відповідь не злила ці запитання в одне. Електронна адреса витекла. Ім’я та внутрішні ідентифікатори були доступні, але того, що хтось їх скопіював, компанія не підтвердила. За її словами, у моєму обліковому записі не було ні ключів API сторонніх сервісів, ні токенів підключених сервісів.</p>
<p>Найбільше мені запам’яталося інше. Моя остання зафіксована активність була приблизно на три місяці давнішою за повідомлення. Проте дозвіл ще міг бути чинним.</p>
<p>Компанія підтвердила також, що завершила сеанси всіх користувачів і анулювала токени оновлення. Уже видані токени доступу мали власний строк дії. Усе це висновки постачальника, а не результат незалежної криміналістичної експертизи.</p>
<h2>Ключ, який залишився в майстра</h2>
<p>Уявіть, що ви позичили майстрові ключ від дому. Коли він був у вас востаннє, це одне запитання. Чи залишили ви йому ще й ключі від інших дверей, друге. Чи його ключ досі відмикає замок, третє. На перші два можна отримати заспокійливу відповідь, а двері все одно відчиняться.</p>
<p>З інтеграціями штучного інтелекту те саме. Останнє використання, збережені облікові дані й чинний дозвіл треба розрізняти: ідеться про три різні речі. Їх легко сплутати, бо початок експерименту ми помічаємо: щось підключаємо й погоджуємо. Кінець про себе не сповіщає. Інтерес згасає сам, дозвіл не обов’язково.</p>
<p>Тому до переліку інтеграцій належить не лише те, що я підключив і навіщо. Туди належить і те, як доступ закінчується: де я його відкличу, що станеться з уже виданими токенами і хто мені це підтвердить.</p>
<p>Експеримент закінчився, коли перестав мене цікавити. Дозвіл закінчується лише тоді, коли спливає його строк або хтось його відкликає.</p>
<p><em>Особистий досвід, а не експертний висновок з безпеки. Назва Morvaleq вигадана, а подробиці, за якими можна було б упізнати сервіс, узагальнено або пропущено.</em></p>

HTML,
        ],
    ],
];

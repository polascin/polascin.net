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
 * Diagnostika občasných zlyhaní nasadenia cez SSH: osem pokusov, päť spojení, tri odmietnutia.
 * Názov poskytovateľa je fiktívny (overené 23. 12. 2026). Význam MaxStartups overený v sshd_config(5), man.openbsd.org.
 */
return [
    'slug' => 'na-treti-raz-to-preslo',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-23 13:25:00',
    'image' => 'images/articles/na-treti-raz-to-preslo.webp',
    'translations' => [
        'sk' => [
            'title' => 'Na tretí raz to prešlo',
            'image_alt' => 'Nočná roklina s mostom zlomeným uprostred. Dva tyrkysové svetelné oblúky zhasnú vo vzduchu, tretí doletí k lampášu na druhej strane.',
            'excerpt' => 'Tri odmietnuté spojenia z ôsmich sú užitočné hlásenie o chybe, nie miera zlyhania systému. A úspešný opakovaný pokus znamená zotavenie, nie vyriešený problém.',
            'content' => <<<'HTML'
<p>Osem pokusov, päť spojení, tri odmietnutia. Taký bol výsledok, keď som zisťoval, prečo občas zlyhá nasadenie webu na server. Spojenia cez SSH som skúšal jedno po druhom.</p>
<p>Láka to vypočítať percentá. Tri z ôsmich je 37,5 % a číslo s desatinnou čiarkou hneď vyzerá ako meranie. Nie je ním. Osem pokusov pri hľadaní chyby nepovie, ako často systém zlyháva. Povie, kde sa treba pozrieť.</p>
<p>Viac než pomer prezradilo miesto, na ktorom sa spojenie prerušilo. Sieťové spojenie vzniklo, server ho však zavrel ešte pred overením totožnosti s hlásením <code>Exceeded MaxStartups</code>. K heslu sa pokus ani nedostal, nieto ešte k aplikácii. Stopa viedla k tomu, ako server prijíma nové spojenia.</p>
<p>Poskytovateľovi hostingu, nazvem ho fiktívnym menom Brelunqa, som poslal časy, výpis z klienta a poradie pokusov. O niekoľko dní odpísal, že limit platí pre každého používateľa osobitne, nie spoločne pre všetkých zákazníkov. Jeho hodnotu neprezradil. Odporučil nechať medzi spojeniami aspoň 60 sekúnd a skúsiť to znova.</p>
<p>To je krok, ktorý sa dá overiť. Oprava to zatiaľ nie je. Otvorená zostáva aj jedna nezhoda. <a href="https://man.openbsd.org/sshd_config#MaxStartups">Dokumentácia OpenSSH</a> opisuje MaxStartups ako strop pre súbežné spojenia, ktoré ešte neprešli overením. Moje pokusy išli jeden po druhom. Vysvetlenie môže byť v nastavení servera, ktoré nevidím, a domýšľať si ho nebudem.</p>
<p>Pri jednom z ďalších nasadení nastala pred spojením minútová pauza a server ho aj tak odmietol. Prešiel až ďalší pokus o šesť sekúnd neskôr. Jedno pozorovanie odporúčanie nevyvracia. Pripomína však, prečo mu ešte nehovorím oprava.</p>
<h2>Horúčka klesla</h2>
<p>Moje nasadzovanie už vtedy používalo jediné spojenie SSH a pri neúspechu ho skúsilo nadviazať znova. Jedno nasadenie prešlo až na tretí raz. Na konci bol úspech a dalo sa ísť ďalej.</p>
<p>Ako lekár poznám podobný úspech z iného miesta. Keď po lieku klesne horúčka, pacientovi sa uľaví. Prečo ju mal, tým ešte neviem. Opakovaný pokus robí v softvéri niečo podobné: zmierni príznak a dovolí pracovať ďalej. Zotavenie nie je vyriešenie.</p>
<p>Postup, ktorý si z toho odnášam, sa zmestí do štyroch riadkov:</p>
<ol>
<li>Zapísať, v ktorej fáze to zlyhalo.</li>
<li>Zachovať poradie pokusov.</li>
<li>Položiť jednu konkrétnu otázku.</li>
<li>Zmeniť jednu vec a skúsiť to znova.</li>
</ol>
<p>Veta „nakoniec to prešlo“ je dobrá správa pre toho, kto čaká na novú verziu. Pre toho, kto hľadá príčinu, je to len ďalší riadok v zázname.</p>
<p><em>Osobná skúsenosť zo správy webu. Názov Brelunqa je fiktívny a podrobnosti, podľa ktorých by sa dal poskytovateľ spoznať, sú vynechané.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'It went through on the third try',
            'image_alt' => 'A ravine at night with a bridge broken in the middle. Two teal arcs of light fade in mid-air, a third reaches a lantern on the far side.',
            'excerpt' => 'Three refused connections out of eight are a useful bug report, not a system’s failure rate. And a successful retry means recovery, not a solved problem.',
            'content' => <<<'HTML'
<p>Eight attempts, five connections, three refusals. That was the result when I was trying to find out why deploying a website to its server sometimes fails. I tried the SSH connections one after another.</p>
<p>It is tempting to work out the percentage. Three out of eight is 37.5%, and a number with a decimal point immediately looks like a measurement. It is not one. Eight attempts made while hunting a fault do not say how often the system fails. They say where to look.</p>
<p>The point at which the connection broke revealed more than the ratio did. The network connection was established, but the server closed it before authentication, reporting <code>Exceeded MaxStartups</code>. It never got as far as a password, let alone the application. The trail led to the way the server accepts new connections.</p>
<p>I sent the hosting provider, which I will call by the fictional name Brelunqa, the timestamps, the client output and the order of the attempts. A few days later it replied that the limit applies to each user separately and is not shared by all customers. It did not disclose the value. It recommended leaving at least 60 seconds between connections and trying again.</p>
<p>That is a step that can be tested. It is not yet a fix. One mismatch also remains open. The <a href="https://man.openbsd.org/sshd_config#MaxStartups">OpenSSH documentation</a> describes MaxStartups as a cap on concurrent connections that have not yet authenticated. My attempts ran one after another. The explanation may lie in a server setting I cannot see, and I am not going to make one up.</p>
<p>During one of the later deployments there was a one-minute pause before the connection, and the server refused it all the same. Only the next attempt, six seconds later, went through. A single observation does not disprove the recommendation. It does show why I am not calling it a fix yet.</p>
<h2>The fever came down</h2>
<p>My deployment process already used a single SSH connection and tried to establish it again when it failed. One deployment went through only on the third try. It ended in success, and work could go on.</p>
<p>As a physician, I know a similar kind of success from elsewhere. When a fever comes down after medication, the patient feels better. I still do not know why they had it. A retry does something similar in software: it eases the symptom and lets the work continue. Recovery is not resolution.</p>
<p>The method I take from this fits on four lines:</p>
<ol>
<li>Record the stage at which it failed.</li>
<li>Preserve the order of the attempts.</li>
<li>Ask one specific question.</li>
<li>Change one thing and try again.</li>
</ol>
<p>“It went through in the end” is good news for anyone waiting for the new version. For anyone looking for the cause, it is just another line in the log.</p>
<p><em>A personal experience from running a website. The name Brelunqa is fictional, and details that could identify the provider have been left out.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Napotřetí to prošlo',
            'image_alt' => 'Noční rokle s mostem zlomeným uprostřed. Dva tyrkysové světelné oblouky zhasnou ve vzduchu, třetí doletí k lucerně na druhé straně.',
            'excerpt' => 'Tři odmítnutá spojení z osmi jsou užitečné hlášení o chybě, ne míra selhání systému. A úspěšný opakovaný pokus znamená zotavení, ne vyřešený problém.',
            'content' => <<<'HTML'
<p>Osm pokusů, pět spojení, tři odmítnutí. Takový byl výsledek, když jsem zjišťoval, proč občas selže nasazení webu na server. Spojení přes SSH jsem zkoušel jedno po druhém.</p>
<p>Láká to vypočítat procenta. Tři z osmi je 37,5 % a číslo s desetinnou čárkou hned vypadá jako měření. Není jím. Osm pokusů při hledání chyby neřekne, jak často systém selhává. Řekne, kam se podívat.</p>
<p>Víc než poměr prozradilo místo, kde se spojení přerušilo. Síťové spojení vzniklo, server ho však zavřel ještě před ověřením totožnosti s hlášením <code>Exceeded MaxStartups</code>. K heslu se pokus vůbec nedostal, natož k aplikaci. Stopa vedla k tomu, jak server přijímá nová spojení.</p>
<p>Poskytovateli hostingu, budu mu říkat fiktivním jménem Brelunqa, jsem poslal časy, výpis z klienta a pořadí pokusů. Za několik dní odepsal, že limit platí pro každého uživatele zvlášť, ne společně pro všechny zákazníky. Jeho hodnotu neprozradil. Doporučil nechat mezi spojeními alespoň 60 sekund a zkusit to znovu.</p>
<p>To je krok, který se dá ověřit. Oprava to zatím není. Otevřený zůstává i jeden nesoulad. <a href="https://man.openbsd.org/sshd_config#MaxStartups">Dokumentace OpenSSH</a> popisuje MaxStartups jako strop pro souběžná spojení, která ještě neprošla ověřením. Moje pokusy šly jeden po druhém. Vysvětlení může být v nastavení serveru, které nevidím, a domýšlet si ho nebudu.</p>
<p>Při jednom z dalších nasazení nastala před spojením minutová pauza a server ho stejně odmítl. Prošel až další pokus o šest sekund později. Jedno pozorování doporučení nevyvrací. Připomíná však, proč mu ještě neříkám oprava.</p>
<h2>Horečka klesla</h2>
<p>Moje nasazování už tehdy používalo jediné spojení SSH a při neúspěchu se ho pokusilo navázat znovu. Jedno nasazení prošlo až napotřetí. Na konci byl úspěch a dalo se jít dál.</p>
<p>Jako lékař znám podobný úspěch odjinud. Když po léku klesne horečka, pacientovi se uleví. Proč ji měl, tím ještě nevím. Opakovaný pokus dělá v softwaru něco podobného: zmírní příznak a dovolí pracovat dál. Zotavení není vyřešení.</p>
<p>Postup, který si z toho odnáším, se vejde do čtyř řádků:</p>
<ol>
<li>Zapsat, ve které fázi to selhalo.</li>
<li>Zachovat pořadí pokusů.</li>
<li>Položit jednu konkrétní otázku.</li>
<li>Změnit jednu věc a zkusit to znovu.</li>
</ol>
<p>Věta „nakonec to prošlo“ je dobrá zpráva pro toho, kdo čeká na novou verzi. Pro toho, kdo hledá příčinu, je to jen další řádek v záznamu.</p>
<p><em>Osobní zkušenost ze správy webu. Název Brelunqa je fiktivní a podrobnosti, podle nichž by se dal poskytovatel poznat, jsou vynechané.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Beim dritten Mal hat es geklappt',
            'image_alt' => 'Eine nächtliche Schlucht mit einer in der Mitte gebrochenen Brücke. Zwei türkise Lichtbögen erlöschen in der Luft, der dritte erreicht eine Laterne auf der anderen Seite.',
            'excerpt' => 'Drei abgewiesene Verbindungen von acht sind ein nützlicher Fehlerbericht, keine Ausfallrate des Systems. Und ein erfolgreicher neuer Versuch bedeutet Erholung, nicht Lösung.',
            'content' => <<<'HTML'
<p>Acht Versuche, fünf Verbindungen, drei Abweisungen. Das war das Ergebnis, als ich herausfinden wollte, warum die Bereitstellung einer Website auf dem Server gelegentlich scheitert. Die SSH-Verbindungen probierte ich eine nach der anderen aus.</p>
<p>Es ist verlockend, den Prozentsatz auszurechnen. Drei von acht sind 37,5 %, und eine Zahl mit Komma sieht sofort nach einer Messung aus. Sie ist keine. Acht Versuche bei der Fehlersuche sagen nicht, wie oft das System versagt. Sie sagen, wo man hinschauen muss.</p>
<p>Mehr als das Verhältnis verriet die Stelle, an der die Verbindung abbrach. Die Netzwerkverbindung kam zustande, doch der Server schloss sie noch vor der Authentifizierung mit der Meldung <code>Exceeded MaxStartups</code>. Bis zum Passwort kam er gar nicht, geschweige denn bis zur Anwendung. Die Spur führte zu der Art, wie der Server neue Verbindungen annimmt.</p>
<p>Dem Hosting-Anbieter, ich gebe ihm den fiktiven Namen Brelunqa, schickte ich die Zeitpunkte, die Ausgabe des Clients und die Reihenfolge der Versuche. Einige Tage später antwortete er, das Limit gelte für jeden Benutzer einzeln und nicht gemeinsam für alle Kunden. Den Wert nannte er nicht. Er empfahl, zwischen den Verbindungen mindestens 60 Sekunden zu warten und es erneut zu versuchen.</p>
<p>Das ist ein Schritt, der sich überprüfen lässt. Eine Reparatur ist es noch nicht. Offen bleibt auch eine Unstimmigkeit. Die <a href="https://man.openbsd.org/sshd_config#MaxStartups">OpenSSH-Dokumentation</a> beschreibt MaxStartups als Obergrenze für gleichzeitige Verbindungen, die noch nicht authentifiziert sind. Meine Versuche liefen nacheinander. Die Erklärung kann in einer Servereinstellung liegen, die ich nicht sehe, und ich werde mir keine ausdenken.</p>
<p>Bei einer der späteren Bereitstellungen lag vor der Verbindung eine Pause von einer Minute, und der Server wies sie trotzdem ab. Erst der nächste Versuch sechs Sekunden später gelang. Eine einzelne Beobachtung widerlegt die Empfehlung nicht. Sie erinnert aber daran, warum ich sie noch nicht Reparatur nenne.</p>
<h2>Das Fieber ist gesunken</h2>
<p>Meine Bereitstellung nutzte schon damals eine einzige SSH-Verbindung und versuchte bei einem Fehlschlag, sie neu aufzubauen. Eine Bereitstellung klappte erst beim dritten Mal. Am Ende stand ein Erfolg, und es konnte weitergehen.</p>
<p>Als Arzt kenne ich einen ähnlichen Erfolg aus einem anderen Zusammenhang. Wenn das Fieber nach einem Medikament sinkt, geht es dem Patienten besser. Warum er es hatte, weiß ich damit noch nicht. Ein neuer Versuch leistet in der Software etwas Ähnliches: Er lindert das Symptom und lässt die Arbeit weitergehen. Sich erholen heißt nicht, das Problem zu lösen.</p>
<p>Das Vorgehen, das ich daraus mitnehme, passt in vier Zeilen:</p>
<ol>
<li>Festhalten, in welcher Phase es scheiterte.</li>
<li>Die Reihenfolge der Versuche bewahren.</li>
<li>Eine einzige konkrete Frage stellen.</li>
<li>Eine Sache ändern und es erneut versuchen.</li>
</ol>
<p>Der Satz „Am Ende hat es geklappt“ ist eine gute Nachricht für alle, die auf die neue Version warten. Für den, der die Ursache sucht, ist er nur eine weitere Zeile im Protokoll.</p>
<p><em>Eine persönliche Erfahrung aus der Verwaltung einer Website. Der Name Brelunqa ist fiktiv, und Einzelheiten, an denen der Anbieter zu erkennen wäre, sind weggelassen.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'Au troisième essai, c’est passé',
            'image_alt' => 'Un ravin la nuit, avec un pont brisé en son milieu. Deux arcs de lumière turquoise s’éteignent en l’air, le troisième atteint une lanterne de l’autre côté.',
            'excerpt' => 'Trois connexions refusées sur huit constituent un rapport de bogue utile, pas le taux de défaillance d’un système. Et une nouvelle tentative réussie signifie un rétablissement, pas un problème résolu.',
            'content' => <<<'HTML'
<p>Huit tentatives, cinq connexions, trois refus. Tel était le résultat lorsque j’ai cherché à savoir pourquoi le déploiement d’un site web sur son serveur échouait parfois. J’ai essayé les connexions SSH l’une après l’autre.</p>
<p>Il est tentant de calculer le pourcentage. Trois sur huit, cela fait 37,5 %, et un nombre à virgule a tout de suite l’air d’une mesure. Ce n’en est pas une. Huit tentatives faites en cherchant une panne ne disent pas à quelle fréquence le système échoue. Elles disent où regarder.</p>
<p>L’endroit où la connexion s’est rompue en a révélé plus que la proportion. La connexion réseau s’établissait, mais le serveur la fermait avant l’authentification, avec le message <code>Exceeded MaxStartups</code>. Il n’arrivait même pas au mot de passe, encore moins à l’application. La piste menait à la façon dont le serveur accepte les nouvelles connexions.</p>
<p>J’ai envoyé à l’hébergeur, que j’appellerai du nom fictif de Brelunqa, les horodatages, la sortie du client et l’ordre des tentatives. Quelques jours plus tard, il a répondu que la limite s’appliquait à chaque utilisateur séparément et n’était pas partagée entre tous les clients. Il n’en a pas communiqué la valeur. Il a recommandé de laisser au moins 60 secondes entre les connexions et de réessayer.</p>
<p>C’est une étape que l’on peut vérifier. Ce n’est pas encore une réparation. Une discordance reste également inexpliquée. La <a href="https://man.openbsd.org/sshd_config#MaxStartups">documentation d’OpenSSH</a> décrit MaxStartups comme un plafond pour les connexions simultanées qui ne sont pas encore authentifiées. Mes tentatives se suivaient une à une. L’explication tient peut-être à un réglage du serveur que je ne vois pas, et je ne vais pas l’inventer.</p>
<p>Lors d’un des déploiements suivants, une pause d’une minute a précédé la connexion, et le serveur l’a refusée quand même. Seule la tentative suivante, six secondes plus tard, a abouti. Une observation isolée ne réfute pas la recommandation. Elle rappelle toutefois pourquoi je ne parle pas encore de réparation.</p>
<h2>La fièvre est tombée</h2>
<p>À l’époque déjà, mon déploiement utilisait une seule connexion SSH et tentait de la rétablir en cas d’échec. Un déploiement n’est passé qu’au troisième essai. Au bout du compte, c’était un succès et l’on pouvait continuer.</p>
<p>En tant que médecin, je connais un succès semblable dans un autre domaine. Quand la fièvre tombe après un médicament, le patient est soulagé. Je ne sais pas encore pourquoi il en avait. Une nouvelle tentative fait quelque chose de comparable dans un logiciel : elle atténue le symptôme et permet de poursuivre le travail. Se rétablir n’est pas résoudre.</p>
<p>La méthode que j’en retiens tient en quatre lignes :</p>
<ol>
<li>Noter à quelle étape l’échec s’est produit.</li>
<li>Conserver l’ordre des tentatives.</li>
<li>Poser une seule question précise.</li>
<li>Changer une seule chose et réessayer.</li>
</ol>
<p>« C’est finalement passé » est une bonne nouvelle pour qui attend la nouvelle version. Pour qui cherche la cause, ce n’est qu’une ligne de plus dans le journal.</p>
<p><em>Une expérience personnelle tirée de la gestion d’un site web. Le nom Brelunqa est fictif, et les détails qui permettraient de reconnaître l’hébergeur ont été omis.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'A la tercera funcionó',
            'image_alt' => 'Un barranco de noche con un puente roto por el centro. Dos arcos de luz turquesa se apagan en el aire y el tercero alcanza un farol al otro lado.',
            'excerpt' => 'Tres conexiones rechazadas de ocho son un informe de error útil, no la tasa de fallos de un sistema. Y un reintento con éxito significa recuperación, no un problema resuelto.',
            'content' => <<<'HTML'
<p>Ocho intentos, cinco conexiones, tres rechazos. Ese fue el resultado cuando quise averiguar por qué a veces falla el despliegue de un sitio web en su servidor. Probé las conexiones SSH una tras otra.</p>
<p>Es tentador calcular el porcentaje. Tres de ocho es el 37,5 %, y un número con decimales parece enseguida una medición. No lo es. Ocho intentos hechos mientras se busca un fallo no dicen con qué frecuencia falla el sistema. Dicen dónde hay que mirar.</p>
<p>El punto en que se rompió la conexión reveló más que la proporción. La conexión de red se establecía, pero el servidor la cerraba antes de la autenticación con el mensaje <code>Exceeded MaxStartups</code>. Ni siquiera llegaba a la contraseña, y mucho menos a la aplicación. La pista llevaba a la forma en que el servidor acepta conexiones nuevas.</p>
<p>Al proveedor de alojamiento, al que llamaré con el nombre ficticio de Brelunqa, le envié las horas, la salida del cliente y el orden de los intentos. Unos días después respondió que el límite se aplica a cada usuario por separado y no se comparte entre todos los clientes. No reveló su valor. Recomendó dejar al menos 60 segundos entre conexiones y volver a probar.</p>
<p>Es un paso que se puede comprobar. Todavía no es una reparación. También queda sin explicar una discrepancia. La <a href="https://man.openbsd.org/sshd_config#MaxStartups">documentación de OpenSSH</a> describe MaxStartups como un tope para las conexiones simultáneas que aún no se han autenticado. Mis intentos fueron uno tras otro. La explicación puede estar en un ajuste del servidor que no veo, y no voy a inventármela.</p>
<p>En uno de los despliegues posteriores hubo una pausa de un minuto antes de la conexión y el servidor la rechazó igualmente. Solo funcionó el siguiente intento, seis segundos después. Una sola observación no refuta la recomendación. Pero recuerda por qué todavía no la llamo reparación.</p>
<h2>Bajó la fiebre</h2>
<p>Mi despliegue ya usaba entonces una sola conexión SSH e intentaba restablecerla si fallaba. Un despliegue no funcionó hasta el tercer intento. Al final hubo éxito y se pudo seguir adelante.</p>
<p>Como médico, conozco un éxito parecido en otro ámbito. Cuando la fiebre baja con un medicamento, el paciente se siente mejor. Por qué la tenía, aún no lo sé. Un reintento hace algo parecido en el software: alivia el síntoma y permite seguir trabajando. Recuperarse no es resolver.</p>
<p>El método que saco de esto cabe en cuatro líneas:</p>
<ol>
<li>Anotar en qué fase falló.</li>
<li>Conservar el orden de los intentos.</li>
<li>Hacer una sola pregunta concreta.</li>
<li>Cambiar una sola cosa y volver a probar.</li>
</ol>
<p>La frase «al final funcionó» es una buena noticia para quien espera la nueva versión. Para quien busca la causa, es solo una línea más en el registro.</p>
<p><em>Una experiencia personal de la gestión de un sitio web. El nombre Brelunqa es ficticio, y se han omitido los detalles que permitirían reconocer al proveedor.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Za trzecim razem się udało',
            'image_alt' => 'Nocny wąwóz z mostem złamanym pośrodku. Dwa turkusowe łuki światła gasną w powietrzu, trzeci dociera do latarni po drugiej stronie.',
            'excerpt' => 'Trzy odrzucone połączenia na osiem to przydatne zgłoszenie błędu, a nie wskaźnik awaryjności systemu. A udana ponowna próba oznacza powrót do działania, nie rozwiązany problem.',
            'content' => <<<'HTML'
<p>Osiem prób, pięć połączeń, trzy odmowy. Taki był wynik, gdy sprawdzałem, dlaczego wdrożenie strony na serwer czasem się nie udaje. Połączenia przez SSH próbowałem nawiązywać jedno po drugim.</p>
<p>Kusi, żeby obliczyć procent. Trzy z ośmiu to 37,5 %, a liczba z przecinkiem od razu wygląda jak pomiar. Nie jest nim. Osiem prób podczas szukania usterki nie powie, jak często system zawodzi. Powie, gdzie trzeba spojrzeć.</p>
<p>Więcej niż proporcja zdradziło miejsce, w którym połączenie się urwało. Połączenie sieciowe powstawało, ale serwer zamykał je jeszcze przed uwierzytelnieniem z komunikatem <code>Exceeded MaxStartups</code>. Do hasła w ogóle nie dochodziło, a tym bardziej do aplikacji. Trop prowadził do tego, jak serwer przyjmuje nowe połączenia.</p>
<p>Dostawcy hostingu, określę go fikcyjną nazwą Brelunqa, wysłałem godziny, zapis z klienta i kolejność prób. Po kilku dniach odpisał, że limit obowiązuje każdego użytkownika osobno, a nie wspólnie wszystkich klientów. Jego wartości nie ujawnił. Zalecił zachować między połączeniami co najmniej 60 sekund przerwy i spróbować ponownie.</p>
<p>To krok, który można sprawdzić. Naprawa to jeszcze nie jest. Otwarta pozostaje też jedna niezgodność. <a href="https://man.openbsd.org/sshd_config#MaxStartups">Dokumentacja OpenSSH</a> opisuje MaxStartups jako pułap dla równoczesnych połączeń, które nie zostały jeszcze uwierzytelnione. Moje próby następowały jedna po drugiej. Wyjaśnienie może tkwić w ustawieniu serwera, którego nie widzę, i nie zamierzam go zmyślać.</p>
<p>Podczas jednego z kolejnych wdrożeń połączenie poprzedziła minutowa przerwa, a serwer i tak je odrzucił. Powiodła się dopiero następna próba, sześć sekund później. Jedna obserwacja nie obala zalecenia. Przypomina jednak, dlaczego nie nazywam go jeszcze naprawą.</p>
<h2>Gorączka spadła</h2>
<p>Moje wdrożenie już wtedy korzystało z jednego połączenia SSH, a po niepowodzeniu próbowało nawiązać je ponownie. Jedno wdrożenie udało się dopiero za trzecim razem. Na końcu był sukces i można było iść dalej.</p>
<p>Jako lekarz znam podobny sukces z innego miejsca. Kiedy po leku spada gorączka, pacjent czuje ulgę. Dlaczego ją miał, tego jeszcze nie wiem. Ponowna próba robi w oprogramowaniu coś podobnego: łagodzi objaw i pozwala pracować dalej. Powrót do działania nie jest rozwiązaniem.</p>
<p>Metoda, którą z tego wynoszę, mieści się w czterech wierszach:</p>
<ol>
<li>Zapisać, na którym etapie doszło do błędu.</li>
<li>Zachować kolejność prób.</li>
<li>Zadać jedno konkretne pytanie.</li>
<li>Zmienić jedną rzecz i spróbować ponownie.</li>
</ol>
<p>Zdanie „w końcu się udało” to dobra wiadomość dla kogoś, kto czeka na nową wersję. Dla kogoś, kto szuka przyczyny, to tylko kolejny wiersz w dzienniku.</p>
<p><em>Osobiste doświadczenie z prowadzenia strony internetowej. Nazwa Brelunqa jest fikcyjna, a szczegóły, po których można by rozpoznać dostawcę, zostały pominięte.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'Harmadszorra sikerült',
            'image_alt' => 'Éjszakai szurdok, közepén kettétört híddal. Két türkiz fényív kialszik a levegőben, a harmadik eléri a túloldali lámpást.',
            'excerpt' => 'Nyolcból három visszautasított kapcsolat hasznos hibajelentés, nem pedig a rendszer hibaaránya. A sikeres újrapróbálkozás pedig helyreállást jelent, nem megoldott problémát.',
            'content' => <<<'HTML'
<p>Nyolc próbálkozás, öt kapcsolat, három visszautasítás. Ez lett az eredmény, amikor azt kerestem, miért nem sikerül olykor egy weboldal telepítése a szerverre. Az SSH-kapcsolatokat egymás után próbáltam ki.</p>
<p>Csábító kiszámolni a százalékot. Nyolcból három 37,5 %, és egy tizedesvesszős szám rögtön mérésnek látszik. Nem az. Nyolc próbálkozás hibakeresés közben nem mondja meg, milyen gyakran hibázik a rendszer. Azt mondja meg, hová kell nézni.</p>
<p>Az aránynál többet árult el az a pont, ahol a kapcsolat megszakadt. A hálózati kapcsolat létrejött, a szerver azonban még a hitelesítés előtt lezárta az <code>Exceeded MaxStartups</code> üzenettel. A jelszóig el sem jutott, az alkalmazásig pedig végképp nem. A nyom ahhoz vezetett, hogyan fogadja a szerver az új kapcsolatokat.</p>
<p>A tárhelyszolgáltatónak, akit a fiktív Brelunqa néven emlegetek, elküldtem az időpontokat, a kliens kimenetét és a próbálkozások sorrendjét. Néhány nappal később azt válaszolta, hogy a korlát minden felhasználóra külön érvényes, nem pedig közösen az összes ügyfélre. Az értékét nem árulta el. Azt javasolta, hogy a kapcsolatok között hagyjak legalább 60 másodpercet, és próbáljam újra.</p>
<p>Ez olyan lépés, amelyet ellenőrizni lehet. Javításnak még nem javítás. Egy ellentmondás is nyitva marad. Az <a href="https://man.openbsd.org/sshd_config#MaxStartups">OpenSSH dokumentációja</a> a MaxStartups beállítást a még nem hitelesített, egyidejű kapcsolatok felső határaként írja le. Az én próbálkozásaim egymás után futottak. A magyarázat talán egy olyan szerverbeállításban rejlik, amelyet nem látok, és nem fogok kitalálni egyet.</p>
<p>Az egyik későbbi telepítésnél a kapcsolat előtt egyperces szünet volt, a szerver mégis visszautasította. Csak a következő próbálkozás sikerült, hat másodperccel később. Egyetlen megfigyelés nem cáfolja a javaslatot. Arra viszont emlékeztet, miért nem nevezem még javításnak.</p>
<h2>Lement a láz</h2>
<p>A telepítésem már akkor is egyetlen SSH-kapcsolatot használt, és kudarc esetén megpróbálta újra felépíteni. Az egyik telepítés csak harmadszorra sikerült. A végén siker volt, és lehetett továbbmenni.</p>
<p>Orvosként ismerek egy hasonló sikert máshonnan. Ha a gyógyszertől lemegy a láz, a beteg megkönnyebbül. Hogy miért volt láza, azt ettől még nem tudom. Az újrapróbálkozás valami hasonlót tesz a szoftverben: enyhíti a tünetet, és engedi folytatni a munkát. A helyreállás nem megoldás.</p>
<p>A módszer, amelyet ebből magammal viszek, négy sorban elfér:</p>
<ol>
<li>Feljegyezni, melyik szakaszban történt a hiba.</li>
<li>Megőrizni a próbálkozások sorrendjét.</li>
<li>Feltenni egyetlen konkrét kérdést.</li>
<li>Megváltoztatni egyetlen dolgot, és újra próbálkozni.</li>
</ol>
<p>A „végül sikerült” mondat jó hír annak, aki az új verzióra vár. Annak, aki az okot keresi, csak egy újabb sor a naplóban.</p>
<p><em>Személyes tapasztalat egy weboldal üzemeltetéséből. A Brelunqa név fiktív, és kihagytam azokat a részleteket, amelyekből a szolgáltató felismerhető lenne.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Al terzo tentativo è andata',
            'image_alt' => 'Una gola di notte con un ponte spezzato al centro. Due archi di luce turchese si spengono a mezz’aria, il terzo raggiunge una lanterna sull’altro lato.',
            'excerpt' => 'Tre connessioni rifiutate su otto sono un’utile segnalazione di errore, non il tasso di errore di un sistema. E un nuovo tentativo riuscito significa ripresa, non problema risolto.',
            'content' => <<<'HTML'
<p>Otto tentativi, cinque connessioni, tre rifiuti. Questo è stato il risultato quando ho cercato di capire perché a volte non riesce la pubblicazione di un sito web sul server. Ho provato le connessioni SSH una dopo l’altra.</p>
<p>Viene la tentazione di calcolare la percentuale. Tre su otto fa il 37,5 %, e un numero con la virgola sembra subito una misurazione. Non lo è. Otto tentativi fatti cercando un guasto non dicono quanto spesso il sistema fallisce. Dicono dove guardare.</p>
<p>Più della proporzione ha rivelato il punto in cui la connessione si è spezzata. La connessione di rete si stabiliva, ma il server la chiudeva prima dell’autenticazione con il messaggio <code>Exceeded MaxStartups</code>. Alla password non arrivava nemmeno, tanto meno all’applicazione. La traccia portava al modo in cui il server accetta le nuove connessioni.</p>
<p>Al fornitore di hosting, che chiamerò con il nome fittizio di Brelunqa, ho inviato gli orari, l’output del client e l’ordine dei tentativi. Qualche giorno dopo ha risposto che il limite vale per ciascun utente separatamente e non è condiviso tra tutti i clienti. Il valore non lo ha rivelato. Ha consigliato di lasciare almeno 60 secondi tra una connessione e l’altra e di riprovare.</p>
<p>È un passo che si può verificare. Una riparazione non lo è ancora. Resta da chiarire anche una discordanza. La <a href="https://man.openbsd.org/sshd_config#MaxStartups">documentazione di OpenSSH</a> descrive MaxStartups come un tetto per le connessioni simultanee non ancora autenticate. I miei tentativi si susseguivano uno alla volta. La spiegazione può trovarsi in un’impostazione del server che non vedo, e non intendo inventarmela.</p>
<p>In una delle pubblicazioni successive la connessione è stata preceduta da una pausa di un minuto, e il server l’ha rifiutata lo stesso. È riuscito solo il tentativo seguente, sei secondi dopo. Una singola osservazione non smentisce il consiglio. Ricorda però perché non lo chiamo ancora riparazione.</p>
<h2>La febbre è scesa</h2>
<p>La mia procedura di pubblicazione usava già allora una sola connessione SSH e, in caso di insuccesso, provava a ristabilirla. Una pubblicazione è riuscita solo al terzo tentativo. Alla fine c’è stato un successo e si è potuto andare avanti.</p>
<p>Da medico conosco un successo simile in un altro ambito. Quando la febbre scende dopo un farmaco, il paziente sta meglio. Perché l’avesse, ancora non lo so. Un nuovo tentativo fa qualcosa di simile nel software: attenua il sintomo e permette di continuare a lavorare. Riprendersi non è risolvere.</p>
<p>Il metodo che ne ricavo sta in quattro righe:</p>
<ol>
<li>Annotare in quale fase si è verificato l’errore.</li>
<li>Conservare l’ordine dei tentativi.</li>
<li>Porre una sola domanda precisa.</li>
<li>Cambiare una sola cosa e riprovare.</li>
</ol>
<p>La frase «alla fine è andata» è una buona notizia per chi aspetta la nuova versione. Per chi cerca la causa, è solo un’altra riga nel registro.</p>
<p><em>Un’esperienza personale dalla gestione di un sito web. Il nome Brelunqa è fittizio, e i dettagli che permetterebbero di riconoscere il fornitore sono stati omessi.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'З третього разу вийшло',
            'image_alt' => 'Нічна ущелина з мостом, зламаним посередині. Дві бірюзові світлові дуги згасають у повітрі, третя долітає до ліхтаря на протилежному боці.',
            'excerpt' => 'Три відхилені з’єднання з восьми є корисним повідомленням про помилку, а не частотою відмов системи. А вдала повторна спроба означає відновлення роботи, а не розв’язану проблему.',
            'content' => <<<'HTML'
<p>Вісім спроб, п’ять з’єднань, три відмови. Такий був результат, коли я з’ясовував, чому розгортання вебсайту на сервері інколи не вдається. З’єднання через SSH я пробував одне за одним.</p>
<p>Кортить обчислити відсоток. Три з восьми дають 37,5 %, а число з комою одразу схоже на вимірювання. Воно ним не є. Вісім спроб під час пошуку несправності не скажуть, як часто система відмовляє. Вони скажуть, куди треба дивитися.</p>
<p>Більше за співвідношення сказало місце, де з’єднання обірвалося. Мережеве з’єднання встановлювалося, але сервер закривав його ще до автентифікації з повідомленням <code>Exceeded MaxStartups</code>. До пароля справа взагалі не доходила, а до застосунку й поготів. Слід вів до того, як сервер приймає нові з’єднання.</p>
<p>Постачальникові хостингу, позначу його вигаданою назвою Brelunqa, я надіслав часові позначки, вивід клієнта й послідовність спроб. За кілька днів він відповів, що обмеження діє для кожного користувача окремо, а не спільно для всіх клієнтів. Його значення він не розкрив. Порадив робити між з’єднаннями паузу щонайменше 60 секунд і спробувати ще раз.</p>
<p>Це крок, який можна перевірити. Виправленням він поки не є. Відкритою лишається й одна невідповідність. <a href="https://man.openbsd.org/sshd_config#MaxStartups">Документація OpenSSH</a> описує MaxStartups як межу для одночасних з’єднань, які ще не пройшли автентифікації. Мої спроби йшли одна за одною. Пояснення може бути в налаштуванні сервера, якого я не бачу, і вигадувати його я не буду.</p>
<p>Під час одного з наступних розгортань перед з’єднанням була хвилинна пауза, а сервер усе одно його відхилив. Вдалася лише наступна спроба, через шість секунд. Одне спостереження не спростовує поради. Проте воно нагадує, чому я ще не називаю її виправленням.</p>
<h2>Температура спала</h2>
<p>Моє розгортання вже тоді використовувало єдине з’єднання SSH і після невдачі намагалося встановити його знову. Одне розгортання вдалося лише з третього разу. Наприкінці був успіх, і можна було рухатися далі.</p>
<p>Як лікар я знаю подібний успіх з іншого місця. Коли після ліків спадає температура, пацієнтові легшає. Чому вона піднялася, я від цього ще не знаю. Повторна спроба робить у програмах щось подібне: полегшує симптом і дає змогу працювати далі. Відновлення не є розв’язанням.</p>
<p>Метод, який я з цього виношу, вміщається в чотири рядки:</p>
<ol>
<li>Записати, на якому етапі стався збій.</li>
<li>Зберегти послідовність спроб.</li>
<li>Поставити одне конкретне запитання.</li>
<li>Змінити щось одне і спробувати знову.</li>
</ol>
<p>Фраза «зрештою вийшло» є доброю новиною для того, хто чекає на нову версію. Для того, хто шукає причину, це лише ще один рядок у журналі.</p>
<p><em>Особистий досвід з адміністрування вебсайту. Назва Brelunqa вигадана, а подробиці, за якими можна було б упізнати постачальника, пропущено.</em></p>

HTML,
        ],
    ],
];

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
    'slug' => 'uhrada-este-nie-je-liecba-doma',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-10 12:08:01',
    'image' => 'images/articles/uhrada-este-nie-je-liecba-doma.webp',
    'translations' => [
        'sk' => [
            'title' => 'Úhrada ešte nie je liečba doma',
            'image_alt' => 'Tri oddelené stupne na svetlom stole: fialový oblúk, mosadzný most s medzerami po stranách a tyrkysový domček.',
            'excerpt' => 'Zdravotná poisťovňa potvrdila úhradu domácej hemodialýzy bez doplatku pacienta aj zazmluvnenú sieť pätnástich pracovísk. V príprave na liečbu však bol jediný poistenec. Medzi riadkom v cenníku a fungujúcou starostlivosťou doma stoja ďalšie kroky.',
            'content' => <<<'HTML'
<p>Pri príprave rozhovoru pre odborné periodikum Sermolna som verejnej zdravotnej poisťovni Torvelna poslal otázky o domácej hemodialýze. Nepýtal som sa, či je to dobrý nápad. Zaujímalo ma, čo oddeľuje cenník od praxe: odkedy úhrada platí, kto spĺňa kritériá, kto o zaradení rozhoduje, koľko pracovísk je pripravených a koľko pacientov sa doma skutočne lieči.</p>
<p>V písomnej odpovedi poisťovňa uviedla, že výkon hradí od predchádzajúceho mesiaca bez doplatku pacienta. Jej zazmluvnený partner Nalvekor prevádzkuje 15 dialyzačných stredísk. Do prípravy na domácu liečbu bol zaradený prvý poistenec.</p>
<p>To sú tri odlišné stupne: financovanie, pripravenosť poskytovateľov a skutočná liečba doma. Žiadny z nich nemôže zastupovať ostatné.</p>
<p>Zároveň som požiadal o spresnenie príslušné ministerstvo a vyžiadal si aktuálne údaje o čakacích lehotách na transplantáciu z centrálneho transplantačného registra. Na tieto odpovede stále čakám.</p>
<p>Preto odmietam čítať oznámenie o zavedení úhrady ako správu o tom, že starostlivosť už beží. Hradená cesta stále potrebuje zaškolenie, vhodné domáce podmienky, technickú aj klinickú podporu a pacienta, ktorý ju dokáže bezpečne používať.</p>
<p>Užitočná otázka neznie iba: „Prepláca sa to?“ Znie: „Čo sa ešte musí stať, kým sa liečba dostane k človeku domov?“</p>
<p><em>Ide o redakčnú úvahu o dostupnosti zdravotnej starostlivosti. Názvy Sermolna, Torvelna a Nalvekor, ako aj upravený počet pracovísk a časové zaradenie sú fiktívne náhrady skutočných subjektov a údajov.</em></p>

HTML,
        ],
        'en' => [
            'title' => 'Reimbursement is not yet treatment at home',
            'image_alt' => 'Three separated stages on a sunlit table: a violet archway, a brass bridge with gaps on either side, and a teal house block.',
            'excerpt' => 'The health insurer confirmed reimbursement for home haemodialysis without patient co-payment and a contracted network of fifteen centres. Only one insured patient was in preparation. Further steps still separate a tariff line from care at home.',
            'content' => <<<'HTML'
<p>While preparing an interview for the medical periodical Sermolna, I sent the public health insurer Torvelna a set of questions about home haemodialysis. I did not ask whether the idea was good. I wanted to know what separates a tariff schedule from daily practice: when payment started, who qualifies, who decides on admission, how many centres are ready and how many patients are actually using it at home.</p>
<p>In its written reply, the insurer stated that reimbursement had been active since the previous month without patient co-payment. Its contracted partner Nalvekor operates 15 dialysis centres. The first insured patient was being prepared for home treatment.</p>
<p>Those are three distinct stages: financing, provider readiness and actual treatment at home. None of them should stand in for the others.</p>
<p>I also requested clarification from the health ministry and current transplant waiting-time figures from the central transplant registry. Those replies remain pending.</p>
<p>This is why I resist reading a reimbursement announcement as proof that care is already running. A funded pathway still requires training, suitable home conditions, technical and clinical support and a patient who can use it safely.</p>
<p>The useful question is not just, “Is it covered?” It is, “What still has to happen before the treatment reaches someone at home?”</p>
<p><em>This is an editorial reflection on access to healthcare. The names Sermolna, Torvelna and Nalvekor, along with the adjusted centre count and timeframe, are fictional substitutes for real entities and figures.</em></p>

HTML,
        ],
        'cs' => [
            'title' => 'Úhrada ještě není léčba doma',
            'image_alt' => 'Tři oddělené stupně na světlém stole: fialový oblouk, mosazný most s mezerami po stranách a tyrkysový domek.',
            'excerpt' => 'Zdravotní pojišťovna potvrdila úhradu domácí hemodialýzy bez spoluúčasti pacienta i smluvní síť patnácti pracovišť. V přípravě na léčbu však byl jediný pojištěnec. Mezi položkou v sazebníku a fungující péčí doma stojí další kroky.',
            'content' => <<<'HTML'
<p>Při přípravě rozhovoru pro odborné periodikum Sermolna jsem veřejné zdravotní pojišťovně Torvelna poslal otázky k domácí hemodialýze. Neptal jsem se, zda je to dobrý nápad. Zajímalo mě, co odděluje sazebník od praxe: odkdy úhrada platí, kdo splňuje kritéria, kdo o zařazení rozhoduje, kolik pracovišť je připraveno a kolik pacientů se doma skutečně léčí.</p>
<p>V písemné odpovědi pojišťovna uvedla, že výkon hradí od předchozího měsíce bez spoluúčasti pacienta. Její smluvní partner Nalvekor provozuje 15 dialyzačních středisek. Do přípravy na domácí léčbu byl zařazen první pojištěnec.</p>
<p>To jsou tři odlišné stupně: financování, připravenost poskytovatelů a skutečná léčba doma. Žádný z nich nemůže nahrazovat ostatní.</p>
<p>Současně jsem požádal o upřesnění příslušné ministerstvo a vyžádal si aktuální údaje o čekacích lhůtách na transplantaci z centrálního transplantačního registru. Na tyto odpovědi stále čekám.</p>
<p>Proto odmítám číst oznámení o zavedení úhrady jako zprávu o tom, že péče už běží. Hrazená cesta stále potřebuje zaškolení, vhodné domácí podmínky, technickou i klinickou podporu a pacienta, který ji dokáže bezpečně používat.</p>
<p>Užitečná otázka nezní jen: „Hradí se to?“ Zní: „Co se ještě musí stát, než se léčba dostane k člověku domů?“</p>
<p><em>Jde o redakční úvahu o dostupnosti zdravotní péče. Názvy Sermolna, Torvelna a Nalvekor, stejně jako upravený počet pracovišť a časové zařazení, jsou smyšlené náhrady skutečných subjektů a údajů.</em></p>

HTML,
        ],
        'de' => [
            'title' => 'Erstattung ist noch keine Behandlung zu Hause',
            'image_alt' => 'Drei getrennte Stufen auf einem hellen Tisch: ein violetter Bogen, eine Messingbrücke mit Lücken zu beiden Seiten und ein türkises Hausmodell.',
            'excerpt' => 'Die Krankenkasse bestätigte die Vergütung der Heimhämodialyse ohne Zuzahlung sowie ein Vertragsnetz von fünfzehn Zentren. In Vorbereitung befand sich jedoch erst ein Versicherter. Zwischen Tarifposition und Versorgung zu Hause liegen weitere Schritte.',
            'content' => <<<'HTML'
<p>Bei der Vorbereitung eines Interviews für das Fachblatt Sermolna schickte ich der öffentlichen Krankenkasse Torvelna Fragen zur Heimhämodialyse. Ich fragte nicht, ob die Idee gut sei. Mich interessierte, was den Leistungskatalog von der Praxis trennt: seit wann gezahlt wird, wer die Kriterien erfüllt, wer über die Aufnahme entscheidet, wie viele Zentren bereit sind und wie viele Patientinnen und Patienten sie zu Hause tatsächlich nutzen.</p>
<p>In ihrer schriftlichen Antwort teilte die Kasse mit, die Leistung werde seit dem Vormonat ohne Zuzahlung vergütet. Ihr Vertragspartner Nalvekor betreibt 15 Dialysezentren. Ein erster Versicherter befinde sich in der Vorbereitung auf die Heimbehandlung.</p>
<p>Das sind drei verschiedene Stufen: Finanzierung, Einsatzbereitschaft der Anbieter und tatsächliche Behandlung zu Hause. Keine davon darf als Ersatz für die anderen gelten.</p>
<p>Zugleich bat ich das zuständige Ministerium um Klärung und fragte beim zentralen Transplantationsregister nach aktuellen Wartezeiten für eine Transplantation. Diese Antworten stehen noch aus.</p>
<p>Deshalb wehre ich mich dagegen, die Ankündigung einer Vergütung als Bericht über laufende Versorgung zu lesen. Ein finanzierter Weg braucht weiterhin Schulung, geeignete häusliche Bedingungen, technische wie klinische Unterstützung und einen Menschen, der ihn sicher nutzen kann.</p>
<p>Die sinnvolle Frage lautet nicht nur: „Wird es bezahlt?“ Sie lautet: „Was muss noch geschehen, bevor die Behandlung jemanden zu Hause erreicht?“</p>
<p><em>Dies ist eine redaktionelle Betrachtung über den Zugang zur Gesundheitsversorgung. Die Namen Sermolna, Torvelna und Nalvekor sowie die angepasste Zahl der Zentren und der Zeitrahmen sind fiktive Ersatzangaben für reale Stellen und Zahlen.</em></p>

HTML,
        ],
        'fr' => [
            'title' => 'Le remboursement n’est pas encore le soin à domicile',
            'image_alt' => 'Trois étapes séparées sur une table claire : une arche violette, un pont en laiton avec des vides de chaque côté et une maison turquoise.',
            'excerpt' => 'L’assureur a confirmé le remboursement de l’hémodialyse à domicile sans reste à charge et un réseau conventionné de quinze centres. Un seul assuré était en cours de préparation. D’autres étapes séparent le tarif du soin effectif chez soi.',
            'content' => <<<'HTML'
<p>En préparant un entretien pour la revue médicale Sermolna, j’ai adressé à l’assureur public Torvelna une série de questions sur l’hémodialyse à domicile. Je ne demandais pas si l’idée était bonne. Je voulais savoir ce qui sépare le barème de la pratique : depuis quand le remboursement s’applique, qui répond aux critères, qui décide de l’admission, combien de centres sont prêts et combien de patients l’utilisent réellement chez eux.</p>
<p>Dans sa réponse écrite, l’assureur a indiqué que le remboursement était actif depuis le mois précédent sans reste à charge pour le patient. Son partenaire conventionné Nalvekor exploite 15 centres de dialyse. Un premier assuré était en préparation pour le traitement à domicile.</p>
<p>Ce sont trois stades distincts : le financement, la disponibilité des prestataires et le traitement effectif à domicile. Aucun ne saurait tenir lieu des autres.</p>
<p>J’ai également demandé des précisions au ministère de la Santé et sollicité les délais d’attente actuels pour une greffe auprès du registre central des transplantations. Ces réponses se font toujours attendre.</p>
<p>C’est pourquoi je refuse de lire une annonce de remboursement comme un bilan de mise en œuvre. Une filière financée exige encore une formation, un logement adapté, un appui technique et clinique et un patient capable de l’utiliser en sécurité.</p>
<p>La question utile n’est pas seulement : « Est-ce remboursé ? » Elle est : « Que faut-il encore accomplir avant qu’une personne reçoive ce soin chez elle ? »</p>
<p><em>Il s’agit d’une réflexion éditoriale sur l’accès aux soins. Les noms Sermolna, Torvelna et Nalvekor, ainsi que le nombre ajusté de centres et la période indiquée, sont des substituts fictifs d’organismes et de données réels.</em></p>

HTML,
        ],
        'es' => [
            'title' => 'El reembolso aún no es tratamiento en casa',
            'image_alt' => 'Tres etapas separadas sobre una mesa clara: un arco violeta, un puente de latón con huecos a ambos lados y una casita turquesa.',
            'excerpt' => 'La aseguradora confirmó la cobertura de la hemodiálisis domiciliaria sin copago del paciente y una red concertada de quince centros. Sin embargo, solo había un asegurado en preparación. Entre la tarifa y la atención real en el hogar median más pasos.',
            'content' => <<<'HTML'
<p>Al preparar una entrevista para la publicación médica Sermolna, envié a la aseguradora pública Torvelna varias preguntas sobre la hemodiálisis domiciliaria. No preguntaba si la idea era buena. Quería saber qué separa el catálogo de prestaciones de la práctica: desde cuándo rige el pago, quién cumple los criterios, quién decide la inclusión, cuántos centros están listos y cuántos pacientes la utilizan de verdad en casa.</p>
<p>En su respuesta escrita, la aseguradora indicó que la cobertura estaba vigente desde el mes anterior sin copago para el paciente. Su entidad concertada Nalvekor gestiona 15 centros de diálisis. El primer asegurado se encontraba en fase de preparación para el tratamiento en casa.</p>
<p>Son tres planos distintos: financiación, preparación de los proveedores y tratamiento efectivo en el domicilio. Ninguno debe sustituir a los demás.</p>
<p>También pedí aclaraciones al ministerio de sanidad y solicité datos vigentes de espera para trasplante al registro central de trasplantes. Esas respuestas siguen pendientes.</p>
<p>Por eso me resisto a leer el anuncio de una cobertura como un informe de implantación. Una vía financiada sigue necesitando formación, condiciones adecuadas en la vivienda, apoyo técnico y clínico y un paciente que pueda utilizarla con seguridad.</p>
<p>La pregunta útil no es solo: «¿Está cubierto?». Es: «¿Qué falta todavía para que el tratamiento llegue a casa de una persona?»</p>
<p><em>Se trata de una reflexión editorial sobre el acceso a la atención sanitaria. Los nombres Sermolna, Torvelna y Nalvekor, así como la cifra ajustada de centros y el marco temporal, son sustitutos ficticios de entidades y datos reales.</em></p>

HTML,
        ],
        'pl' => [
            'title' => 'Refundacja to jeszcze nie leczenie w domu',
            'image_alt' => 'Trzy rozdzielone etapy na jasnym stole: fioletowy łuk, mosiężny most z przerwami po obu stronach oraz turkusowy domek.',
            'excerpt' => 'Ubezpieczyciel potwierdził finansowanie hemodializy domowej bez dopłaty pacjenta oraz zakontraktowaną sieć piętnastu ośrodków. W przygotowaniu do terapii był jednak dopiero jeden ubezpieczony. Między pozycją w cenniku a opieką w domu stoją kolejne kroki.',
            'content' => <<<'HTML'
<p>Przygotowując wywiad dla czasopisma medycznego Sermolna, wysłałem publicznemu ubezpieczycielowi zdrowotnemu Torvelna pytania o hemodializę domową. Nie pytałem, czy to dobry pomysł. Interesowało mnie, co dzieli taryfę od praktyki: od kiedy obowiązuje finansowanie, kto spełnia kryteria, kto decyduje o kwalifikacji, ile ośrodków jest gotowych i ilu pacjentów rzeczywiście leczy się w domu.</p>
<p>W pisemnej odpowiedzi ubezpieczyciel podał, że świadczenie finansuje od poprzedniego miesiąca bez dopłaty ze strony pacjenta. Jego zakontraktowany partner Nalvekor prowadzi 15 stacji dializ. Pierwszy ubezpieczony był w trakcie przygotowania do terapii domowej.</p>
<p>To trzy odrębne poziomy: finansowanie, gotowość świadczeniodawców i faktyczne leczenie w domu. Żaden z nich nie może zastępować pozostałych.</p>
<p>Zwróciłem się też o wyjaśnienia do resortu zdrowia oraz o aktualne dane o czasie oczekiwania na przeszczepienie do centralnego rejestru transplantacyjnego. Na te odpowiedzi nadal czekam.</p>
<p>Dlatego nie zgadzam się traktować komunikatu o refundacji jak sprawozdania z wdrożenia. Finansowana ścieżka nadal wymaga przeszkolenia, odpowiednich warunków domowych, wsparcia technicznego i klinicznego oraz pacjenta, który potrafi z niej bezpiecznie korzystać.</p>
<p>Właściwe pytanie nie brzmi wyłącznie: „Czy to jest opłacone?” Brzmi: „Co jeszcze musi się wydarzyć, zanim leczenie trafi do człowieka w domu?”</p>
<p><em>To redakcyjna refleksja o dostępie do opieki zdrowotnej. Nazwy Sermolna, Torvelna i Nalvekor, a także skorygowana liczba ośrodków i ramy czasowe, są fikcyjnymi zamiennikami rzeczywistych podmiotów i danych.</em></p>

HTML,
        ],
        'hu' => [
            'title' => 'A finanszírozás még nem otthoni kezelés',
            'image_alt' => 'Három különálló szakasz egy világos asztalon: lila boltív, két oldalán hézaggal álló sárgaréz híd és türkiz házikó.',
            'excerpt' => 'Az egészségbiztosító megerősítette a beteg önrésze nélküli otthoni hemodialízis finanszírozását és tizenöt központ szerződött hálózatát. Felkészítés alatt azonban egyetlen biztosított állt. A díjtétel és az otthoni ellátás között további lépések vannak.',
            'content' => <<<'HTML'
<p>Amikor a Sermolna szaklap számára készítettem interjút, kérdéseket küldtem a Torvelna közfinanszírozott egészségbiztosítónak az otthoni hemodialízisről. Nem azt kérdeztem, jó ötlet-e. Arra voltam kíváncsi, mi választja el a díjtáblázatot a gyakorlattól: mikortól él a finanszírozás, ki felel meg a feltételeknek, ki dönt a beválasztásról, hány központ áll készen, és hány beteg használja valóban otthon.</p>
<p>Írásbeli válaszában a biztosító közölte, hogy az ellátást az előző hónaptól a beteg által fizetendő önrész nélkül téríti. Szerződött partnere, a Nalvekor 15 dialízisközpontot működtet. Az első biztosított felkészítése zajlott az otthoni kezelésre.</p>
<p>Ez három különböző szint: finanszírozás, szolgáltatói felkészültség és tényleges otthoni kezelés. Egyik sem helyettesítheti a másikat.</p>
<p>Ugyanakkor pontosítást kértem az egészségügyi minisztériumtól, és a szervátültetési várakozási időkre vonatkozó aktuális adatokat kértem a központi transzplantációs nyilvántartástól. Ezekre a válaszokra továbbra is várok.</p>
<p>Ezért nem tekintem a finanszírozás bejelentését a megvalósulásról szóló jelentésnek. A finanszírozott út továbbra is oktatást, megfelelő otthoni körülményeket, műszaki és klinikai támogatást, valamint olyan beteget igényel, aki biztonságosan tudja alkalmazni.</p>
<p>A hasznos kérdés nem csupán az: „Téríti-e a biztosító?” Hanem az: „Minek kell még megtörténnie, mielőtt az ellátás eljut valakihez az otthonába?”</p>
<p><em>Szerkesztői gondolat az egészségügyi ellátáshoz való hozzáférésről. A Sermolna, Torvelna és Nalvekor nevek, valamint a módosított központszám és időkeret valódi szervezetek és adatok fiktív helyettesítői.</em></p>

HTML,
        ],
        'it' => [
            'title' => 'Il rimborso non è ancora la cura a casa',
            'image_alt' => 'Tre tappe separate su un tavolo chiaro: un arco viola, un ponte d’ottone con spazi vuoti ai lati e una casetta turchese.',
            'excerpt' => 'L’assicuratore sanitario ha confermato la copertura dell’emodialisi domiciliare senza quota a carico del paziente e una rete convenzionata di quindici centri. In preparazione c’era però un solo assistito. Tra una voce di tariffario e la cura a domicilio restano altri passaggi.',
            'content' => <<<'HTML'
<p>Mentre preparavo un’intervista per il periodico medico Sermolna, ho inviato all’assicuratore pubblico Torvelna alcune domande sull’emodialisi domiciliare. Non ho chiesto se fosse una buona idea. Volevo capire che cosa separi il tariffario dalla pratica: da quando vale la copertura, chi soddisfa i criteri, chi decide l’ammissione, quanti centri sono pronti e quanti pazienti la stanno usando davvero a casa.</p>
<p>Nella risposta scritta, l’ente ha indicato che il rimborso è attivo dal mese precedente senza quota a carico del paziente. Il partner convenzionato Nalvekor gestisce 15 centri dialisi. Il primo assistito era in preparazione per il trattamento domiciliare.</p>
<p>Sono tre piani diversi: finanziamento, prontezza degli erogatori e cura effettiva a casa. Nessuno dei tre può sostituire gli altri.</p>
<p>Ho inoltre chiesto chiarimenti al ministero competente e dati aggiornati sui tempi di attesa per il trapianto al registro centrale dei trapianti. Quelle risposte restano in sospeso.</p>
<p>Per questo rifiuto di leggere l’annuncio di una copertura come un rapporto di attuazione. Un percorso finanziato richiede pur sempre addestramento, condizioni domestiche idonee, supporto tecnico e clinico e un paziente in grado di utilizzarlo in sicurezza.</p>
<p>La domanda utile non è soltanto: «È coperto?» È: «Che cosa deve ancora accadere prima che la cura arrivi a casa di una persona?»</p>
<p><em>Si tratta di una riflessione editoriale sull’accesso alle cure sanitarie. I nomi Sermolna, Torvelna e Nalvekor, così come il numero adattato di centri e l’arco temporale, sono sostituti fittizi di enti e dati reali.</em></p>

HTML,
        ],
        'uk' => [
            'title' => 'Відшкодування ще не означає лікування вдома',
            'image_alt' => 'Три окремі етапи на світлому столі: фіолетова арка, латунний міст із проміжками по боках і бірюзовий будиночок.',
            'excerpt' => 'Страхова установа підтвердила оплату домашнього гемодіалізу без доплати пацієнта й договірну мережу з п’ятнадцяти центрів. Проте до лікування готували лише одного застрахованого. Між рядком у тарифі та допомогою вдома стоять наступні кроки.',
            'content' => <<<'HTML'
<p>Готуючи інтерв’ю для фахового видання Sermolna, я надіслав державній страховій установі Torvelna запитання про домашній гемодіаліз. Я не питав, чи це вдала ідея. Мене цікавило, що відділяє тариф від практики: відколи діє оплата, хто відповідає критеріям, хто ухвалює рішення про залучення, скільки центрів готові й скільки пацієнтів справді лікуються вдома.</p>
<p>У письмовій відповіді страховик повідомив, що послугу оплачує з попереднього місяця без доплати з боку пацієнта. Його договірний партнер Nalvekor керує 15 діалізними центрами. Першого застрахованого саме готували до домашнього лікування.</p>
<p>Це три різні рівні: фінансування, готовність надавачів і реальне лікування вдома. Жоден із них не може підміняти інші.</p>
<p>Водночас я звернувся по роз’яснення до профільного міністерства та попросив актуальні дані про тривалість очікування на трансплантацію в центральному трансплантаційному реєстрі. Ці відповіді досі не надійшли.</p>
<p>Тому я не готовий сприймати повідомлення про запровадження оплати як звіт про роботу системи. Фінансований шлях усе ще потребує навчання, належних побутових умов, технічної й клінічної підтримки та пацієнта, який зможе безпечно ним користуватися.</p>
<p>Корисне запитання звучить не лише так: «Чи це оплачується?» Воно звучить інакше: «Що ще має статися, перш ніж людина отримає лікування вдома?»</p>
<p><em>Це редакційний роздум про доступність медичної допомоги. Назви Sermolna, Torvelna та Nalvekor, а також змінена кількість центрів і часові межі є вигаданими замінниками реальних установ і показників.</em></p>

HTML,
        ],
    ],
];

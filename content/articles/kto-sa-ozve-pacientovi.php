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
    'slug' => 'kto-sa-ozve-pacientovi',
    'author' => 'MUDr. Ľubomír Polaščín',
    'category' => 'blog',
    'is_top' => 0,
    'published_at' => '2026-12-16 15:29:03',
    'image' => 'images/articles/kto-sa-ozve-pacientovi.webp',
    'translations' => [
        'sk' => [
            'title' => 'Kto sa ozve pacientovi?',
            'image_alt' => 'Papierové lietadielko leží na chodbe nemocnice pred otvorenými dverami.',
            'excerpt' => 'V dokumentácii stojí, že sme pacienta odoslali do transplantačného centra. Pacient zatiaľ čaká, kedy sa mu niekto ozve.',
            'content' => <<<'HTML'
<p>Predstavme si, že sa ma pacient pri ďalšej dialýze opýta, kedy pôjde na vyšetrenie. Otvorím jeho dokumentáciu a poviem mu presný dátum, keď sme odoslali žiadosť. Odpovedal som mu na celkom inú otázku.</p>
<p>Zo sto dospelých, ktorých v americkej štúdii odoslali na posúdenie vhodnosti na transplantáciu obličky, sa približne u 48 začali vyšetrenia, 19 zaradili na čakaciu listinu a desiatim obličku transplantovali. Zakaždým počítame z pôvodnej stovky. Vyše polovice sa teda nedostalo ani na začiatok vyšetrení.</p>
<p>Niekto sa rozhodol nepokračovať. S iným sa centru nepodarilo spojiť. V oboch prípadoch ostane políčko pre dátum prvého vyšetrenia prázdne. Iba v jednom z nich vieme, čo si pacient želá.</p>
<p>Z amerických údajov neviem posúdiť situáciu na Slovensku. Aj u nás by ma však zaujímalo, či centrum žiadosť dostalo a kto zistí, prečo sa vyšetrenia nezačali.</p>
<p>Pacientovi možno ešte neviem povedať, kedy pôjde na vyšetrenie. Mal by som mu vedieť povedať aspoň to, kto sa mu ozve a kedy.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'en' => [
            'title' => 'Who will call the patient?',
            'image_alt' => 'A paper plane lies in a hospital corridor by an open door.',
            'excerpt' => 'The chart says we referred the patient to the transplant center. The patient is still waiting for a call.',
            'content' => <<<'HTML'
<p>Suppose a patient asks me at the next dialysis session when the first appointment will be. I open the chart and give the exact date we sent the referral. I have answered a different question.</p>
<p>For every hundred adults referred for a kidney transplant in a US study, about 48 began evaluation, 19 joined the waiting list and ten received a transplant. Each figure comes from the original hundred. More than half never even began evaluation.</p>
<p>One patient decided to go no further. The center could not reach another. Both charts have a blank where the date of the first appointment should be. Only in one case do we know what the patient wants.</p>
<p>US data cannot tell me how things stand in Slovakia. Here too, I would want to know whether the center got the referral and who will find out why the evaluation never started.</p>
<p>I may not yet be able to give the patient an appointment date. I should at least be able to say who will call and when.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'cs' => [
            'title' => 'Kdo se pacientovi ozve?',
            'image_alt' => 'Na nemocniční chodbě před otevřenými dveřmi leží papírová vlaštovka.',
            'excerpt' => 'V dokumentaci stojí, že jsme pacienta odeslali do transplantačního centra. Pacient zatím čeká, až se mu někdo ozve.',
            'content' => <<<'HTML'
<p>Představme si, že se mě pacient při další dialýze zeptá, kdy půjde na vyšetření. Otevřu dokumentaci a sdělím mu přesné datum, kdy jsme odeslali žádost. Odpověděl jsem na úplně jinou otázku.</p>
<p>Ze sta dospělých odeslaných v americké studii k posouzení vhodnosti k transplantaci ledviny zahájilo vyšetření přibližně 48, na čekací listinu jich zařadili 19 a deseti ledvinu transplantovali. Pokaždé počítáme z původní stovky. Více než polovina se tedy nedostala ani k prvnímu vyšetření.</p>
<p>Jeden pacient se rozhodl nepokračovat. S druhým se centru nepodařilo spojit. U obou zůstane kolonka pro datum prvního vyšetření prázdná. Jen u jednoho víme, co si přeje.</p>
<p>Z amerických údajů nedokážu posoudit situaci na Slovensku. I u nás by mě však zajímalo, zda centrum žádost dostalo a kdo zjistí, proč vyšetření nezačala.</p>
<p>Možná ještě pacientovi nedokážu říct, kdy půjde na vyšetření. Měl bych mu alespoň umět říct, kdo se mu ozve a kdy.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'de' => [
            'title' => 'Wer meldet sich beim Patienten?',
            'image_alt' => 'Ein Papierflieger liegt auf dem Krankenhausflur vor einer offenen Tür.',
            'excerpt' => 'In der Akte steht, dass wir den Patienten ans Transplantationszentrum überwiesen haben. Er wartet noch auf einen Anruf.',
            'content' => <<<'HTML'
<p>Angenommen, ein Patient fragt mich bei der nächsten Dialyse, wann er zur Untersuchung darf. Ich schlage die Akte auf und nenne ihm den genauen Tag, an dem wir die Überweisung abgeschickt haben. Damit habe ich eine ganz andere Frage beantwortet.</p>
<p>Von hundert Erwachsenen, die laut einer US-Studie zur Abklärung einer möglichen Nierentransplantation überwiesen wurden, begannen etwa 48 mit den Untersuchungen, 19 kamen auf die Warteliste und zehn erhielten eine Niere. Bezugsgröße sind jedes Mal dieselben hundert. Bei mehr als der Hälfte begann die Abklärung also gar nicht.</p>
<p>Ein Patient wollte nicht weitermachen. Einen anderen konnte das Zentrum nicht erreichen. Bei beiden bleibt das Feld für das Datum der ersten Untersuchung leer. Nur bei einem wissen wir, was er möchte.</p>
<p>Wie es in der Slowakei aussieht, kann ich aus den US-Daten nicht ableiten. Auch hier möchte ich wissen, ob die Überweisung angekommen ist und wer klärt, warum die Untersuchungen ausgeblieben sind.</p>
<p>Vielleicht kann ich dem Patienten noch keinen Untersuchungstermin nennen. Zumindest sollte ich ihm sagen können, wer sich wann bei ihm meldet.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'fr' => [
            'title' => 'Qui rappellera le patient ?',
            'image_alt' => 'Un avion en papier repose dans un couloir d’hôpital devant une porte ouverte.',
            'excerpt' => 'Le dossier indique que nous avons adressé le patient au centre de transplantation. Il attend toujours un appel.',
            'content' => <<<'HTML'
<p>Imaginons qu’à la séance de dialyse suivante, un patient me demande quand aura lieu son premier examen. J’ouvre son dossier et lui donne la date exacte de l’envoi de la demande. J’ai répondu à une tout autre question.</p>
<p>Dans une étude américaine, sur cent adultes adressés à un centre en vue d’une greffe rénale, environ 48 ont commencé le bilan, 19 ont été inscrits sur liste d’attente et dix ont reçu un greffon. On repart chaque fois des cent mêmes personnes. Plus de la moitié n’ont donc même pas commencé le bilan.</p>
<p>Un patient a choisi de s’arrêter là. Le centre n’a pas réussi à joindre un autre patient. Dans les deux dossiers, la case réservée à la date du premier examen reste vide. Dans un seul des deux cas, on sait ce que souhaite le patient.</p>
<p>Ces données américaines ne me permettent pas de juger de la situation en Slovaquie. Ici aussi, j’aimerais savoir si le centre a reçu la demande et qui cherchera à comprendre pourquoi le bilan n’a pas commencé.</p>
<p>Je ne peux peut-être pas encore donner au patient la date de son examen. Je devrais au moins pouvoir lui dire qui l’appellera et quand.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'es' => [
            'title' => '¿Quién llamará al paciente?',
            'image_alt' => 'Un avión de papel yace en el pasillo de un hospital ante una puerta abierta.',
            'excerpt' => 'En la historia clínica consta que derivamos al paciente al centro de trasplantes. Él sigue esperando una llamada.',
            'content' => <<<'HTML'
<p>Supongamos que en la siguiente sesión de diálisis un paciente me pregunta cuándo será su primera consulta. Abro su historia y le doy la fecha exacta en que enviamos la solicitud. He contestado a otra pregunta.</p>
<p>En un estudio estadounidense, de cada cien adultos derivados para valorar un posible trasplante renal, unos 48 iniciaron la evaluación, 19 entraron en lista de espera y diez recibieron un trasplante. Siempre partimos de las mismas cien personas. Más de la mitad ni siquiera iniciaron la evaluación.</p>
<p>Un paciente decidió no seguir adelante. El centro no logró contactar con otro. En ambos casos queda en blanco la casilla de la fecha de la primera consulta. Solo en uno sabemos qué quiere el paciente.</p>
<p>Los datos estadounidenses no me permiten juzgar la situación en Eslovaquia. También aquí quisiera saber si el centro recibió la solicitud y quién averiguará por qué no empezó la evaluación.</p>
<p>Quizá aún no pueda darle al paciente una fecha para la consulta. Al menos debería poder decirle quién lo llamará y cuándo.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'pl' => [
            'title' => 'Kto zadzwoni do pacjenta?',
            'image_alt' => 'Na szpitalnym korytarzu przed otwartymi drzwiami leży papierowy samolot.',
            'excerpt' => 'W dokumentacji zapisaliśmy, że skierowaliśmy pacjenta do ośrodka transplantacyjnego. Pacjent wciąż czeka na telefon.',
            'content' => <<<'HTML'
<p>Wyobraźmy sobie, że przy kolejnej dializie pacjent pyta mnie, kiedy pójdzie na badania. Otwieram dokumentację i podaję dokładną datę wysłania skierowania. Odpowiedziałem na zupełnie inne pytanie.</p>
<p>W amerykańskim badaniu na sto dorosłych osób skierowanych na badania kwalifikacyjne przed przeszczepieniem nerki około 48 rozpoczęło badania, 19 wpisano na listę oczekujących, a dziesięciu przeszczepiono nerkę. Za każdym razem liczymy od tej samej setki. Ponad połowa nawet nie rozpoczęła badań.</p>
<p>Jeden pacjent postanowił zrezygnować. Z drugim ośrodkowi nie udało się skontaktować. W obu kartach rubryka na datę pierwszego badania pozostaje pusta. Tylko w jednym przypadku wiemy, czego chce pacjent.</p>
<p>Na podstawie danych z USA nie potrafię ocenić sytuacji na Słowacji. Także u nas chciałbym wiedzieć, czy skierowanie dotarło i kto ustali, dlaczego nie rozpoczęto badań.</p>
<p>Być może nie mogę jeszcze podać pacjentowi terminu badania. Powinienem przynajmniej umieć powiedzieć, kto do niego zadzwoni i kiedy.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'hu' => [
            'title' => 'Ki fogja felhívni a beteget?',
            'image_alt' => 'Papírrepülő hever a kórházi folyosón egy nyitott ajtó előtt.',
            'excerpt' => 'A dokumentáció szerint beutaltuk a beteget a transzplantációs központba. Ő még mindig várja, hogy felhívják.',
            'content' => <<<'HTML'
<p>Tegyük fel, hogy a következő dialízis alkalmával a beteg megkérdezi tőlem, mikor mehet vizsgálatra. Kinyitom a kartonját, és napra pontosan megmondom, mikor küldtük el a beutalót. Egészen más kérdésre válaszoltam.</p>
<p>Egy amerikai vizsgálatban száz, veseátültetés előtti kivizsgálásra beutalt felnőtt közül körülbelül 48-nál kezdték meg a kivizsgálást, 19-en kerültek várólistára, tízen kaptak vesét. Mindig ugyanabból a száz emberből indulunk ki. Több mint a felüknél el sem kezdődött a kivizsgálás.</p>
<p>Az egyik beteg úgy döntött, hogy nem folytatja. A másikat a központ nem tudta elérni. Az első vizsgálat időpontjának helye mindkét kartonon üres. Csak az egyik betegről tudjuk, mit szeretne.</p>
<p>Az amerikai adatokból nem tudom megítélni a szlovákiai helyzetet. Itthon is érdekelne, hogy megérkezett-e a beutaló, és ki jár utána, miért maradt el a kivizsgálás.</p>
<p>Lehet, hogy a vizsgálat időpontját még nem tudom megmondani a betegnek. Azt legalább tudnom kellene, hogy ki és mikor fogja felhívni.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'it' => [
            'title' => 'Chi chiamerà il paziente?',
            'image_alt' => 'Un aeroplano di carta è a terra nel corridoio di un ospedale davanti a una porta aperta.',
            'excerpt' => 'In cartella risulta che abbiamo inviato il paziente al centro trapianti. Lui aspetta ancora una telefonata.',
            'content' => <<<'HTML'
<p>Immaginiamo che alla seduta di dialisi successiva un paziente mi chieda quando farà la prima visita. Apro la cartella e gli dico il giorno esatto in cui abbiamo spedito la richiesta. Ho risposto a un’altra domanda.</p>
<p>In uno studio statunitense, su cento adulti inviati per valutare l’idoneità al trapianto renale, circa 48 hanno iniziato gli accertamenti, 19 sono entrati in lista d’attesa e dieci hanno ricevuto un trapianto. Si parte ogni volta dalle stesse cento persone. Più della metà non ha nemmeno iniziato gli accertamenti.</p>
<p>Un paziente ha deciso di fermarsi. Il centro non è riuscito a contattarne un altro. In entrambe le cartelle lo spazio per la data della prima visita resta vuoto. Solo in un caso sappiamo cosa desidera il paziente.</p>
<p>Dai dati americani non posso giudicare la situazione in Slovacchia. Anche qui vorrei sapere se il centro ha ricevuto la richiesta e chi cercherà di capire perché gli accertamenti non sono iniziati.</p>
<p>Forse non posso ancora dare al paziente la data della visita. Dovrei almeno sapergli dire chi lo chiamerà e quando.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
        'uk' => [
            'title' => 'Хто зателефонує пацієнтові?',
            'image_alt' => 'На підлозі лікарняного коридору перед відчиненими дверима лежить паперовий літачок.',
            'excerpt' => 'У медичній картці записано, що ми направили пацієнта до центру трансплантації. Він досі чекає на дзвінок.',
            'content' => <<<'HTML'
<p>Уявімо, що під час наступного сеансу діалізу пацієнт запитує мене, коли він піде на обстеження. Я відкриваю картку й називаю точну дату, коли ми надіслали направлення. Я відповів на зовсім інше запитання.</p>
<p>За даними американського дослідження, зі ста дорослих, яких направили для оцінки можливості трансплантації нирки, близько 48 розпочали обстеження, 19 потрапили до списку очікування, десятьом пересадили нирку. Щоразу йдеться про тих самих сто людей. Понад половина навіть не розпочала обстеження.</p>
<p>Один пацієнт вирішив не продовжувати. З іншим центру не вдалося зв’язатися. В обох картках графа для дати першого обстеження порожня. Лише в одному випадку ми знаємо, чого хоче пацієнт.</p>
<p>За американськими даними я не можу оцінити ситуацію у Словаччині. У нас я теж хотів би знати, чи отримав центр направлення і хто з’ясує, чому обстеження не розпочалося.</p>
<p>Можливо, я ще не можу назвати пацієнтові дату обстеження. Принаймні я мав би сказати йому, хто і коли зателефонує.</p>
<p><small><em>Conor B. Donnelly, Suhani S. Patel, Syed Ali Husain, Sommer E. Gentry, Rachel E. Patzer, Bonnie E. Lonze, Sunjae Bae, David Axelrod, Babak J. Orandi, Mara A. McAdams-DeMarco, Dorry L. Segev, Allan B. Massie, Michal A. Mankowski. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847443/">Evaluating Barriers to Kidney Transplantation in the United States</a>. J Am Soc Nephrol. 2026;37(12):2731-2741. <a href="https://doi.org/10.1681/ASN.0000001162">DOI 10.1681/ASN.0000001162</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42322663/">PubMed</a>.</em></small></p>
HTML,
        ],
    ],
];

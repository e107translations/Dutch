<?php
/*
 * e107 website system
 *
 * Copyright (C) 2008-2026 e107 Inc (e107.org)
 * Released under the terms and conditions of the
 * GNU General Public License (http://www.gnu.org/licenses/gpl.txt)
 *
 * Admin Language File: Privacy
 *
 */
define('LAN_PRIVACY_TIER', 'Privacyniveau');
define('LAN_PRIVACY_TIER_HELP', 'Het privacyniveau heeft betrekking op de verzoeken die e107 zelf verstuurt naar e107.org en naar de downloadsites van het e107-project. Het heeft op niets anders betrekking.');
define('LAN_PRIVACY_TIER_FUNCTIONAL', 'Functioneel');
define('LAN_PRIVACY_TIER_FUNCTIONAL_HELP', 'e107 legt contact met e107.org en de downloadsites van het e107-project wanneer een beheerder een actie uitvoert waarvoor dit vereist is, en tevens automatisch voor de onderdelen die hieronder zijn ingeschakeld.');
define('LAN_PRIVACY_TIER_DARK', 'Dark');
define('LAN_PRIVACY_TIER_DARK_HELP', 'e107 neemt nooit contact op met e107.org of de downloadsites van het e107-project, ongeacht welke opties hieronder zijn ingeschakeld of waar een beheerder om vraagt. Functionaliteiten die hiervan afhankelijk zijn, zullen niet langer werken; denk hierbij aan het controleren op updates en het zoeken naar plug-ins, thema\'s en taalpakketten.');
define('LAN_PRIVACY_TIER_REFUSED', 'Er is niets opgeslagen: kies een van de vermelde privacyniveaus.');
define('LAN_PRIVACY_SET_IN_PREFERENCES', 'In te stellen via [Beheer -> Voorkeuren -> Geavanceerde functies].');
define('LAN_PRIVACY_STATE_ALLOWED', 'Toegestaan');
define('LAN_PRIVACY_STATE_DARK', 'Uit: Dark niveau');
define('LAN_PRIVACY_STATE_SWITCHED_OFF', 'Automatisch: uit');
define('LAN_PRIVACY_LAST_ATTEMPT', 'Laatste poging');
define('LAN_PRIVACY_NONE_RECORDED', 'Geen opgenomen');
define('LAN_PRIVACY_ATTEMPT_SUCCEEDED', 'Geslaagd');
define('LAN_PRIVACY_ATTEMPT_FAILED', 'Mislukt');
define('LAN_PRIVACY_REASON_DNS', 'Een naam opzoeken (DNS) mislukt.');
define('LAN_PRIVACY_REASON_CONNECT', 'Er kon geen verbinding worden geopend.');
define('LAN_PRIVACY_REASON_TIMEOUT', 'Het verzoek is verlopen.');
define('LAN_PRIVACY_REASON_TLS', 'De beveiligde verbinding (TLS) is mislukt.');
define('LAN_PRIVACY_REASON_HTTP', 'Het antwoord kwam met HTTP-status [x].');
define('LAN_PRIVACY_REASON_EMPTY', 'Het antwoord was leeg');
define('LAN_PRIVACY_REASON_UNRESOLVED', 'De naam van het adres kon niet worden opgezocht, of het adres verwijst naar een locatie waarvandaan e107 geen gegevens kan ophalen, zoals een privénetwerk.');
define('LAN_PRIVACY_REASON_FAILED', 'Er zijn geen verdere details beschikbaar.');
define('LAN_PRIVACY_CONNECTIVITY', 'Verbinding met e107.org');
define('LAN_PRIVACY_CONNECTIVITY_LAST_SUCCESS', 'Laatste geslaagde contact met e107.org');
define('LAN_PRIVACY_CONNECTIVITY_TEST', 'Test nu');
define('LAN_PRIVACY_CONNECTIVITY_TEST_HELP', 'Verstuurt één controle op core updates naar e107.org en toont het resultaat daarvan.');
define('LAN_PRIVACY_CONNECTION_CONFIRMED', 'Verbinding met e107.org bevestigd.');
define('LAN_PRIVACY_CONNECTION_TEST_FAILED', 'Het testverzoek aan e107.org is mislukt.');
define('LAN_PRIVACY_CONNECTION_BLOCKED', 'Uitgaande verzoeken naar e107.org worden door uw host geblokkeerd. Uw selectie is opgeslagen, maar er zal niets e107.org bereiken totdat de verbinding is hersteld.');
define('LAN_PRIVACY_CONTACTS', 'Wat e107 contacteert');
define('LAN_PRIVACY_CONTACTS_INTRO', 'Dit zijn de verzoeken die e107 zelf verstuurt naar e107.org en naar de downloadsites van het e107-project. Bij elk van deze verzoeken kan de server het IP-adres zien van waaruit deze site verbinding maakt – zoals bij elk verzoek het geval is. Er wordt geen informatie over de naam of het webadres van deze site meegestuurd; in de lijst staat precies welke gegevens wél worden verzonden.');
define('LAN_PRIVACY_CONTACTS_REQUEST', 'Verzoek');
define('LAN_PRIVACY_CONTACTS_ADDRESS', 'Adres');
define('LAN_PRIVACY_CONTACTS_SENDS', 'Wat wordt verzonden');
define('LAN_PRIVACY_CONTACTS_TRIGGER', 'Wanneer het wordt verzonden');
define('LAN_PRIVACY_NOT_GOVERNED', 'Het privacyniveau heeft geen invloed op de volgende zaken. e107 maakt verbinding met de externe diensten die door een beheerder zijn geconfigureerd – zoals een mailserver, een inlogprovider of de websites die door de \'Newsfeeds\'-plugin worden uitgelezen – precies zoals deze zijn ingesteld; wijzigingen in deze configuraties dienen te worden doorgevoerd op de plek waar ze oorspronkelijk zijn opgezet. Welke elementen de browser van een bezoeker inlaadt – denk aan bibliotheken, lettertypes, ingesloten video\'s of sociale widgets – hangt af van de gebruikte thema\'s, plugins en content, en van de vraag of de eigen bibliotheken van e107 worden geladen via een \'Content Delivery Network\' (CDN). Dit laatste kan worden ingesteld via Beheer (Admin) -> Voorkeuren (Preferences) -> Bibliotheken (Libraries). Verzoeken die door een plugin of thema zelfstandig worden gedaan, vallen onder de controle van die specifieke plugin of dat thema.');
define('LAN_PRIVACY_UPDATE_CHECK_LABEL', 'Controle op Core update');
define('LAN_PRIVACY_UPDATE_CHECK_PURPOSE', 'Controleert of er een nieuwere versie van e107 beschikbaar is.');
define('LAN_PRIVACY_UPDATE_CHECK_SENDS', 'Niets, of het updatekanaal wanneer dit \'Development Preview\' is.');
define('LAN_PRIVACY_UPDATE_CHECK_TRIGGER', 'Een geplande taak, indien een beheerder deze heeft ingesteld om e107.org te controleren op updates voor de core software. Automatisch: elke beheerpagina, zodra het opgeslagen resultaat verouderd is');
define('LAN_PRIVACY_UPDATE_CHECK_SWITCH_LABEL', 'Core update controle');
define('LAN_PRIVACY_UPDATE_CHECK_SWITCH_PURPOSE', 'Informeert beheerders wanneer er een nieuwere versie van e107 beschikbaar is.');
define('LAN_PRIVACY_NEWS_FEED_LABEL', 'e107 nieuws feed');
define('LAN_PRIVACY_NEWS_FEED_PURPOSE', 'Levert het e107-nieuws voor het dashboard.');
define('LAN_PRIVACY_NEWS_FEED_SENDS', 'Niets.');
define('LAN_PRIVACY_NEWS_FEED_TRIGGER', 'Automatisch: het dashboard, zodra de opgeslagen kopie van het e107-nieuws verouderd is.');
define('LAN_PRIVACY_NEWS_FEED_SWITCH_LABEL', 'e107 nieuws op het dashboard');
define('LAN_PRIVACY_NEWS_FEED_SWITCH_PURPOSE', 'Toont het laatste nieuws van e107.org op het dashboard.');
define('LAN_PRIVACY_PLUGIN_FEED_LABEL', 'Plugin news feed');
define('LAN_PRIVACY_PLUGIN_FEED_PURPOSE', 'Levert het nieuws over plug-ins voor het dashboard.');
define('LAN_PRIVACY_PLUGIN_FEED_SENDS', 'Dat het nieuws over plug-ins wil, en hoeveel items.');
define('LAN_PRIVACY_PLUGIN_FEED_TRIGGER', 'Automatisch: het dashboard, zodra de opgeslagen kopie van het plugin-nieuws verouderd is.');
define('LAN_PRIVACY_PLUGIN_FEED_SWITCH_LABEL', 'Plugin nieuws op het dashboard');
define('LAN_PRIVACY_PLUGIN_FEED_SWITCH_PURPOSE', 'Toon plugin nieuws van e107.org op het dashboard.');
define('LAN_PRIVACY_THEME_FEED_LABEL', 'Thema nieuws feed');
define('LAN_PRIVACY_THEME_FEED_PURPOSE', 'Levert het themanieuws voor het dashboard.');
define('LAN_PRIVACY_THEME_FEED_SENDS', 'Dat het themanieuws wil, en hoeveel items.');
define('LAN_PRIVACY_THEME_FEED_TRIGGER', 'Automatisch: het dashboard, zodra de opgeslagen kopie van het themanieuws verouderd is.');
define('LAN_PRIVACY_THEME_FEED_SWITCH_LABEL', 'Themanieuws op het dashboard');
define('LAN_PRIVACY_THEME_FEED_SWITCH_PURPOSE', 'Toont themanieuws van e107.org op het dashboard.');
define('LAN_PRIVACY_ADDON_CATALOGUE_LABEL', 'Plugin en themae catalogus');
define('LAN_PRIVACY_ADDON_CATALOGUE_PURPOSE', 'Geeft een overzicht van de plug-ins en thema\'s die e107.org aanbiedt (via de functies \'Plug-ins zoeken\' en \'Thema\'s zoeken\') en meldt aan het dashboard voor welke geïnstalleerde items een nieuwere versie beschikbaar is.');
define('LAN_PRIVACY_ADDON_CATALOGUE_SENDS', 'Het gaat hierbij om de keuze voor plug-ins of thema\'s, het aantal resultaten en de positie in de lijst, evenals de zoektermen en de categorie die door een beheerder zijn geselecteerd. Daarnaast kan het een e107.org-accountsleutel bevatten; deze kan uitsluitend door een plug-in of aangepaste code worden ingesteld – e107 zelf doet dit nooit.');
define('LAN_PRIVACY_ADDON_CATALOGUE_TRIGGER', 'Een beheerder opent of doorzoekt \'Plugins zoeken\' (Find Plugins) of \'Thema\'s zoeken\' (Find Themes). Automatisch: de controle op updates voor add-ons op het dashboard van een hoofdbeheerder, zodra het eerder opgeslagen resultaat verouderd is.');
define('LAN_PRIVACY_ADDON_CATALOGUE_SWITCH_LABEL', 'Controle op updates voor add-ons');
define('LAN_PRIVACY_ADDON_CATALOGUE_SWITCH_PURPOSE', 'Geeft op het dashboard aan de hoofdbeheerders door wanneer er op e107.org een nieuwere versie beschikbaar is van een geïnstalleerde plugin of thema.');
define('LAN_PRIVACY_ADDON_DOWNLOAD_LABEL', 'Plugin of thema download');
define('LAN_PRIVACY_ADDON_DOWNLOAD_PURPOSE', 'Haalt een plugin of thema op dat door een beheerder is gekozen voor installatie.');
define('LAN_PRIVACY_ADDON_DOWNLOAD_SENDS', 'Het nummer en de downloadgegevens van de add-on, zoals vermeld in de catalogus, evenals de aanduiding of het een plugin of een thema betreft. Daarnaast kan het een e107.org-accountsleutel bevatten – die uitsluitend door een plugin of aangepaste code kan worden ingesteld – evenals cookies die e107 voor de betreffende host heeft opgeslagen.');
define('LAN_PRIVACY_ADDON_DOWNLOAD_TRIGGER', 'Een beheerder die een plugin of thema downloadt via \'Plugins zoeken\', \'Thema\'s zoeken\' of een melding over een update voor een add-on.');
define('LAN_PRIVACY_LANGUAGE_PACK_LIST_LABEL', 'Taalpakket lijst');
define('LAN_PRIVACY_LANGUAGE_PACK_LIST_PURPOSE', 'Geeft een overzicht van de taalpakketten die voor deze versie van e107 zijn gemaakt.');
define('LAN_PRIVACY_LANGUAGE_PACK_LIST_SENDS', 'Het versienummer van deze nu actieve draaiend.');
define('LAN_PRIVACY_LANGUAGE_PACK_LIST_TRIGGER', 'Een beheerder die de pagina \'Taalpakketten\' (Language-Packs) onder \'Taal\' (Language) opent, of die daarvandaan een pakket downloadt.');
define('LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_LABEL', 'Taalpakket download');
define('LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_PURPOSE', 'Haalt een door een beheerder gekozen taalpakket op, vanaf het adres dat in de lijst met taalpakketten daarvoor wordt aangegeven.');
define('LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_SENDS', 'Niets anders dan het adres van het pakket uit de lijst, en eventuele cookies die e107 voor de host heeft opgeslagen.');
define('LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_TRIGGER', 'Een beheerder die een pakket downloadt op de pagina \'Taalpakketten\' (Language-Packs) onder \'Taal\' (Language).');
define('LAN_PRIVACY_GITHUB_SYNC_LABEL', 'Synchroniseer met GitHub');
define('LAN_PRIVACY_GITHUB_SYNC_PURPOSE', 'Haalt de meest recente ontwikkelcode van het e107-project op, om daarmee de bestanden van deze site te overschrijven.');
define('LAN_PRIVACY_GITHUB_SYNC_SENDS', 'Niets anders dan eventuele cookies die e107 voor de host heeft opgeslagen.');
define('LAN_PRIVACY_GITHUB_SYNC_TRIGGER', 'Een beheerder overschrijft de bestanden van deze site vanuit de database – via de synchronisatiefunctie met GitHub die in de ontwikkelaarsmodus beschikbaar is.');

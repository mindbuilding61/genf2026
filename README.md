Sitepackage for the project "Genf"
==============================================================

## Content Animations statt Hover-Bewegungen

Die alten Bild-Zooms für c12–c14 in customstyles.css und das Anheben der
Visit-OWL-Themenkarten sind entfernt. Links behalten ihre Hover-Markierung.

Für redaktionell wählbare Scroll-Animationen baschte/content-animations ^2.7
im jeweiligen TYPO3-Projekt installieren und das Site-Set **Genf mit Content
Animations** (mindbuilding/genf2026-content-animations) statt des einfachen
Genf-Sets auswählen. Es lädt die Fluid-Styled-Content-Integration und übernimmt
sie auch für alle Genf-Container. Keine zusätzliche klassische Einbindung von
Fluid Styled Content oder Genf verwenden, die lib.contentElement zurücksetzt.

Die Erweiterung verwaltet AOS; die alten Genf-AOS-Dateien werden in diesem Set
nicht zusätzlich geladen. Bei reduzierter Bewegung bleiben Inhalte sichtbar
und unbewegt. Bestehende Inhalte erhalten nicht automatisch eine Animation.
Animation, Dauer und Verzögerung werden pro Inhaltselement im Backend gepflegt.

## Eulen im Megamenü

Das allgemeine Genf-Menü verwendet neutrale grüne Punkte. Nur mit dem optionalen
Site-Set **Visit OWL: Eulen im Menü** (mindbuilding/visit-owl) werden daraus
kleine grüne Eulen. Das vereinfachte SVG bleibt bei 18 px erkennbar.
Es wird lokal als dekorativer CSS-Hintergrund geladen; die vorhandene
Ausblendung für Screenreader bleibt erhalten. Das Symbol wird auch im
mobilen Menü angezeigt. Die Datei liegt unter Resources/Public/Icons/menu-owl.svg.

## Favicon

Unter den Website-Einstellungen des Genf-Sets in **Grundwerte > Favicon-Pfad**
wird der Pfad inklusive Dateiname eingetragen, beispielsweise
`fileadmin/icons/favicon.ico`. Die Datei zuvor über die Dateiliste hochladen.
Der bisherige Standard `EXT:genf2026/Resources/Public/Icons/favicon.ico` bleibt
erhalten. Klassische Installationen verwenden dieselbe Einstellung
`plugin.genf.vorgaben.favicon` im Konstanten-Editor.

Die Einstellung wird direkt für `page.shortcutIcon` verwendet. Nach einer
Änderung den TYPO3-Cache leeren; Browser speichern Favicons gegebenenfalls
zusätzlich zwischen.

## Bearbeitbare Visit-OWL-Startseite

Die Startseite verwendet ausschließlich die vorhandenen Genf-Container sowie
Standard-Inhaltselemente Text & Medien, Bilder und Menü ausgewählter Seiten.
Die Gestaltung liegt in Resources/Public/Css/visitowl-home.css. Die zugehörigen
Rahmen stehen unter Erscheinungsbild > Rahmen im Bereich Visit OWL zur Auswahl.

- Auftakt: Zweispalter 50/50 mit Auftakttext und Landschaftsbild.
- Themen: Einspalter mit Abschnittsüberschrift und verschachteltem Dreispalter.
- Themenbox: Zweispalter 50/50 mit Abschnittsüberschrift und Themenliste.
- Orte: Einspalter mit Abschnittsüberschrift und Menü ausgewählter Seiten.

Überschriften werden im normalen Überschrift-Feld gepflegt. Bei Auftakttext und
Abschnittsüberschrift ist der erste Absatz im Textfeld die kleine Themenzeile,
der zweite der Einführungstext. Ein weiterer Absatz kann normale Editor-Links
enthalten. Themenkarten verwenden eine Überschrift, ein Bild und zwei Absätze:
Beschreibung und verlinkter Aktionstext. Die Themenlinks sind eine Aufzählung
mit Links. Das Ortsmenü wird über die Seitenauswahl gepflegt.

Die Landschaft und Themenicons liegen als SVG-Vorlagen im Sitepackage; für die
redaktionelle Nutzung werden Kopien in der Dateiliste referenziert. Bilder,
Alternativtexte und Bildunterschriften sind reguläre FAL-Referenzen und lassen
sich über das Backend ersetzen. Keine HTML-Inhaltselemente oder Datenbank-
Schemaänderungen sind erforderlich. Ohne einen Visit-OWL-Rahmen bleiben
bestehende Inhaltselemente und Container unverändert.

## Bildvergrößerung (Lightbox)

Bei TYPO3-Bildern mit aktiviertem **Bei Klick vergrößern** öffnet sich die
Vergrößerung über der aktuellen Seite. Ein weicher Übergang und ein dunkler
Hintergrund ersetzen das bisherige Popup-Fenster.

- Schließen mit ×, Escape oder Klick auf den Hintergrund.
- Pfeile und Pfeiltasten wechseln zwischen Bildern desselben Inhaltselements.
- Tab bleibt im Dialog; nach dem Schließen kehrt der Fokus zum Bildlink zurück.
- Bildunterschrift bzw. Alternativtext wird als Beschreibung angezeigt.
- Die Systemeinstellung für reduzierte Bewegung wird berücksichtigt.
- Deutsch und Englisch werden anhand der Seitensprache unterstützt.

Die Umsetzung verwendet das native HTML-dialog-Element, eigene CSS-/JS-Dateien
und keine externe Bibliothek oder CDN. Direkte Bildlinks bleiben ohne JavaScript
erreichbar. Explizite Bild-Verlinkungen haben weiterhin Vorrang; nur Links mit
der Klasse genf-lightbox werden übernommen. Individuelle Mask-/Fluid-Templates
müssen die TYPO3-Vergrößerung bzw. entsprechend markierte Bildlinks ausgeben.

Aktivierung ist sowohl für klassisches TypoScript als auch das Genf-Site-Set
vorkonfiguriert. Bestehende projektspezifische Overrides der Einstellungen
styles.content.textmedia.linkWrap.lightboxEnabled / lightboxCssClass müssen
gegebenenfalls angepasst werden. Eine andere Lightbox sollte nicht gleichzeitig
dieselben Bildlinks übernehmen.

Geprüft: TYPO3-13.4.40- und TYPO3-14.3.12-TypoScript für direkte Bildlinks,
deaktivierte Popups und Gruppierung; Site-Set-YAML und klassische Konstanten.
Chrome-Bedienungstest: Galerie, Escape, Hintergrund, Tastaturfokus,
Ladefehler, Smartphone-Breite und reduzierte Bewegung. JavaScript-Syntax,
Composer und Diff-Prüfung bestanden. Vollständiger Test mit einer TYPO3-Seite
und echten FAL-Bilddatensätzen sowie Safari/Firefox steht noch aus.

Referenz: [TYPO3 imageLinkWrap](https://docs.typo3.org/m/typo3/reference-typoscript/13.4/en-us/Functions/Imagelinkwrap.html).

## Responsive Container

Im Inhaltselement-Assistenten stehen unter **Genf – Responsive Container**
acht zusätzliche Layouts zur Verfügung:

- `genf-1col`: Einspalter
- `genf-2cols-50-50`: Zweispalter 50/50
- `genf-2cols-33-67`: Zweispalter 1/3 und 2/3
- `genf-2cols-67-33`: Zweispalter 2/3 und 1/3
- `genf-2cols-25-75`: Zweispalter 1/4 und 3/4
- `genf-2cols-75-25`: Zweispalter 3/4 und 1/4
- `genf-3cols`: drei gleiche Spalten
- `genf-4cols`: vier gleiche Spalten

Unter 768 px stehen alle Spalten in redaktioneller Reihenfolge untereinander.
Ab 768 px gelten die angegebenen Verhältnisse. Der Abstand beträgt 1,5 rem.
Die eigene CSS-Datei verwendet CSS Grid und beeinflusst den bisherigen
Bootstrap-Zweispalter nicht.

Die neuen Container verwenden colPos 210–213 innerhalb ihres jeweiligen
Elterncontainers. Diese Werte dürfen zwischen Containertypen wiederverwendet
werden; b13/container ordnet die Kinder zusätzlich über tx_container_parent zu.
Es gibt keine Einschränkung auf bestimmte Inhaltstypen.

Der bestehende `b13-2cols-with-header-container`, sein Fluid-Template,
seine TypoScript-Konfiguration und colPos 200–202 bleiben unverändert.
Bestehende Elemente werden nicht umgewandelt; es ist keine Datenmigration nötig.
Das statische TypoScript bzw. das Genf-Site-Set muss eingebunden sein.

### Kompatibilität und Prüfung

Composer unterstützt weiterhin TYPO3 ^13.4 / ^14.3 und b13/container ^3.2 / ^4.0.
Verwendet werden die gemeinsamen APIs ContainerConfiguration, setGroup, setIcon
und ContainerProcessor. Die eigene Assistenten-Gruppe wird über die TCA-API
addTcaSelectItemGroup registriert; b13 registriert die Icons.

Lokal geprüft mit PHP 8.4:

- TYPO3 13.4.40 + b13/container 3.2.0: alle neun TCA-Registrierungen,
  unveränderte Bestandsregistrierung, acht Fluid-Templates mit gerenderten
  Kindinhalten, Spaltenzuordnung und gültige SVG-Dateien.
- TYPO3 14.3.12 + b13/container 4.1.3: dieselben Prüfungen.
- Chrome: alle acht Layouts bei 375, 767, 768, 1024 und 1440 px;
  Stapelung und Spaltenverhältnisse über gemessene Elementpositionen geprüft.
- Composer-Validierung, PHP-Syntax und git diff --check.

Die Fluid-Prüfung verwendet ein minimales Testlayout für die Main-Section.
Ein vollständiger TYPO3-Backend-/Frontend-Test mit Datenbank, Sprachvarianten
und Workspaces steht noch aus. Es wurden keine Live-Dateien verändert.

Quellcode-Referenzen:
[b13 3.2](https://github.com/b13/container/tree/3.2.0),
[b13 4.1](https://github.com/b13/container/tree/4.1.3).

### Webgo visitowl nach Freigabe und Merge in main

Die Installation verwendet bereits dev-main. Erst nach dem Merge ausführen:

```bash
cd "$HOME/www/visitowl"
/opt/alt/php84/usr/bin/php "$HOME/bin/composer.phar" update mindbuilding/genf2026 --dry-run
/opt/alt/php84/usr/bin/php "$HOME/bin/composer.phar" update mindbuilding/genf2026
/opt/alt/php84/usr/bin/php vendor/bin/typo3 extension:setup
/opt/alt/php84/usr/bin/php vendor/bin/typo3 cache:flush
/opt/alt/php84/usr/bin/php "$HOME/bin/composer.phar" show mindbuilding/genf2026
```

Die neue Source-Referenz muss vom bisherigen Commit
`6654d27999a8bd27d530c9f8ade300f4641b6150` abweichen und dem freigegebenen
Stand entsprechen. Kein pauschales Composer-Update und keine manuellen
Änderungen unter vendor erforderlich.

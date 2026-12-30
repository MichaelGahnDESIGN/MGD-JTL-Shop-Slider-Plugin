# Änderungen

## [2.5.12] - 2026-12-30

- Baukasten 1.37.0: Updates kommen jetzt direkt von theme.michael-gahn.de. Automatische Updates sind aus, bis du sie mit deinem Konto einschaltest. Von Hand aktualisieren geht immer ohne Konto.

## [2.5.11] - 2026-12-25

- Baukasten 1.34.0: Updates tragen jetzt ein digitales Wasserzeichen, damit Originaldateien erkennbar bleiben. Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.5.10] - 2026-12-24

- Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (siehe LICENSE und README). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.5.9] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.5.8] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.5.7] - 2026-12-13

- Neues Design für MGD Tools: übersichtlicher Lizenz-Bereich mit „Dein Stand“. Baukasten 1.24.0.

## [2.5.6] - 2026-12-12

- Baukasten 1.23.0, Aufräumarbeiten. Bei JTL-Shop ändert sich nur die Baukasten-Nummer.

## [2.5.5] - 2026-12-03

- Einheitlicher Seitenkopf, Lizenzkarte mit Free-Schlüssel, Farben nur Schwarz/Weiß/Rot (Baukasten 1.22.1).
- Rahmenfarbe des Sliders ist jetzt neutrales Grau (passt zu Schwarz/Weiß/Rot). Das OPC-Portlet steht jetzt in der Gruppe „MGD Tools“.

## [2.5.4] - 2026-12-03

- Ruhigeres MGD-Design, eigene Primärfarbe hell und dunkel lesbar (Baukasten 1.21.9).

## [2.5.3] - 2026-12-03

- Dunkel-Modus: Fokusrahmen im Katalog gut sichtbar (Baukasten 1.21.6).

## [2.5.2] - 2026-12-03

- Dunkel-Modus: Knöpfe auch unter der Maus gut lesbar (Baukasten 1.21.4).

## [2.5.1] - 2026-12-03

- Dunkel-Modus: alle Knöpfe und Schilder gut lesbar, Umschalter größer (Baukasten 1.21.2).

## [2.5.0] - 2026-12-03

- Einheitliches MGD-Design mit Hell/Dunkel und Umschalter, Konto-Karte ganz oben (Baukasten 1.21.1).

## [2.4.0] - 2026-12-02

- Neue Karte Konto: Shop mit dem Kundenkonto auf theme.michael-gahn.de verbinden (Baukasten 1.20.0).

## [2.2.0] - 2026-11-28

- Baukasten 1.17.0: Farbwähler, Updater und Weitere Plugins verbessert.

## [2.1.4] - 2026-11-27

- Kit 1.16.1: inaktive Plugins in der Übersicht, Weitere Plugins vollständig.

## [2.1.1] - 2026-11-25

- Aktueller Baukasten, einheitliche Version.

## 1.6.0

- Brückenversion: Das Plugin nutzt jetzt den gemeinsamen Baukasten von theme.michael-gahn.de (Ordner `Kit/`).
- Neuer Reiter „Übersicht“ mit Info, Updates, Weitere Plugins und dem Schalter „Installation melden“. Er ersetzt den alten Reiter „Updates“. Neuer Reiter „Weitere Plugins“.
- Der alte Update-Code im Ordner `src/Update` und `src/Install` wird nicht mehr angemeldet. Er bleibt noch liegen und fliegt in der Endversion raus.
- Die Installation meldet sich bei Installieren, Aktivieren und Update, dann höchstens einmal am Tag im Admin. Beim Deinstallieren wird der Eintrag auf der Plattform gelöscht.
- Die alte Installations-Kennung wird automatisch übernommen. Die Einstellungen bleiben.
- Beim Update meldet die Installation gleich die neue Version (nicht erst am nächsten Tag).
- Der Slider selbst ist unverändert.

## 1.5.1

- Fix: Beim Update hat die Install-Meldung noch die alte Versionsnummer geschickt (das Plugin-Objekt kennt in dem Moment noch die alte Version). Die Version kommt jetzt direkt aus der `info.xml`.

## 1.5.0

- Neu: Install-Meldung (Free-Lizenz). Meldet sich höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID). Abschaltbar in den Einstellungen.
- Gemeldet wird beim Installieren, Aktivieren und Aktualisieren, danach höchstens einmal am Tag im Admin. Im Shop-Frontend wird nie gemeldet.
- Der Schalter steht im Reiter „Updates“. Die Meldung läuft auch, wenn die Update-Prüfung aus ist. Abgeschaltet wird der Eintrag auf der Plattform gelöscht.
- Der Slider läuft immer voll weiter, auch ohne Plattform.
- Update Client neu erzeugt (mit Schalter für die Install-Meldung). Neuer Test: `tests/install-smoke.php`.

## 1.4.0

- Neue Versionsnummer 1.4.0: Alle MGD-Produkte haben jetzt die gleiche Version.
- Slider-Kern abgeglichen: Text auf dem Bild besser lesbar (stärkerer Verlauf, leichter Schatten), auf dem Handy eine feste Höhe, damit kein Text abgeschnitten wird. Beschriftungen der Knöpfe lassen sich übersetzen (sonst Deutsch).
- Update Client neu erzeugt: Nach dem Download nennt die Meldung im einfachen Modus nur, was wirklich geprüft wurde (SHA-256-Prüfsumme und Inhalt, keine Signatur).
- Pro-Lizenz: gibt es noch nicht, kommt als nächstes.

## 0.1.3

- Update Client neu erzeugt (aus MichaThemeV5-Pro): Der veraltete Aufruf `curl_close()` ist entfernt. Unter PHP 8.5 gab er bei jeder Update-Prüfung eine Deprecated-Warnung.
- Generator im Pro-Repo mit dem Plugin abgeglichen: Button-Höhe im Kern-CSS übernommen, das nicht benötigte `mgd-slider-model.js` kommt nicht mehr ins JTL-Paket. Das Plugin selbst bleibt dabei gleich.
- Erstes Release, das der Bereich "Updates" in 0.1.2 als neue Version anzeigen kann.
- Tests: `tests/update-smoke.php` grün, keine PHP-Syntaxfehler.

## 0.1.2 (Pre-Release)

- Wartungs-Release: Der Update-Client-Zweig ist jetzt in `main`. Am Slider selbst hat sich nichts geändert.
- Im Demo-Shop eingespielt. Dort wird damit auch der Weg von 0.1.0 auf die neue Version mit der Update-Anzeige geprüft.
- Tests: `tests/update-smoke.php` grün, keine PHP-Syntaxfehler.

## 0.1.1 (Pre-Release)

- Neuer Reiter "Updates" im Backend (MGD Update Client). Update prüfen, Paket herunterladen und prüfen, dann in der JTL-Plugin-Verwaltung installieren. Das Plugin installiert nie selbst.
- Update-Prüfung nur nach Einschalten oder Klick, nur mit Rechten und CSRF-Token.
- Der Update-Kanal arbeitet im einfachen Modus: Eine kleine Textdatei auf theme.michael-gahn.de (`plugin-updates/mgd-slider.json`) nennt Version und SHA-256-Prüfsumme, das ZIP kommt von GitHub, die Prüfsumme wird beim Download nachgerechnet. Das ist eine Prüfsumme, keine Signatur.
- Neues Test-Skript `tests/update-smoke.php`.

## 0.1.0 (Pre-Release)

- Läuft im JTL-Shop 5.8.2 (Demo-Shop): installieren, aktivieren, Slider anlegen und ausgeben.
- Admin-Reiter "Slider": Liste, anlegen, bearbeiten, löschen (Klassisch mit Slides, Prime mit Quelle und Anzahl).
- Prime-Abfrage ist jetzt echt: zufällig, meistverkauft, Kategorie (mit Unterkategorien) oder manuell. Preis und Bilder kommen aus der JTL-Artikelklasse.
- Limit Free: 5 Slider, der 6. wird mit deutscher Meldung abgelehnt (Prüfung auf dem Server).
- Barrierefrei: Tastatur, Pausenknopf bei Autoplay, reduzierte Bewegung, gesperrte Slides für Screenreader.
- info.xml bereinigt (MinShopVersion 5.8.2, XMLVersion 100), nicht benötigtes Skript `mgd-slider-model.js` entfernt.
- Button-Höhe im Slider korrigiert.
- Test-Skript `tests/smoke-jtl.php` für den Shop.
- Im echten Shop-Frontend geprüft (Browser, schmal und breit). Noch offen: Lizenzcode-Prüfung (Pro), Browser-Test im Backend-Reiter und im OPC-Editor, andere JTL-Versionen.

## 0.1.0 Gerüst (intern, nicht veröffentlicht)

- Slider-Skript mit Tastatur, Wischen, Pausenknopf, reduzierte Bewegung. Datenmodell Klassisch und Prime.

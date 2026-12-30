# Datenschutz: MGD Slider (JTL-Shop 5)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Deine Slider und deren Einstellungen | Tabelle `xplugin_mgd_slider` in der Shop-Datenbank |
| Zufällige Installations-ID, Schlüssel, Zeitpunkt der letzten Meldung, Zwischenspeicher | Dateien im Ordner `templates_c` |
| Bilder für die Liste „Weitere Plugins“ | Ordner `mediafiles/mgd-kit-catalog` |

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Wählst du „Daten löschen“: Slider-Tabelle, Datenordner und Katalogbilder werden entfernt.
- Wählst du „Daten behalten“: Laut Plugin-Code bleiben Datenordner und Katalogbilder. Ob JTL dabei die Slider-Tabelle behält, wurde nicht in einem Shop geprüft. Bitte vorher sichern.

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag in der Verwaltung | `https://theme.michael-gahn.de/api/v1/updates/mgd-slider.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-slider.json` | keine Shopdaten |
| Update herunterladen, nur auf Klick | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/jtl5.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage in der Übersicht, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Lizenzprüfung: Laut Plugin ist die Prüfung per Lizenzcode noch nicht eingebaut. Der Reiter enthält nur einen Link.
- Eine Feedback-Funktion wurde im Code nicht gefunden.
- Schriften oder Skripte von fremden Netzwerken (CDN) wurden im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Im Plugin-Code wurden keine Cookies und kein Browser-Speicher gefunden.
- Verwaltung: Im Browser merken sich die Plugin-Seiten die Hell/Dunkel-Wahl und zuletzt benutzte Farben.

## Textbaustein für die Datenschutzerklärung

> **Bilder- und Produktslider**
> Verantwortlich ist [Name und Anschrift]. Wir nutzen in unserem Shop die Erweiterung „MGD Slider“, um Inhalte als Karussell anzuzeigen. Die Anzeige erfolgt durch unseren eigenen Shop. Dabei werden keine zusätzlichen Daten von Ihnen an den Anbieter der Erweiterung übermittelt.

Prüfe deine Slider-Inhalte: Bindest du selbst Bilder oder Videos von fremden Adressen ein, gehört das zusätzlich in die Erklärung. Für dein Verzeichnis der Verarbeitungen: die Verbindungen zu theme.michael-gahn.de eintragen.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de und github.com.
- Verhalten von JTL-Shop selbst und von anderen Erweiterungen.

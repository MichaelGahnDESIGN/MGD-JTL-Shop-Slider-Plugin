# MGD Slider für JTL-Shop 5

> Release 2.1.4. Läuft im JTL-Shop 5.8.2 (Demo-Shop). Andere Versionen sind nicht getestet.

Mit diesem Plugin baust du einen Bild-Slider für deinen JTL-Shop. Es gibt zwei Arten:

- **Klassisch:** Du legst die Slides selbst an. Eine Slide ist ein Bild, optional mit Titel, Text und Button.
- **Prime:** Die Slides entstehen von allein aus deinen Shop-Artikeln. Du sagst nur, woher die Artikel kommen und wie viele Slides es sein sollen.
  - Zufällig
  - Meistverkauft (gibt es noch keine Verkäufe, werden zufällige Artikel genommen)
  - Aus Kategorien (Unterkategorien zählen mit)
  - Manuell: Du nennst Artikel-ID oder Artikelnummer, daraus wird zufällig gewählt

Es gibt nie einen Artikel ohne Bild, nie einen nicht lieferbaren Artikel und nie ein Variations-Kind.

## Neu in 2.5.8

- Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü.

## Neu ab Version 2.5.5

- Jede MGD-Seite hat oben denselben Kopf mit Umschalter **Automatisch · Hell · Dunkel** und dem Knopf **Jetzt prüfen**.
- Es gibt eine **Lizenzkarte**. Dort siehst du deinen kostenlosen Schlüssel (verdeckt, mit Klick auf **Anzeigen** sichtbar).

## Kostenlos und Pro

- Kostenlos: bis zu **5 Slider**. Beim 6. Slider kommt die Meldung "Das Limit von 5 Slidern ist erreicht. Mit einer Pro-Lizenz sind es unbegrenzt viele."
- Pro: unbegrenzt viele Slider. ☑️ Die Prüfung des Lizenzcodes ist in dieser Version noch nicht eingebaut.

## Installation, Schritt für Schritt

1. Lade die Datei `mgd_slider-2.1.4.zip` von der Release-Seite herunter.
2. Melde dich im JTL-Shop-Backend an.
3. Gehe zu **Plugins > Plugin-Verwaltung**.
4. Wähle **Hochladen** und nimm die ZIP-Datei. (Alternativ: den Ordner `mgd_slider` per FTP nach `<Shop>/plugins/` kopieren.)
5. Gehe auf den Reiter **Vorhanden**, setze bei "MGD Slider" ein Häkchen und klicke auf **Installieren**.
6. Wechsle auf den Reiter **Aktiviert/Installiert** und aktiviere das Plugin.

## Updates

Im Plugin gibt es den Reiter **Übersicht**. Dort steht der Bereich **Updates**. Er zeigt dir, ob es eine neue Version gibt.

So geht es, Schritt für Schritt:

1. Backend > Plugins > "MGD Slider" > Reiter **Übersicht**.
2. Setze das Häkchen **Automatische Updates** und klicke auf **Speichern**. Ohne Häkchen ruft das Plugin nichts ab.
3. Oder klicke einfach auf **Jetzt nach Updates suchen**. Das gilt nur für diesen einen Abruf.
4. Gibt es ein Update, setze das Häkchen bei der Bestätigung und lade das Paket herunter. Das Plugin prüft es (Signatur, Prüfsumme, Inhalt).
5. Speichere die geprüfte ZIP-Datei. Mache vorher eine Datensicherung.
6. Lade die ZIP in der **JTL-Plugin-Verwaltung** hoch. JTL macht das Update.

Wichtig:

- Das Plugin installiert **nie** selbst. Es tauscht keine Dateien aus und aktiviert nichts.
- Beim Prüfen sieht der Update-Server die IP-Adresse deines Servers. Es werden keine Besucher-, Kunden- oder Bestelldaten gesendet.
- Der Zustand liegt in `<Shop>/templates_c/mgd_slider_update/` (mit Zugriffssperre für Apache; bei nginx bitte den Ordner selbst sperren).
- ⚠️ Der Update-Kanal arbeitet im einfachen Modus: Eine kleine Textdatei auf theme.michael-gahn.de (`plugin-updates/mgd-slider.json`) nennt Version und SHA-256-Prüfsumme, das ZIP kommt von GitHub, die Prüfsumme wird beim Download nachgerechnet. Das ist eine Prüfsumme, keine Signatur.
- Der Reiter **Weitere Plugins** zeigt andere MGD-Plugins für JTL-Shop. Es wird nichts installiert, installiert wird immer von Hand in der JTL-Pluginverwaltung.
- Im Reiter **Übersicht** steht auch der Schalter **Automatische Updates** (ab Werk aus). Schaltest du sie ein, meldet sich das Plugin höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID). Abgeschaltet läuft der Slider genauso weiter.
- Details zum Update-Client: `docs/JTL-UPDATE-CLIENT.md` im Pro-Repository.

## Einen Slider anlegen

1. Backend > Plugins > "MGD Slider" > Reiter **Slider**.
2. Klicke auf **Neuen Slider anlegen**.
3. Gib einen Namen ein und wähle **Klassisch** oder **Prime**.
4. Klassisch: Trage in den Zeilen Bild, Alt-Text, Titel, Text und Button ein. Leere Zeilen werden ignoriert.
5. Prime: Wähle die Quelle und die Anzahl.
6. Klicke auf **Speichern**.

## Slider auf einer Seite zeigen

1. Öffne die Seite im OPC-Editor (Online-Page-Composer).
2. Ziehe das Portlet **MGD Slider** in einen Bereich.
3. Wähle im Portlet deinen Slider aus.
4. Speichere und veröffentliche die Seite.

## Barrierefreiheit

- Mit der Tastatur: Pfeil links und rechts, Pos1 und Ende. Die Pfeile, Punkte und der Pausenknopf sind echte Knöpfe mit Beschriftung.
- Wechselt der Slider von selbst, gibt es einen Pausenknopf. Der Wechsel stoppt auch bei Maus darüber und bei Tastatur-Fokus.
- Wer im System "Bewegung reduzieren" eingestellt hat, bekommt keinen automatischen Wechsel und keine Animation.
- Nicht sichtbare Slides sind für Screenreader und Tab-Taste gesperrt.
- Keine externen Schriften und kein CDN. Alles liegt im Plugin.

## Was geprüft ist und was nicht

✅ Geprüft im Demo-Shop (JTL-Shop 5.8.2):

- Plugin lässt sich installieren und aktivieren, Tabelle wird angelegt, Portlet wird registriert.
- Slider anlegen, ändern, löschen. Limit von 5. Alles per Test-Skript `tests/smoke-jtl.php`.
- Prime-Abfrage mit allen 4 Quellen gegen die echten Demo-Artikel.
- Echtes Shop-Frontend im Browser (Startseite mit Portlet, Theme MichaThemeV5, 375 und 1280 Pixel breit): Slider klassisch und Prime werden angezeigt, Plugin-CSS und -JS sind eingebunden, Tastatur, Pausenknopf und Pfeile funktionieren, kein seitliches Scrollen.
- Reduzierte Bewegung: im Browser nur simuliert (nicht über die System-Einstellung).

☑️ Noch nicht geprüft:

- Andere Templates als MichaThemeV5 (zum Beispiel reines NOVA).
- Der Admin-Reiter im Browser (dafür ist ein Backend-Login nötig). Nur der Code dahinter ist getestet.
- Das Platzieren im OPC-Editor mit der Maus.
- Andere JTL-Versionen als 5.8.2.
- Lizenzcode-Prüfung für Pro.

## Entwicklung

Der Kern (`src/Core`: Slider-Daten, Auswahl, HTML) ist auf allen Plattformen gleich und wird aus einem gemeinsamen Quellordner erzeugt. Nur die Anbindung an JTL (`Bootstrap.php`, `src/AdminPage.php`, `src/PrimeCandidates.php`, `Portlets/`) ist hier von Hand geschrieben.

Test im Shop (auf dem Server, per CLI):

```
php tests/smoke-jtl.php /pfad/zum/shop https://shop-adresse
```

Das Skript legt Test-Slider an und räumt sie wieder auf.

Tests für den Update-Bereich und den Schalter „Automatische Updates“ (ohne JTL, ohne Netz, ab Baukasten 1.37):

```
php tests/update-smoke.php
php tests/install-smoke.php
```

Der Update-Client in `src/Update` wird vom Generator erzeugt (`bin/build-update-client.php` im Pro-Repository). Bitte nicht von Hand ändern.

## Hilfe und Fehler melden

Bitte als Issue in diesem Repository melden. Das ist keine Rechtsberatung: Die Lizenzfrage wird noch geprüft (siehe LICENSE).

## MGD-Verwaltung: an- und ausschalten, Lizenz

Im JTL-Backend zeigt der Reiter **Übersicht** des Plugins die MGD-Seite:

- **Aktivieren / Deaktivieren:** Das Plugin lässt sich über die normale JTL-Plugin-Verwaltung an- oder ausschalten. Deine Slider bleiben dabei erhalten.
- **Lizenz:** Hier steht, ob du die kostenlose Version (Free) nutzt. Eine Pro-Lizenz für den Slider gibt es noch nicht.

## Datenschutz

Der Slider setzt keine eigenen Cookies und braucht keine Besucherdaten. Bilder und Skripte kommen vom eigenen Shop-Server.

Nur wenn du den Schalter „Automatische Updates“ einschaltest (ab Werk aus), meldet sich das Plugin höchstens einmal am Tag bei theme.michael-gahn.de: Plugin, Version, Shopsystem, Domain und eine zufällige ID. Die Update-Prüfung ruft ebenfalls theme.michael-gahn.de auf. Abgeschaltet läuft der Slider genauso weiter.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin ist proprietär (alle Rechte vorbehalten). Die Bedingungen stehen in der Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste

Dieses Produkt ist proprietär und steht unter dem **MGD-Lizenzvertrag**: https://theme.michael-gahn.de/lizenzvertrag. Updates und Support: Konto auf https://theme.michael-gahn.de, Bedingungen unter /nutzungsbedingungen. Die kostenlosen Funktionen laufen auch ohne Konto weiter.

_Keine Rechtsberatung._

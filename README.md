# contao-backend-buttons-bundle

![Operation-Icons](images/img_0.jpg)

**Contao 5.7 Erweiterung – Backend-Operationen** (wie Kopieren, Verschieben, Löschen etc.) wieder direkt sichtbar machen, ohne sie über das Dropdown-Menü aufrufen zu müssen.

> Entwickelt von **Grobitec IT-Service Jürgen Witlake** | Version 2.0.0 <br>
> Beratung und Fachexpertise durch **edm-service Marco Pracht** | [www.webdesign24.biz](https://www.webdesign24.biz/)

---

## Inhaltsverzeichnis

1. [Zweck](#zweck-dieser-erweiterung)
2. [Neuerungen in Version 2.0.0](#neuerungen-in-version-200)
3. [Vorschaubilder](#vorschaubilder)
4. [Voraussetzungen](#voraussetzungen)
5. [Installation](#installation)
6. [Konfiguration](#konfiguration)
7. [Deinstallation](#deinstallation)
8. [Changelog](#changelog)

---

## Zweck dieser Erweiterung

In **Contao 5.7** sind einige Backend-Operationen (wie Kopieren, Verschieben, Löschen oder Details anzeigen) nur noch in einem Dropdown&#8209;Menü zu finden. Das heißt es muss für viele Aktionen immer erst das Menü geöffnet werden. 
Obwohl ich von der neuen LTS Version sehr begeistert bin, finde ich aus persönlichen Gewohnheitsgründen das Dropdown-Menü zwar modern, aber manchmal _etwas_ unpraktisch.  
Daher habe ich mich entschlossen, eine Erweiterung zu schreiben, die diese Funktion wieder herstellt.

Mit diesem Bundle wird das Contao-Backend um Einstellungen erweitert, die es ermöglichen, **ausgewählte Operationen wieder direkt als Icon&#8209;Buttons** in der Listenansicht anzuzeigen – ähnlich wie es in Contao 5.3 der Fall war.

---

## Neuerungen in Version 2.0.0

- **Automatische Erkennung aller Backend-Tabellen & Drittanbieter-Erweiterungen:** Statt einer fest hinterlegten Tabellenliste erkennt die Erweiterung nun automatisch sämtliche im Contao-Backend registrierten Tabellen (Contao-Core, offizielle Bundles sowie eigene und fremde Erweiterungen).
- **Automatische Erkennung aller Backend-Operationen:** Alle auf einer Tabelle vorhandenen Operationen – einschließlich eigener Buttons anderer Erweiterungen (egal ob per DCA-Datei, `loadDataContainer`-Hook oder `onload_callback` ergänzt) – erscheinen automatisch mit ihren übersetzten Bezeichnungen in den Einstellungen.
- **Volle Sichtbarkeitskontrolle (inkl. Ausblenden von Standard-Buttons):** Auch standardmäßig sichtbare Operationen (z. B. *Bearbeiten*, *Kindelemente*, *Veröffentlichen*, markiert mit `(Standard)`) werden als Checkboxen angeboten und können bei Bedarf abgewählt werden, um sie ins Dropdown-Menü zu verschieben.
- **Reset-Button mit Sicherheitsabfrage:** Über den Button **„Alle auf Standard zurücksetzen“** in den Einstellungen können nach einer Bestätigungsabfrage alle Backend-Operationen mit einem Klick wieder auf die Standard-Sichtbarkeit zurückgesetzt werden.
- **Sofortige Aktualisierung nach dem Speichern:** Änderungen in `system/config/localconfig.php` werden unmittelbar vor dem Redirect auf die Platte geschrieben und im OPcache invalidiert, sodass geänderte Haken im Contao-5.7-Backend (Hotwire Turbo) sofort korrekt angezeigt werden.
- **Contao-5-konforme CSS-Einbindung:** Die Backend-Styles für die Icon-Leiste werden sauber über den `ScopeMatcher` statt der entfernten `TL_MODE`-Konstante eingebunden.
- **Nahtlose Abwärtskompatibilität:** Bestehende Einstellungen aus Version 1.x bleiben beim Update erhalten und werden beim nächsten Speichern automatisch in das neue Format übernommen.

---

## Vorschaubilder

<!-- ![Bild 1 - Backend Ansicht - Standard](images/img_1.jpg) -->

#### Ohne Erweiterung

![Backend Ansicht - Standard](images/img_2.jpg)

#### Mit Erweiterung

![Backend Ansicht - Sichtbare Operationen](images/img_3.jpg)

#### Individuelle Einstellungsmöglichkeiten

![Backend Ansicht - Einstellungen](images/img_4.jpg)

---

## Voraussetzungen

- **Contao** ≥ 5.7 <br> [https://contao.org](https://contao.org)
- **PHP** ≥ 8.3
- **Composer** (für die Installation) <br> [https://getcomposer.org/download/](https://getcomposer.org/download/)

---

## Installation

### über Packagist

```bash
composer require grobitec/contao-backend-buttons-bundle
```

---

## Konfiguration

Nach der Installation befinden sich die Einstellungen unter:

**Backend → System → Einstellungen → Abschnitt „Backend-Buttons (direkt sichtbare Operationen)“**

Die Erweiterung erkennt **automatisch alle im Backend verfügbaren Tabellen** (Contao-Core, offizielle Contao-Bundles sowie Drittanbieter-Erweiterungen) und **sämtliche darauf registrierten Backend-Operationen**:

- **Eigene Operationen anderer Erweiterungen** (z. B. zusätzliche Aktionen auf `tl_page`, `tl_content` oder eigenen Tabellen) erscheinen automatisch als Checkboxen in den Einstellungen und können direkt sichtbar geschaltet werden.
- **Standardmäßig sichtbare Operationen** (mit `(Standard)` gekennzeichnet, z. B. Bearbeiten, Kindelemente, Veröffentlichen) sind standardmäßig vorausgewählt und können bei Bedarf auch abgewählt werden, um sie ins Dropdown-Menü zu verschieben.
- **Auf Standard zurücksetzen:** Über den Button **„Alle auf Standard zurücksetzen“** im Abschnitt *Backend-Buttons* lassen sich nach einer Sicherheitsabfrage alle Einstellungen wieder auf die Standard-Sichtbarkeit zurücksetzen.
- **Abwärtskompatibel:** Bestehende Einstellungen aus Version 1.x bleiben beim Update erhalten.

**Hinweis: Einfach die gewünschten Checkboxen an- oder abwählen und die Einstellungen speichern.**

---

## Deinstallation

```bash
composer remove grobitec/contao-backend-buttons-bundle
php vendor/bin/contao-console cache:clear
```

---

## Changelog

### Version 2.0.0
- Dynamische Erkennung aller im Backend registrierten Tabellen (`$GLOBALS['BE_MOD']` inkl. Kindtabellen) und sämtlicher Backend-Operationen (Core + Drittanbieter-Erweiterungen)
- Steuerung aller Operationen inkl. standardmäßig sichtbarer Buttons (optionales Verschieben ins Dropdown-Menü)
- Neuer Reset-Button (**„Alle auf Standard zurücksetzen“**) inkl. Sicherheitsabfrage in den Einstellungen
- Späte Hook-Priorität (`-512`) + `onload_callback`-Absicherung für dynamisch ergänzte Drittanbieter-Operationen
- Sofortiges Schreiben von `localconfig.php` im `onsubmit_callback` (behebt Race Condition mit PHP-FPM / Hotwire Turbo)
- Backend-CSS-Einbindung über `ScopeMatcher` (Contao-5-kompatibel)
- Automatische Migration bestehender `v1.x`-Einstellungen beim nächsten Speichern

### Version 1.0.1
- Zusätzliche Einstellungsoptionen für Nachrichtenarchive (`tl_news_archive`), Kalender (`tl_calendar`) und Dateiverwaltung (`tl_files`)
- CSS-Anpassung für Überlaufverhalten der Operations-Leiste

### Version 1.0.0
- Erste Veröffentlichung des Grobitec Backend-Buttons Bundles für Contao 5.7

---

Viel Erfolg bei euren Contao-Projekten und viel Spaß mit diesem Bundle! :)

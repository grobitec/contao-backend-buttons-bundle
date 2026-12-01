# contao-backend-buttons-bundle

![Operation-Icons](images/img_0.jpg)

**Contao 5.7 Erweiterung – Backend-Operationen** (wie Kopieren, Verschieben, Löschen etc.) wieder direkt sichtbar machen, ohne sie über das Dropdown-Menü aufrufen zu müssen.

> Entwickelt von **Grobitec IT-Service Jürgen Witlake** | Version 1.0.0 <br>
> Beratung und Fachexpertise durch **edm-service Marco Pracht** | [www.webdesign24.biz](https://www.webdesign24.biz/)

---

## Inhaltsverzeichnis

1. [Zweck](#zweck-dieser-erweiterung)
2. [Vorschaubilder](#Vorschaubilder)
3. [Voraussetzungen](#voraussetzungen)
4. [Installation](#installation)
5. [Konfiguration](#konfiguration)
6. [Deinstallation](#deinstallation)

---

## Zweck dieser Erweiterung

In **Contao 5.7** sind einige Backend-Operationen (wie Kopieren, Verschieben, Löschen oder Details anzeigen) nur noch in einem Dropdown&#8209;Menü zu finden. Das heißt es muss für viele Aktionen immer erst das Menü geöffnet werden. 
Obwohl ich von der neuen LTS Version sehr begeistert bin, finde ich aus persönlichen Gewohnheitsgründen das Dropdown-Menü zwar modern, aber manchmal _etwas_ unpraktisch.  
Daher habe ich mich entschlossen, eine Erweiterung zu schreiben, die diese Funktion wieder herstellt.

Mit diesem Bundle wird das Contao-Backend um Einstellungen erweitert, die es ermöglichen, **ausgewählte Operationen wieder direkt als Icon&#8209;Buttons** in der Listenansicht anzuzeigen – ähnlich wie es in Contao 5.3 der Fall war.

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

**Backend → System → Einstellungen → Abschnitt „Backend-Buttons"**

Dort findet sich für jede unterstützte Tabelle eine Gruppe von Checkboxen:

| Tabelle                            | Einstellungsfeld | Verfügbare Operationen                                                                  |
| ---------------------------------- | ---------------- | --------------------------------------------------------------------------------------- |
| Seiten <br>(`tl_page`)             | Seiten           | Kopieren, Kopieren mit Kindelementen, Verschieben, Löschen, Details, Versionen, Artikel |
| Artikel <br>(`tl_article`)         | Artikel          | Kopieren, Verschieben, Löschen, Details, Versionen                                      |
| Inhaltselemente <br>(`tl_content`) | Inhaltselemente  | Kopieren, Verschieben, Löschen, Details, Versionen                                      |
| Nachrichten <br>(`tl_news`)        | Nachrichten      | Kopieren, Verschieben, Löschen, Details, Versionen                                      |
| Events <br>(`tl_calendar_events`)  | Events           | Kopieren, Verschieben, Löschen, Details, Versionen                                      |
| Mitglieder <br>(`tl_member`)       | Mitglieder       | Kopieren, Löschen, Details, Versionen                                                   |
| FAQ <br>(`tl_faq`)                 | FAQ              | Kopieren, Verschieben, Löschen, Details, Versionen                                      |

**Hnweis: Einfach die gewünschten Checkboxen ankreuzen und die Einstellungen speichern**

---

## Deinstallation

```bash
composer remove grobitec/contao-backend-buttons-bundle
php vendor/bin/contao-console cache:clear
```

---

Viel Erfolg bei euren Contao-Projekten und viel Spaß mit diesem Bundle! :)

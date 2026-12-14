[<img src="https://www.vest-sport.de/forum_files/addon_toptipper.svg">](https://www.vest-sport.de/forum/viewtopic.php?p=664&hilit=Toptipper#p664)

# Toptipper

[![GitHub release](https://img.shields.io/github/release/henshingly/Toptipper?include_prereleases=&sort=semver&color=blue)](https://github.com/henshingly/Toptipper/releases/)
[![download-badge](https://img.shields.io/github/downloads/henshingly/Toptipper/total.svg?style=flat-square "Download status")](https://github.com/henshingly/Toptipper/releases/latest "Download status")
[![Donate](https://img.shields.io/badge/-Buy%20me%20a%20coffee-brown.svg)](https://paypal.me/LMOforum)

## Deutsch

Das Addon **Toptipper** zeigt eine Minitabelle der besten Tipper aus dem Tippspiel Deines LMO. Du kannst sie auf jeder Seite einbinden, zum Beispiel auf der Startseite Deines Vereins.

![](https://www.vest-sport.de/forum_files/toptipper.png)

### Systemvoraussetzung

- Lauffähiger [LMO](https://github.com/henshingly/lmo_php8) **ab Version 4.2.0** mit aktivem Tippspiel und mindestens einer Auswertung
- PHP 8.2 oder neuer (wie der LMO), keine zusätzlichen PHP-Erweiterungen über die des LMO hinaus (`mbstring`, `session`, `json`)

### Installation

1. Kopiere den Inhalt des Ordners `lmo/` in das Hauptverzeichnis Deines LMO. Vorhandene Dateien mit gleichem Namen werden dabei überschrieben, sichere sie vorher.
2. Passe die Konfiguration `config/tipp/kal.tipp` an (siehe unten).
3. Binde `tipp.php` ein, oder übernimm den Inhalt in eine Seite Deiner Webseite.

### Die Dateien

| Datei | Ordner | Zweck |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | Das Addon selbst |
| `kal.tipp` | `config/tipp/` | Konfiguration, beliebig umbenennbar |
| `podium.tpl.php`, `compact.tpl.php`, `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Beispieltemplates |
| `tipp.php` | LMO-Hauptverzeichnis | Beispielseite, die das Addon einbindet |

#### Konfiguration (`config/tipp/kal.tipp`)

Die Datei kann beliebig umbenannt werden. Die Endung **`.tipp`** muss bleiben, und der neue Name muss in `tipp.php` bei `$multi` stehen (ohne Endung).

| Eintrag | Bedeutung |
|---|---|
| `modus=1` | Bitte auf 1 lassen, ist für spätere Erweiterungen reserviert |
| `anzahl_tipper=5` | Anzahl der Tipper in der Anzeige |
| `all=0` | `0` zeigt die Wertung einer Liga (`file`), `1` die Gesamtwertung über alle Ligen |
| `file=1l_2023-24.l98` | Deine Liga |
| `template=round` | Name des Templates ohne die Endung `.tpl.php` |

Der Trend vergleicht die Platzierung nach Punkten mit der vor dem letzten ausgewerteten Spieltag (Tipper mit gleichen Punkten teilen sich einen Platz). Tipper ohne frühere Tipps und eine Liga mit nur einem Spieltag zeigen keinen Pfeil. Das Pfeilzeichen zeigt beim Darüberfahren die Zahl der Plätze.

Sind weniger Tipper vorhanden als bei `anzahl_tipper` eingestellt, werden nur die vorhandenen angezeigt. Tipper mit gleicher Punktzahl und gleicher Anzahl getippter Spiele teilen sich einen Platz, der Platz steht dann nur beim ersten.

#### Einbinden (`tipp.php`)

```php
<?php
$multi = 'kal'; // lädt config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

#### Templates

Die Templates liegen in `template/tipp/` und können frei erstellt werden. Die Zeilen der Tipper stehen zwischen `<!-- BEGIN Inhalt -->` und `<!-- END Inhalt -->`. Verfügbare Platzhalter:

| Platzhalter | Beschreibung |
|---:|:---|
| `<!--URLTipp-->` | Der Link zum Tippspiel |
| `<!--gotoTipp-->` | Der Name für den Link zum Tippspiel |
| `<!--URLLMO-->` | Der Link zum LMO |
| `<!--gotoLMO-->` | Der Name für den Link zum LMO |
| `<!--LetzteAuswertung-->` | Datum der letzten Aktualisierung der Liga |
| `<!--Platz-->` | Die Platzierung der Tipper (im Block `Inhalt`) |
| `<!--Name-->` | Der Name der Tipper (im Block `Inhalt`) |
| `<!--Punkte-->` | Die Punkte der Tipper (im Block `Inhalt`) |
| `<!--LabelPlatz-->`, `<!--LabelName-->`, `<!--LabelPunkte-->` | Spaltenbeschriftungen "Platz", "Tipper", "Punkte" in der Sprache des LMO |
| `<!--Trend-->` | Pfeil ▲ oder ▼, wenn sich der Platz seit dem vorletzten Spieltag verändert hat (im Block `Inhalt`) |

##### Mitgelieferte Templates

![Die mitgelieferten Templates](docs/templates.png)

| Template (`template=`) | Beschreibung |
|---|---|
| `podium` | Die ersten drei Tipper als Karten (Platz 1 in der Mitte, größer, mit Gold-, Silber- und Bronzemarkierung), ab Platz 4 eine Liste. In schmalen Bereichen (Seitenleiste, Handy) werden die Karten untereinander gestellt. |
| `compact` | Schmale Liste ohne Rahmen, gedacht für Seitenleisten. |
| `round` | Abgerundete Tabelle mit Titelzeile, Zebrastreifen und Farbmarkierung für die Plätze 1 bis 3. Passt sich der Breite an. |
| `standard` | Schlichte Tabelle ohne Zusatzelemente. |

- **Sprache:** `podium` und `compact` verwenden die Platzhalter `<!--LabelPlatz-->`, `<!--LabelName-->` und `<!--LabelPunkte-->`, ihre Beschriftungen folgen also der Sprache des LMO. Bei `round` und `standard` stehen die Spaltenköpfe fest auf Deutsch im Template.
- **Farben:** Sie stehen als CSS-Variablen (`--tt-accent`, `--tt-bg`, `--tt-text`, `--tt-line` usw.) am Anfang des Templates und lassen sich dort ändern.
- **Dunkelmodus (`podium`, `compact`):** Die Templates werden dunkel, wenn ein umgebendes Element die Klasse `lmo-darkmode` hat (dunkler LMO) und die Ansicht nicht auf Hell gestellt ist. Mit der zusätzlichen Klasse `tt-dark` am Template-Element (`<div class="tt-podium tt-dark">`) sind sie immer dunkel. Ohne diese Klassen bleiben sie hell, auch wenn der Besucher ein dunkles Betriebssystem benutzt.
- **Eigene Templates:** Am einfachsten kopierst du ein vorhandenes Template, benennst es um und trägst den Namen bei `template=` ein.

### Download

- [Download](https://github.com/henshingly/Toptipper/releases/)

---

## English

The **Toptipper** addon shows a mini table of the best tipsters of the prediction game of your LMO. You can include it on any page, for example on the home page of your club.

![](https://www.vest-sport.de/forum_files/toptipper.png)

### Requirements

- A working [LMO](https://github.com/henshingly/lmo_php8) **version 4.2.0 or newer** with the prediction game enabled and at least one evaluation
- PHP 8.2 or newer (like the LMO), no PHP extensions beyond those of the LMO (`mbstring`, `session`, `json`)

### Installation

1. Copy the content of the folder `lmo/` into the main directory of your LMO. Existing files with the same name are overwritten, so make a backup first.
2. Adjust the configuration `config/tipp/kal.tipp` (see below).
3. Include `tipp.php`, or copy its content into a page of your website.

### Files

| File | Folder | Purpose |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | The addon itself |
| `kal.tipp` | `config/tipp/` | Configuration, can be renamed |
| `podium.tpl.php`, `compact.tpl.php`, `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Sample templates |
| `tipp.php` | LMO main directory | Sample page that includes the addon |

#### Configuration (`config/tipp/kal.tipp`)

The file can be renamed. The extension **`.tipp`** must stay, and the new name has to be set in `tipp.php` as `$multi` (without extension).

| Entry | Meaning |
|---|---|
| `modus=1` | Leave it at 1, reserved for future use |
| `anzahl_tipper=5` | Number of tipsters shown |
| `all=0` | `0` shows the ranking of one league (`file`), `1` the overall ranking of all leagues |
| `file=1l_2023-24.l98` | Your league |
| `template=round` | Template name without the extension `.tpl.php` |

The trend compares the place by points with the one before the last evaluated matchday (tipsters with equal points share a place). Tipsters without earlier tips and a league with only one matchday show no arrow. The tooltip of the arrow shows the number of places.

If there are fewer tipsters than `anzahl_tipper`, only the existing ones are shown. Tipsters with the same points and the same number of tipped games share a place, which is shown only for the first one.

#### Including it (`tipp.php`)

```php
<?php
$multi = 'kal'; // loads config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

#### Templates

The templates are in `template/tipp/` and can be created freely. The rows of the tipsters are placed between `<!-- BEGIN Inhalt -->` and `<!-- END Inhalt -->`. Available placeholders:

| Placeholder | Description |
|---:|:---|
| `<!--URLTipp-->` | The link to the prediction game |
| `<!--gotoTipp-->` | The name for the link to the prediction game |
| `<!--URLLMO-->` | The link to the LMO |
| `<!--gotoLMO-->` | The name for the link to the LMO |
| `<!--LetzteAuswertung-->` | Date of the last update of the league |
| `<!--Platz-->` | The place of the tipsters (inside the block `Inhalt`) |
| `<!--Name-->` | The name of the tipsters (inside the block `Inhalt`) |
| `<!--Punkte-->` | The points of the tipsters (inside the block `Inhalt`) |
| `<!--LabelPlatz-->`, `<!--LabelName-->`, `<!--LabelPunkte-->` | Column titles "Place", "Predictor", "Points" in the language of the LMO |
| `<!--Trend-->` | Arrow ▲ or ▼ if the place has changed since the matchday before the last one (inside the block `Inhalt`) |

##### Included templates

![The included templates](docs/templates.png)

| Template (`template=`) | Description |
|---|---|
| `podium` | The first three tipsters as cards (place 1 in the middle, larger, with gold, silver and bronze marks), a list from place 4. In narrow areas (sidebar, phone) the cards are stacked. |
| `compact` | Narrow list without a frame, meant for sidebars. |
| `round` | Rounded table with a title row, zebra stripes and colour marks for places 1 to 3. Adapts to the available width. |
| `standard` | Plain table without extras. |

- **Language:** `podium` and `compact` use the placeholders `<!--LabelPlatz-->`, `<!--LabelName-->` and `<!--LabelPunkte-->`, so their labels follow the language of the LMO. In `round` and `standard` the column titles are fixed German text in the template.
- **Colours:** They are CSS variables (`--tt-accent`, `--tt-bg`, `--tt-text`, `--tt-line` etc.) at the top of the template and can be changed there.
- **Dark mode (`podium`, `compact`):** The templates turn dark when a surrounding element has the class `lmo-darkmode` (dark LMO) and the view is not set to light. With the additional class `tt-dark` on the template element (`<div class="tt-podium tt-dark">`) they are always dark. Without these classes they stay light, even if the visitor uses a dark operating system.
- **Own templates:** The easiest way is to copy an existing template, rename it and enter the name at `template=`.

### Download

- [Download](https://github.com/henshingly/Toptipper/releases/)

<?php

/**
 * Toptipper - mini table of the best tipsters of the LMO prediction game.
 *
 * Include it from a page of your own, see tipp.php:
 *
 *     $multi = 'kal';   // config/tipp/kal.tipp
 *     require __DIR__ . '/init.php';
 *     include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
 */

require_once __DIR__ . '/../../init.php';
require_once PATH_TO_LMO . '/lmo-cfgload.php';
require_once PATH_TO_LMO . '/lmo-langload.php';

if (!isset($cfgarray)) {
    $cfgarray = [];
}
if (!isset($main_cfgarray)) {
    $main_cfgarray = [];
}
if (!isset($multi)) {
    $multi = 'kal';
}
if (!isset($_SESSION['lmotippername'])) {
    $_SESSION['lmotippername'] = '';
}

// Configuration of this Toptipper (config/tipp/<name>.tipp)
$multi = basename((string)$multi);
$multi1 = PATH_TO_CONFIGDIR . '/tipp/' . $multi . '.tipp';
if (!is_file($multi1)) {
    die($text['viewer'][55] . ': ' . $multi1 . ' ' . $text['viewer'][56]);
}
$multi_cfgarray = parse_ini_file($multi1);
$multi_cfgarray += $main_cfgarray;
// The calculation files of the prediction game expect these values as variables
extract($multi_cfgarray);

$anzahlTipper = (int)$multi_cfgarray['anzahl_tipper'];
$leagueFile = PATH_TO_LMO . '/' . $dirliga . $multi_cfgarray['file'];
$stand = is_file($leagueFile) ? date($defdateformat, filemtime($leagueFile)) : '';

$template = new HTML_Template_IT(PATH_TO_TEMPLATEDIR . '/tipp');
$template->loadTemplatefile($multi_cfgarray['template'] . '.tpl.php');

// Defaults for the variables used by lmo-tippcalcwert.php
$endtab = $endtab ?? 0;
$anzst = $anzst ?? 0;
$all = $multi_cfgarray['all'] ?? 0;
$tabdat = '';
$wertung = $wertung ?? 'einzel';
$gewicht = $gewicht ?? 'absolut';
$stwertmodus = $stwertmodus ?? 'nur';
$start = $start ?? 1;
if ($wertung == 'intern' || $start < 1) {
    $start = 1;
}

if ($all == 1) {
    $endtab = 0;
    $anzst = 0;
}

if ($wertung == 'einzel' || $wertung == 'intern') {
    require PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwert.php';
} else {
    require PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertteam.php';
}

if ($wertung == 'team' && isset($teamsanzahl)) {
    $anztipper = $teamsanzahl;
}
if (!isset($anztipper)) {
    $anztipper = 0;
}

// Never show more rows than there are tipsters
$ende = min($start + $anzahlTipper - 1, $anztipper, count($tab0 ?? []));
$lastGames = -1;
$lastPoints = -1;
for ($x = $start; $x <= $ende; $x++) {
    $i = (int)substr($tab0[$x - 1], -7);
    if ($wertung == 'intern' && isset($teamintern) && $teamintern != ($tipp_tipperimteam[$i] ?? '')) {
        continue;
    }
    $games = $spielegetippt[$i] ?? 0;
    $points = $tipppunktegesamt[$i] ?? 0;
    // Tipsters with the same games and points share a place, shown only once
    $template->setCurrentBlock('Inhalt');
    $template->setVariable('Platz', ($games != $lastGames || $points != $lastPoints) ? $x . '.' : '&nbsp;');
    $template->setVariable('Name', htmlspecialchars((string)($tippernick[$i] ?? '')));
    $template->setVariable('Punkte', $points);
    $template->parseCurrentBlock();
    $lastGames = $games;
    $lastPoints = $points;
}

$template->setVariable('LetzteAuswertung', '<span title="' . htmlspecialchars((string)$text[406]) . '">' . $stand . '</span>');
$template->setVariable('gotoTipp', $text['tipp'][94]);
$template->setVariable('gotoLMO', $text['tipp'][52]);

if ($multi_cfgarray['all'] != 1) {
    $template->setVariable('URLTipp', URL_TO_LMO . '/lmo.php?action=tipp&amp;todo=wert&amp;file=' . rawurlencode($multi_cfgarray['file']));
    $template->setVariable('URLLMO', URL_TO_LMO . '/lmo.php?todo=&amp;file=' . rawurlencode($multi_cfgarray['file']));
} else {
    $template->setVariable('URLTipp', URL_TO_LMO . '/lmo.php?action=tipp');
    $template->setVariable('URLLMO', URL_TO_LMO . '/lmo.php');
}
$template->show();

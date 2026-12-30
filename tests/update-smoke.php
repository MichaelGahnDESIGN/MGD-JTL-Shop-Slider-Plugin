<?php

// Rauchtest Update-Bereich (Baukasten ab 1.37), läuft ohne JTL und ohne Netz: php tests/update-smoke.php
declare(strict_types=1);

require __DIR__ . '/kit-autoload.php';

use Plugin\mgd_slider\Kit\Platform\Jtl\{Config, Setup};
use Plugin\mgd_slider\Kit\Update\Admin\{InstallReporting, UpdatesPage};
use Plugin\mgd_slider\Kit\Update\Factory;

$fails = 0;
$check = static function (string $name, bool $ok) use (&$fails): void {
    echo ($ok ? 'OK    ' : 'FEHLER') . ' ' . $name . "\n";
    $fails += $ok ? 0 : 1;
};
$tmp = sys_get_temp_dir() . '/mgd_slider_upd_' . bin2hex(random_bytes(4));
mkdir($tmp, 0700, true);
$on = false;
$pings = 0;
// ohne Prüfsummen-Adresse und ohne Root-Keys, sonst ginge der Test ins Netz
$make = static function (bool $csrf, bool $rights) use ($tmp, &$on, &$pings): UpdatesPage {
    return Factory::page(
        $tmp . '/keine-root-keys.json',
        $tmp,
        'mgd-slider',
        'free',
        'MGD Slider',
        '2.5.11',
        'shop.example.test',
        '5.8.2',
        static fn (): bool => $csrf,
        static fn (): bool => $rights,
        '<input type="hidden" name="jtl_token" value="TEST">',
        null,
        ['info.xml'],
        null,
        new InstallReporting(
            static function () use (&$pings): void {
                $pings++;
            },
            static function () use (&$on): bool {
                return $on;
            },
            static function (bool $v) use (&$on): void {
                $on = $v;
            },
            static fn (): string => 'Stand-Text',
            'Hinweis-Text',
        ),
    );
};
$stateFile = $tmp . '/state.json';
$state = static fn (): string => is_file($stateFile) ? (string) file_get_contents($stateFile) : '';

// Ohne Recht
$r = $make(true, false)->handle('POST', ['mgd_update_action' => 'check_now']);
$check('ohne Recht: Meldung Berechtigung', str_contains($r['html'], 'Berechtigung'));
$check('ohne Recht: keine Aktion, kein Formular', $state() === '' && !str_contains($r['html'], '<form'));

// Ohne CSRF
$r = $make(false, true)->handle('POST', ['mgd_update_action' => 'save_install', 'install_report' => '1']);
$check('ohne CSRF: Token-Meldung', str_contains($r['html'], 'Sicherheits-Token'));
$check('ohne CSRF: Schalter bleibt aus', $on === false && $state() === '');
$r = $make(false, true)->handle('POST', ['mgd_update_action' => 'deliver', 'confirm' => '1']);
$check('ohne CSRF: kein Download', $r['deliver'] === null);

// Seite ansehen: kein Abruf, auch nicht mit dem alten Schalter
$html = $make(true, true)->handle('GET', [])['html'];
$check('GET: Seite kommt', str_contains($html, 'Jetzt nach Updates suchen'));
$check('GET: Schalter "Automatische Updates" ist aus', str_contains($html, 'name="install_report"') && str_contains($html, 'Automatische Updates') && !str_contains($html, ' checked'));
$check('GET: kein Abruf', !str_contains($state(), 'last_check'));
file_put_contents($stateFile, '{"enabled":true}');
$make(true, true)->handle('GET', []);
$check('alter Schalter zählt nicht mehr', !str_contains($state(), 'last_check'));

// Klick prüft genau einmal, ohne Root-Keys = Kanal nicht eingerichtet
$html = $make(true, true)->handle('POST', ['mgd_update_action' => 'check_now'])['html'];
$check('Jetzt prüfen geht auch mit Schalter aus', $on === false && str_contains($state(), 'last_check'));
$check('ohne Root-Keys kein Update (nicht eingerichtet)', stripos($html, 'nicht eingerichtet') !== false);

// Schalter speichern
$make(true, true)->handle('POST', ['mgd_update_action' => 'save_install', 'install_report' => '1']);
$check('Schalter mit CSRF gespeichert', $on === true);
$make(true, true)->handle('POST', ['mgd_update_action' => 'save_install']);
$check('Schalter wieder aus', $on === false);

// Anzeige escaped
file_put_contents($stateFile, json_encode(['last_check' => time(), 'last_result' => ['status' => 'up_to_date', 'message' => '<script>alert(1)</script>']]));
$html = $make(true, true)->handle('GET', [])['html'];
$check('escaped: kein rohes <script>', !str_contains($html, '<script>') && str_contains($html, '&lt;script&gt;'));

// Prüfsummen-Adresse im Baukasten
$check('Baukasten kennt die Prüfsummen-Datei vom Slider', Config::PRODUCT === 'mgd-slider' && Setup::SIMPLE_PREFIX === 'https://theme.michael-gahn.de/plugin-updates/');

// aufräumen
foreach (glob($tmp . '/{,.}[!.]*', GLOB_BRACE) ?: [] as $f) {
    is_file($f) && unlink($f);
}
is_dir($tmp) && @rmdir($tmp);
echo $fails === 0 ? "ALLES OK\n" : "$fails FEHLER\n";
exit($fails === 0 ? 0 : 1);

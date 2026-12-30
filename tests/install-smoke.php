<?php

// Rauchtest Schalter "Automatische Updates" (Baukasten ab 1.37), ohne JTL und ohne Netz: php tests/install-smoke.php
declare(strict_types=1);

require __DIR__ . '/kit-autoload.php';

use Plugin\mgd_slider\Kit\Install\{InstallClient, JsonFileStore, Response, Settings, Transport};
use Plugin\mgd_slider\Kit\Install\Platform\Jtl;

$fails = 0;
$check = static function (string $name, bool $ok) use (&$fails): void {
    echo ($ok ? 'OK    ' : 'FEHLER') . ' ' . $name . "\n";
    $fails += $ok ? 0 : 1;
};
$tmp = sys_get_temp_dir() . '/mgd_slider_inst_' . bin2hex(random_bytes(4));
mkdir($tmp, 0700, true);

// Fake-Server statt Netz
$calls = [];
$http = new class ($calls) implements Transport {
    public function __construct(private array &$calls)
    {
    }

    public function send(string $method, string $url, array $headers): Response
    {
        $this->calls[] = [$method, $url, $headers];

        return new Response(200, ['x-mgd-install-key' => str_repeat('k', 40)], '{}');
    }
};
$now = 1_800_000_000;
$make = static function () use ($http, $tmp, &$now): InstallClient {
    return new InstallClient($http, new JsonFileStore($tmp . '/install.json'), 'mgd-slider', 'jtl5', '2.5.12', 'shop.example.test', static function () use (&$now): int {
        return $now;
    });
};
$client = $make();

// ab Werk aus, dann geht nichts raus
$check('ab Werk aus', !$client->isEnabled());
$check('aus = keine Meldung', $client->ping(true) === false && $calls === []);

// alter Schalter "Installation melden" war voreingestellt an und zählt nicht als Zustimmung
file_put_contents($tmp . '/install.json', json_encode(['report' => true, 'install_id' => '11111111-2222-4333-8444-555555555555']));
$client = $make();
$check('alter Schalter zählt nicht', !$client->isEnabled() && $client->ping(true) === false && $calls === []);

// Schalter im Admin
$html = Settings::render($client, '<input type="hidden" name="jtl_token" value="TEST">');
$check('Schalter heißt "Automatische Updates", Haken leer', str_contains($html, 'Automatische Updates') && !str_contains($html, ' checked'));
$check('Hinweis nennt Konto und gesendete Daten', str_contains($html, 'brauchst du ein Konto') && str_contains($html, 'Domain, Installations-ID'));
$check('Links zu Datenschutz und Nutzungsbedingungen', str_contains($html, Settings::PRIVACY_URL) && str_contains($html, Settings::TERMS_URL));
$post = [Settings::actionName($client) => '1', Settings::fieldName($client) => '1'];
$check('fremdes Formular ändert nichts', !Settings::handle($client, ['x' => '1']) && !$client->isEnabled());

// einschalten = einmal anmelden, danach höchstens 1x am Tag
$check('einschalten meldet einmal an', Settings::handle($client, $post) && $client->isEnabled() && count($calls) === 1);
$check('Adresse ist die Update-Adresse vom Slider', str_contains((string) ($calls[0][1] ?? ''), '/api/v1/updates/mgd-slider.json'));
$sent = strtolower(implode("\n", array_map(static fn ($k, $v) => $k . ': ' . $v, array_keys($calls[0][2] ?? []), $calls[0][2] ?? [])));
$check('Produkt, System und Domain gesendet, keine Mail-Adresse', str_contains($sent, 'jtl5') && str_contains($sent, 'shop.example.test') && !str_contains($sent, '@'));
$check('kein Prüfergebnis gesendet', !str_contains($sent, 'integrity') && !str_contains($sent, 'manifest') && !str_contains($sent, 'changed'));
$check('am selben Tag keine zweite Meldung', $client->ping() === false && count($calls) === 1);
$now += 86400 + 1;
$check('nach einem Tag wieder', $client->ping() && count($calls) === 2);
$check('Haken ist jetzt gesetzt', str_contains(Settings::render($client, ''), ' checked'));

// ausschalten
Settings::handle($client, [Settings::actionName($client) => '1']);
$check('ausschalten geht', !$client->isEnabled());
$n = count($calls);
$now += 86400 * 2;
$check('danach wird nichts mehr gesendet', $client->ping(true) === false && count($calls) === $n);

// falscher Produktname > null statt Absturz
$check('falsches Produkt gibt null', Jtl::client($tmp, 'Kaputt Name!', '2.5.12', 'shop.example.test') === null);

// aufräumen
foreach (glob($tmp . '/{,.}[!.]*', GLOB_BRACE) ?: [] as $f) {
    is_file($f) && unlink($f);
}
is_dir($tmp) && @rmdir($tmp);
echo $fails === 0 ? "ALLES OK\n" : "$fails FEHLER\n";
exit($fails === 0 ? 0 : 1);

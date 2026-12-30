<?php

// Autoload für die Rauchtests: im Shop lädt JTL den Baukasten (Kit/) selbst
declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Plugin\\mgd_slider\\Kit\\';
    $file = __DIR__ . '/../mgd_slider/Kit/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (str_starts_with($class, $prefix) && is_file($file)) {
        require_once $file;
    }
});

// die Tests prüfen das Verhalten ab Baukasten 1.37 (automatische Updates nur nach Einschalten)
if (version_compare(\Plugin\mgd_slider\Kit\KitInfo::VERSION, '1.37.0', '<')) {
    fwrite(STDERR, 'Diese Tests brauchen Baukasten 1.37.0 oder neuer, im Plugin liegt ' . \Plugin\mgd_slider\Kit\KitInfo::VERSION . "\n");
    exit(1);
}

<?php
/**
 ***********************************************************************************************
 * Versionsdatei fuer das Admidio-Plugin Mitgliedsbeitrag
 *
 * Seit Admidio 6 steht die Versionsnummer in plugin.json; diese Datei liest sie von dort,
 * damit es nur eine Stelle gibt, an der die Version gepflegt wird.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 *
 ***********************************************************************************************
 */
if (basename($_SERVER['SCRIPT_FILENAME']) === 'version.php') {
    exit('This page may not be called directly!');
}

$pluginManifest = json_decode((string) file_get_contents(__DIR__ . '/../plugin.json'), true);

$plugin_version = (string) ($pluginManifest['version'] ?? '');
$plugin_stand = '07.12.2026';

unset($pluginManifest);

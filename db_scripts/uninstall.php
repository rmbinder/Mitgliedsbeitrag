<?php
/**
 ***********************************************************************************************
 * Mitgliedsbeitrag – läuft beim Entfernen des Plugins unter Administration → Erweiterungen
 *
 * Löscht Zugriffsrollen, Konfiguration und E-Mail-Texte aller Organisationen. Die Profilfelder mit
 * den Mitgliederdaten werden ebenfalls gelöscht, außer ein anderes installiertes Plugin benutzt sie
 * mit (siehe Installation::DEPENDENT_PLUGINS und Installation::removeAllPluginData()).
 * Ein zweiter Lauf nach einem abgebrochenen Entfernen findet nichts mehr und schadet nicht.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
use AdmidioPlugin\MembershipFee\Service\Installation;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

Installation::removeAllPluginData();

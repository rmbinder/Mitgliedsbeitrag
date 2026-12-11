<?php
/**
 ***********************************************************************************************
 * Installation des Plugins Mitgliedsbeitrag (läuft einmal beim Installieren unter
 * Administration → Erweiterungen, für alle Organisationen gemeinsam)
 *
 * Legt die Konfigurationstabelle an. Was je Organisation nötig ist (Konfiguration, Profilfelder,
 * Zugriffsrolle), richtet Installation::setupOrganization() beim Aktivieren des Plugins ein.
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

Installation::createConfigTable();

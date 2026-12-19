<?php
/**
 ***********************************************************************************************
 * Mitgliedsbeitrag / Membership fee
 *
 * Version 7.0.0
 *
 * This plugin calculates membership fees based on role assignments.
 *
 * Author: rmb
 *
 * Compatible with Admidio version 6
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
use Admidio\Infrastructure\Exception;
use AdmidioPlugin\MembershipFee\Config\ConfigTable;
use AdmidioPlugin\MembershipFee\Service\Installation;

try {
    require_once (__DIR__ . '/../../../system/common.php');
    require_once (__DIR__ . '/../../../system/login_valid.php');
    require_once (__DIR__ . '/../src/common_function.php');

    // only authorized user are allowed to start this module
    // Administratoren dürfen immer weiter, damit sie unten eine fehlende Einrichtung der Organisation nachholen
    // können: Der Menüpunkt gilt für alle Organisationen, und unter "Sichtbar für" steht dann womöglich nur
    // die Zugriffsrolle einer anderen Organisation. Die übrigen Seiten prüfen die Berechtigung selbst.
    if (! isUserAuthorized() && ! $gCurrentUser->isAdministrator()) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    $gNavigation->addStartUrl(CURRENT_URL);

    $pPreferences = new ConfigTable();
    $checked = $pPreferences->checkforupdate();

    if ($checked === 1) {
        // Nur Update der Konfigurationstabelle (Konfigurationdaten sind vorhanden, der Stand ist aber unterschiedlich zur Version.php)
        $pPreferences->init();
    }

    $pPreferences->read();

    // Normalerweise richtet Admidio das Plugin beim Aktivieren für die Organisation ein (Aktion "plugin_enabled").
    // Fehlt etwas (Profilfelder, Zugriffsrolle, Menüpunkt), holt ein Administrator die Einrichtung hier nach.
    if ($checked === 2 || (int) ($pPreferences->config['install']['access_role_id'] ?? 0) === 0 || (int) ($pPreferences->config['install']['menu_item_id'] ?? 0) === 0) {
        if (! $gCurrentUser->isAdministrator()) {
            throw new Exception('SYS_NO_RIGHTS');
        }
        if (! Installation::isAllowedInCurrentOrganization()) {
            throw new Exception('PLG_MEMBERSHIPFEE_CHILD_ORGANIZATION_NOT_ALLOWED');
        }
        Installation::setupOrganization();
    }

    admRedirect(mbUrl('membership_fee.php'));
} catch (Exception $e) {
    $gMessage->show($e->getMessage());
}


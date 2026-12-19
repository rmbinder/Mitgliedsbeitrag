<?php
/**
 ***********************************************************************************************
 * Mitgliedsbeitrag – Einstiegsdatei des Plugins für Admidio 6
 *
 * Admidio bindet diese Datei einmal je Aufruf ein, wenn das Plugin installiert und für die
 * Organisation aktiviert ist. Sie meldet nur die Erweiterungen an; die Seiten liegen unter modules/.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
use Admidio\Hooks\Hooks;
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Plugins\Plugin;
use Admidio\Infrastructure\Plugins\PluginPanel;
use AdmidioPlugin\MembershipFee\Presenter\MembershipfeeSettingsPanels;
use AdmidioPlugin\MembershipFee\Service\Installation;
use AdmidioPlugin\MembershipFee\Service\OverviewWidget;

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    exit('This page may not be called directly!');
}

/* Wird das Plugin für eine Organisation aktiviert: Konfiguration, Profilfelder und Zugriffsrolle einrichten */
Hooks::addAction('plugin_enabled', static function (Plugin $plugin): void {
    if ($plugin->id === Installation::PLUGIN_ID) {
        // in einer untergeordneten Organisation nur, wenn die übergeordnete Organisation es erlaubt;
        // die Exception lässt Admidio das Einschalten zurücknehmen
        if (! Installation::isAllowedInCurrentOrganization()) {
            throw new Exception('PLG_MEMBERSHIPFEE_CHILD_ORGANIZATION_NOT_ALLOWED');
        }
        Installation::setupOrganization();
    }
}, 20, 1, Installation::PLUGIN_ID);

/* Vor dem Entfernen unter Administration → Erweiterungen darauf hinweisen, was gelöscht wird und was bleibt */
Hooks::addFilter('plugin_removal_warnings', static function (array $warnings, Plugin $plugin): array {
    global $gL10n;

    if ($plugin->id === Installation::PLUGIN_ID) {
        $dependentPlugins = Installation::getInstalledDependentPlugins();
        if ($dependentPlugins === array()) {
            $warnings[] = $gL10n->get('PLG_MEMBERSHIPFEE_REMOVAL_WARNING');
        } else {
            $warnings[] = $gL10n->get('PLG_MEMBERSHIPFEE_REMOVAL_WARNING_KEEP_FIELDS', array(implode(', ', $dependentPlugins)));
        }
    }
    return $warnings;
}, 20, 2, Installation::PLUGIN_ID);

/* Einstellungen des Plugins unter Einstellungen → Erweiterungen */
Hooks::addFilter(PluginPanel::HOOK, array(MembershipfeeSettingsPanels::class, 'register'), 20, 1, Installation::PLUGIN_ID);

/* Widget auf der Übersichtsseite: eigener Beitrag, Bezahlt-Datum und Fälligkeit */
OverviewWidget::register();

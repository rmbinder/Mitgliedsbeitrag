<?php
/**
 ***********************************************************************************************
 * Mitgliedsbeitrag – Widget auf der Übersichtsseite (Admidio 6)
 *
 * Zeigt dem angemeldeten Mitglied seinen Beitrag, den Beitragstext, das Bezahlt-Datum und die
 * Fälligkeit. Wer das Widget sieht und an welcher Stelle es steht, wird in den Einstellungen unter
 * "Übersicht & Erweiterungen" festgelegt (Einstellungen mitgliedsbeitrag_plugin_enabled und
 * mitgliedsbeitrag_overview_sequence aus plugin.json). Mit mitgliedsbeitrag_widget_display =
 * "open_only" erscheint es nur, solange der Beitrag des Mitglieds offen ist.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
namespace AdmidioPlugin\MembershipFee\Service;

use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Plugins\Plugin;
use Admidio\Infrastructure\Plugins\PluginRegistry;
use Admidio\Infrastructure\Plugins\PluginWidget;
use Admidio\UI\Presenter\PagePresenter;
use Admidio\Users\Entity\User;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

/**
 * Das Übersichts-Widget des Mitgliedsbeitrags.
 */
final class OverviewWidget
{
    /**
     * Position des Widgets, solange die Einstellung keinen Wert hat
     */
    private const DEFAULT_SEQUENCE = 30;

    /**
     * Meldet das Widget an. Wird von plugin.php aufgerufen.
     *
     * @return void
     */
    public static function register(): void
    {
        $plugin = PluginRegistry::get(Installation::PLUGIN_ID);
        if ($plugin === null) {
            return;
        }

        PluginWidget::register($plugin, array(self::class, 'render'), array(
            'sequence' => self::DEFAULT_SEQUENCE
        ));
    }

    /**
     * Erzeugt das HTML des Widgets. Ob es überhaupt angezeigt wird, hat Admidio vorher anhand der
     * Einstellung mitgliedsbeitrag_plugin_enabled entschieden.
     *
     * @param PagePresenter $page
     * @param Plugin $plugin
     * @return string
     * @throws Exception
     */
    public static function render(PagePresenter $page, Plugin $plugin): string
    {
        global $gDb, $gL10n, $gProfileFields, $gSettingsManager, $gValidLogin, $gCurrentOrgId, $gCurrentUserId;

        $variables = array(
            'name' => $plugin->id,
            'valid_login' => (bool) $gValidLogin,
            'overview_no_data' => '',
            'overview_fee' => '',
            'overview_contributory_text' => '',
            'overview_paid' => '',
            'overview_duedate' => '',
            'overview_fee_free' => false,
            'overview_direct_debit' => false,
            'overview_iban_masked' => ''
        );

        if ($gValidLogin) {
            $user = new User($gDb, $gProfileFields, (int) $gCurrentUserId);
            $fee = (string) $user->getValue('FEE' . $gCurrentOrgId);

            if (($fee === '' || (float) str_replace(',', '.', $fee) == 0) && !self::hasRoleWithFee((int) $gCurrentUserId)) {
                // beitragsfrei: kein Beitrag gespeichert (oder 0) und keine aktive Rolle mit Beitrag
                // (z. B. Ehrenmitglieder)
                $variables['overview_fee_free'] = true;
            } elseif ($fee === '' || (float) str_replace(',', '.', $fee) == 0) {
                $variables['overview_no_data'] = $gL10n->get('PLG_MEMBERSHIPFEE_OVERVIEW_NO_DATA', array(
                    $user->getValue('FIRST_NAME'),
                    $user->getValue('LAST_NAME')
                ));
            } else {
                $variables['overview_fee'] = $fee . ' ' . $gSettingsManager->getString('system_currency');
                $variables['overview_contributory_text'] = (string) $user->getValue('CONTRIBUTORY_TEXT' . $gCurrentOrgId);
                $variables['overview_paid'] = (string) $user->getValue('PAID' . $gCurrentOrgId);
                $variables['overview_duedate'] = (string) $user->getValue('DUEDATE' . $gCurrentOrgId);

                // Zahlungsart: Lastschrift, wenn IBAN, Mandatsreferenz und Mandatsdatum vorhanden sind
                // (diese Daten braucht der SEPA-Export), sonst Rechnung/Überweisung
                $iban = (string) $user->getValue('IBAN');
                $variables['overview_direct_debit'] = $iban !== ''
                    && (string) $user->getValue('MANDATEID' . $gCurrentOrgId) !== ''
                    && (string) $user->getValue('MANDATEDATE' . $gCurrentOrgId) !== '';
                if ($variables['overview_direct_debit']) {
                    $variables['overview_iban_masked'] = self::maskIban($iban);
                }
            }
        }

        // Einstellung "Widget anzeigen": "never" blendet das Widget ganz aus; bei "open_only"
        // erscheint es ohne Beitrag oder mit Bezahlt-Datum nicht (auch nicht für Besucher)
        $settings = $plugin->getSettingValues();
        $display = $settings['mitgliedsbeitrag_widget_display'] ?? 'always';
        if ($display === 'never') {
            return '';
        }
        if ($display === 'open_only'
            && ($variables['overview_fee'] === '' || $variables['overview_paid'] !== '')) {
            return '';
        }

        return $plugin->renderTemplate($page, 'overview.plugin.membershipfee.tpl', $variables);
    }

    /**
     * Prüft, ob das Mitglied in der aktuellen Organisation einer aktiven Rolle mit Beitrag angehört.
     *
     * @param int $userId
     * @return bool
     * @throws Exception
     */
    private static function hasRoleWithFee(int $userId): bool
    {
        global $gDb, $gCurrentOrgId;

        $sql = 'SELECT COUNT(*)
                  FROM ' . TBL_MEMBERS . '
            INNER JOIN ' . TBL_ROLES . '
                    ON rol_id = mem_rol_id
            INNER JOIN ' . TBL_CATEGORIES . '
                    ON cat_id = rol_cat_id
                 WHERE mem_usr_id = ? -- $userId
                   AND mem_begin <= ? -- DATE_NOW
                   AND mem_end >= ? -- DATE_NOW
                   AND rol_cost > 0
                   AND cat_org_id = ? -- $gCurrentOrgId';

        return (int) $gDb->queryPrepared($sql, array($userId, DATE_NOW, DATE_NOW, $gCurrentOrgId))->fetchColumn() > 0;
    }

    /**
     * Maskiert eine IBAN für die Anzeige: nur Länderkennung, Prüfziffer und die letzten vier Stellen
     * bleiben sichtbar, z. B. "DE12 •••• 1234".
     *
     * @param string $iban
     * @return string
     */
    public static function maskIban(string $iban): string
    {
        $iban = strtoupper((string) preg_replace('/\s+/', '', $iban));
        if (strlen($iban) < 9) {
            return '••••';
        }

        return substr($iban, 0, 4) . ' •••• ' . substr($iban, -4);
    }
}

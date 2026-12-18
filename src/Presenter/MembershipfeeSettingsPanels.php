<?php
namespace AdmidioPlugin\MembershipFee\Presenter;

use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Plugins\PluginPanel;
use Admidio\Infrastructure\Utils\SecurityUtils;
use AdmidioPlugin\MembershipFee\Service\Installation;

/**
 * Bereiche des Mitgliedsbeitrags in den Einstellungen von Admidio
 *
 * Die Einstellungen des Plugins stehen unter Einstellungen → Erweiterungen. Jede Gruppe der bisherigen
 * Einstellungsseite (Beiträge, Rollen, Export & Kommunikation, System, Sicherheit) wird ein eigener Bereich,
 * dessen Unterbereiche als Karten untereinander stehen. Die Formulare selbst und das Speichern bleiben
 * in MembershipfeePreferencesPresenter und modules/preferences.php.
 *
 * Die Einstellungen des Übersichts-Widgets kommen aus plugin.json; Admidio zeigt sie im Bereich
 * "membershipfee" unter Einstellungen → Übersicht Erweiterungen.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 */
final class MembershipfeeSettingsPanels
{
    /** Anfang der Kennungen der Bereiche; die Gruppe hängt sich an (z. B. membershipfee_fees) */
    public const PANEL_PREFIX = Installation::PLUGIN_ID . '_';

    /** Reihenfolge der Bereiche unter Einstellungen → Erweiterungen */
    private const SEQUENCE = 30;

    /** Symbol je Gruppe */
    private const ICONS = array(
        'fees' => 'bi-currency-euro',
        'roles' => 'bi-people',
        'export' => 'bi-send',
        'system' => 'bi-gear',
        'security' => 'bi-key'
    );

    /**
     * Meldet die Bereiche bei Admidio an (Filter PluginPanel::HOOK).
     *
     * @param array<int,array<string,mixed>> $panels
     * @return array<int,array<string,mixed>>
     */
    public static function register(array $panels): array
    {
        global $gL10n;

        $sequence = self::SEQUENCE;
        foreach (self::groupLabels() as $group => $label) {
            $panels[] = array(
                'id' => self::PANEL_PREFIX . $group,
                'title' => $gL10n->get('PLG_MEMBERSHIPFEE_NAME') . ': ' . $label,
                'icon' => self::ICONS[$group],
                'section' => PluginPanel::SECTION_DEFAULT,
                'sequence' => $sequence++,
                'subcards' => true,
                'create' => static fn(): string => self::createPanel($group)
            );
        }
        return $panels;
    }

    /**
     * Kennung des Bereichs in den Einstellungen von Admidio, in dem ein Unterbereich steht.
     *
     * @param string $subPanel Unterbereich, z. B. 'family_roles'; leer für den ersten Bereich
     */
    public static function panelIdFor(string $subPanel = ''): string
    {
        foreach (MembershipfeePreferencesPresenter::preferenceTabs() as $tab) {
            if ($subPanel === '' || in_array($subPanel, array_column($tab['panels'], 'id'), true)) {
                return self::PANEL_PREFIX . $tab['key'];
            }
        }
        return self::PANEL_PREFIX . 'fees';
    }

    /**
     * Adresse der Einstellungen des Plugins. Administratoren kommen zu den Einstellungen von Admidio;
     * Rollen, denen die Einstellungen des Plugins nur freigegeben sind (Sicherheit → Zugriff), haben dort
     * keinen Zugang und erhalten weiter die Einstellungsseite des Plugins.
     *
     * @param string $subPanel Unterbereich, der geöffnet werden soll
     * @throws Exception
     */
    public static function url(string $subPanel = ''): string
    {
        global $gCurrentUser;

        if ($gCurrentUser->isAdministrator()) {
            return SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/preferences.php', array(
                'panel' => self::panelIdFor($subPanel)
            ));
        }
        return SecurityUtils::encodeUrl(mbUrl('preferences.php'), $subPanel === '' ? array() : array(
            'panel' => $subPanel
        ));
    }

    /**
     * Inhalt eines Bereichs: alle Unterbereiche der Gruppe als Karten
     *
     * @param string $group Gruppe, z. B. 'roles'
     * @throws Exception
     * @throws \Smarty\Exception
     */
    public static function createPanel(string $group): string
    {
        require_once __DIR__ . '/../common_function.php';

        if (!isUserAuthorizedForPreferences()) {
            throw new Exception('SYS_NO_RIGHTS');
        }

        $presenter = new MembershipfeePreferencesPresenter();
        $cards = array();
        foreach (MembershipfeePreferencesPresenter::preferenceTabs() as $tab) {
            if ($tab['key'] !== $group) {
                continue;
            }
            foreach ($tab['panels'] as $panel) {
                $method = 'create' . str_replace('_', '', ucwords($panel['id'], '_')) . 'Form';
                $cards[] = array(
                    'id' => $panel['id'],
                    'title' => $panel['title'],
                    'icon' => $panel['icon'],
                    'html' => $presenter->{$method}()
                );
            }
        }

        $smarty = $presenter->getSmartyTemplate();
        $smarty->assign('mbCards', $cards);
        return $smarty->fetch(__DIR__ . '/../../templates/preferences.cards.plugin.membershipfee.tpl');
    }

    /**
     * Gruppen mit ihrer Bezeichnung, in der Reihenfolge der Einstellungsseite
     *
     * @return array<string,string>
     * @throws Exception
     */
    private static function groupLabels(): array
    {
        $labels = array();
        foreach (MembershipfeePreferencesPresenter::preferenceTabs() as $tab) {
            $labels[$tab['key']] = $tab['label'];
        }
        return $labels;
    }
}

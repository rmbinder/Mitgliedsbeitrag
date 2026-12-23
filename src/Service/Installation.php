<?php
/**
 ***********************************************************************************************
 * Installation des Plugins Mitgliedsbeitrag unter Admidio 6
 *
 * Admidio installiert das Plugin über Administration → Erweiterungen. Dabei legt
 * db_scripts/install.sql einmal für alle Organisationen die Konfigurationstabelle an.
 * Was je Organisation nötig ist (Konfiguration, Profilfelder, Zugriffsrolle, Rechte am
 * Menüpunkt), erledigt setupOrganization(), sobald das Plugin für eine Organisation
 * aktiviert wird (Aktion "plugin_enabled", siehe plugin.php).
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
namespace AdmidioPlugin\MembershipFee\Service;

use Admidio\Categories\Entity\Category;
use Admidio\Infrastructure\Database;
use Admidio\Infrastructure\Entity\Entity;
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Plugins\PluginRegistry;
use Admidio\Menu\Entity\MenuEntry;
use Admidio\ProfileFields\Entity\ProfileField;
use Admidio\Roles\Entity\Role;
use Admidio\Roles\Entity\RolesRights;
use AdmidioPlugin\MembershipFee\Config\ConfigTable;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

/**
 * Installations- und Einrichtungsroutinen des Plugins.
 */
final class Installation
{
    /**
     * Die Plugin-ID (= Name des Plugin-Ordners)
     */
    public const PLUGIN_ID = 'membershipfee';

    /**
     * Ordnernamen früherer Versionen unter adm_plugins/ (Admidio 5), klein geschrieben.
     * "MembershipFee" wird über den Vergleich in Kleinbuchstaben ebenfalls erkannt.
     */
    public const LEGACY_FOLDERS = array('mitgliedsbeitrag', 'membershipfee');

    /**
     * Name der Konfigurationstabelle ohne Präfix. Die Tabelle wird von mehreren Plugins
     * gemeinsam genutzt (die Einträge des Mitgliedsbeitrags beginnen mit "PMB__").
     */
    public const CONFIG_TABLE = '_plugin_preferences';

    /**
     * Plugins, die Profilfelder des Mitgliedsbeitrags mitbenutzen (z. B. IBAN, Mandat, Bezahlt-Datum).
     * Ist eines davon installiert, bleiben die Profilfelder beim Entfernen des Mitgliedsbeitrags erhalten.
     * Sonst werden sie mit allen Mitgliederdaten gelöscht, damit keine Bankdaten ohne Zweck liegen bleiben.
     */
    public const DEPENDENT_PLUGINS = array('cashbook');

    /**
     * Profilfelder, die für alle Organisationen gelten (usf_name_intern)
     */
    private const GLOBAL_PROFILE_FIELDS = array(
        'BANK', 'BIC', 'DEBTOR', 'DEBTOR_CITY', 'DEBTOR_EMAIL', 'DEBTOR_POSTCODE', 'DEBTOR_STREET',
        'IBAN', 'ORIG_DEBTOR_AGENT', 'ORIG_IBAN'
    );

    /**
     * Profilfelder je Organisation (usf_name_intern ohne die angehängte Organisations-ID)
     */
    private const ORGANIZATION_PROFILE_FIELDS = array(
        'ACCESSION', 'CONTRIBUTORY_TEXT', 'DUEDATE', 'FEE', 'MANDATEDATE', 'MANDATEID', 'MEMBERNUMBER',
        'ORIG_MANDATEID', 'PAID', 'SEQUENCETYPE'
    );

    /**
     * Kategorien der Profilfelder: für alle Organisationen bzw. je Organisation (ohne Organisations-ID)
     */
    private const GLOBAL_CATEGORIES = array('ACCOUNT_DATA');
    private const ORGANIZATION_CATEGORIES = array('MANDATE', 'MEMBERSHIP', 'MEMBERSHIP_FEE');

    /**
     * Richtet das Plugin für die aktuelle Organisation ein. Die Routine kann beliebig oft
     * laufen; sie ergänzt nur, was fehlt.
     *
     * 1. fehlende Kategorien und Profilfelder
     * 2. Standardwerte der Konfiguration (die Tabelle legt db_scripts/install.sql an); sie enthalten
     *    die IDs der Profilfelder, deshalb müssen die Felder vorher vorhanden sein
     * 3. Zugriffsrolle (der aktuelle Benutzer wird Mitglied)
     * 4. Zugriffsrolle bei "Sichtbar für" des Menüpunkts eintragen
     *
     * @return void
     * @throws Exception
     */
    public static function setupOrganization(): void
    {
        global $gCurrentSession;

        self::createMissingProfileFields();

        $pPreferences = new ConfigTable();
        $pPreferences->init();

        $roleId = self::ensureAccessRole((int) $pPreferences->config['install']['access_role_id']);
        $menuId = self::grantMenuAccess($roleId);

        // für die Deinstallation die IDs von Zugriffsrolle und Menüpunkt speichern
        $pPreferences->config['install']['access_role_id'] = $roleId;
        $pPreferences->config['install']['menu_item_id'] = $menuId;
        $pPreferences->save();

        // damit die Menüeinträge aktualisiert werden: alle Sessions neu laden
        if (isset($gCurrentSession)) {
            $gCurrentSession->reloadAllSessions();
        }
    }

    /**
     * Prüft, ob das Plugin in der aktuellen Organisation eingerichtet und eingeschaltet werden darf.
     * In der übergeordneten Organisation (und ohne Organisationsstruktur) ist das immer der Fall; in einer
     * untergeordneten Organisation nur, wenn die übergeordnete Organisation es in den Einstellungen
     * (Sicherheit → Zugriffsberechtigung) freigegeben hat.
     *
     * @return bool true, wenn das Plugin in der aktuellen Organisation erlaubt ist
     * @throws Exception
     */
    public static function isAllowedInCurrentOrganization(): bool
    {
        global $gDb, $gCurrentOrganization;

        if (! $gCurrentOrganization->isChildOrganization()) {
            return true;
        }

        $tableName = TABLE_PREFIX . self::CONFIG_TABLE;
        if (! $gDb->tableExists($tableName)) {
            return false;
        }

        $sql = 'SELECT plp_value
                  FROM ' . $tableName . '
                 WHERE plp_name = ? -- PMB__access__child_organizations
                   AND plp_org_id = ? -- org_org_id_parent';
        $value = $gDb->queryPrepared($sql, array('PMB__access__child_organizations', (int) $gCurrentOrganization->getValue('org_org_id_parent')))->fetchColumn();

        return $value !== false && (string) $value === '1';
    }

    /**
     * Prüft, ob die Zugriffsrolle der aktuellen Organisation vorhanden ist, und legt sie bei Bedarf an.
     *
     * @param int $roleId Die gespeicherte ID der Zugriffsrolle (0, wenn noch keine gespeichert ist)
     * @return int Die ID der Zugriffsrolle
     * @throws Exception
     */
    public static function ensureAccessRole(int $roleId): int
    {
        global $gDb, $gL10n, $gCurrentOrgId, $gCurrentUser;

        // die gespeicherte Rolle verwenden, wenn es sie in dieser Organisation noch gibt
        if ($roleId > 0) {
            $sql = 'SELECT rol_id
                      FROM ' . TBL_ROLES . '
                INNER JOIN ' . TBL_CATEGORIES . '
                        ON cat_id = rol_cat_id
                     WHERE rol_id = ? -- $roleId
                       AND cat_org_id = ? -- $gCurrentOrgId';
            $statement = $gDb->queryPrepared($sql, array($roleId, $gCurrentOrgId));
            if ($statement->fetchColumn() !== false) {
                return $roleId;
            }
        }

        // die Id (cat_id) der Rollenkategorie "Allgemein" ermitteln
        $category = new Category($gDb);
        $category->readDataByColumns(array(
            'cat_org_id' => $gCurrentOrgId,
            'cat_type' => 'ROL',
            'cat_name_intern' => 'COMMON'
        ));
        $categoryCommonId = (int) $category->getValue('cat_id');

        $role = new Role($gDb);

        // eine eventuell vorhandene Rolle dieser Organisation einlesen: gesucht wird nach dem Namen der Rolle in
        // allen Sprachen des Plugins, damit keine zweite Rolle entsteht, wenn die erste in einer anderen Sprache
        // angelegt wurde (eine umbenannte Rolle wird nicht erkannt)
        $roleNames = self::getAccessRoleNames();
        $sql = 'SELECT rol_id
                  FROM ' . TBL_ROLES . '
                 WHERE rol_cat_id = ? -- $categoryCommonId
                   AND rol_name IN (' . Database::getQmForValues($roleNames) . ')
              ORDER BY rol_id';
        $existingRoleId = $gDb->queryPrepared($sql, array_merge(array($categoryCommonId), $roleNames))->fetchColumn();
        if ($existingRoleId !== false) {
            $role->readDataById((int) $existingRoleId);
        }

        // nur wenn es keine Rolle gibt, eine neue anlegen (mehr als eine Rolle wird nicht betrachtet)
        if ((int) $role->getValue('rol_id') === 0) {
            $role->saveChangesWithoutRights();
            $role->setValue('rol_edit_user', 1);
            $role->setValue('rol_cat_id', $categoryCommonId, false);
            $role->setValue('rol_name', $gL10n->get('PLG_MEMBERSHIPFEE_ACCESS_TO_PLUGIN'));
            $role->setValue('rol_description', $gL10n->get('PLG_MEMBERSHIPFEE_ACCESS_TO_PLUGIN_DESC'));
            $role->save();

            // den aktuellen Benutzer (der das Plugin aktiviert) dieser Rolle hinzufügen
            $role->startMembership((int) $gCurrentUser->getValue('usr_id'));
            $role->save();
        }

        return (int) $role->getValue('rol_id');
    }

    /**
     * Liefert den Namen der Zugriffsrolle in allen Sprachen des Plugins (Sprachdateien unter languages/).
     *
     * @return array<int,string> Die Namen, mindestens der in der aktuellen Sprache
     */
    public static function getAccessRoleNames(): array
    {
        global $gL10n;

        $names = array($gL10n->get('PLG_MEMBERSHIPFEE_ACCESS_TO_PLUGIN'));

        foreach (glob(__DIR__ . '/../../languages/*.xml') ?: array() as $languageFile) {
            $xml = @simplexml_load_file($languageFile);
            if ($xml === false) {
                continue;
            }
            foreach ($xml->xpath('//string[@name="PLG_MEMBERSHIPFEE_ACCESS_TO_PLUGIN"]') ?: array() as $string) {
                $name = trim((string) $string);
                if ($name !== '') {
                    $names[] = $name;
                }
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * Ermittelt den Menüpunkt, den Admidio beim Installieren für das Plugin angelegt hat.
     *
     * @return int Die ID des Menüpunkts oder 0, wenn es keinen gibt
     * @throws Exception
     */
    public static function getMenuEntryId(): int
    {
        global $gDb;

        $sql = 'SELECT men_id
                  FROM ' . TBL_MENU . '
            INNER JOIN ' . TBL_COMPONENTS . '
                    ON com_id = men_com_id
                 WHERE com_type = ? -- PluginRegistry::COMPONENT_TYPE
                   AND com_name_intern = ? -- self::PLUGIN_ID
              ORDER BY men_id';
        $statement = $gDb->queryPrepared($sql, array(PluginRegistry::COMPONENT_TYPE, self::PLUGIN_ID));
        $menuId = $statement->fetchColumn();

        return $menuId === false ? 0 : (int) $menuId;
    }

    /**
     * Trägt die Zugriffsrolle bei "Sichtbar für" des Menüpunkts ein. Ohne Eintrag dürfte jeder
     * angemeldete Benutzer das Plugin aufrufen (siehe isUserAuthorized()).
     *
     * @param int $roleId Die ID der Zugriffsrolle
     * @return int Die ID des Menüpunkts oder 0, wenn es keinen gibt
     * @throws Exception
     */
    public static function grantMenuAccess(int $roleId): int
    {
        global $gDb;

        $menuId = self::getMenuEntryId();

        if ($menuId > 0 && $roleId > 0) {
            $rightMenuView = new RolesRights($gDb, 'menu_view', $menuId);
            if (!in_array($roleId, array_map('intval', $rightMenuView->getRolesIds()), true)) {
                $rightMenuView->addRoles(array($roleId));
            }
        }

        return $menuId;
    }

    /**
     * Übernimmt den Menüpunkt einer Version vor Admidio 6: Der Menüpunkt wird dem Plugin zugeordnet
     * und zeigt danach auf modules/index.php. Die Einstellungen bei "Sichtbar für" bleiben erhalten,
     * und Admidio legt keinen zweiten Menüpunkt an.
     *
     * @return void
     * @throws Exception
     */
    public static function takeOverLegacyMenuEntry(): void
    {
        global $gDb;

        $plugin = PluginRegistry::get(self::PLUGIN_ID);
        if ($plugin === null) {
            return;
        }

        $sql = 'SELECT com_id
                  FROM ' . TBL_COMPONENTS . '
                 WHERE com_type = ? -- PluginRegistry::COMPONENT_TYPE
                   AND com_name_intern = ? -- self::PLUGIN_ID';
        $componentId = (int) $gDb->queryPrepared($sql, array(PluginRegistry::COMPONENT_TYPE, self::PLUGIN_ID))->fetchColumn();
        if ($componentId === 0) {
            return;
        }

        // Admidio 5 legte den Menüpunkt mit der URL /adm_plugins/<Ordner>/index.php an. Das Update auf
        // Admidio 6 macht daraus plugins/<Ordner>/index.php (ohne führenden Schrägstrich, dadurch ist
        // der Link kaputt). Der Ordner hieß je nach Version mitgliedsbeitrag oder MembershipFee.
        // Der Menüpunkt wird übernommen und bekommt die richtige URL.
        $conditions = array();
        $params = array();
        foreach (self::LEGACY_FOLDERS as $folder) {
            $conditions[] = 'LOWER(men_url) LIKE ?';
            $params[] = '%plugins/' . $folder . '/index.php';
        }
        $params[] = '%/modules/%';

        $sql = 'SELECT men_id
                  FROM ' . TBL_MENU . '
                 WHERE men_com_id IS NULL
                   AND (' . implode(' OR ', $conditions) . ') -- %plugins/<Ordner>/index.php
                   AND men_url NOT LIKE ? -- %/modules/%
              ORDER BY men_id';
        $statement = $gDb->queryPrepared($sql, $params);
        $menuId = $statement->fetchColumn();
        if ($menuId === false) {
            return;
        }

        $menuEntry = new MenuEntry($gDb, (int) $menuId);
        $menuEntry->setValue('men_com_id', $componentId);
        $menuEntry->setValue('men_url', (string) substr($plugin->getUrl(), strlen(ADMIDIO_URL)));
        $menuEntry->save();

        $menuEntry->readDataById((int) $menuId);
        $menuEntry->setValue('men_name_intern', self::PLUGIN_ID);
        $menuEntry->save();
    }

    /**
     * Löscht eine Rolle mit Role::delete(), auch wenn sie zu einer anderen Organisation gehört: Für die Dauer des
     * Löschens gilt die Organisation der Rolle als aktuelle Organisation. Ein Fehler verhindert das Entfernen des
     * Plugins nicht, wird aber protokolliert.
     *
     * @param int $roleId Die ID der Rolle
     * @param int $orgId Die Organisation der Rolle (0 bei einer organisationsübergreifenden Kategorie)
     * @return void
     */
    public static function deleteRoleOfOrganization(int $roleId, int $orgId): void
    {
        global $gDb, $gLogger;

        if ($roleId <= 0) {
            return;
        }

        $previousOrgId = $GLOBALS['gCurrentOrgId'];
        try {
            if ($orgId > 0) {
                $GLOBALS['gCurrentOrgId'] = $orgId;
            }
            $role = new Role($gDb, $roleId);
            if ((int) $role->getValue('rol_id') > 0) {
                $role->delete();
            }
        } catch (\Throwable $e) {
            // eine Rolle, die sich nicht löschen lässt, darf das Entfernen nicht verhindern
            if (isset($gLogger)) {
                $gLogger->warning('membershipfee: the access role could not be deleted.', array(
                    'rol_id' => $roleId,
                    'org_id' => $orgId,
                    'error' => $e->getMessage()
                ));
            }
        } finally {
            $GLOBALS['gCurrentOrgId'] = $previousOrgId;
        }
    }

    /**
     * Entfernt beim Entfernen des Plugins (Administration → Erweiterungen) die Daten aller Organisationen:
     * Zugriffsrollen, Konfiguration und E-Mail-Texte. Die Konfigurationstabelle wird gelöscht, wenn
     * danach keine Einträge anderer Plugins mehr darin stehen.
     *
     * Die Profilfelder und ihre Kategorien werden mit allen Mitgliederdaten gelöscht, es sei denn,
     * ein Plugin aus DEPENDENT_PLUGINS ist installiert und benutzt sie mit (z. B. das Kassenbuch
     * IBAN, Mandat und Bezahlt-Datum).
     *
     * @return void
     * @throws Exception
     */
    public static function removeAllPluginData(): void
    {
        global $gDb;

        $tableName = TABLE_PREFIX . self::CONFIG_TABLE;

        if ($gDb->tableExists($tableName)) {
            // Zugriffsrollen aller Organisationen löschen
            // Admidio liest und löscht nur Rollen der aktuellen Organisation (Role::readData() wirft sonst eine
            // Exception). Deshalb wird für jede Rolle kurz auf deren Organisation gewechselt und danach zurück.
            $sql = 'SELECT plp_value
                      FROM ' . $tableName . '
                     WHERE plp_name = ? -- PMB__install__access_role_id';
            $roleIds = array_filter(array_map('intval', $gDb->queryPrepared($sql, array('PMB__install__access_role_id'))->fetchAll(\PDO::FETCH_COLUMN)));

            $sql = 'SELECT cat_org_id
                      FROM ' . TBL_ROLES . '
                INNER JOIN ' . TBL_CATEGORIES . '
                        ON cat_id = rol_cat_id
                     WHERE rol_id = ? -- $roleId';
            foreach (array_unique($roleIds) as $roleId) {
                $orgId = $gDb->queryPrepared($sql, array($roleId))->fetchColumn();
                if ($orgId !== false) {
                    self::deleteRoleOfOrganization($roleId, (int) $orgId);
                }
            }

            // Konfiguration aller Organisationen löschen
            $sql = 'DELETE FROM ' . $tableName . '
                     WHERE plp_name LIKE ? -- PMB__%';
            $gDb->queryPrepared($sql, array('PMB\\_\\_%'));

            // die Tabelle nur löschen, wenn keine Einträge anderer Plugins mehr darin stehen
            $sql = 'SELECT COUNT(*) FROM ' . $tableName;
            if ((int) $gDb->queryPrepared($sql)->fetchColumn() === 0) {
                $gDb->queryPrepared('DROP TABLE ' . $tableName);
            }
        }

        // E-Mail-Texte aller Organisationen löschen
        $sql = 'DELETE FROM ' . TBL_TEXTS . '
                 WHERE txt_name LIKE ? -- PMBMAIL_%';
        $gDb->queryPrepared($sql, array('PMBMAIL\\_%'));

        // Profilfelder nur löschen, wenn kein anderes installiertes Plugin sie mitbenutzt
        if (self::getInstalledDependentPlugins() === array()) {
            self::deleteProfileFieldsOfAllOrganizations();
        }
    }

    /**
     * Liefert die Namen der installierten Plugins, die Profilfelder des Mitgliedsbeitrags mitbenutzen
     * (siehe DEPENDENT_PLUGINS).
     *
     * @return array<int,string> Anzeigenamen der Plugins; leer, wenn keines installiert ist
     */
    public static function getInstalledDependentPlugins(): array
    {
        global $gL10n;

        $names = array();
        foreach (self::DEPENDENT_PLUGINS as $pluginId) {
            if (!PluginRegistry::isInstalled($pluginId)) {
                continue;
            }
            $plugin = PluginRegistry::get($pluginId);
            $name = $plugin !== null ? $gL10n->get($plugin->name) : '';
            // ist die Sprachdatei des anderen Plugins nicht geladen, kommt der Textschlüssel zurück
            $names[] = ($name === '' || ($plugin !== null && $name === $plugin->name)) ? $pluginId : $name;
        }

        return $names;
    }

    /**
     * Löscht die Profilfelder des Mitgliedsbeitrags (mit allen gespeicherten Mitgliederdaten) und ihre
     * Kategorien in allen Organisationen. Eine Kategorie wird nur gelöscht, wenn sie danach leer ist.
     *
     * @return void
     * @throws Exception
     */
    public static function deleteProfileFieldsOfAllOrganizations(): void
    {
        global $gDb, $gCurrentSession;

        $orgIds = array_map('intval', $gDb->queryPrepared('SELECT org_id FROM ' . TBL_ORGANIZATIONS)->fetchAll(\PDO::FETCH_COLUMN));

        $fieldNames = self::GLOBAL_PROFILE_FIELDS;
        $categoryNames = self::GLOBAL_CATEGORIES;
        foreach ($orgIds as $orgId) {
            foreach (self::ORGANIZATION_PROFILE_FIELDS as $field) {
                $fieldNames[] = $field . $orgId;
            }
            foreach (self::ORGANIZATION_CATEGORIES as $category) {
                $categoryNames[] = $category . $orgId;
            }
        }

        foreach ($fieldNames as $fieldName) {
            $profileField = new ProfileField($gDb);
            if ($profileField->readDataByColumns(array('usf_name_intern' => $fieldName))) {
                try {
                    $profileField->delete();
                } catch (\Throwable $e) {
                    // ein Feld, das sich nicht löschen lässt, darf das Entfernen nicht verhindern
                }
            }
        }

        foreach ($categoryNames as $categoryName) {
            $category = new Category($gDb);
            if (!$category->readDataByColumns(array('cat_name_intern' => $categoryName, 'cat_type' => 'USF'))) {
                continue;
            }
            $sql = 'SELECT COUNT(*) FROM ' . TBL_USER_FIELDS . ' WHERE usf_cat_id = ? -- cat_id';
            if ((int) $gDb->queryPrepared($sql, array((int) $category->getValue('cat_id')))->fetchColumn() > 0) {
                continue;
            }
            try {
                $category->delete();
            } catch (\Throwable $e) {
                // z. B. letzte Kategorie ihrer Art: dann bleibt sie bestehen
            }
        }

        // die Profilfelder liegen im Cache der Sessions
        if (isset($gCurrentSession)) {
            $gCurrentSession->reloadAllSessions();
        }
    }

    /**
     * Legt die fehlenden Kategorien und Profilfelder der aktuellen Organisation an.
     * Bereits vorhandene Kategorien und Profilfelder bleiben unverändert.
     *
     * @return void
     * @throws Exception
     */
    public static function createMissingProfileFields(): void
    {
        global $gProfileFields;

        $arr = self::checkDb();

        // pruefen, ob es die Kategorie Mitgliedschaft gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_CATEGORIES']['Mitgliedschaft']['cat_id'])) {
            $nextCatSequence = self::getNextCatSequence('USF');
            self::setCategory($arr['SOLL']['TBL_CATEGORIES']['Mitgliedschaft'], $nextCatSequence);
        }

        $cat_id_mitgliedschaft = self::getCatIdPmb('MEMBERSHIP' . $GLOBALS['gCurrentOrgId']);
        $nextFieldSequence = self::getNextFieldSequence($cat_id_mitgliedschaft);

        // pruefen, ob es das Profilfeld Mitgliedsnummer gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Mitgliedsnummer']['usf_name'])) {
            self::setUserField($cat_id_mitgliedschaft, $arr['SOLL']['TBL_USER_FIELDS']['Mitgliedsnummer'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Beitritt gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Beitritt']['usf_name'])) {
            self::setUserField($cat_id_mitgliedschaft, $arr['SOLL']['TBL_USER_FIELDS']['Beitritt'], $nextFieldSequence);
        }

        // pruefen, ob es die Kategorie Mitgliedsbeitrag gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_CATEGORIES']['Mitgliedsbeitrag']['cat_id'])) {
            $nextCatSequence = self::getNextCatSequence('USF');
            self::setCategory($arr['SOLL']['TBL_CATEGORIES']['Mitgliedsbeitrag'], $nextCatSequence);
        }

        $cat_id_mitgliedsbeitrag = self::getCatIdPmb('MEMBERSHIP_FEE' . $GLOBALS['gCurrentOrgId']);
        $nextFieldSequence = self::getNextFieldSequence($cat_id_mitgliedsbeitrag);

        // pruefen, ob es das Profilfeld Bezahlt gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Bezahlt']['usf_name'])) {
            self::setUserField($cat_id_mitgliedsbeitrag, $arr['SOLL']['TBL_USER_FIELDS']['Bezahlt'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Beitrag gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Beitrag']['usf_name'])) {
            self::setUserField($cat_id_mitgliedsbeitrag, $arr['SOLL']['TBL_USER_FIELDS']['Beitrag'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Beitragstext gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Beitragstext']['usf_name'])) {
            self::setUserField($cat_id_mitgliedsbeitrag, $arr['SOLL']['TBL_USER_FIELDS']['Beitragstext'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Sequenztyp gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Sequenztyp']['usf_name'])) {
            self::setUserField($cat_id_mitgliedsbeitrag, $arr['SOLL']['TBL_USER_FIELDS']['Sequenztyp'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Faelligkeitsdatum gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Faelligkeitsdatum']['usf_name'])) {
            self::setUserField($cat_id_mitgliedsbeitrag, $arr['SOLL']['TBL_USER_FIELDS']['Faelligkeitsdatum'], $nextFieldSequence);
        }

        // pruefen, ob es die Kategorie Mandat gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_CATEGORIES']['Mandat']['cat_id'])) {
            $nextCatSequence = self::getNextCatSequence('USF');
            self::setCategory($arr['SOLL']['TBL_CATEGORIES']['Mandat'], $nextCatSequence);
        }

        $cat_id_mandat = self::getCatIdPmb('MANDATE' . $GLOBALS['gCurrentOrgId']);
        $nextFieldSequence = self::getNextFieldSequence($cat_id_mandat);

        // pruefen, ob es das Profilfeld Mandatsreferenz gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Mandatsreferenz']['usf_name'])) {
            self::setUserField($cat_id_mandat, $arr['SOLL']['TBL_USER_FIELDS']['Mandatsreferenz'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Mandatsdatum gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Mandatsdatum']['usf_name'])) {
            self::setUserField($cat_id_mandat, $arr['SOLL']['TBL_USER_FIELDS']['Mandatsdatum'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Orig_Mandatsreferenz gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_Mandatsreferenz']['usf_name'])) {
            self::setUserField($cat_id_mandat, $arr['SOLL']['TBL_USER_FIELDS']['Orig_Mandatsreferenz'], $nextFieldSequence);
        }

        // pruefen, ob es die Kategorie Kontodaten gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_CATEGORIES']['Kontodaten']['cat_id'])) {
            $nextCatSequence = self::getNextCatSequence('USF');
            self::setCategory($arr['SOLL']['TBL_CATEGORIES']['Kontodaten'], $nextCatSequence);
        }

        $cat_id_kontodaten = self::getCatIdPmb('ACCOUNT_DATA');
        $nextFieldSequence = self::getNextFieldSequence($cat_id_kontodaten);

        // pruefen, ob es das Profilfeld IBAN gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['IBAN']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['IBAN'], $nextFieldSequence);
            $nextFieldSequence ++;
        }
        // pruefen, ob es das Profilfeld BIC gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['BIC']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['BIC'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Bankname gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Bankname']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['Bankname'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Kontoinhaber gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Kontoinhaber']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['Kontoinhaber'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld KontoinhaberStrasse gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberStrasse']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['KontoinhaberStrasse'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld KontoinhaberPLZ gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberPLZ']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['KontoinhaberPLZ'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld KontoinhaberOrt gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberOrt']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['KontoinhaberOrt'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld KontoinhaberEMail gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberEMail']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['KontoinhaberEMail'], $nextFieldSequence);
            $nextFieldSequence ++;
        }

        // pruefen, ob es das Profilfeld Orig_Debtor_Agent gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_Debtor_Agent']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['Orig_Debtor_Agent'], $nextFieldSequence);
            $nextFieldSequence ++;
        }
        // pruefen, ob es das Profilfeld Orig_IBAN gibt, wenn nicht: anlegen
        if (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_IBAN']['usf_name'])) {
            self::setUserField($cat_id_kontodaten, $arr['SOLL']['TBL_USER_FIELDS']['Orig_IBAN'], $nextFieldSequence);
        }

        // die neuen Profilfelder einlesen, damit sie noch in diesem Aufruf bekannt sind (Standardspalten in configdata.php)
        $gProfileFields->readProfileFields((int) $GLOBALS['gCurrentOrgId']);
    }

    /**
     * Prueft die Datenbank auf fehlende Profilfelder und Kategorien
     *
     * @return array $DB_array
     */
    public static function checkDb()
    {
        global $gProfileFields, $gL10n;

        // $DB_array['SOLL'] beinhaltet die erforderlichen Werte fuer die Kategorien und die User Fields
        $DB_array['SOLL']['TBL_CATEGORIES']['Kontodaten'] = array(
            'cat_org_id' => 'Null',
            'cat_name' => 'PMB_ACCOUNT_DATA',
            'cat_name_intern' => 'ACCOUNT_DATA',
            'cat_type' => 'USF',
            'cat_system' => 0
        );
        $DB_array['SOLL']['TBL_CATEGORIES']['Mitgliedsbeitrag'] = array(
            'cat_org_id' => $GLOBALS['gCurrentOrgId'],
            'cat_name' => 'PMB_MEMBERSHIP_FEE',
            'cat_name_intern' => 'MEMBERSHIP_FEE' . $GLOBALS['gCurrentOrgId'],
            'cat_type' => 'USF',
            'cat_system' => 0
        );
        $DB_array['SOLL']['TBL_CATEGORIES']['Mitgliedschaft'] = array(
            'cat_org_id' => $GLOBALS['gCurrentOrgId'],
            'cat_name' => 'PMB_MEMBERSHIP',
            'cat_name_intern' => 'MEMBERSHIP' . $GLOBALS['gCurrentOrgId'],
            'cat_type' => 'USF',
            'cat_system' => 0
        );
        $DB_array['SOLL']['TBL_CATEGORIES']['Mandat'] = array(
            'cat_org_id' => $GLOBALS['gCurrentOrgId'],
            'cat_name' => 'PMB_MANDATE',
            'cat_name_intern' => 'MANDATE' . $GLOBALS['gCurrentOrgId'],
            'cat_type' => 'USF',
            'cat_system' => 0
        );

        $DB_array['SOLL']['TBL_USER_FIELDS']['IBAN'] = array(
            'usf_name' => 'PMB_IBAN',
            'usf_name_intern' => 'IBAN',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['BIC'] = array(
            'usf_name' => 'PMB_BIC',
            'usf_name_intern' => 'BIC',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Bankname'] = array(
            'usf_name' => 'PMB_BANK',
            'usf_name_intern' => 'BANK',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_BANK')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Kontoinhaber'] = array(
            'usf_name' => 'PMB_DEBTOR',
            'usf_name_intern' => 'DEBTOR',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_DEBTOR')
        );

        $DB_array['SOLL']['TBL_USER_FIELDS']['KontoinhaberStrasse'] = array(
            'usf_name' => 'PMB_DEBTOR_STREET',
            'usf_name_intern' => 'DEBTOR_STREET',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_DEBTOR_STREET')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['KontoinhaberPLZ'] = array(
            'usf_name' => 'PMB_DEBTOR_POSTCODE',
            'usf_name_intern' => 'DEBTOR_POSTCODE',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_DEBTOR_POSTCODE')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['KontoinhaberOrt'] = array(
            'usf_name' => 'PMB_DEBTOR_CITY',
            'usf_name_intern' => 'DEBTOR_CITY',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_DEBTOR_CITY')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['KontoinhaberEMail'] = array(
            'usf_name' => 'PMB_DEBTOR_EMAIL',
            'usf_name_intern' => 'DEBTOR_EMAIL',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 0,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );

        $DB_array['SOLL']['TBL_USER_FIELDS']['Mitgliedsnummer'] = array(
            'usf_name' => 'PMB_MEMBERNUMBER',
            'usf_name_intern' => 'MEMBERNUMBER' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Beitritt'] = array(
            'usf_name' => 'PMB_ACCESSION',
            'usf_name_intern' => 'ACCESSION' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'DATE',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_ACCESSION')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Bezahlt'] = array(
            'usf_name' => 'PMB_PAID',
            'usf_name_intern' => 'PAID' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'DATE',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_PAID')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Beitrag'] = array(
            'usf_name' => 'PMB_FEE',
            'usf_name_intern' => 'FEE' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'DECIMAL',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_FEE')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Beitragstext'] = array(
            'usf_name' => 'PMB_CONTRIBUTORY_TEXT',
            'usf_name_intern' => 'CONTRIBUTORY_TEXT' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_CONTRIBUTORY_TEXT')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Mandatsreferenz'] = array(
            'usf_name' => 'PMB_MANDATEID',
            'usf_name_intern' => 'MANDATEID' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Mandatsdatum'] = array(
            'usf_name' => 'PMB_MANDATEDATE',
            'usf_name_intern' => 'MANDATEDATE' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'DATE',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Faelligkeitsdatum'] = array(
            'usf_name' => 'PMB_DUEDATE',
            'usf_name_intern' => 'DUEDATE' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'DATE',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Sequenztyp'] = array(
            'usf_name' => 'PMB_SEQUENCETYPE',
            'usf_name_intern' => 'SEQUENCETYPE' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => ''
        );

        $DB_array['SOLL']['TBL_USER_FIELDS']['Orig_Debtor_Agent'] = array(
            'usf_name' => 'PMB_ORIG_DEBTOR_AGENT',
            'usf_name_intern' => 'ORIG_DEBTOR_AGENT',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_MANDATE_CHANGE')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Orig_IBAN'] = array(
            'usf_name' => 'PMB_ORIG_IBAN',
            'usf_name_intern' => 'ORIG_IBAN',
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_MANDATE_CHANGE')
        );
        $DB_array['SOLL']['TBL_USER_FIELDS']['Orig_Mandatsreferenz'] = array(
            'usf_name' => 'PMB_ORIG_MANDATEID',
            'usf_name_intern' => 'ORIG_MANDATEID' . $GLOBALS['gCurrentOrgId'],
            'usf_type' => 'TEXT',
            'usf_system' => 0,
            'usf_disabled' => 1,
            'usf_hidden' => 1,
            'usf_required_input' => 0,
            'usf_description' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT_FIELD_DESC_MANDATE_CHANGE')
        );

        $DB_array['IST'] = $DB_array['SOLL'];

        foreach ($DB_array['IST']['TBL_USER_FIELDS'] as $field => $fielddata) {
            $sql = ' SELECT usf_name, usf_name_intern, usf_type, usf_system, usf_disabled, usf_hidden, usf_required_input
                FROM ' . TBL_USER_FIELDS . ' , ' . TBL_CATEGORIES . '
                WHERE usf_name_intern = ?
                AND usf_cat_id = cat_id
                AND (  cat_org_id = ?
                OR cat_org_id IS NULL ) ';

            $statement = $GLOBALS['gDb']->queryPrepared($sql, array($fielddata['usf_name_intern'], (int) $GLOBALS['gCurrentOrgId']));
            $row = $statement->fetchObject();

            $DB_array['IST']['TBL_USER_FIELDS'][$field] = array(
                'usf_name_intern' => (isset($row->usf_name_intern) ? $row->usf_name_intern : ''),
                'usf_name' => (isset($row->usf_name) ? $row->usf_name : ''),
                'usf_type' => (isset($row->usf_type) ? $row->usf_type : ''),
                'usf_system' => (isset($row->usf_system) ? $row->usf_system : ''),
                'usf_disabled' => (isset($row->usf_disabled) ? $row->usf_disabled : ''),
                'usf_hidden' => (isset($row->usf_hidden) ? $row->usf_hidden : ''),
                'usf_required_input' => (isset($row->usf_required_input) ? $row->usf_required_input : '')
            );

            if ($DB_array['IST']['TBL_USER_FIELDS'][$field]['usf_name_intern'] != $DB_array['SOLL']['TBL_USER_FIELDS'][$field]['usf_name_intern']) {
                unset($DB_array['IST']['TBL_USER_FIELDS'][$field]);
            }
        }

        foreach ($DB_array['IST']['TBL_CATEGORIES'] as $cat => $catdata) {
            $sql = ' SELECT cat_id, cat_org_id, cat_name, cat_name_intern, cat_type, cat_system
                FROM ' . TBL_CATEGORIES . '
                WHERE cat_name_intern = ?
                AND cat_type = ?
                AND (  cat_org_id = ?
                    OR cat_org_id IS NULL ) ';

            $statement = $GLOBALS['gDb']->queryPrepared($sql, array($catdata['cat_name_intern'], 'USF', (int) $GLOBALS['gCurrentOrgId']));
            $row = $statement->fetchObject();

            $DB_array['IST']['TBL_CATEGORIES'][$cat] = array(
                'cat_name_intern' => (isset($row->cat_name_intern) ? $row->cat_name_intern : ''),
                'cat_name' => (isset($row->cat_name) ? $row->cat_name : ''),
                'cat_id' => (isset($row->cat_id) ? $row->cat_id : ''),
                'cat_org_id' => (isset($row->cat_org_id) ? $row->cat_org_id : ''),
                'cat_type' => (isset($row->cat_type) ? $row->cat_type : ''),
                'cat_system' => (isset($row->cat_system) ? $row->cat_system : '')
            );

            if ($DB_array['IST']['TBL_CATEGORIES'][$cat]['cat_name_intern'] != $DB_array['SOLL']['TBL_CATEGORIES'][$cat]['cat_name_intern']) {
                unset($DB_array['IST']['TBL_CATEGORIES'][$cat]);
            }
        }
        return $DB_array;
    }

    /**
     * Erzeugt den naechsten freien Wert fuer cat_sequence
     *
     * @param string $cat_type
     *            Kategorietyp
     * @return int Der naechste freie Wert fuer cat_sequence
     */
    public static function getNextCatSequence($cat_type)
    {
        $sql = 'SELECT cat_type, cat_sequence
                    FROM ' . TBL_CATEGORIES . '
                    WHERE cat_type = ?
                    AND (  cat_org_id  = ?
                        OR cat_org_id IS NULL )
                    ORDER BY cat_sequence ASC';

        $statement = $GLOBALS['gDb']->queryPrepared($sql, array($cat_type, (int) $GLOBALS['gCurrentOrgId']));

        while ($row = $statement->fetch()) {
            $sequence = $row['cat_sequence'];
        }
        return $sequence + 1;
    }

    /**
     * Erzeugt den naechsten freien Wert fuer usf_sequence
     *
     * @param int $usf_cat_id
     *            Cat_Id
     * @return int Der naechste freie Wert fuer usf_sequence
     */
    public static function getNextFieldSequence($usf_cat_id)
    {
        $sequence = 0;

        $sql = 'SELECT usf_cat_id, usf_sequence
                    FROM ' . TBL_USER_FIELDS . '
                    WHERE usf_cat_id = ?
                    ORDER BY usf_sequence ASC';

        $statement = $GLOBALS['gDb']->queryPrepared($sql, array((int) $usf_cat_id));

        while ($row = $statement->fetch()) {
            $sequence = $row['usf_sequence'];
        }
        return $sequence + 1;
    }

    /**
     * Gibt zu einem Kategorienamen die entsprechende Cat_ID zurueck
     *
     * @param string $cat_name_intern
     *            Name der zu pruefenden Kategorie
     * @return int cat_id Cat_id der Kategorie
     */
    public static function getCatIdPmb($cat_name_intern)
    {
        $sql = ' SELECT cat_id
                FROM ' . TBL_CATEGORIES . '
                WHERE cat_name_intern = ?
                AND cat_type = ?
                AND (  cat_org_id = ?
                    OR cat_org_id IS NULL ) ';

        $statement = $GLOBALS['gDb']->queryPrepared($sql, array($cat_name_intern, 'USF', (int) $GLOBALS['gCurrentOrgId']));
        $row = $statement->fetchObject();

        return $row->cat_id;
    }

    /**
     * Erzeugt eine Kategorie in der Tabelle TBL_CATEGORIES
     *
     * @param array $arr
     *            Array mit Werten für die Spalten
     * @param int $sequence
     *            Neue Sequence der anzulegenden Kategorie
     * @return void
     */
    public static function setCategory($arr, $sequence)
    {
        // $newCategory = new TableAccess($GLOBALS['gDb'], TBL_CATEGORIES, 'cat');
        $newCategory = new Entity($GLOBALS['gDb'], TBL_CATEGORIES, 'cat');
        $newCategory->setValue('cat_sequence', $sequence);

        foreach ($arr as $key => $value) {
            $newCategory->setValue($key, $value);
        }

        $newCategory->save();
    }

    /**
     * Erzeugt ein Profilfeld in der Tabelle TBL_USER_FIELDS
     *
     * @param int $cat_id
     *            Cat_Id der Kategorie, in der das Profilfeld angelegt wird
     * @param array $arr
     *            Array mit Werten für die Spalten
     * @param int $sequence
     *            Neue Sequence des anzulegenden Profilfeldes
     * @return void
     */
    public static function setUserField($cat_id, $arr, $sequence)
    {
        // $newUserField = new TableAccess($GLOBALS['gDb'], TBL_USER_FIELDS, 'usf');
        $newUserField = new Entity($GLOBALS['gDb'], TBL_USER_FIELDS, 'usf');
        $newUserField->setValue('usf_cat_id', $cat_id);
        $newUserField->setValue('usf_sequence', $sequence);

        foreach ($arr as $key => $value) {
            $newUserField->setValue($key, $value);
        }

        $newUserField->save();
    }
}

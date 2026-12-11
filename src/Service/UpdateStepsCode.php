<?php
/**
 ***********************************************************************************************
 * Mitgliedsbeitrag – Schritte beim Installieren und Aktualisieren (db_scripts/update_*.xml)
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
namespace AdmidioPlugin\MembershipFee\Service;

use Admidio\Infrastructure\Database;
use Admidio\Infrastructure\Exception;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

/**
 * Update-Schritte des Plugins Mitgliedsbeitrag.
 */
final class UpdateStepsCode
{
    /**
     * Datenbankverbindung, die Admidio für die Schritte übergibt.
     */
    private static Database $db;

    /**
     * Übernimmt die Datenbankverbindung von Admidio.
     *
     * @param Database $database
     * @return void
     */
    public static function setDatabase(Database $database): void
    {
        self::$db = $database;
    }

    /**
     * Prüft, ob eine Version vor Admidio 6 übernommen wird: Die Konfigurationstabelle enthält
     * bereits Einträge des Mitgliedsbeitrags. Admidio führt dann nach install.sql die Update-Schritte aus.
     *
     * @return bool
     * @throws Exception
     */
    public static function isTakeOver(): bool
    {
        $tableName = TABLE_PREFIX . Installation::CONFIG_TABLE;

        if (!self::$db->tableExists($tableName)) {
            return false;
        }

        $sql = 'SELECT COUNT(*)
                  FROM ' . $tableName . '
                 WHERE plp_name LIKE ? -- PMB__%';

        return (int) self::$db->queryPrepared($sql, array('PMB\_\_%'))->fetchColumn() > 0;
    }

    /**
     * Ordnet den Menüpunkt der alten Version dem Plugin zu (siehe Installation::takeOverLegacyMenuEntry()).
     *
     * @return void
     * @throws Exception
     */
    public static function updateStep10TakeOverMenuEntry(): void
    {
        Installation::takeOverLegacyMenuEntry();
    }
}

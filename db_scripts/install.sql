/*
 * Membership fee (membershipfee): creates the tables when the plugin is installed under
 * Administration -> Extensions.
 *
 * Admidio runs this file on every new installation, before the update scripts, which do not run
 * then (see UpdateStepsCode::isTakeOver() for the takeover of an earlier version).
 * Written in the MySQL notation of Admidio (as install/db_scripts/db.sql); Admidio converts it for
 * PostgreSQL itself (the auto-incremented ID becomes serial, unsigned is dropped, the table options
 * at the end are cut off).
 * IF NOT EXISTS: other plugins share the table ..._plugin_preferences, so it may exist already.
 */

CREATE TABLE IF NOT EXISTS %PREFIX%_plugin_preferences
(
    plp_id                  integer unsigned    NOT NULL    AUTO_INCREMENT,
    plp_org_id              integer unsigned    NOT NULL,
    plp_name                varchar(255)        NOT NULL,
    plp_value               text,
    PRIMARY KEY (plp_id)
)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

# Changelog

## 7.0.0

First version for Admidio 6. Requires Admidio 6.0 or later and PHP 8.2.

### Changed
- Plugin ID and folder name `membershipfee` (previously `mitgliedsbeitrag` or `MembershipFee`). The old menu entry is taken over and its URL corrected.
- Plugin manifest `plugin.json`; installation, update and removal through the plugin manager of Admidio 6 (*Administration → Extensions*).
- Pages moved from `system/` to `modules/`, classes from `classes/` to `src/` (namespace `AdmidioPlugin\MembershipFee\`, loaded through the autoload mapping of the manifest).
- Links to the pages use `Plugin::getUrl()`, so they also work when Admidio publishes the pages under `modules/membershipfee/`.
- The menu entry is created by Admidio. When the plugin is enabled for an organisation, configuration, profile fields and access role are set up automatically, and the access role is entered under *Visible for* of the menu entry.
- Existing installations of version 6.x are detected and taken over; the old menu entry keeps its rights.
- In a child organization the plugin can only be enabled when the parent organization allows it (*Security → Access permission*, setting *Allow in child organizations*, off by default).
- The configuration table is created by `db_scripts/install.sql` when the plugin is installed (MySQL/MariaDB and PostgreSQL).
- Saving the preferences checks the CSRF token of the form; the links that add or remove an entry carry the CSRF token of the session.
- When no role is entered under *Visible for* of the menu entry, only administrators can use the plugin (previously every logged-in user could).
- SQL queries bind their values with `queryPrepared()`, also when the profile fields are checked and created.
- The preferences are part of the Admidio preferences under *Administration → Preferences → Extensions* (sections *Membership Fee: …*); the menu item *Tools → Preferences* is only shown to roles that were granted access to the preferences without being administrators.
- Uninstallation in the preferences no longer deletes the menu entry and disables the plugin for the organisation.
- Removing the plugin in the plugin manager deletes access roles, configuration, e-mail texts and profile fields of all organisations.
- If the plugin Finance is installed, removing the plugin and the uninstallation in the preferences keep all data (profile fields, configuration, e-mail texts, access roles), because Finance takes them over and cleans up afterwards. Both pages say so.
- Overview widget through `PluginWidget::register()`, showing fee, payment method (direct debit with masked IBAN or invoice) and payment status, only visible to logged-in persons, with the setting *Show widget: always / only while the fee is unpaid / never*; members without an own fee never see it.
- Templates: Bootstrap 5 classes (`table-sm`, `text-center`).
- Version 7 is the last version of this plugin; only serious reported bugs will still be fixed. README, manual and plugin description say so and name the plugin Finance as successor. If Finance is enabled in the organisation, administrators see the button *Switch to Finance* on the main page.
- Manual in German and English as Markdown in `docs/`, linked in the help menu of the plugin.

### Fixed
- *Recalculation*: the fee of a family role is calculated with the leaving date of the payer. Before, the date of the last member of the role was used, so the family paid too much or too little when only one of them left during the year. This only concerns family roles with a monthly, quarterly or half-yearly fee period.
- *Recalculation*: if a family role has neither a leader nor a member with an IBAN, the first member is the payer, as described in the manual. Before, it was the last member.
- After a new installation the lists of payments, mandates and due dates show all default columns (for example fee and paid); the columns were set before the profile fields existed. Incomplete default columns of an existing installation are corrected when the plugin is updated or enabled again.
- All pages and lists of the plugin (for example *Pre-notification*, *Recalculation* and *Copy*) show HTML in profile fields and in the names of roles and categories as text instead of executing it.
- *Recalculation*: the new contribution text is no longer squeezed to the width of an icon and stays readable when the mouse points at it.
- The role overview no longer fails with an error when there are no fee roles yet.
- Removing the plugin deletes the access roles of all organisations, not only the one of the organisation it is removed from; a role that cannot be deleted is written to the log.
- Uninstallation in the preferences disables the plugin before it deletes anything, so no data is lost when Admidio refuses to disable it.
- Uninstallation in the preferences can only be started from its confirmation form and checks the CSRF token.
- Saving a recalculation, individual contributions, remapped roles, family roles, member numbers, mandate references or a mandate change and creating missing profile fields require a POST request with a CSRF token; a plain link can no longer change data.
- The same applies to the due date, mandate date and payment date, to copying profile fields and to the selection in the payments, invoice and pre-notification lists.
- After a recalculation, individual contributions, remapped roles, family roles, member numbers or mandate references have been saved, returning from a profile or role leads back to the preview instead of calling the save page again.
- *Generate membership numbers* opens with the format and the setting *Fill in gaps* that were saved last; before, they were always empty and off.

### Removed
- `system/install.php` (the plugin manager installs the plugin; the table comes from `db_scripts/install.sql`), `system/membership_fee_overview.php` (replaced by the widget), own class autoloader.
- The PDF and DOCX manuals of version 6.

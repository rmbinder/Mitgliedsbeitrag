# Mitgliedsbeitrag / Membership fee
Membership fee calculates membership fees based on a member's role affiliations.

Membership fee is a plugin for the online membership management system Admidio (https://www.admidio.org) and cannot be used without it.

### Final version, successor Finance

Version 7 is the last version of Membership fee. No new features will be added, but serious bugs that are reported will still be fixed.

Its successor is the plugin **Finance** (`finance`). An assistant takes over settings, tariffs, families and paid fees. Bank details and mandates are kept. Until Finance 1.0 is released, Membership fee 7 remains the right choice for everyday use. After switching, please remove it only when the assistant recommends it.

### Documentation

The manual is available in German and English: https://fritze1974.github.io/Mitgliedsbeitrag/
(source in the folder `docs/`).

- [Handbuch (Deutsch)](https://fritze1974.github.io/Mitgliedsbeitrag/de/)
- [Manual (English)](https://fritze1974.github.io/Mitgliedsbeitrag/en/)

The plugin links to the manual in its menu under *Help → Documentation*.

## Requirements
- Admidio 6.0 or later (version 7 of the plugin uses the plugin manager of Admidio 6; for Admidio 5 use version 6.x of the plugin)
- PHP 8.2 or later
- MySQL/MariaDB or PostgreSQL

## Installation
1. Upload the plugin archive under *Administration → Extensions* (or copy the folder `membershipfee` to `plugins/`).
2. Enable the plugin for the organisation. Admidio creates the menu entry; the plugin then sets up the organisation by itself:
   - the configuration (table `adm_plugin_preferences`, shared with other plugins of the same author),
   - the categories and profile fields (membership number, fee, paid, mandate, IBAN, …),
   - the role *Access to Membership fee* with the enabling administrator as member; this role is entered under *Visible for* of the menu entry.
3. Every further organisation enables the plugin on its own and gets its own setup.

The page *Installation* (`modules/install_db.php`) still compares the expected profile fields with the existing ones and creates missing ones.

## Updating from Admidio 5 (plugin version 6.x)
Version 6.x was installed in the folder `MembershipFee` (or `mitgliedsbeitrag`). From version 7 on the folder and the plugin ID are written in lower case: `membershipfee`. Admidio does not rename the old folder.

1. Make a backup of the database and of the folder `adm_my_files`.
2. Update Admidio to version 6. The update moves the old plugin folder from `adm_plugins/` to `plugins/`.
3. In the plugin manager (*Administration → Extensions*) the old plugin `MembershipFee` is listed under *Incompatible plugins* because it has no `plugin.json`. Remove it with the trash icon. The confirmation says that all data of the plugin are deleted, but only the old files are removed: configuration, profile fields with all member data, access role, e-mail texts and menu entry are kept.
4. Upload this version. It is installed in the folder `membershipfee` and enabled. The existing installation is detected (entries starting with `PMB__` in `adm_plugin_preferences`) and taken over:
   configuration, profile fields with all member data, access role and e-mail texts stay as they are, and the old menu entry keeps its *Visible for* settings. Its URL is corrected as well (the update to Admidio 6 turns `/adm_plugins/…` into `plugins/…` without the leading slash, which breaks the link).
5. In every further organisation that used the plugin, enable it once as well.

If the old plugin is removed only after this version was uploaded, Admidio disables the new version at the same time. Enable it again in the plugin manager; nothing else is lost.

## Uninstalling
- *Settings → Uninstallation* in the plugin deletes the access role, the configuration, the e-mail texts and the profile fields and categories **of the current organisation** and disables the plugin there.
- *Administration → Extensions → Remove* deletes the access roles, the configuration, the e-mail texts and the profile fields with the member data of **all** organisations.
- If the plugin *Finance* (`finance`) is installed, neither way deletes anything: profile fields, configuration, e-mail texts and access roles are kept in all organisations until Finance has taken over the data and cleans up. This also applies if Finance is not enabled. Admidio shows which case applies before removing.

## Overview widget
The widget on the overview page shows the logged-in member their fee, fee text, payment method (direct debit with masked IBAN or invoice/transfer), payment date and due date. Under *Administration → Settings → Overview extensions* (or the settings of the plugin in *Administration → Extensions*) an administrator decides whether it is shown always, only while the fee is unpaid, or never. It is only visible to logged-in persons. Members without an own fee (e.g. honorary members or family members whose fee is paid by someone else) never see the widget.

## Default values and languages
Default values that the plugin writes to the database come from the language files, in the language that is active at that moment:

- the default settings in `src/configdata.php` (fee text prefix and suffix, family role prefix and description, example bank and account holder, invoice file name, mandate reference prefixes), written when the plugin is first started or a setting is added;
- the descriptions of the profile fields the plugin creates (`src/Service/Installation.php`);
- the e-mail texts, written when they are first shown.

These language keys start with `PLG_MEMBERSHIPFEE_DEFAULT_`. Once written, a value belongs to the organisation: changing the language later does not change it. The default fee text prefix contains the current year. Values that end up in SEPA files only use characters allowed there.

The payment information ID in the SEPA XML file (`PLG_MEMBERSHIPFEE_SEPA_PAYMENT_ID`) is also taken from the language files.

## Change history
The changes of version 7.0.0 (Admidio 6) are listed in [CHANGELOG.md](CHANGELOG.md).
The [change history](https://www.admidio.org/dokuwiki/doku.php?id=de:plugins:mitgliedsbeitrag#aenderungshistorie) provides detailed information about the bug fixes and improvements in each version.


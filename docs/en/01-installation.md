# 1. Installation, update and removal

[← Contents](README.md) · [Next: Contribution roles →](02-contribution-roles.md)

Version 7 of the plugin requires Admidio 6.0 or later with PHP 8.2 or later, on MySQL/MariaDB or PostgreSQL. For
Admidio 5 use version 6.x.

From version 7 on, the folder and the plugin ID are written in lower case: `membershipfee`.

## New installation

1. In Admidio, upload the ZIP file of the plugin under *Administration → Extensions*. Alternatively copy the folder
   `membershipfee` to `plugins/` and install the plugin there.
2. Admidio installs and enables the plugin and creates the menu entry. For a pre-release (e.g. `7.0.0-beta.1`)
   Admidio first shows a warning; confirm it with *Install*.
3. When the plugin is enabled, it sets up the organisation by itself:
   - the configuration in the table `adm_plugin_preferences`,
   - the categories and profile fields (membership number, fee, paid, mandate reference, IBAN, …),
   - the role *Access to the Membership Fee Plugin* (called **access role** below) with the enabling person as member. This role
     is entered under *Visible to* of the menu entry.
4. Every further organisation enables the plugin on its own and gets its own setup.

If profile fields, the access role or the menu entry are missing later, the plugin sets them up again the next time an
administrator opens it.

### Access role and menu entry

Only members of the access role (and administrators) can open the plugin. This also applies when a page is called
directly in the address bar of the browser, e.g. `…/plugins/membershipfee/modules/payments.php`. To grant access to
more people, add them to the access role.

> **Note**
> *Visible to* in Admidio's menu module only controls whether the menu entry is shown. Access to the pages is
> controlled by the plugin through the access role.

### Settings in Admidio

Under *Administration → Preferences → Overview extensions* (or in the plugin settings under
*Administration → Extensions*) you choose whether the widget on the overview page is shown always, only while the fee
is unpaid, or never. See [Workflow](09-workflow.md#overview-widget).

## Updating from Admidio 5 (plugin version 6.x)

Version 6.x was installed in the folder `MembershipFee` (or `mitgliedsbeitrag`). Admidio does not rename the old
folder during the update.

1. Back up the database and the folder `adm_my_files`.
2. Update Admidio to version 6. The update moves the old plugin folder from `adm_plugins/` to `plugins/`.
3. In the plugin manager (*Administration → Extensions*) the old plugin `MembershipFee` is listed under
   *Incompatible plugins* because it has no `plugin.json`. Remove it with the trash icon. The confirmation says that
   all data of the plugin will be deleted, but only the old files are removed. Configuration, profile fields with all
   member data, access role, e-mail texts and menu entry are kept.
4. Upload the new version as a ZIP file. It is installed in the folder `membershipfee` and enabled. The existing
   installation is detected and taken over: configuration, profile fields with all member data, access role and
   e-mail texts stay as they are, and the old menu entry keeps its *Visible to* settings. Its address is corrected to
   the new folder.
5. In every further organisation that used the plugin, enable the plugin once as well.

> **Note**
> If the old plugin is removed only after the new version was uploaded, Admidio also disables the new version. Simply
> enable it again in the plugin manager. Nothing else is lost.

## Updating within version 7

Upload the new ZIP file in the plugin manager. Admidio replaces the files and runs any required update steps.
Settings and data are kept.

## Removal

- *→ Preferences – Membership Fee – Uninstall* deletes access role, configuration, e-mail texts, profile fields and categories
  in the **current organisation** and disables the plugin there. See [Preferences](08-preferences.md#uninstall).
- *Administration → Extensions → Remove* deletes access roles, configuration, e-mail texts and the profile fields with
  the member data in **all** organisations. Admidio shows what is deleted before removing.
- If the plugin *Finance* is installed, both ways keep **all** data: profile fields, configuration, e-mail texts and
  access roles. Finance cleans up after it has taken over the data.

> **Attention**
> Deleted member data (e.g. IBAN or membership number) cannot be restored. Back up the database first.

## Initial settings

After the installation a few basic settings are needed. Open *→ Preferences – Membership Fee*.

- **Contribution settings**: general settings such as the proportional fee calculation. Each item has a short help
  text.
- **Account details**: the bank account of the club.
- **Mandate management**: Choose the right *Data field for sequence number*. It determines an important part of the
  mandate reference. Once chosen, it should not be changed any more.
- **View definitions**: Every column needs a content field; no field may be empty.

> **Background**
> Occasionally the IDs of profile fields are not detected correctly during installation. You can see this when some
> columns of the view definitions have an empty content field. In that case click *Save* once in the view
> definitions.

## Testing the basic functions

After the installation the basic functions should be tested once.

### The views

Several pages of the plugin only show members who meet certain conditions:

1. Contribution payments
2. Invoice details
3. Due date
4. Pre-notification

**Contribution payments** and **Invoice details** only show members whose profile field **Fee** is not empty. To test
this, open the profile of a member and enter 99 as **Fee**.

The start page of the plugin now shows 99 as *Total sum*.

![Overview with total sum 99](../images/en/image6.png)

*→ Fees – Contribution payments* and *→ Invoice – Invoice details* now show exactly this one member.

![Contribution payments with one member](../images/en/image7.png)

![Invoice details with one member](../images/en/image8.png)

The **Due date** page only shows a member if

- fee,
- mandate reference,
- mandate date and
- IBAN

are filled in and the paid date is empty. So enter mandate reference, mandate date and IBAN in the profile of the same
member.

Then open *→ SEPA – Due date*. The member is listed.

![Due date with one member](../images/en/image9.png)

Click the checkbox in the first column. The current date is entered in the column *Due date*.

![Due date set](../images/en/image10.png)

*→ SEPA – Export* now shows exactly one row with checkboxes.

![Export with one row](../images/en/image11.png)

Click *FRST*, select *XML file* and click *Create export file*. Then select *Control file* and click *Create export
file* again. These are your first export files. The control file contains the same data as the XML file, only in a
more readable form.

### Fee calculation

First delete all values that were entered for the member in the previous section (fee, mandate reference, mandate
date, due date and so on).

Then create a role with a fee of **99** and the fee period **yearly**.

![Role with fee and fee period](../images/en/image12.png)

Add a member to this role and run a calculation under *→ Fees – Recalculation*.

![Recalculation](../images/en/image13.png)

If *→ Fees – Contribution payments* shows the calculated fee correctly, all basic functions work.

![Contribution payments after the calculation](../images/en/image14.png)

The test role can now be deleted. *→ Preferences – Membership Fee – Delete – Delete all* removes the calculated fee.

---

[← Contents](README.md) · [Next: Contribution roles →](02-contribution-roles.md)

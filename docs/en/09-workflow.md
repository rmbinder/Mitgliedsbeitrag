# 9. Workflow of a fee calculation

[← Preferences](08-preferences.md) · [Contents](README.md)

## Requirements

- The initial settings are made (see [Installation](01-installation.md#initial-settings)).
- The basic functions have been tested.
- The contribution roles exist and are recognised by the plugin (*→ Tools – Overview of roles*).
- The test conditions are set under *→ Preferences – Membership Fee – Tests*.

## Outline

1. Calculate the fees, set the due date, create the XML file and collect the fees.
2. When all fees have been collected, set the paid date. This is important because it triggers several follow-up
   actions (e.g. FRST becomes RCUR, changes of mandate are reset). When the date is set does not matter, only that it
   is set.
3. If more members join during the year, proceed in the same way: calculation, due date, collection, paid date.
4. At the end of the year, when all fees have been collected, delete the calculated fees, fee texts and due dates under
   *→ Preferences – Membership Fee – Delete*. Then the first collection of the new year, the full collection, can start.

## Steps for a new member

1. **Add the member**: the new member is created in Admidio and already added to the contribution roles, e.g. an
   age-based role or a family role. The mandate date can be entered at the same time.
2. **Generate a membership number**: if you use membership numbers, under *→ Tools – Generate membership numbers*.
3. **Create the mandate reference**: under *→ SEPA – Create mandate references*.
4. **Enter the mandate date**: if not done yet, under *→ SEPA – Edit mandate* or in the member's profile.
5. **Remapping**: if you use age-based roles, under *→ Fees – Remapping*.
6. **Calculate the fee**: under *→ Fees – Recalculation*.
7. **Set the due date**: under *→ SEPA – Due date*.
8. **Create the XML file**: once a due date is set, under *→ SEPA – Export*.
9. **Send the pre-notification**: also only once a due date is set, under *→ SEPA – Pre-notification*.
10. **Pass on the XML file**: send the XML file to the bank with an online banking program (e.g. StarMoney or
    Jameica/Hibiscus).
11. **Finish**: set the paid date (*→ Fees – Contribution payments*). This changes the sequence type FRST to RCUR.

## Menu Help

**Help** offers short information on each menu item, the link to this manual and information about the version of the
plugin.

![Menu Help](../images/en/image102.png)

## Overview widget

On Admidio's overview page every logged-in member sees a box with the current state of their fee: fee, fee text,
payment method (direct debit with a partly hidden IBAN, or invoice/transfer), paid date and due date.

![Widget on the overview page](../images/en/widget.png)

Under *Administration → Preferences → Overview extensions* administrators choose whether the widget is shown

- **always**,
- **only while the fee is unpaid** or
- **never**.

Guests never see the widget. Members without an own fee (e.g. honorary members or family members whose fee is paid by
someone else) do not see it in any mode.

## Where the configuration is stored

All settings are stored in the table `adm_plugin_preferences` of the Admidio database. Other plugins of the same
author use this table too, e.g. Birthday list, FormFiller, KeyManager, Documents and DeclarationOfMembership. The
entries of Membership fee start with `PMB`.

---

[← Preferences](08-preferences.md) · [Contents](README.md)

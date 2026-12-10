# 5. Menu SEPA

[← Menu Fees](04-menu-fees.md) · [Contents](README.md) · [Next: Menu Invoice →](06-menu-invoice.md)

![Menu SEPA](../images/en/image26.png)

The menu **SEPA** contains all SEPA functions.

> **Important**
> Due date, export and pre-notification require a completed fee calculation.

All data created by the SEPA functions, such as mandate reference, mandate date or sequence type, can be changed later
in a member's profile. Think carefully before changing them by hand: each SEPA function builds on another and needs
certain data. For example, a due date can only be set if mandate reference and mandate date exist.

Downloading a file or sending pre-notifications is only possible once at least one due date has been set.

> **Important**
> The setting *Due date for all* (*→ Preferences – Membership Fee – SEPA*) allows a due date even without IBAN and mandate
> data. This way the placeholder `#due_day#` can be used in e-mail notifications, e.g. to send payment requests to
> members who do not pay by direct debit.

## Sequence types

The plugin knows these sequence types:

| Type | Meaning |
|---|---|
| FRST | first direct debit sequence |
| RCUR | recurrent direct debit sequence |
| FNAL | final direct debit sequence |
| OOFF | one-off direct debit sequence |

When a paid date is set for the first time, FRST permanently becomes RCUR. After that, RCUR can only be changed

- through a change of mandate,
- under *→ SEPA – Due date* or
- in the member's profile.

## Due date

**Due date** opens the view in which the due date is set.

![Due date view](../images/en/image27.png)

![Due date set](../images/en/image28.png)

> **Note**
> *→ Preferences – Membership Fee – Delete* deletes all due dates at once.

## Export

**Export** creates the SEPA XML file. Export is only possible when due dates exist.

![Export without due dates](../images/en/image29.png)

![Export with due dates](../images/en/image30.png)

### XML file

If several combinations of due date and sequence type are selected under *→ SEPA – Export*, the XML file contains
several payment blocks (`PmtTpInf`). With the selection in the following picture the file is named e.g.
`sepa_2022-10-23-RCUR_2022-10-21-FRST_2022-10-21-RCUR.xml`.

![Several combinations selected](../images/en/image31.png)

If only one combination is selected (only one box ticked), the XML file contains exactly one payment block. It should
be readable by all banks and online banking programs. With the selection in the following picture the file is named
e.g. `sepa_2022-10-21-RCUR.xml`.

![One combination selected](../images/en/image32.png)

> **Note**
> Some savings banks and also Jameica/Hibiscus used to fail on XML files with several payment blocks. If in doubt,
> create one file per due date and sequence type.

### Control file

The control file contains the same data as the XML file, only in a more readable form. Its structure is fixed.

## Pre-notification

**Pre-notification** sends SEPA pre-notifications.

![Pre-notification view](../images/en/image33.png)

> **Note**
> Before a direct debit, the creditor must inform the debtor about the planned collection (pre-notification, at least
> 14 days before the debit). This can also be done with a contract or an invoice that lists several due dates and the
> amounts.
>
> If the amount of a recurrent debit changes, a new pre-notification is required.
>
> Pre-notifications are always sent to the account holder. If the account holder's address is unknown, inform the
> member instead and ask them to pass the information on.

Set the message text with placeholders under *→ Preferences – Membership Fee – Email notifications*.

**Example: e-mail to one selected member**

![One member selected](../images/en/image34.png)

![Message to one member](../images/en/image35.png)

As the message goes to one person only, the text already contains the real values.

**Example: e-mail to several selected members**

![Several members selected](../images/en/image36.png)

![Message to several members](../images/en/image37.png)

The text contains placeholders. They are replaced for each person when the message is sent.

## Create mandate references

**Create mandate references** creates mandate references according to the settings under
*→ Preferences – Membership Fee – Mandate management*.

A preview is shown first.

![Mandate references preview](../images/en/image38.png)

The new mandate references are only stored when you click *Save*.

## Edit mandate

**Edit mandate** sets a mandate date or records a change of mandate.

![Mandates view](../images/en/image39.png)

The change of mandate of a member is opened with the edit icon in the member's row.

![Open the change of mandate](../images/en/image40.png)

![Change of mandate for the payer](../images/en/image41.png)

> **Note**
> A change of mandate is required if mandate data have changed since the last collection.

---

[← Menu Fees](04-menu-fees.md) · [Contents](README.md) · [Next: Menu Invoice →](06-menu-invoice.md)

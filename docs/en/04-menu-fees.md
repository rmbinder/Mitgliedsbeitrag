# 4. Menu Fees

[← Contribution calculation](03-contribution-calculation.md) · [Contents](README.md) · [Next: Menu SEPA →](05-menu-sepa.md)

## The start page of the plugin

All functions of the plugin can be reached through the menu at the top of the start page.

![Plugin menu](../images/en/image15.png)

Below the menu you see the current state of the fee calculation: total sum, already paid and not yet received, each
with the number of members in brackets.

![Start page with the state of the calculation](../images/en/image16.png)

## Menu Fees

![Menu Fees](../images/en/image17.png)

The menu **Fees** leads to the main functions of the plugin: remapping, recalculation, individual contributions,
contribution payments and membership fee analysis.

## Remapping

**Remapping** redistributes all members of age-based roles to these roles (see
[Age-based roles](02-contribution-roles.md#age-based-roles)).

A preview is shown first.

![Remapping preview](../images/en/image18.png)

The new assignments are only stored when you click *Save*.

## Recalculation

**Recalculation** calculates the membership fees again.

![Recalculation](../images/en/image19.png)

The first call uses default values. You can change them in the filter bar of the preview. Clicking *Recalculation*
calculates again with the changed values.

The new fees are only stored when you click *Save*.

## Individual contributions

**Individual contributions** calculates individual charges (see
[Individual contributions](02-contribution-roles.md#individual-contributions)). The menu item only appears once the
module is enabled under *→ Preferences – Membership Fee – Individual contributions*.

A preview is shown first.

![Individual contributions preview](../images/en/image20.png)

The new fees are only stored when you click *Save*.

> **Note**
> Always calculate individual contributions after the fee calculation. The fee text of the individual contributions is
> appended to an existing fee text.

## Contribution payments

When a fee has been paid, record it under **Contribution payments**. The plugin stores the date of payment (paid
date).

![Contribution payments](../images/en/image21.png)

First set the date under *paid on* and select the members who get this date.

![Select members](../images/en/image22.png)

Then save the paid date with the save button.

> **Important**
> Setting a paid date
> - deletes an existing due date and
> - changes the SEPA sequence type from FRST to RCUR.

> **Note**
> *→ Preferences – Membership Fee – Delete* deletes all paid dates at once.

### Payment reminder

If a fee has not been paid, a reminder with a predefined text can be sent by e-mail. Set the text under
*→ Preferences – Membership Fee – Email notifications – Contribution payments e-mail message*.

![Contribution payments with e-mail column](../images/en/image23.png)

For this, the view Contribution payments must show at least one column with a profile field of type e-mail (see
[View definitions](08-preferences.md#view-definitions)). Clicking an e-mail address opens the message module with the
predefined text.

![Payment reminder in the message module](../images/en/image24.png)

## Membership fee analysis

The **Membership fee analysis** gives a quick overview of the expected membership fees.

![Membership fee analysis](../images/en/image25.png)

---

[← Contribution calculation](03-contribution-calculation.md) · [Contents](README.md) · [Next: Menu SEPA →](05-menu-sepa.md)

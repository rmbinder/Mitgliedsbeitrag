# 7. Menu Tools

[← Menu Invoice](06-menu-invoice.md) · [Contents](README.md) · [Next: Preferences →](08-preferences.md)

![Menu Tools](../images/en/image49.png)

The menu **Tools** contains all other administrative tasks: generate membership numbers, update family roles, copy
profile data, tests and overview of roles.

> **Note**
> The preferences are part of the Admidio preferences under *Administration → Preferences → Extensions*. The menu item
> **Preferences** is only shown here to roles authorised under
> [Access permission for preferences](08-preferences.md#access-permission-for-preferences), because only administrators
> may open the Admidio preferences.

## Generate membership numbers

**Generate membership numbers** creates membership numbers for active members of the current organisation.

A preview is shown first. If all members already have a membership number, it looks like this:

![All members have a membership number](../images/en/image50.png)

Preview with new membership numbers in a given format:

![Preview of new membership numbers](../images/en/image51.png)

The new membership numbers are only stored when you click *Save*.

![Membership numbers saved](../images/en/image52.png)

## Update family roles

**Update family roles** aligns fee, fee period and description of the family roles with the preferences.

A preview is shown first. Differences are shown in bold.

![Update family roles preview](../images/en/image53.png)

The new data are only stored when you click *Save*.

![Family roles updated](../images/en/image54.png)

## Copying

**Copying** transfers the contents of profile fields from one member to another.

First choose the source and the target of the copy.

![Choose source and target](../images/en/image55.png)

Then select the profile field that is the source, and after that the profile field that is the target.

![Select profile fields](../images/en/image56.png)

The result of the copy:

![Result of the copy](../images/en/image57.png)

## Tests

**Tests** do not affect the fee calculation. They only check certain data. Each test can be enabled or disabled under
*→ Preferences – Membership Fee – Tests*.

| Test | What is checked |
|---|---|
| Age-based roles | whether the age ranges of the age-based roles have gaps or overlaps |
| Role membership (age-based roles) | whether a member is in several age-based roles (e.g. in the grading `%` and in the grading `&` at the same time) |
| Role membership (mandatory) | whether a member is in at least one mandatory role |
| Role membership (exclusion) | whether a member is in roles that exclude each other |
| Family roles | whether family roles contain members who do not belong there because of their age |
| Account details | whether the address of the account holder is filled in when an account holder is entered |
| Mandate management | whether mandate reference and mandate date exist (if IBAN and fee are filled in) |
| IBAN test | whether the IBAN is correct |
| BIC test | whether a BIC exists where it is needed and whether it is well-formed |

> **Note on account details**
> If the member is the account holder, the field *Account holder* must stay **empty**. Then only the IBAN is entered;
> BIC and bank are optional.
>
> If account holder and member are different people, also enter:
> - first and last name of the account holder
> - street and house number
> - postcode
> - city

**BIC test** in detail:

1. Is there a BIC? For payments outside the EU/EEA a BIC is still required (currently Switzerland, Monaco,
   San Marino, Jersey, Guernsey, Isle of Man, St. Pierre and Miquelon).
2. Is the BIC well-formed? A BIC consists of a 4-character bank code, a 2-character country code, a 2-character
   location code and an optional 3-character branch code.

Display when all tests pass:

![All tests passed](../images/en/image58.png)

Examples of failed tests:

![Example 1](../images/en/image60.png)

![Example 2](../images/en/image61.png)

![Example 3](../images/en/image62.png)

## Overview of roles

The **Overview of roles** lists all contribution roles with their number of members. It also shows whether the plugin
recognises a role as age-based role, family role or fixed contribution role.

![Overview of roles](../images/en/image63.png)

## Preferences

The preferences are described in the chapter [Preferences](08-preferences.md).

---

[← Menu Invoice](06-menu-invoice.md) · [Contents](README.md) · [Next: Preferences →](08-preferences.md)

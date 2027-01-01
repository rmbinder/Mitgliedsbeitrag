# Membership fee manual for Admidio

🇩🇪 [Deutsch](../de/README.md) · 🇬🇧 **English**

This manual describes version 7 of the **Membership fee** plugin (Mitgliedsbeitrag) for Admidio 6. It is written for
treasurers, board members and Admidio administrators.

**Membership fee** calculates membership fees from role memberships and exports them as a SEPA XML file or as a list
(XLSX, CSV). The plugin cannot send a SEPA XML file to a bank by itself. Use an online banking application for that
(e.g. Jameica/Hibiscus).

> **Final version:** Version 7 is the last version of Membership fee. No new features will be added, but serious bugs
> that are reported will still be fixed.
>
> Its successor is the plugin **Finance**. An assistant takes over settings, tariffs, families and paid fees. Bank
> details and mandates are kept. Until Finance 1.0 is released, Membership fee 7 remains the right choice for everyday
> use. After switching, please remove it only when the assistant recommends it.

## Contents

1. [Installation, update and removal](01-installation.md)
2. [Contribution roles](02-contribution-roles.md)
3. [Contribution calculation](03-contribution-calculation.md)
4. [Menu Fees](04-menu-fees.md)
5. [Menu SEPA](05-menu-sepa.md)
6. [Menu Invoice](06-menu-invoice.md)
7. [Menu Tools](07-menu-tools.md)
8. [Preferences](08-preferences.md)
9. [Workflow of a fee calculation](09-workflow.md)

## How the plugin works

Calculation and export are two separate steps.

1. First the fees are calculated from the role memberships and stored in the profile data of the members. The plugin
   creates the profile fields it needs during installation. Once saved, the calculation is complete. Fee, fee period
   or sequence type can be changed in a member's profile at any time.
2. For the export the plugin reads the stored data (e.g. fee and fee period) from the profile fields of all members.
   Nothing is calculated again. The data can then be exported as a SEPA XML file or as a list (XLSX, CSV).

As fees are based on role memberships, the plugin knows several kinds of roles. They are called **contribution roles**
in this manual:

- **Age-based roles**: the fee depends on the age of the member.
- **Family roles**: one joint fee for a family or group; one member pays. A special form are **multiplier roles**,
  where the fee of the role is not added but used as a multiplier.
- **Fixed contribution roles**: fees for departments, honorary members, young people and so on.

In addition there are **individual contributions**, e.g. to charge for electricity or water consumption.

## Notation

References to menu items of the plugin look like this: *→ Menu – Item*, e.g. *→ Fees – Contribution payments*.
The preferences of the plugin are part of the Admidio preferences under *Administration → Preferences → Extensions*,
in the sections *Membership Fee: …*. References to them look like this: *→ Preferences – Membership Fee – Section*,
e.g. *→ Preferences – Membership Fee – Family roles*.

## More information

- Source code and releases: [github.com/rmbinder/Mitgliedsbeitrag](https://github.com/rmbinder/Mitgliedsbeitrag)
- Changes in version 7: [CHANGELOG.md](https://github.com/rmbinder/Mitgliedsbeitrag/blob/master/CHANGELOG.md)
- Demo: [admidiopluginsdemo.r-m-b.de](http://admidiopluginsdemo.r-m-b.de/)

## Foreword by the author

In autumn 2010 the chairman of my local sports club asked me whether I would take over the post of secretary. After a
short time to think it over, I agreed. The job included managing the members and calculating the membership fees.

There was a membership management program, but although I had been working in IT for 30 years, I could not get on
with it. Several functions could only be reached through special, undocumented key combinations.

So I looked for another program and found Admidio. In 2011 the plugin **Membership fee** already existed in
version 1.0.1. With the consent of its author, Gerald Lutter, I took it over and have kept developing it ever since.

In 2012 the plugin was completely reworked and got an accordion menu. In 2013 came the next big step: **Membership
fee** was extended with SEPA functions. At that time there were very few SEPA-capable programs, and hardly any free
ones. Later the accordion menu was replaced by a menu as known from Excel, Word or LibreOffice: a drop-down menu in
which you pick a single command that opens the matching page.

**Membership fee** is different from other programs. This is mainly because it uses Admidio's role structure to
calculate the fees: in Admidio a role can have a fee and a fee period, and the plugin evaluates these. **Membership
fee** was developed from scratch; no other program served as a model.

Rainer M. Binder

---

Membership fee for Admidio · © rmb · [GPL-2.0-only](https://github.com/rmbinder/Mitgliedsbeitrag/blob/master/LICENSE)

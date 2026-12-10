# 6. Menu Invoice

[← Menu SEPA](05-menu-sepa.md) · [Contents](README.md) · [Next: Menu Tools →](07-menu-tools.md)

![Menu Invoice](../images/en/image42.png)

If a fee is not collected by SEPA direct debit, the menu **Invoice** creates files with data for invoices. It can also
send payment requests by e-mail.

## Invoice details

> **Note**
> Only members **without** an IBAN are listed here.

![Invoice details](../images/en/image44.png)

The columns (profile fields) are set under *→ Preferences – Membership Fee – View definitions*. The columns **E-mail** and the
account holder's e-mail should always be shown.

### Export

*Export* creates a file (XLSX or CSV) with data for mail merge from the **selected members**. Its structure is fixed.

### E-mail

> **Note**
> Admidio can have any number of e-mail profile fields. When sending with the checkboxes and *E-mail*, the plugin
> first checks for an e-mail address of the account holder and sends to it. Otherwise it sends to the member's normal
> e-mail address. Other addresses are not used.
>
> Further e-mail addresses can be shown as columns under *→ Preferences – Membership Fee – View definitions – Invoice*. They
> can then be used with the envelope icon.

**Example: e-mail to several selected members**

![Several members selected](../images/en/image47.png)

![Message to several members](../images/en/image48.png)

The text contains placeholders. They are replaced for each person when the message is sent. If only one member is
selected, the text already contains the real values.

---

[← Menu SEPA](05-menu-sepa.md) · [Contents](README.md) · [Next: Menu Tools →](07-menu-tools.md)

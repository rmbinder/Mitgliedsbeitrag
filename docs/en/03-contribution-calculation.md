# 3. Contribution calculation

[← Contribution roles](02-contribution-roles.md) · [Contents](README.md) · [Next: Menu Fees →](04-menu-fees.md)

## Fee and fee period

In Admidio every role can have a fee and a fee period. The plugin evaluates these.

Only roles with **both a fee and a fee period** count for the calculation. A fee of 0 € is possible too, e.g. for
honorary members.

A member can be in one or more roles. The fees of these roles are added up. The category of the roles does not
matter.

The plugin **always treats the fee of a role as an annual fee**, whatever the fee period. The fee period is used for
the **proportional fee calculation**.

## Proportional fee calculation

If a member joins or leaves a role during the year, the fee is calculated proportionally.

- When **leaving**, the end of the role membership counts.
- When **joining**, depending on the setting (*→ Preferences – Membership Fee – Contribution settings – Calculation of
  proportional membership fee*), either the date of joining or the start of the role membership counts.

| Fee period | Charged | Examples |
|---|---|---|
| monthly | every started month | joining in April: April to December = 9/12 of the annual fee<br>leaving in June: January to June = 6/12 of the annual fee |
| quarterly | in the year of joining or leaving, every started quarter | joining in the second quarter (April to June): 9/12<br>joining in the fourth quarter (October to December): 3/12 |
| half-yearly | in the year of joining or leaving, every started half year | joining in the first half: 12/12, in the second half: 6/12<br>leaving in the first half: 6/12, in the second half: 12/12 |
| yearly and one-off | in the year of joining or leaving, the full fee | – |

> **Attention**
> A calculation, proportional or not, is only made for active members. A member must be an active member of the role
> on the day of the calculation. Future and former role memberships are not taken into account.

### Proportional calculation of family roles

Family roles follow the same principle. As a family role itself cannot have an end date, the plugin uses the data of
the payer of the family role:

- when leaving, the end of the payer's role membership,
- when joining, depending on the setting, the payer's date of joining or the start of the payer's role membership.

---

[← Contribution roles](02-contribution-roles.md) · [Contents](README.md) · [Next: Menu Fees →](04-menu-fees.md)

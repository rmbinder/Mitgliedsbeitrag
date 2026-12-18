# 2. Contribution roles

[← Installation](01-installation.md) · [Contents](README.md) · [Next: Contribution calculation →](03-contribution-calculation.md)

## Age-based roles

### Basics

For age-dependent fees, create one role per age range. The age ranges must cover the whole range of ages without
gaps.

The role name is what matters, because it contains the age range. The ages must be enclosed in separators
(*→ Preferences – Membership Fee – Age-based roles – Separator*). Possible separators are e.g. `*`, `#`, `+`, `-`, `_`, `!` or
`%`.

Structure of the role name:

```
any text<separator><age from><separator>any text<separator><age to><separator>any text
```

Examples of role names with different separators:

- `Members between *0* and *14* years`
- `Members from *15* to *17* years`
- `Any text *18* any text *99*`
- `-0- to -18-`
- `Members -19- to -80- years`

Example of a grading with the separator `*`:

- `Members between *0* and *14* years`
- `Members between *15* and *17* years`
- `Members between *18* and *59* years`
- `Members between *60* and *110* years`

A new member is added to any one of these age-based roles when joining. *→ Fees – Remapping* then redistributes
**all** members of age-based roles to the roles according to their age. The reference date is 31 December of the
previous year (see [Reference date and month offset](#reference-date-and-month-offset)).

> **Note**
> Members born after the reference date must not be in an age-based role, because for the plugin they do not exist
> yet at the reference date. Put them in a family role or in a separate fixed contribution role.

### Usage

1. Define one or more separators under *→ Preferences – Membership Fee – Age-based roles – Separator*.
2. Create the roles for these separators and add the members. As they are contribution roles, they need a fee and a
   fee period.
3. Check under *→ Tools – Overview of roles* that the plugin recognises all age-based roles.
4. Use *→ Fees – Remapping* to distribute the members to the age-based roles.

Example role names for a grading with the separator `*`:

- `Members between *0* and *14* years`
- `Members between *15* and *17* years`
- `Members between *18* and *59* years`
- `Members between *60* and *100* years`

> **Note**
> If in this example a member is older than 100 years during remapping, an error message is shown.

### Reference date and month offset

The reference date is always 31 December (midnight) of the previous year.

Example: there is a role **Members %1% to %2% years**. The plugin checks whether the member fitted the age range
**1 to 2** years on 31 December (midnight) of the previous year, i.e. was at least 1 year and at most 2 years and
365 days old. If not, the member is moved to another role.

The **month offset** (*→ Preferences – Membership Fee – Age-based roles*) moves the reference date by whole months into the
future or the past.

## Family roles

### Basics

The fee of a family role applies to the whole family or group, not to each member. All members of a family role pay
one joint fee.

So that the plugin can tell family roles from other contribution roles, all family roles start with a fixed prefix,
e.g. `Fam` or `Family` (*→ Preferences – Membership Fee – Family roles – Prefix*).

You can define any number of family roles, e.g. `Fam100` with a fee of 100 EUR or `Fam200` with 200 EUR. The prefixes
must differ from each other: `Fam` must not be used together with `Family`.

> **Important**
> Even if you do not use family roles, at least one family role with a prefix must be defined. Otherwise the plugin
> treats all contribution roles as family roles and calculates wrong fees.

Examples of role names:

- with the prefix `Family`: `Family Meier Hubert`, `Family Huber`
- with the prefix `Fam100`: `Fam100 Rolmeier`, `Fam100 Müller Felix`

### Usage

1. Define one or more family roles with prefix, fee and fee period under *→ Preferences – Membership Fee – Family roles*.
2. Create the family roles under *Groups & roles* and add the members.
3. Run *→ Tools – Update family roles*. This aligns fee, fee period and description of the family roles with the
   preferences.
4. Finally run *→ Tools – Tests* and correct any errors shown.

Example: under *→ Preferences – Membership Fee – Family roles* a family role was defined with

- prefix: `Fam100`
- fee: 100
- fee period: monthly

Under *Groups & roles* you could then create roles like these:

- `Fam100 Meier Hubert` with the members Hubert Meier and Hildegard Meier
- `Fam100 Wildstetter` with the members Anton Wildstetter and Hilde Wildstetter

### Payer

In a family role the plugin marks the first member with bank details as the payer. The calculated fees are assigned to
this payer.

If no family member has bank details, the first member found in the database becomes the payer. This could even be a
small child.

To avoid this, a **leader** can be set for a family. The leader is then the payer for the plugin, whether or not they
have bank details.

> **Attention**
> The leader of one family cannot be the leader of another family at the same time.

### Multiplier roles

A special form of family roles are multiplier roles (*→ Preferences – Membership Fee – Multiplier roles*). Their fee is not
added but used as a multiplier.

Normally the plugin calculates a family role like this: for each family member it checks whether the member is in
another contribution role. If so, the fee of that role is charged to the payer of the family. Finally the fee of the
family role is added.

If a family role is set as a multiplier role, the last step changes: the fee of the family role is then a percentage
(70 means 70 % of the fee).

Example: a family role with a fee of 60 € has 4 members. Each member is in another contribution role with a fee of
50 €.

- Normally the payer is charged 260 € (50 + 50 + 50 + 50 + 60).
- As a multiplier role: (50 + 50 + 50 + 50) × 60 % = 120 €.

## Fixed contribution roles

### Basics

All other roles with a fee and a fee period are **fixed contribution roles**. Their name and category do not matter.
As soon as a member belongs to one or more of these roles, their fees are included in the calculation.

With fixed contribution roles you can charge, for example:

- any number of department fees
- fees for young people, pupils or seniors
- fees for honorary members (fee 0 EUR)
- reductions (negative fee)

### Usage

Under *Groups & roles* create one or more roles and set a fee and a fee period for each. Then add any number of
members.

Afterwards check under *→ Tools – Overview of roles* that the plugin recognises all roles.

## Individual contributions

### Basics

**Individual contributions** calculate individual charges such as electricity or water consumption. There are two
kinds:

- **Basic amount**: charged if the member is in a certain role.
- **Consumption amount**: charged if the member is in a certain role **and** a consumption value is entered in a
  profile field.

> **Note**
> Individual contributions do not need contribution roles with fee and fee period. Only role membership is evaluated.
> Amount, consumption and so on are set under *→ Preferences – Membership Fee – Individual contributions*.

### Usage

Example: an individual water consumption is to be charged with a basic and a consumption amount.

#### Basic amount

Under *→ Preferences – Membership Fee – Individual contributions* add a configuration for the basic amount, e.g. with the
**Description** "Water basic charge".

- Under **Role** choose the role for which the basic amount is charged.
- Enter the amount under **Basic or consumption amount**.

During the calculation the plugin checks whether a member is in the chosen role. If so, the amount is **added to an
existing membership fee** as a basic amount. If e.g. 30 is entered, 30 is added to the existing fee.

#### Consumption amount

Under *→ Preferences – Membership Fee – Individual contributions* add another configuration, this time for the consumption
amount, e.g. with the **Description** "Water consumption".

- Under **Role** again choose the role for which the consumption amount is charged.
- Enter the amount per unit under **Basic or consumption amount**.
- Under **Profile field** choose the profile field that holds the consumption value.

Example: the amount is 0.70 and the profile field contains a consumption of 428. That gives 0.70 × 428 = 299.60. This
value is **added to an existing membership fee**.

> **Note**
> A consumption amount needs a profile field. Mathematically, the value of *Basic or consumption amount* is
> multiplied by the value of the profile field. Without a profile field (basic amount) it is multiplied by 1.

---

[← Installation](01-installation.md) · [Contents](README.md) · [Next: Contribution calculation →](03-contribution-calculation.md)

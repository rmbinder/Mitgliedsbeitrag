# 3. Beitragsberechnung

[← Beitragsrollen](02-beitragsrollen.md) · [Inhalt](README.md) · [Weiter: Menü Beiträge →](04-menue-beitraege.md)

## Beitrag und Beitragszeitraum

In Admidio kann jeder Rolle ein Beitrag und ein Beitragszeitraum zugeordnet werden. Diese Angaben wertet das Plugin
aus.

Für die Beitragsberechnung zählen nur Rollen, bei denen **Beitrag und Beitragszeitraum** eingetragen sind. Auch ein
Beitrag von 0 € ist möglich, z. B. für Ehrenmitglieder.

Ein Mitglied kann in einer oder mehreren Rollen sein. Die Beiträge dieser Rollen werden addiert. In welcher Kategorie
die Rollen liegen, spielt keine Rolle.

Das Plugin betrachtet den Beitrag einer Rolle unabhängig vom Beitragszeitraum **immer als Jahresbeitrag**. Den
Beitragszeitraum verwendet es für die **anteilige Beitragsberechnung**.

## Anteilige Beitragsberechnung

Tritt ein Mitglied während des Jahres einer Rolle bei oder endet seine Mitgliedschaft in einer Rolle während des
Jahres, wird der Beitrag anteilig berechnet.

- Beim **Austritt** zählt das Ende der Rollenmitgliedschaft.
- Beim **Beitritt** zählt je nach Einstellung (*→ Einstellungen – Mitgliedsbeitrag – Beitragseinstellungen – Anteilige
  Beitragsberechnung*) das Beitrittsdatum oder der Beginn der Rollenmitgliedschaft.

| Beitragszeitraum | Berechnet wird | Beispiele |
|---|---|---|
| monatlich | jeder angefangene Monat | Beitritt im April: April bis Dezember = 9/12 des Jahresbeitrags<br>Austritt im Juni: Januar bis Juni = 6/12 des Jahresbeitrags |
| vierteljährlich | im Beitritts- bzw. Austrittsjahr jedes angefangene Vierteljahr | Beitritt im zweiten Vierteljahr (April bis Juni): 9/12<br>Beitritt im vierten Vierteljahr (Oktober bis Dezember): 3/12 |
| halbjährlich | im Beitritts- bzw. Austrittsjahr jedes angefangene Halbjahr | Beitritt im ersten Halbjahr: 12/12, im zweiten Halbjahr: 6/12<br>Austritt im ersten Halbjahr: 6/12, im zweiten Halbjahr: 12/12 |
| jährlich und einmalig | im Beitritts- bzw. Austrittsjahr der volle Beitrag | – |

> **Achtung**
> Eine Beitragsberechnung, auch eine anteilige, wird nur für aktive Mitglieder durchgeführt. Ein Mitglied muss am Tag
> der Berechnung aktives Mitglied der Rolle sein. Zukünftige und ehemalige Rollenmitgliedschaften werden nicht
> berücksichtigt.

### Anteilige Beitragsberechnung von Familienrollen

Bei Familienrollen funktioniert die anteilige Berechnung nach demselben Prinzip. Da eine Familienrolle selbst kein
Enddatum haben kann, verwendet das Plugin die Daten des Zahlungspflichtigen der Familienrolle:

- beim Austritt das Ende seiner Rollenmitgliedschaft,
- beim Beitritt je nach Einstellung sein Beitrittsdatum oder den Beginn seiner Rollenmitgliedschaft.

---

[← Beitragsrollen](02-beitragsrollen.md) · [Inhalt](README.md) · [Weiter: Menü Beiträge →](04-menue-beitraege.md)

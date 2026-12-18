# 2. Beitragsrollen

[← Installation](01-installation.md) · [Inhalt](README.md) · [Weiter: Beitragsberechnung →](03-beitragsberechnung.md)

## Altersgestaffelte Rollen

### Grundlagen

Für eine altersabhängige Beitragsberechnung wird für jeden Altersbereich eine eigene Rolle angelegt. Der gesamte
Altersbereich muss dabei ohne Lücken abgedeckt sein.

Der Rollenname ist entscheidend, denn er enthält den Altersbereich. Die Altersangaben müssen dazu von Trennzeichen
umschlossen sein (*→ Einstellungen – Mitgliedsbeitrag – Altersgestaffelte Rollen – Trennzeichen*). Mögliche Trennzeichen sind
z. B. `*`, `#`, `+`, `-`, `_`, `!` oder `%`.

Aufbau des Rollennamens:

```
beliebiger Text<Trennzeichen><Alter von><Trennzeichen>beliebiger Text<Trennzeichen><Alter bis><Trennzeichen>beliebiger Text
```

Beispiele für Rollennamen mit verschiedenen Trennzeichen:

- `Mitglieder zwischen *0* und *14* Jahren`
- `Mitglieder von *15* bis *17* Jahren`
- `Beliebiger Text *18* beliebiger Text *99*`
- `-0- bis -18-`
- `Mitglieder -19- bis -80- Jahre`

Beispiel für eine Staffelung mit dem Trennzeichen `*`:

- `Mitglieder zwischen *0* und *14* Jahren`
- `Mitglieder zwischen *15* und *17* Jahren`
- `Mitglieder zwischen *18* und *59* Jahren`
- `Mitglieder zwischen *60* und *110* Jahren`

Ein neues Mitglied wird bei der Aufnahme in eine beliebige dieser altersgestaffelten Rollen aufgenommen.
*→ Beiträge – Neuzuordnung* verteilt danach **alle** Mitglieder altersgestaffelter Rollen anhand ihres Alters neu auf
die Rollen. Referenzzeitpunkt ist dabei der 31.12. des vergangenen Jahres (siehe
[Referenzzeitpunkt und Monatsversatz](#referenzzeitpunkt-und-monatsversatz)).

> **Hinweis**
> Mitglieder, die nach dem Referenzzeitpunkt geboren sind, dürfen in keine altersgestaffelte Rolle, da sie für das
> Plugin zum Referenzzeitpunkt noch nicht existieren. Sie gehören in eine Familienrolle oder in eine eigene
> Festbeitragsrolle.

### Anwendung

1. Unter *→ Einstellungen – Mitgliedsbeitrag – Altersgestaffelte Rollen – Trennzeichen* ein oder mehrere Trennzeichen festlegen.
2. Die Rollen zu den Trennzeichen anlegen und die Mitglieder aufnehmen. Da es Beitragsrollen sind, müssen Beitrag und
   Beitragszeitraum angegeben werden.
3. Unter *→ Extras – Rollenübersicht* prüfen, ob das Plugin alle altersgestaffelten Rollen richtig erkennt.
4. Mit *→ Beiträge – Neuzuordnung* die Mitglieder auf die altersgestaffelten Rollen verteilen.

Beispiel für Rollennamen einer Staffelung mit dem Trennzeichen `*`:

- `Mitglieder zwischen *0* und *14* Jahren`
- `Mitglieder zwischen *15* und *17* Jahren`
- `Mitglieder zwischen *18* und *59* Jahren`
- `Mitglieder zwischen *60* und *100* Jahren`

> **Hinweis**
> Ist in diesem Beispiel bei der Neuzuordnung ein Mitglied älter als 100 Jahre, erscheint eine Fehlermeldung.

### Referenzzeitpunkt und Monatsversatz

Der Referenzzeitpunkt ist immer der 31.12. (24 Uhr) des vergangenen Jahres.

Beispiel: Gegeben ist eine Rolle **Mitglieder %1% bis %2% Jahre**. Geprüft wird, ob das Mitglied am 31.12. (24 Uhr)
des vergangenen Jahres in den Altersbereich **1 bis 2** Jahre passte, also mindestens 1 Jahr und höchstens 2 Jahre
und 365 Tage alt war. Wenn nicht, wird es in eine andere Rolle verschoben.

Mit dem **Monatsversatz** (*→ Einstellungen – Mitgliedsbeitrag – Altersgestaffelte Rollen*) lässt sich der Referenzzeitpunkt um
volle Monate in die Zukunft oder in die Vergangenheit verschieben.

## Familienrollen

### Grundlagen

Der Beitrag einer Familienrolle gilt für die ganze Familie bzw. Gruppe, nicht für jedes einzelne Mitglied. Alle
Angehörigen einer Familienrolle zahlen einen gemeinsamen Beitrag.

Damit das Plugin Familienrollen von anderen Beitragsrollen unterscheiden kann, beginnen alle Familienrollen mit einem
festen Präfix, z. B. `Fam` oder `Familie` (*→ Einstellungen – Mitgliedsbeitrag – Familienrollen – Präfix*).

Es können beliebig viele Familienrollen definiert werden, z. B. `Fam100` mit 100 EUR Beitrag oder `Fam200` mit
200 EUR Beitrag. Die Präfixe müssen sich dabei voneinander unterscheiden: `Fam` darf nicht gleichzeitig mit `Familie`
verwendet werden.

> **Wichtiger Hinweis**
> Auch wenn nicht mit Familienrollen gearbeitet wird, muss mindestens eine Familienrolle mit Präfix definiert sein.
> Sonst stuft das Plugin alle Beitragsrollen als Familienrollen ein und berechnet die Beiträge falsch.

Beispiele für Rollennamen:

- mit dem Präfix `Familie`: `Familie Meier Hubert`, `Familie Huber`
- mit dem Präfix `Fam100`: `Fam100 Rolmeier`, `Fam100 Müller Felix`

### Anwendung

1. Unter *→ Einstellungen – Mitgliedsbeitrag – Familienrollen* eine oder mehrere Familienrollen mit Präfix, Beitrag und
   Beitragszeitraum definieren.
2. Unter *Gruppen & Rollen* die Familienrollen anlegen und ihnen die Mitglieder zuordnen.
3. *→ Extras – Familienrollen aktualisieren* ausführen. Dadurch werden Beitrag, Beitragszeitraum und Beschreibung der
   Familienrollen mit den Angaben in den Einstellungen abgeglichen.
4. Zum Schluss *→ Extras – Prüfungen* ausführen und angezeigte Fehler korrigieren.

Beispiel: Unter *→ Einstellungen – Mitgliedsbeitrag – Familienrollen* wurde eine Familienrolle definiert mit

- Präfix: `Fam100`
- Beitrag: 100
- Beitragszeitraum: monatlich

Dazu werden unter *Gruppen & Rollen* z. B. diese Rollen angelegt:

- `Fam100 Meier Hubert` mit den Mitgliedern Hubert Meier und Hildegard Meier
- `Fam100 Wildstetter` mit den Mitgliedern Anton Wildstetter und Hilde Wildstetter

### Zahlungspflichtiger

Bei Familienrollen markiert das Plugin das erste Mitglied mit Kontodaten als Zahlungspflichtigen. Ihm werden die
berechneten Beiträge zugeordnet.

Hat kein Familienmitglied Kontodaten, wird das erste Mitglied, das in der Datenbank gefunden wird, zum
Zahlungspflichtigen. Das kann unter Umständen auch ein kleines Kind sein.

Um das zu vermeiden, kann bei einer Familie ein **Leiter** bestimmt werden. Der Leiter ist dann für das Plugin der
Zahlungspflichtige, unabhängig davon, ob er Kontodaten hat oder nicht.

> **Achtung**
> Ein Leiter einer Familie kann nicht gleichzeitig Leiter einer weiteren Familie sein.

### Multiplikatorrollen

Eine Sonderform der Familienrollen sind die Multiplikatorrollen (*→ Einstellungen – Mitgliedsbeitrag – Multiplikatorrollen*).
Bei ihnen wird der Beitrag der Rolle nicht addiert, sondern dient als Multiplikator.

Normalerweise rechnet das Plugin bei einer Familienrolle so: Für jedes Familienmitglied wird geprüft, ob es noch in
einer weiteren Beitragsrolle ist. Wenn ja, wird der Beitrag dieser Rolle dem Zahlungspflichtigen der Familie
zugeschlagen. Zuletzt wird der Beitrag der Familienrolle hinzugerechnet.

Ist eine Familienrolle als Multiplikatorrolle eingestellt, ändert sich der letzte Schritt: Der Beitrag der
Familienrolle ist dann eine Prozentangabe (70 bedeutet 70 % des Beitrags).

Beispiel: Eine Familienrolle mit einem Beitrag von 60 € hat 4 Mitglieder. Jedes Mitglied ist in einer weiteren
Beitragsrolle mit einem Beitrag von 50 €.

- Normalerweise zahlt der Zahlungspflichtige 260 € (50 + 50 + 50 + 50 + 60).
- Als Multiplikatorrolle gilt: (50 + 50 + 50 + 50) × 60 % = 120 €.

## Festbeitragsrollen

### Grundlagen

Alle weiteren Rollen mit Beitrag und Beitragszeitraum sind **Festbeitragsrollen**. Ihr Name und ihre Kategorie
spielen keine Rolle. Sobald ein Mitglied in einer oder mehreren dieser Rollen ist, wird deren Beitrag in die
Berechnung einbezogen.

Mit Festbeitragsrollen lassen sich z. B. berechnen:

- beliebig viele Spartenbeiträge
- Beiträge für Jugendliche, Schüler oder Senioren
- Beiträge für Ehrenmitglieder (Beitrag 0 EUR)
- Beitragsermäßigungen (negativer Beitrag)

### Anwendung

Unter *Gruppen & Rollen* eine oder mehrere Rollen anlegen und für jede Rolle einen Beitrag und einen Beitragszeitraum
festlegen. Dann beliebig viele Mitglieder in diese Rollen aufnehmen.

Anschließend unter *→ Extras – Rollenübersicht* prüfen, ob das Plugin alle Rollen erkennt.

## Individualbeiträge

### Grundlagen

Mit **Individualbeiträgen** werden individuelle Beiträge wie Strom- oder Wasserverbrauch berechnet. Es gibt zwei
Arten:

- **Grundbetrag**: wird berechnet, wenn das Mitglied in einer bestimmten Rolle ist.
- **Verbrauchsbetrag**: wird berechnet, wenn das Mitglied in einer bestimmten Rolle ist **und** in einem Profilfeld
  ein Verbrauchswert eingetragen ist.

> **Hinweis**
> Für Individualbeiträge sind keine Beitragsrollen mit Beitrag und Beitragszeitraum nötig. Ausgewertet wird nur die
> Rollenzugehörigkeit. Betrag, Verbrauch usw. werden unter *→ Einstellungen – Mitgliedsbeitrag – Individualbeiträge*
> festgelegt.

### Anwendung

Beispiel: Ein individueller Wasserverbrauch soll mit Grund- und Verbrauchsbetrag berechnet werden.

#### Grundbetrag

Unter *→ Einstellungen – Mitgliedsbeitrag – Individualbeiträge* eine neue Konfiguration für den Grundbetrag anlegen, z. B. mit
der **Bezeichnung** „Wassergebühren Grundbetrag“.

- Unter **Rolle** die Rolle wählen, für die der Grundbetrag berechnet werden soll.
- Unter **Grund- oder Verbrauchsbetrag** den Betrag eintragen.

Bei der Berechnung wird geprüft, ob ein Mitglied in der gewählten Rolle ist. Wenn ja, wird der Betrag als Grundbetrag
zu einem **bestehenden Mitgliedsbeitrag addiert**. Ist z. B. 30 eingetragen, kommen 30 zum bestehenden Beitrag hinzu.

#### Verbrauchsbetrag

Unter *→ Einstellungen – Mitgliedsbeitrag – Individualbeiträge* eine weitere Konfiguration anlegen, diesmal für den
Verbrauchsbetrag, z. B. mit der **Bezeichnung** „Wassergebühren Verbrauchsbetrag“.

- Unter **Rolle** wieder die Rolle wählen, für die der Verbrauchsbetrag berechnet werden soll.
- Unter **Grund- oder Verbrauchsbetrag** den Betrag pro Einheit eintragen.
- Unter **Profilfeld** das Profilfeld wählen, in dem der Verbrauchswert steht.

Beispiel: Als Betrag ist 0,70 eingetragen, im Profilfeld steht der Verbrauch 428. Das ergibt 0,70 × 428 = 299,60.
Dieser Wert wird zu einem **bestehenden Mitgliedsbeitrag addiert**.

> **Hinweis**
> Für einen Verbrauchsbetrag muss ein Profilfeld gewählt sein. Rechnerisch wird der Wert von *Grund- oder
> Verbrauchsbetrag* mit dem Wert des Profilfelds multipliziert. Ist kein Profilfeld gewählt (Grundbetrag), wird mit 1
> multipliziert.

---

[← Installation](01-installation.md) · [Inhalt](README.md) · [Weiter: Beitragsberechnung →](03-beitragsberechnung.md)

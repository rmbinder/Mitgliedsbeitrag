# 7. Menü Extras

[← Menü Rechnung](06-menue-rechnung.md) · [Inhalt](README.md) · [Weiter: Einstellungen →](08-einstellungen.md)

![Menü Extras](../images/de/image49.png)

Über das Menü **Extras** erreichen Sie alle weiteren Verwaltungsaufgaben: Mitgliedsnummern erzeugen, Familienrollen
aktualisieren, Profildaten kopieren, Prüfungen und Rollenübersicht.

> **Hinweis**
> Die Einstellungen stehen in den Einstellungen von Admidio unter *Administration → Einstellungen → Erweiterungen*.
> Den Menüpunkt **Einstellungen** gibt es hier nur noch für Rollen, die unter
> [Zugriffsberechtigung für Einstellungen](08-einstellungen.md#zugriffsberechtigung-für-einstellungen) berechtigt
> wurden, denn die Einstellungen von Admidio dürfen nur Administrator/innen aufrufen.

## Mitgliedsnummern erzeugen

**Mitgliedsnummern erzeugen** erstellt Mitgliedsnummern für aktive Mitglieder der aktuellen Organisation.

Nach dem Aufruf erscheint zuerst eine Voransicht. Haben alle Mitglieder bereits eine Mitgliedsnummer, sieht sie so
aus:

![Alle Mitglieder haben eine Mitgliedsnummer](../images/de/image50.png)

Voransicht mit neuen Mitgliedsnummern nach einer vorgegebenen Formatierung:

![Voransicht neuer Mitgliedsnummern](../images/de/image51.png)

Erst mit *Speichern* werden die neuen Mitgliedsnummern gespeichert.

![Mitgliedsnummern gespeichert](../images/de/image52.png)

## Familienrollen aktualisieren

**Familienrollen aktualisieren** gleicht Beitrag, Beitragszeitraum und Beschreibung der Familienrollen mit den Angaben
in den Einstellungen ab.

Nach dem Aufruf erscheint zuerst eine Voransicht. Unterschiede sind fett hervorgehoben.

![Voransicht Familienrollen aktualisieren](../images/de/image53.png)

Erst mit *Speichern* werden die neuen Daten gespeichert.

![Familienrollen aktualisiert](../images/de/image54.png)

## Kopieren

**Kopieren** überträgt die Inhalte von Profilfeldern von einem Mitglied auf ein anderes.

Zuerst Quelle und Ziel des Kopiervorgangs wählen.

![Quelle und Ziel wählen](../images/de/image55.png)

Dann das Profilfeld markieren, das als Quelle dient, und danach das Profilfeld, das als Ziel dient.

![Profilfelder markieren](../images/de/image56.png)

Das Ergebnis des Kopiervorgangs:

![Ergebnis des Kopiervorgangs](../images/de/image57.png)

## Prüfungen

**Prüfungen** haben keinen Einfluss auf die Beitragsberechnung. Sie prüfen nur bestimmte Daten. Jede Prüfung kann
unter *→ Einstellungen – Mitgliedsbeitrag – Prüfungen* aktiviert oder deaktiviert werden.

| Prüfung | Was geprüft wird |
|---|---|
| Altersgestaffelte Rollen | ob es in den altersgestaffelten Rollen Lücken oder Überschneidungen bei den Altersangaben gibt |
| Rollenmitgliedschaft (Altersgestaffelte Rollen) | ob ein Mitglied in mehreren altersgestaffelten Rollen ist (z. B. gleichzeitig in der Staffelung `%` und in der Staffelung `&`) |
| Rollenmitgliedschaft (Pflicht) | ob ein Mitglied in mindestens einer Pflicht-Rolle ist |
| Rollenmitgliedschaft (Ausschluss) | ob ein Mitglied in Rollen ist, die sich gegenseitig ausschließen |
| Familienrollen | ob in Familienrollen Mitglieder sind, die aufgrund ihres Alters nicht in diese Familienrolle gehören |
| Kontodaten | ob bei eingetragenem Kontoinhaber auch dessen Adresse ausgefüllt ist |
| Mandatsverwaltung | ob Mandatsreferenz und Mandatsdatum vorhanden sind (wenn IBAN und Beitrag eingetragen sind) |
| IBAN-Test | ob die IBAN korrekt ist |
| BIC-Test | ob ein BIC vorhanden ist, wo er nötig ist, und ob er richtig aufgebaut ist |

> **Hinweis zu den Kontodaten**
> Ist das Mitglied selbst Kontoinhaber, muss das Feld *Kontoinhaber* **leer** bleiben. Dann wird nur die IBAN
> eingetragen; BIC und Kreditinstitut können, müssen aber nicht ausgefüllt sein.
>
> Sind Kontoinhaber und Mitglied verschiedene Personen, werden zusätzlich angegeben:
> - Vor- und Nachname des Kontoinhabers
> - Straße und Hausnummer
> - Postleitzahl
> - Ort

**BIC-Test** im Detail:

1. Ist ein BIC vorhanden? Bei Zahlungen außerhalb von EU/EWR ist der BIC weiterhin nötig (derzeit Schweiz, Monaco,
   San Marino, Jersey, Guernsey, Isle of Man, St. Pierre und Miquelon).
2. Ist der BIC richtig aufgebaut? Ein BIC besteht aus einem 4-stelligen Bankcode, einem 2-stelligen Ländercode, einem
   2-stelligen Ortscode und einem optionalen 3-stelligen Filialcode.

Anzeige, wenn alle Prüfungen bestanden sind:

![Alle Prüfungen bestanden](../images/de/image58.png)

Beispiele für nicht bestandene Prüfungen:

![Beispiel 1](../images/de/image60.png)

![Beispiel 2](../images/de/image61.png)

![Beispiel 3](../images/de/image62.png)

## Rollenübersicht

Die **Rollenübersicht** zeigt alle Beitragsrollen mit der Anzahl ihrer Mitglieder. Hier sehen Sie auch, ob das
Plugin eine Rolle als altersgestaffelte Rolle, Familienrolle oder Festbeitragsrolle erkennt.

![Rollenübersicht](../images/de/image63.png)

## Einstellungen

Die Einstellungen sind im Kapitel [Einstellungen](08-einstellungen.md) beschrieben.

---

[← Menü Rechnung](06-menue-rechnung.md) · [Inhalt](README.md) · [Weiter: Einstellungen →](08-einstellungen.md)

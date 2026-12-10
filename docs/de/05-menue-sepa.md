# 5. Menü SEPA

[← Menü Beiträge](04-menue-beitraege.md) · [Inhalt](README.md) · [Weiter: Menü Rechnung →](06-menue-rechnung.md)

![Menü SEPA](../images/de/image26.png)

Im Menü **SEPA** sind alle SEPA-Funktionen zusammengefasst.

> **Wichtiger Hinweis**
> Fälligkeitsdatum, Export und Vorabinformation setzen eine abgeschlossene Beitragsberechnung voraus.

Alle Daten, die die SEPA-Funktionen erzeugen, wie Mandatsreferenz, Mandatsdatum oder Sequenztyp, können nachträglich
im Profil eines Mitglieds geändert werden. Eine solche Änderung von Hand sollte gut überlegt sein: Jede SEPA-Funktion
baut auf einer anderen auf und setzt bestimmte Daten voraus. So kann z. B. ein Fälligkeitsdatum nur gesetzt werden,
wenn Mandatsreferenz und Mandatsdatum vorhanden sind.

Eine Datei herunterladen oder Vorabinformationen versenden geht erst, wenn mindestens ein Fälligkeitsdatum gesetzt
ist.

> **Wichtiger Hinweis**
> Mit der Einstellung *Fälligkeitsdatum für alle* (*→ Einstellungen – Mitgliedsbeitrag – SEPA*) kann ein Fälligkeitsdatum auch
> ohne IBAN und Mandatsdaten gesetzt werden. So kann der Platzhalter `#due_day#` in E-Mail-Benachrichtigungen
> verwendet werden, um z. B. Zahlungsaufforderungen an Mitglieder zu senden, die nicht am Lastschriftverfahren
> teilnehmen.

## Sequenztypen

Das Plugin kennt diese Sequenztypen (Lastschrifttypen):

| Typ | Bedeutung | englisch |
|---|---|---|
| FRST | Erstlastschrift | first direct debit sequence |
| RCUR | Folgelastschrift | recurrent direct debit sequence |
| FNAL | letzte Lastschrift | final direct debit sequence |
| OOFF | Einmallastschrift | one-off direct debit sequence |

Beim ersten Setzen eines Bezahlt-Datums wird FRST dauerhaft zu RCUR. RCUR kann danach nur noch geändert werden

- über eine Mandatsänderung,
- unter *→ SEPA – Fälligkeitsdatum* oder
- im Profil des Mitglieds.

## Fälligkeitsdatum

**Fälligkeitsdatum** öffnet die Ansicht, in der das Fälligkeitsdatum gesetzt wird.

![Ansicht Fälligkeitsdatum](../images/de/image27.png)

![Fälligkeitsdatum gesetzt](../images/de/image28.png)

> **Hinweis**
> Alle Fälligkeitsdaten auf einmal löscht *→ Einstellungen – Mitgliedsbeitrag – Löschen*.

## Export

**Export** erstellt die SEPA-XML-Datei. Exportiert werden kann nur, wenn Fälligkeitsdaten vorhanden sind.

![Export ohne Fälligkeitsdaten](../images/de/image29.png)

![Export mit Fälligkeitsdaten](../images/de/image30.png)

### XML-Datei

Werden unter *→ SEPA – Export* mehrere Kombinationen aus Fälligkeitsdatum und Sequenztyp gewählt, entsteht eine
XML-Datei mit mehreren Zahlungsblöcken (`PmtTpInf`). Mit der Auswahl im folgenden Bild heißt die Datei z. B.
`sepa_2022-10-23-RCUR_2022-10-21-FRST_2022-10-21-RCUR.xml`.

![Mehrere Kombinationen gewählt](../images/de/image31.png)

Wird nur eine Kombination gewählt (nur ein Kästchen markiert), entsteht eine XML-Datei mit genau einem
Zahlungsblock. Sie sollte von allen Banken und Homebanking-Programmen eingelesen werden können. Mit der Auswahl im
folgenden Bild heißt die Datei z. B. `sepa_2022-10-21-RCUR.xml`.

![Eine Kombination gewählt](../images/de/image32.png)

> **Hinweis**
> Einige Sparkassen und auch Jameica/Hibiscus konnten früher XML-Dateien mit mehreren Zahlungsblöcken nicht einlesen.
> Im Zweifel je Fälligkeitsdatum und Sequenztyp eine eigene Datei erstellen.

### Kontrolldatei

Die Kontrolldatei enthält dieselben Daten wie die XML-Datei, nur besser lesbar dargestellt. Ihr Aufbau ist fest
vorgegeben.

## Vorabinformation

Über **Vorabinformation** werden SEPA-Vorabinformationen versendet.

![Ansicht Vorabinformation](../images/de/image33.png)

> **Hinweis**
> Vor einer Lastschrift muss der Zahlungsempfänger den Zahlungspflichtigen über den geplanten Einzug informieren
> (Vorabinformation, englisch Pre-Notification, mindestens 14 Tage vor der Belastung). Das kann auch durch einen
> Vertrag oder eine Rechnung geschehen, die mehrere Fälligkeitstermine und die Beträge enthält.
>
> Ändert sich der Betrag einer Folgelastschrift, ist eine neue Vorabinformation nötig.
>
> Vorabinformationen gehen grundsätzlich an den Kontoinhaber. Ist seine Adresse nicht bekannt, wird ersatzweise das
> Mitglied informiert, mit der Bitte, die Information weiterzugeben.

Den Nachrichtentext mit Platzhaltern legen Sie unter *→ Einstellungen – Mitgliedsbeitrag – E-Mail-Benachrichtigungen* fest.

**Beispiel: E-Mail an ein markiertes Mitglied**

![Ein Mitglied markiert](../images/de/image34.png)

![Nachricht an ein Mitglied](../images/de/image35.png)

Da die Nachricht nur an eine Person geht, enthält der Text bereits die echten Angaben.

**Beispiel: E-Mail an mehrere markierte Mitglieder**

![Mehrere Mitglieder markiert](../images/de/image36.png)

![Nachricht an mehrere Mitglieder](../images/de/image37.png)

Der Text enthält Platzhalter. Sie werden für jede Person erst beim Abschicken ersetzt.

## Mandatsreferenzen erzeugen

**Mandatsreferenzen erzeugen** erstellt Mandatsreferenzen nach den Vorgaben unter
*→ Einstellungen – Mitgliedsbeitrag – Mandatsverwaltung*.

Nach dem Aufruf erscheint zuerst eine Voransicht.

![Voransicht der Mandatsreferenzen](../images/de/image38.png)

Erst mit *Speichern* werden die neuen Mandatsreferenzen gespeichert.

## Mandate bearbeiten

Unter **Mandate bearbeiten** wird ein Mandatsdatum gesetzt oder eine Mandatsänderung durchgeführt.

![Ansicht Mandate](../images/de/image39.png)

Die Mandatsänderung eines Mitglieds wird über das Bearbeiten-Symbol in seiner Zeile aufgerufen.

![Mandatsänderung aufrufen](../images/de/image40.png)

![Mandatsänderung für den Zahlungspflichtigen](../images/de/image41.png)

> **Hinweis**
> Eine Mandatsänderung ist nötig, wenn sich Mandatsdaten seit dem letzten Einzug geändert haben.

---

[← Menü Beiträge](04-menue-beitraege.md) · [Inhalt](README.md) · [Weiter: Menü Rechnung →](06-menue-rechnung.md)

# 4. Menü Beiträge

[← Beitragsberechnung](03-beitragsberechnung.md) · [Inhalt](README.md) · [Weiter: Menü SEPA →](05-menue-sepa.md)

## Die Startseite des Plugins

Alle Funktionen des Plugins sind über das Menü oben auf der Startseite erreichbar.

![Menü des Plugins](../images/de/image15.png)

Unter dem Menü steht der aktuelle Stand der Beitragsberechnung: Gesamtsumme, bereits bezahlt und noch ausstehend,
jeweils mit der Anzahl der Mitglieder in Klammern.

![Startseite mit Stand der Beitragsberechnung](../images/de/image16.png)

## Menü Beiträge

![Menü Beiträge](../images/de/image17.png)

Über das Menü **Beiträge** erreichen Sie die Hauptfunktionen des Plugins: Neuzuordnung, Neuberechnung,
Individualbeiträge, Beitragszahlungen und Beitragsanalyse.

## Neuzuordnung

**Neuzuordnung** verteilt alle Mitglieder altersgestaffelter Rollen neu auf diese Rollen (siehe
[Altersgestaffelte Rollen](02-beitragsrollen.md#altersgestaffelte-rollen)).

Nach dem Aufruf erscheint zuerst eine Voransicht.

![Voransicht der Neuzuordnung](../images/de/image18.png)

Erst mit *Speichern* werden die neuen Zuordnungen gespeichert.

## Neuberechnung

**Neuberechnung** berechnet die Mitgliedsbeiträge neu.

![Neuberechnung](../images/de/image19.png)

Beim ersten Aufruf wird mit Standardwerten gerechnet. Diese können in der Voransicht über die Filterleiste geändert
werden. Ein Klick auf *Neuberechnung* rechnet mit den geänderten Werten neu.

Erst mit *Speichern* werden die neuen Beiträge gespeichert.

## Individualbeiträge

**Individualbeiträge** berechnet individuelle Beiträge (siehe
[Individualbeiträge](02-beitragsrollen.md#individualbeiträge)). Der Menüpunkt erscheint erst, wenn das Modul unter
*→ Einstellungen – Mitgliedsbeitrag – Individualbeiträge* aktiviert ist.

Nach dem Aufruf erscheint zuerst eine Voransicht.

![Voransicht der Individualbeiträge](../images/de/image20.png)

Erst mit *Speichern* werden die neuen Beiträge gespeichert.

> **Hinweis**
> Individualbeiträge immer erst nach der Beitragsberechnung berechnen. Der Beitragstext der Individualbeiträge wird an
> einen bereits vorhandenen Beitragstext angehängt.

## Beitragszahlungen

Ist ein Beitrag bezahlt, wird das unter **Beitragszahlungen** vermerkt. Dabei wird das Datum des Zahltags
(Bezahlt-Datum) gespeichert.

![Beitragszahlungen](../images/de/image21.png)

Zuerst unter *bezahlt am* das Datum setzen und die Mitglieder markieren, bei denen es eingetragen werden soll.

![Mitglieder markieren](../images/de/image22.png)

Dann mit *Datum speichern* das Bezahlt-Datum setzen.

> **Wichtiger Hinweis**
> Das Setzen eines Bezahlt-Datums
> - löscht ein vorhandenes Fälligkeitsdatum und
> - ändert den SEPA-Sequenztyp von FRST nach RCUR.

> **Hinweis**
> Alle Bezahlt-Daten auf einmal löscht *→ Einstellungen – Mitgliedsbeitrag – Löschen*.

### Zahlungserinnerung

Wurde ein Beitrag nicht bezahlt, kann eine Erinnerung per E-Mail mit einem vordefinierten Text gesendet werden. Den
Text legen Sie unter *→ Einstellungen – Mitgliedsbeitrag – E-Mail-Benachrichtigungen – Beitragszahlungen E-Mail-Text* fest.

![Beitragszahlungen mit E-Mail-Spalte](../images/de/image23.png)

Dazu muss in der Ansicht Beitragszahlungen mindestens eine Spalte mit einem Profilfeld vom Typ E-Mail angezeigt
werden (siehe [Ansichtsdefinitionen](08-einstellungen.md#ansichtsdefinitionen)). Ein Klick auf eine E-Mail-Adresse
öffnet das Nachrichtenmodul mit dem vordefinierten Text.

![Zahlungserinnerung im Nachrichtenmodul](../images/de/image24.png)

## Beitragsanalyse

Die **Beitragsanalyse** gibt einen schnellen Überblick über die zu erwartenden Mitgliedsbeiträge.

![Beitragsanalyse](../images/de/image25.png)

---

[← Beitragsberechnung](03-beitragsberechnung.md) · [Inhalt](README.md) · [Weiter: Menü SEPA →](05-menue-sepa.md)

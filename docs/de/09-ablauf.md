# 9. Ablauf einer Beitragsberechnung

[← Einstellungen](08-einstellungen.md) · [Inhalt](README.md)

## Voraussetzungen

- Die Grundeinstellungen sind eingetragen (siehe [Installation](01-installation.md#die-ersten-grundeinstellungen)).
- Die Grundfunktionen wurden getestet.
- Die Beitragsrollen sind angelegt und werden vom Plugin erkannt (*→ Extras – Rollenübersicht*).
- Die Prüfbedingungen sind unter *→ Einstellungen – Mitgliedsbeitrag – Prüfungen* festgelegt.

## Grobablauf

1. Beitragsberechnung durchführen, Fälligkeitsdatum setzen, XML-Datei erzeugen und die Beiträge einziehen.
2. Sind alle Beiträge eingezogen, das Bezahlt-Datum setzen. Das ist wichtig, weil es mehrere Folgeaktionen auslöst
   (z. B. wird FRST zu RCUR, Mandatsänderungen werden zurückgesetzt). Wann das Datum gesetzt wird, ist unwichtig, nur
   gesetzt werden muss es.
3. Treten im Laufe des Jahres weitere Mitglieder bei, wird genauso verfahren: Beitragsberechnung, Fälligkeitsdatum,
   Einzug, Bezahlt-Datum.
4. Am Ende des Jahres, wenn alle Beiträge eingezogen sind, unter *→ Einstellungen – Mitgliedsbeitrag – Löschen* die errechneten
   Beiträge, Beitragstexte und Fälligkeitsdaten löschen. Danach kann im neuen Jahr der erste Einzug, der
   Gesamteinzug, beginnen.

## Ablaufplan für ein neues Mitglied

1. **Mitglied aufnehmen**: Das neue Mitglied wird in Admidio angelegt und dabei schon in seine Beitragsrollen
   aufgenommen, z. B. in eine altersgestaffelte Rolle oder eine Familienrolle. Das Mandatsdatum kann dabei bereits
   eingetragen werden.
2. **Mitgliedsnummer erzeugen**: Wird mit Mitgliedsnummern gearbeitet, unter *→ Extras – Mitgliedsnummern erzeugen*
   eine Mitgliedsnummer erstellen.
3. **Mandatsreferenz erstellen**: unter *→ SEPA – Mandatsreferenzen erzeugen*.
4. **Mandatsdatum eintragen**: Falls noch nicht geschehen, unter *→ SEPA – Mandate bearbeiten* oder im Profil des
   Mitglieds.
5. **Neuzuordnung**: Wird mit altersgestaffelten Rollen gearbeitet, unter *→ Beiträge – Neuzuordnung*.
6. **Beitrag berechnen**: unter *→ Beiträge – Neuberechnung*.
7. **Fälligkeitsdatum setzen**: unter *→ SEPA – Fälligkeitsdatum*.
8. **XML-Datei erzeugen**: Mit gesetztem Fälligkeitsdatum unter *→ SEPA – Export*.
9. **Vorabinformation senden**: Ebenfalls erst mit gesetztem Fälligkeitsdatum, unter *→ SEPA – Vorabinformation*.
10. **XML-Datei weitergeben**: Die XML-Datei mit einem Homebanking-Programm (z. B. StarMoney oder Jameica/Hibiscus) an
    die Bank senden.
11. **Abschließen**: Das Bezahlt-Datum setzen (*→ Beiträge – Beitragszahlungen*). Dadurch wird der Sequenztyp FRST zu
    RCUR.

## Menü Hilfe

Unter **Hilfe** gibt es Kurzinformationen zu den einzelnen Menüpunkten, den Link zu diesem Handbuch und Informationen
zur Version des Plugins.

![Menü Hilfe](../images/de/image102.png)

## Übersichts-Widget

Auf der Übersichtsseite von Admidio sieht jedes angemeldete Mitglied in einem eigenen Kasten den aktuellen Stand
seines Beitrags: Beitrag, Beitragstext, Zahlungsart (Lastschrift mit teilweise verdeckter IBAN oder
Rechnung/Überweisung), Bezahlt-Datum und Fälligkeit.

![Widget auf der Übersichtsseite](../images/de/widget.png)

Unter *Administration → Einstellungen → Übersicht Erweiterungen* legen Administrator/innen fest, ob das Widget

- **immer** angezeigt wird,
- **nur solange der Beitrag offen ist** oder
- **niemals**.

Gäste sehen das Widget nie. Mitglieder ohne eigenen Beitrag (z. B. Ehrenmitglieder oder Familienmitglieder, deren
Beitrag eine andere Person zahlt) sehen es in keinem Modus.

## Speicherung der Konfiguration

Alle Einstellungen werden in der Tabelle `adm_plugin_preferences` der Admidio-Datenbank gespeichert. Diese Tabelle
nutzen auch andere Plugins desselben Autors, z. B. Geburtstagsliste, FormFiller, KeyManager, Documents und
DeclarationOfMembership. Die Einträge von Mitgliedsbeitrag beginnen mit `PMB`.

---

[← Einstellungen](08-einstellungen.md) · [Inhalt](README.md)

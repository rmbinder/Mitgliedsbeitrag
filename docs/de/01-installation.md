# 1. Installation, Update und Entfernen

[← Inhalt](README.md) · [Weiter: Beitragsrollen →](02-beitragsrollen.md)

Version 7 des Plugins läuft ab Admidio 6.0 mit PHP 8.2 oder neuer, auf MySQL/MariaDB oder PostgreSQL. Für Admidio 5
ist weiterhin Version 6.x zuständig.

Ordner und Plugin-ID heißen ab Version 7 durchgehend klein geschrieben `membershipfee`.

## Neu installieren

1. In Admidio unter *Administration → Erweiterungen* die ZIP-Datei des Plugins hochladen. Alternativ den Ordner
   `membershipfee` nach `plugins/` kopieren und das Plugin dort installieren.
2. Admidio installiert und aktiviert das Plugin und legt den Menüpunkt an. Bei einer Vorabversion (z. B.
   `7.0.0-beta.1`) zeigt Admidio vorher eine Warnung, die mit *Installieren* bestätigt wird.
3. Beim Aktivieren richtet das Plugin die Organisation selbst ein:
   - die Konfiguration in der Tabelle `adm_plugin_preferences`,
   - die Kategorien und Profilfelder (Mitgliedsnummer, Beitrag, Bezahlt, Mandatsreferenz, IBAN usw.),
   - die Rolle *Zugriff auf das Plugin Mitgliedsbeitrag* (im Folgenden **Zugriffsrolle**) mit der aktivierenden Person als
     Mitglied. Diese Rolle wird beim Menüpunkt unter *Sichtbar für* eingetragen.
4. Jede weitere Organisation aktiviert das Plugin selbst und bekommt dabei ihre eigene Einrichtung.

Fehlen später Profilfelder, die Zugriffsrolle oder der Menüpunkt, holt das Plugin die Einrichtung beim nächsten
Aufruf durch eine Administratorin oder einen Administrator nach.

### Zugriffsrolle und Menüpunkt

Nur Mitglieder der Zugriffsrolle (und Administrator/innen) können das Plugin aufrufen. Das gilt auch für den direkten
Aufruf einer Seite über die Adresszeile des Browsers, z. B. `…/plugins/membershipfee/modules/payments.php`. Weitere
Berechtigte werden einfach in die Zugriffsrolle aufgenommen.

> **Zur Information**
> Über *Sichtbar für* im Admidio-Modul Menü wird nur die Anzeige des Menüpunkts eingeschränkt. Den Zugriff auf die
> Seiten regelt das Plugin über die Zugriffsrolle.

### Einstellungen in Admidio

Unter *Administration → Einstellungen → Übersicht Erweiterungen* (oder über die Einstellungen des Plugins unter
*Administration → Erweiterungen*) wird festgelegt, ob das Widget auf der Übersichtsseite angezeigt wird: immer, nur
solange der Beitrag offen ist, oder nie. Mehr dazu im Kapitel [Ablauf einer Beitragsberechnung](09-ablauf.md#übersichts-widget).

## Update von Admidio 5 (Plugin-Version 6.x)

Version 6.x lag im Ordner `MembershipFee` (bzw. `mitgliedsbeitrag`). Admidio benennt den alten Ordner beim Update
nicht um.

1. Datenbank und den Ordner `adm_my_files` sichern.
2. Admidio auf Version 6 aktualisieren. Das Update verschiebt den alten Plugin-Ordner von `adm_plugins/` nach
   `plugins/`.
3. Im Plugin-Manager (*Administration → Erweiterungen*) steht das alte Plugin `MembershipFee` unter
   *Inkompatible Plugins*, weil ihm die Datei `plugin.json` fehlt. Es über den Papierkorb entfernen.
   Die Rückfrage meldet, dass alle Daten des Plugins gelöscht werden. Gelöscht werden aber nur die alten Dateien.
   Konfiguration, Profilfelder mit allen Mitgliederdaten, Zugriffsrolle, E-Mail-Texte und Menüpunkt bleiben erhalten.
4. Die neue Version als ZIP-Datei hochladen. Sie wird im Ordner `membershipfee` installiert und aktiviert. Die
   bestehende Installation wird erkannt und übernommen: Konfiguration, Profilfelder mit allen Mitgliederdaten,
   Zugriffsrolle und E-Mail-Texte bleiben unverändert, und der alte Menüpunkt behält seine Einstellung *Sichtbar für*.
   Seine Adresse wird dabei auf den neuen Ordner korrigiert.
5. In jeder weiteren Organisation, die das Plugin genutzt hat, das Plugin ebenfalls einmal aktivieren.

> **Hinweis**
> Wird das alte Plugin erst nach dem Hochladen der neuen Version entfernt, deaktiviert Admidio dabei auch die neue
> Version. Sie dann im Plugin-Manager wieder aktivieren. Sonst geht nichts verloren.

## Update innerhalb von Version 7

Im Plugin-Manager die neue ZIP-Datei hochladen. Admidio ersetzt die Dateien und führt nötige Update-Schritte aus.
Einstellungen und Daten bleiben erhalten.

## Entfernen

- *→ Einstellungen – Mitgliedsbeitrag – Deinstallation* löscht in der **aktuellen Organisation** Zugriffsrolle, Konfiguration,
  E-Mail-Texte sowie Profilfelder und Kategorien und deaktiviert das Plugin dort. Details im Kapitel
  [Einstellungen](08-einstellungen.md#deinstallation).
- *Administration → Erweiterungen → Entfernen* löscht in **allen** Organisationen Zugriffsrollen, Konfiguration,
  E-Mail-Texte und die Profilfelder mit den Mitgliederdaten. Admidio zeigt vor dem Entfernen an, was gelöscht wird.
- Ist das Plugin *Finanzen* installiert, bleiben auf beiden Wegen **alle** Daten stehen: Profilfelder, Konfiguration,
  E-Mail-Texte und Zugriffsrollen. Finanzen räumt nach der Übernahme auf.

> **Achtung**
> Gelöschte Mitgliederdaten (z. B. IBAN oder Mitgliedsnummer) können nicht wiederhergestellt werden. Vorher die
> Datenbank sichern.

## Die ersten Grundeinstellungen

Nach der Installation sind einige Grundeinstellungen nötig. Dazu *→ Einstellungen – Mitgliedsbeitrag* aufrufen.

- **Beitragseinstellungen**: allgemeine Einstellungen wie die anteilige Beitragsberechnung. Jeder Punkt hat einen
  kurzen Hilfetext.
- **Kontodaten**: die Kontoverbindung des Vereins.
- **Mandatsverwaltung**: Unter *Datenfeld für die laufende Nummer* die richtige Auswahl treffen. Das Datenfeld bestimmt
  einen wichtigen Teil der Mandatsreferenz. Eine einmal getroffene Entscheidung sollte nicht mehr geändert werden.
- **Ansichtsdefinitionen**: Zu jeder Spalte muss ein Inhaltsfeld angegeben sein, kein Feld darf leer sein.

> **Hintergrund**
> Gelegentlich werden bei der Installation die IDs von Profilfeldern nicht richtig erkannt. Das ist daran zu sehen,
> dass bei einigen Spalten der Ansichtsdefinitionen das Inhaltsfeld leer ist. Dann in den Ansichtsdefinitionen einmal
> *Speichern* anklicken.

## Grundfunktionen testen

Nach der Installation sollten die Grundfunktionen einmal getestet werden.

### Die Ansichten

Mehrere Seiten des Plugins zeigen nur Mitglieder an, die bestimmte Voraussetzungen erfüllen:

1. Beitragszahlungen
2. Rechnungsdaten
3. Fälligkeitsdatum
4. Vorabinformation

**Beitragszahlungen** und **Rechnungsdaten** zeigen nur Mitglieder, bei denen das Profilfeld **Beitrag** nicht leer
ist. Zum Testen das Profil eines Mitglieds öffnen und unter **Beitrag** die Zahl 99 eintragen.

Auf der Startseite des Plugins steht jetzt bei *Gesamtsumme* der Betrag 99.

![Übersicht mit Gesamtsumme 99](../images/de/image6.png)

Unter *→ Beiträge – Beitragszahlungen* und *→ Rechnung – Rechnungsdaten* erscheint genau dieses eine Mitglied.

![Beitragszahlungen mit einem Mitglied](../images/de/image7.png)

![Rechnungsdaten mit einem Mitglied](../images/de/image8.png)

Die Seite **Fälligkeitsdatum** zeigt ein Mitglied nur an, wenn

- Beitrag,
- Mandatsreferenz,
- Mandatsdatum und
- IBAN

eingetragen sind und das Bezahlt-Datum leer ist. Deshalb im Profil desselben Mitglieds Mandatsreferenz, Mandatsdatum
und IBAN eintragen.

Danach *→ SEPA – Fälligkeitsdatum* öffnen. Das Mitglied wird angezeigt.

![Fälligkeitsdatum mit einem Mitglied](../images/de/image9.png)

Die Checkbox in der ersten Spalte anklicken. In der Spalte *Fälligkeitsdatum* wird das aktuelle Datum eingetragen.

![Fälligkeitsdatum gesetzt](../images/de/image10.png)

Unter *→ SEPA – Export* wird jetzt genau eine Zeile mit Checkboxen angezeigt.

![Export mit einer Zeile](../images/de/image11.png)

*FRST* anklicken, *XML-Datei* wählen und *Export-Datei erstellen* anklicken. Danach *Kontrolldatei* wählen und wieder
*Export-Datei erstellen* anklicken. Damit sind die ersten Export-Dateien erstellt. Die Kontrolldatei enthält dieselben
Daten wie die XML-Datei, nur besser lesbar aufbereitet.

### Beitragsberechnung

Zuerst alle Werte, die im vorigen Abschnitt beim Mitglied eingetragen wurden (Beitrag, Mandatsreferenz,
Mandatsdatum, Fälligkeitsdatum usw.), wieder löschen.

Dann eine Rolle anlegen und dort als Beitrag **99** und als Beitragszeitraum **jährlich** eintragen.

![Rolle mit Beitrag und Beitragszeitraum](../images/de/image12.png)

Ein Mitglied in diese Rolle aufnehmen und unter *→ Beiträge – Neuberechnung* eine Beitragsberechnung durchführen.

![Neuberechnung](../images/de/image13.png)

Zeigt *→ Beiträge – Beitragszahlungen* den errechneten Beitrag richtig an, funktionieren alle Grundfunktionen.

![Beitragszahlungen nach der Berechnung](../images/de/image14.png)

Die Testrolle kann jetzt wieder gelöscht werden. Den berechneten Beitrag entfernt
*→ Einstellungen – Mitgliedsbeitrag – Löschen – Alles löschen*.

---

[← Inhalt](README.md) · [Weiter: Beitragsrollen →](02-beitragsrollen.md)

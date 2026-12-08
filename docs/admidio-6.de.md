# Mitgliedsbeitrag für Admidio 6 – Installation, Update und Entfernen

Version 7 des Plugins läuft ab Admidio 6.0 (PHP 8.2 oder neuer, MySQL/MariaDB oder PostgreSQL).
Für Admidio 5 bleibt Version 6.x zuständig.

## Installieren
1. Das Plugin-Archiv unter *Administration → Erweiterungen* hochladen (oder den Ordner `membershipfee` nach `plugins/` kopieren).
2. Das Plugin für die Organisation aktivieren. Den Menüpunkt legt Admidio an. Das Plugin richtet die Organisation danach selbst ein:
   - die Konfiguration (Tabelle `adm_plugin_preferences`, die auch andere Plugins desselben Autors nutzen),
   - die Kategorien und Profilfelder (Mitgliedsnummer, Beitrag, Bezahlt, Mandat, IBAN …),
   - die Rolle *Zugriff auf Mitgliedsbeitrag* mit dem aktivierenden Administrator als Mitglied. Die Rolle wird beim Menüpunkt unter *Sichtbar für* eingetragen.
3. Jede weitere Organisation aktiviert das Plugin selbst und bekommt dabei ihre eigene Einrichtung.

Die Seite *Installation* (`modules/install_db.php`) vergleicht weiterhin die erwarteten mit den vorhandenen Profilfeldern und legt fehlende an.

## Update von Admidio 5 (Plugin-Version 6.x)
1. Admidio auf Version 6 aktualisieren. Das Update verschiebt den Plugin-Ordner von `adm_plugins/` nach `plugins/`.
2. Den alten Plugin-Ordner `plugins/mitgliedsbeitrag` (bzw. `plugins/MembershipFee`) löschen und diese Version unter *Administration → Erweiterungen* hochladen. Sie wird im Ordner `membershipfee` installiert, das ist zugleich die Plugin-ID.
3. Das Plugin aktivieren. Die bestehende Installation wird erkannt (Einträge mit `PMB__` in `adm_plugin_preferences`) und übernommen:
   Konfiguration, Profilfelder mit allen Mitgliederdaten, Zugriffsrolle und E-Mail-Texte bleiben unverändert, der alte Menüpunkt behält seine Einstellung *Sichtbar für*. Seine URL wird dabei korrigiert (das Update auf Admidio 6 macht aus `/adm_plugins/…` ein `plugins/…` ohne führenden Schrägstrich, wodurch der Link nicht mehr funktioniert).
4. In jeder weiteren Organisation, die das Plugin genutzt hat, das Plugin ebenfalls einmal aktivieren.

## Entfernen
- *Einstellungen → Deinstallation* im Plugin löscht in der **aktuellen Organisation** Zugriffsrolle, Konfiguration, E-Mail-Texte sowie Profilfelder und Kategorien und deaktiviert das Plugin dort.
- *Administration → Erweiterungen → Entfernen* löscht in **allen** Organisationen Zugriffsrollen, Konfiguration und E-Mail-Texte.
  Die Profilfelder mit den Mitgliederdaten werden ebenfalls gelöscht, außer ein anderes installiertes Plugin benutzt sie mit (`Installation::DEPENDENT_PLUGINS`, derzeit `cashbook`). Admidio zeigt vor dem Entfernen an, welcher Fall gilt.

## Übersichts-Widget
Das Widget auf der Übersichtsseite zeigt dem angemeldeten Mitglied Beitrag, Beitragstext, Zahlungsart (Lastschrift mit maskierter IBAN oder Rechnung/Überweisung), Bezahlt-Datum und Fälligkeit.
Unter *Administration → Einstellungen → Übersicht Erweiterungen* (oder über die Einstellungen des Plugins unter *Administration → Erweiterungen*) legt ein Administrator fest, ob es immer, nur solange der Beitrag offen ist, oder niemals angezeigt wird. Sichtbar ist es nur für angemeldete Personen.
Mitglieder ohne eigenen Beitrag (z. B. Ehrenmitglieder oder Familienmitglieder, deren Beitrag eine andere Person zahlt) sehen das Widget in keinem Modus.

## Hinweis zur Dokumentation
Die Handbücher unter `docs/` (PDF/DOCX) beschreiben noch die Installation unter Admidio 5. Für Admidio 6 gilt diese Seite.

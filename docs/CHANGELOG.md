# Changelog

## 31.12.2026 - Version 2.0

### Neu
- Achtung: Das Modul benötigt jetzt mindestens Symcon 9.1.
- Neue Instanz "INSTAR Kachel" mit Livebild samt Ton oder Standbild, Alarmanzeige mit erkannten Objekten und Schaltflächen für Alarm, Stummschaltung, Aufnahme, Nachtsicht und Privatbereiche.
- INSTAR Kachel: Schwenkbare Kameras bewegen, Positionen speichern und anfahren und die Tour schalten.
- INSTAR Kachel: Alarmbereiche und Privatbereiche direkt auf dem Bild zeichnen und einstellen.
- INSTAR Kachel: Lautstärke, Bild bei Tag und Nacht und die Anzeige von Name und Uhrzeit einstellen.
- Alle Variablen verwenden die neuen Darstellungen von Symcon mit passenden Symbolen. Achtung: Das Aussehen ändert sich auch bei bestehenden Instanzen. Die alten Profile "INSTAR.*" werden vom Modul nicht mehr verwendet.
- Die Formulare sind übersichtlicher, die Variablen sind nach Themen gruppiert. Werte lassen sich neu einlesen, die Auswahl lässt sich zurücksetzen.
- Achtung: Die Funktion INSTAR_resetVariables füllt nur noch das geöffnete Formular. Die Änderung muss dort übernommen werden.
- Alarm: Bei neuen Instanzen sind nur noch die wichtigsten Variablen aktiv.
- Konfigurator: Kameras, die ihre Daten an den MQTT Server von Symcon senden, werden automatisch erkannt.
- Konfigurator: Zugangsdaten einer Kamera lassen sich durch erneutes Hinzufügen ändern.
- Konfigurator zeigt an, wenn eine Kamera nicht erreichbar oder MQTT nicht konfiguriert ist, und bietet dann keine Instanzen an.
- Alarm: Neue Variablen "Alarm aktiv", "Letzter Auslöser" mit den Namen der Bereiche und "Letzter Alarm".
- Alarm: Alle Alarmaktionen lassen sich für 5 Minuten bis 12 Stunden stummschalten.
- Alarm: Eigene Variablen je Auslöser (Bereich 1 bis 8, PIR, Eingang, Audio, Manuell), auch wenn mehrere gleichzeitig auslösen.
- Alarm: Eigene Variablen für erkannte Personen, Fahrzeuge und Tiere.
- Alarm: Die Bereiche 5 bis 8 lassen sich schalten und einstellen.
- System: Neue Variable "Erreichbar".
- Multimedia ist wieder verfügbar: Ton, Bild, Video und Privatbereiche einstellen, bei neueren Kameras getrennt für Tag und Nacht.
- Tasks ist wieder verfügbar: Schnappschüsse und Aufnahmen starten, geplante Aufgaben schalten. Der letzte Schnappschuss wird als Bild angezeigt.
- SmartHome ist wieder verfügbar: Alarmserver, Amazon Alexa, Apple HomeKit und IFTTT schalten.
- Neue Instanzen übernehmen die aktuellen Werte sofort, auch über einen MQTT Client.
- Funktionen, die die Kamera nicht hat, werden bei neuen Instanzen nicht mehr angelegt.
- PTZ: Die Einstellungen für Tour und Alarmunterdrückung unterstützen auch die Topics neuerer Kameras.
- Viele weitere Einstellungen können in der Variablenliste aktiviert werden, zum Beispiel für SD-Karte, Nachtsicht und Geräuscherkennung.
- Welche Variablen bedienbar sind, legt das Modul fest. Die Spalte in der Variablenliste entfällt. Achtung: Eine eigene Auswahl bei bestehenden Instanzen gilt nicht mehr.
- Netzwerk: Die Variablen sind nur noch lesbar, auch bei bestehenden Instanzen, damit die Kamera nicht versehentlich vom Netz getrennt wird.
- Ältere Kameras (Full HD) werden selbst erkannt und mit ihren eigenen Topics gesteuert, zum Beispiel für Alarmbereiche, Aktionen bei Alarm, Ton, Bild, Nachtsicht und Aufnahmen. Achtung: Das wurde noch nicht mit einer echten Kamera getestet.
- INSTAR Kachel: Belegte Positionen sind markiert, vor dem Überschreiben wird nachgefragt.
- INSTAR Kachel: Aktionen bei Alarm, Erkennung, Status LEDs und IR Stärke einstellen und den Signalton von Hand abspielen.
- INSTAR Kachel: Weitere Einstellungen für Nachtsicht, Aufnahmen, Positionen, Bild, FTP und Relais. Neustart der Kamera mit Rückfrage.
- INSTAR Kachel: Hinweis bei einem Firmware-Update und bei fast voller SD-Karte.

### Fixes
- PTZ: Bewegen, Positionen anfahren und speichern verwendet bei neueren Kameras die richtigen Befehle.
- PTZ: Alle acht Positionen sind wählbar. Achtung: Bei älteren Kameras war die Beschriftung um eins verschoben. Die Werte für eigene Skripte bleiben gleich.
- System: Der Neustart verwendet bei älteren Kameras das richtige Topic.
- Schalter senden ihren Wert so, wie die Kamera ihn meldet (1/0 oder on/off).
- Die Uhrzeit des geplanten Neustarts wird richtig an die Kamera übertragen.
- Die Schwellwerte der Nachtsicht werden nicht mehr als N/A angezeigt.
- Neue Variablen werden nach einem Update auch bei bestehenden Instanzen angelegt.
- Ungültige MQTT Nachrichten führen nicht mehr zu einem Fehler.
- Ein umbenannter Kamera-Stream wird nicht mehr doppelt angelegt.
- Benutzernamen und Passwörter mit Sonderzeichen funktionieren im Konfigurator und im Stream. Achtung: Wer Sonderzeichen bisher selbst kodiert eingetragen hat (zum Beispiel %23 statt #), muss das Passwort jetzt normal eintragen.
- Der Konfigurator schreibt keine Testausgaben mehr ins Log.
- Konfigurator: Beim Start von Symcon erscheinen keine Warnungen zu fehlenden Typangaben mehr.
- Pluszeichen in Texten, zum Beispiel im Kameranamen, werden richtig an die Kamera übertragen.
- Umlaute in Namen werden beim Einlesen gespeicherter Werte richtig angezeigt.
- Fehlende Übersetzungen ergänzt.

# INSTAR Kachel
   Die INSTAR Kachel zeigt das Bild der Kamera und die wichtigsten Funktionen in einer Kachel der Visualisierung.

### Inhaltsverzeichnis

- [INSTAR Kachel](#instar-kachel)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)
  - [2. Bedienung](#2-bedienung)
  - [3. Alarmbereiche](#3-alarmbereiche)
  - [4. Privatbereiche](#4-privatbereiche)
  - [5. Einstellungen](#5-einstellungen)
  - [6. Livebild](#6-livebild)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT Client ID      | Wird über den Konfigurator gefüllt.
Bild aktualisieren | Legt fest, wie oft die Kachel ein neues Bild anfordert, wenn sie kein Livebild zeigt. Beim Umschalten auf "Bild" wird immer ein neues Bild geholt.

Die Instanz anschließend in der Visualisierung anzeigen. Die eigene Vollbildansicht der Kachel gibt es ab Symcon 9.1.

## 2. Bedienung

![Kachel](../docs/screenshots/kachel.png)

Es werden nur Schaltflächen angezeigt, deren Funktion die Kamera hat.

Element | Bedeutung
------------ | ----------------
Live / Bild | Wechselt zwischen Livebild und Standbild. Beim Umschalten auf "Bild" holt die Kachel ein neues Bild. Die Uhrzeit neben dem Namen zeigt, wann es geholt wurde. Die Auswahl merkt sich der Browser.
Lautsprecher neben "Live" | Schaltet den Ton des Livebildes ein oder aus. Beim Öffnen ist er aus. Dafür muss das Mikrofon der Kamera eingeschaltet sein.
Punkt neben dem Namen | Grün: Die Kamera ist erreichbar. Rot: Sie ist nicht erreichbar.
Roter Rahmen | Die Kamera meldet einen Alarm. Unter dem Bild steht der Auslöser, der Bereich wird eingezeichnet.
Zeile unter dem Bild | Zeigt den aktuellen oder den letzten Alarm mit Auslöser und Uhrzeit. Erkennt die Kamera eine Person, ein Fahrzeug oder ein Tier, steht das dahinter.
Scharf / Unscharf | Schaltet die Alarme der Kamera ein oder aus.
Stummschalten | Pausiert alle Alarmaktionen für 5 Minuten bis 12 Stunden.
Signalton | Spielt nach einer Rückfrage den Signalton an der Kamera ab. Dafür muss der Lautsprecher der Kamera eingeschaltet sein.
Aufnehmen | Startet eine Aufnahme auf der SD-Karte mit der gewählten Länge oder beendet sie.
Nachtsicht | An, Aus oder Automatisch.
Privatbereich | Schaltet die Privatbereiche ein und aus und öffnet mit "Bereiche zeichnen" die Bearbeitung.
Pfeile und Lupen | Bewegen schwenkbare Kameras, solange die Taste gedrückt ist, höchstens 10 Sekunden am Stück.
Positionen | Fährt eine gespeicherte Position an oder schaltet die Tour ein und aus. Neuere Kameras zeigen nur belegte Positionen mit ihrem Namen. "Aktuelle Position speichern" legt die Blickrichtung auf einem der acht Plätze ab. Belegte Plätze sind bei neueren Kameras markiert. Vor dem Überschreiben fragt die Kachel nach. Ältere Kameras melden nicht, welche Plätze belegt sind, dort fragt sie immer.
Alarmbereiche | Öffnet die Bearbeitung der Alarmbereiche.
Einstellungen | Öffnet die Einstellungen. Ein orangefarbener Punkt zeigt einen Hinweis an, der Text steht in den Einstellungen.

Bei schwenkbaren Kameras kommen die Pfeile, die Lupen und die Positionen dazu:

![Schwenkbare Kamera](../docs/screenshots/kachel_schwenken.png)

## 3. Alarmbereiche

![Alarmbereiche bearbeiten](../docs/screenshots/kachel_alarmbereiche.png)

1. "Alarmbereiche" öffnen und die Nummer des Bereichs wählen.
2. Auf dem Bild ziehen, um den Bereich neu zu zeichnen. Der Bereich und seine Ecken lassen sich verschieben.
3. Name und Empfindlichkeit einstellen und mit "Aktiv" festlegen, ob der Bereich Alarm auslöst.
4. Speichern.

Ein Bereich muss mindestens 100 Pixel breit und hoch sein. Neue Werte werden sofort angezeigt. Die Kamera bestätigt sie nach einigen Sekunden, dann erscheint "Gespeichert". Bestätigt sie eine Änderung nicht, zeigt die Kachel wieder den bisherigen Stand.

## 4. Privatbereiche

Ein Privatbereich verdeckt einen Teil des Bildes, auch in Aufnahmen.

1. "Privatbereich" und dann "Bereiche zeichnen" wählen.
2. Nummer wählen und den Bereich wie einen Alarmbereich zeichnen.
3. Mit "Aktiv" festlegen, ob er verdeckt wird, und speichern.

## 5. Einstellungen

![Einstellungen](../docs/screenshots/kachel_einstellungen.png)

Gruppe | Inhalt
------------ | ----------------
Bei Alarm | Push Nachricht, E-Mail, Video und Bilder auf SD-Karte oder FTP, Signalton, Stressalarm und Relais
Erkennung | Objekte mit Schwellwerten, Geräusche, Bewegungsmelder und Alarmeingang. "Alarm nur mit Person" löst nur aus, wenn auch eine Person erkannt wird.
Aufnahme | Geplante Aufnahme und Fotoserien auf SD-Karte, FTP und per E-Mail ein- und ausschalten
Nachtsicht | Zeitplan, Schwellwerte für Tag und Nacht, Stärke der IR LEDs und LEDs bei Alarm
Positionen | Parkposition, Position bei Alarm und Alarm beim Schwenken unterdrücken. Nur bei schwenkbaren Kameras.
Ton | Mikrofon und Lautsprecher der Kamera mit Lautstärke
Bild am Tag, Bild bei Nacht | Helligkeit, Kontrast, Sättigung, Schärfe, WDR, Rauschreduzierung und Spiegeln.
Anzeige | Bildmodus, Name und Uhrzeit im Bild, Verzerrungskorrektur
Kamera | Status LEDs und Neustart mit Rückfrage

Hinweise erscheinen, wenn es ein Firmware-Update gibt oder auf der SD-Karte weniger als 5 % frei sind. Löscht die Kamera alte Aufnahmen selbst, entfällt der Hinweis zur SD-Karte.

Nicht jede Kamera übernimmt jeden Wert. Bestätigt sie eine Änderung nicht, zeigt die Kachel wieder den bisherigen Wert. Das ist zum Beispiel beim Schwellwert für Tiere aufgefallen.

Die Einstellungen gelten für die Kamera, also auch für Aufnahmen und andere Anwendungen.

## 6. Livebild

Für das Livebild wird eine [Camera](../Camera/README.md) Instanz für dieselbe Kamera mit Zugangsdaten benötigt. Adresse und Zugangsdaten der Kamera werden nicht an die Kachel übertragen.

Lässt sich keine Verbindung aufbauen, zeigt die Kachel das Standbild der Kamera und versucht es später noch einmal. Das kann zum Beispiel unterwegs passieren, wenn die Visualisierung nicht im selben Netzwerk ist.

Kann die installierte Version von Symcon das Livebild nicht in der Kachel zeigen, erscheint die Schaltfläche "Livebild". Sie öffnet den Stream der Camera Instanz.

# Multimedia
   Die Multimedia Instanz dient dazu, Ton, Bild und Video der Kamera einzustellen.
### Inhaltsverzeichnis

- [Multimedia](#multimedia)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)
  - [2. Variablen](#2-variablen)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT Client ID      | Wird über den Konfigurator gefüllt.
Variablen      | Unter "Aktiv" wird festgelegt, welche Variablen angelegt werden. Die Liste ist nach Themen gruppiert. Meldet die Kamera eine Funktion nicht, steht das unter "Hinweis" und die Variable wird nicht angelegt.
Werte neu einlesen | Übernimmt die aktuellen Werte der Kamera.
Auf Standard zurücksetzen | Setzt die Auswahl der Variablen auf die Vorgabe zurück.

## 2. Variablen

Variable | Bedeutung
------------ | ----------------
Lautsprecher, Mikrofon | Schaltet den Ton ein oder aus und stellt die Lautstärke ein.
Bildmodus | Verwendet die Bildeinstellungen für Tag oder Nacht oder wechselt automatisch.
Nachtbild aktiv | Zeigt an, ob die Kamera gerade die Einstellungen für die Nacht verwendet.
Bild ... | Helligkeit, Sättigung, Kontrast, Schärfe, Spiegelung und WDR. Bei neueren Kameras gelten diese Werte für den Tag.
Name und Uhrzeit im Bild anzeigen | Blendet den Namen oder die Uhrzeit im Bild ein.
Privatbereich 1 bis 4 | Verdeckt den Bereich im Bild. Lage und Größe werden in der Weboberfläche der Kamera festgelegt.

Weitere Einstellungen sind in der Liste enthalten und können dort aktiviert werden, zum Beispiel die Bildeinstellungen für die Nacht ("Nachtbild ..."), Bitrate und Bildrate der drei Videoströme, die Verzerrungskorrektur und die Privatbereiche 5 bis 8.

# Features
   Die Features Instanz dient dazu den bestimmte Einstellungen vorzunehmen.
### Inhaltsverzeichnis

- [Features](#features)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT CLient ID      | Wird über den Konfigurator gefüllt.
Variablen      | Unter "Aktiv" wird festgelegt, welche Variablen angelegt werden. Die Liste ist nach Themen gruppiert. Meldet die Kamera eine Funktion nicht, steht das unter "Hinweis" und die Variable wird nicht angelegt.
Werte neu einlesen | Übernimmt die aktuellen Werte der Kamera.
Auf Standard zurücksetzen | Setzt die Auswahl der Variablen auf die Vorgabe zurück.

Die PTZ Variablen werden nur angelegt, wenn die Kamera schwenkbar ist. Dafür fragt das Modul vor dem Anlegen den MQTT Server ab, bei einem MQTT Client den Broker, mit dem er verbunden ist. Ist der Broker nicht erreichbar, werden alle Variablen angelegt. Ob die Kamera die ältere oder die neuere INSTAR API verwendet, erkennt das Modul selbst.

Neuere schwenkbare Kameras steuert das Modul mit eigenen Befehlen:

- "PTZ Bewegen" bewegt die Kamera, bis "Stopp" gewählt wird. Einen Scan gibt es dort nicht, die Tour hat eine eigene Variable.
- Achtung: Der Wert der Variable "PTZ Position anfahren" ist bei neueren Kameras 1 bis 8, bei älteren 0 bis 7 (0 ist Position 1). Das gilt auch für "PTZ Position speichern" und ist nur für eigene Skripte wichtig.
- Beim Speichern bleibt der Name einer Position erhalten.

Einstellungen für Zeitplan, Verzögerung und Stärke der Nachtsicht sowie für die SD-Karte sind in der Liste enthalten und können dort aktiviert werden.

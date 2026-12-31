# Network
   Die Network Instanz dient dazu die Netzwerk Einstellungen der Kamera in IP-Symcon dazustellen und zu konfigurieren.
### Inhaltsverzeichnis

- [Alarm](#alarm)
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

Die Variablen sind nur lesbar, damit die Kamera nicht versehentlich vom Netz getrennt wird. Netzwerkeinstellungen werden in der Weboberfläche der Kamera geändert.

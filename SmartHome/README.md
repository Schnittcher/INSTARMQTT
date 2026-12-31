# SmartHome
   Die SmartHome Instanz dient dazu, die Anbindung der Kamera an andere Dienste zu schalten.
### Inhaltsverzeichnis

- [SmartHome](#smarthome)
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
Alarmserver | Die Kamera meldet Alarme an den eingetragenen Server.
Amazon Alexa, Apple HomeKit, IFTTT | Schaltet den jeweiligen Dienst ein oder aus.

Das Intervall des Alarmservers, das HomeKit Protokoll und Angaben zur MQTT Verbindung sind in der Liste enthalten und können dort aktiviert werden. Die Angaben zur MQTT Verbindung sind nur lesbar.

Adressen und Zugangsdaten der Dienste werden in der Weboberfläche der Kamera eingetragen.
